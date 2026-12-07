<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Models\AthleteRecognition;
use App\Models\Exercise;
use App\Models\GymNotice;
use App\Models\MedicalRecord;
use App\Models\Membership;
use App\Models\Payment;
use App\Models\Routine;
use App\Models\Tenant;
use App\Models\TurnReservation;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AdminManagementController extends Controller
{
    /**
     * Resolve effective tenant_id: non-superadmin users are strictly scoped to their own tenant.
     */
    private function resolveTenantId(Request $request, ?string $requestedTenantId = null): ?string
    {
        $authUser = $request->user();
        if ($authUser && $authUser->role !== 'superadmin') {
            return $authUser->tenant_id;
        }

        return $requestedTenantId ?: $authUser?->tenant_id;
    }

    /**
     * Dashboard Overview for Tenant Admin (Lic. Matías Quiroga).
     */
    public function getDashboard(Request $request)
    {
        $tenantId = $this->resolveTenantId($request, $request->query('tenant_id'));
        $tenant = $tenantId ? Tenant::find($tenantId) : Tenant::first();

        if (!$tenant) {
            return response()->json(['success' => false, 'message' => 'Tenant no encontrado'], 404);
        }

        $today = Carbon::now()->format('Y-m-d');
        $currentReservations = TurnReservation::where('tenant_id', $tenant->id)
            ->where('date', $today)
            ->count();

        $totalMembers = User::where('tenant_id', $tenant->id)
            ->where('role', 'socio')
            ->count();

        $activeNotices = GymNotice::where('tenant_id', $tenant->id)
            ->where('is_active', true)
            ->count();

        $pendingPayments = Membership::where('tenant_id', $tenant->id)
            ->where('payment_status', '!=', 'al_dia')
            ->count();

        return response()->json([
            'success' => true,
            'tenant' => $tenant,
            'stats' => [
                'current_occupancy' => $currentReservations,
                'max_capacity' => $tenant->hourly_capacity_max,
                'capacity_type' => $tenant->capacity_type,
                'total_members' => $totalMembers,
                'active_notices' => $activeNotices,
                'pending_payments' => $pendingPayments,
            ]
        ]);
    }

    /**
     * List all members (Padrón de Socios) with custom prices and medical records.
     */
    public function getMembers(Request $request)
    {
        $tenantId = $this->resolveTenantId($request, $request->query('tenant_id'));
        $query = User::with(['membership', 'medicalRecord'])->where('role', 'socio');

        if ($tenantId) {
            $query->where('tenant_id', $tenantId);
        }

        $members = $query->orderBy('name')->get();

        return response()->json([
            'success' => true,
            'members' => $members
        ]);
    }

    /**
     * Create a new socio member with membership pricing and optional medical notes.
     */
    public function storeMember(Request $request)
    {
        $validated = $request->validate([
            'tenant_id' => 'nullable|string',
            'name' => 'required|string|max:120',
            'nickname' => 'nullable|string|max:60',
            'dni' => 'required|string|max:20|unique:users,dni',
            'email' => 'required|email|max:120|unique:users,email',
            'phone' => 'nullable|string|max:40',
            'birthdate' => 'nullable|date',
            'plan_name' => 'nullable|string|max:80',
            'price' => 'nullable|numeric|min:0',
            'custom_price' => 'nullable|numeric|min:0',
            'exception_reason' => 'nullable|string|max:150',
            'emergency_contact_name' => 'nullable|string|max:100',
            'emergency_contact_phone' => 'nullable|string|max:40',
            'medical_notes' => 'nullable|string|max:1000',
            'password' => 'nullable|string|min:8',
        ], [
            'name.required' => 'El nombre completo es obligatorio.',
            'dni.required' => 'El DNI es obligatorio.',
            'dni.unique' => 'Ya existe un usuario registrado con ese DNI.',
            'email.required' => 'El correo electrónico es obligatorio.',
            'email.email' => 'Ingresá un correo electrónico válido.',
            'email.unique' => 'Ya existe un usuario registrado con ese correo electrónico.',
            'password.min' => 'La contraseña debe tener al menos 8 caracteres.',
        ]);

        $tenantId = $this->resolveTenantId($request, $validated['tenant_id'] ?? null);

        $member = User::create([
            'tenant_id' => $tenantId,
            'name' => trim($validated['name']),
            'nickname' => !empty($validated['nickname']) ? trim($validated['nickname']) : explode(' ', trim($validated['name']))[0],
            'dni' => trim($validated['dni']),
            'email' => strtolower(trim($validated['email'])),
            'phone' => $validated['phone'] ?? null,
            'birthdate' => $validated['birthdate'] ?? null,
            'emergency_contact_name' => $validated['emergency_contact_name'] ?? null,
            'emergency_contact_phone' => $validated['emergency_contact_phone'] ?? null,
            'role' => 'socio',
            'status' => 'active',
            'password' => Hash::make($validated['password'] ?? 'Kineticos2026!'),
        ]);

        $basePrice = $validated['price'] ?? 50000;
        Membership::create([
            'user_id' => $member->id,
            'tenant_id' => $tenantId,
            'plan_name' => $validated['plan_name'] ?? 'Pase Libre',
            'price' => $basePrice,
            'custom_price' => $validated['custom_price'] ?? $basePrice,
            'exception_reason' => $validated['exception_reason'] ?? null,
            'due_day' => 10,
            'payment_status' => 'al_dia',
        ]);

        if (!empty($validated['medical_notes']) || !empty($validated['emergency_contact_name'])) {
            MedicalRecord::create([
                'user_id' => $member->id,
                'tenant_id' => $tenantId,
                'emergency_contact_name' => $validated['emergency_contact_name'] ?? null,
                'emergency_contact_phone' => $validated['emergency_contact_phone'] ?? null,
                'kinesiologist_notes' => $validated['medical_notes'] ?? null,
                'medical_clearance_status' => 'pendiente',
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Socio registrado en la base de datos con éxito.',
            'member' => $member->load(['membership', 'medicalRecord']),
        ], 201);
    }

    /**
     * Update custom pricing and exceptions for a member (Módulo 4).
     */
    public function updateMemberPricing(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $tenantId = $this->resolveTenantId($request, $user->tenant_id);
        if ($user->tenant_id !== $tenantId) {
            return response()->json(['success' => false, 'message' => 'Acceso denegado a otro tenant'], 403);
        }
        $validated = $request->validate([
            'plan_name' => 'required|string',
            'price' => 'required|numeric',
            'custom_price' => 'nullable|numeric',
            'exception_reason' => 'nullable|string|max:150',
            'due_day' => 'nullable|integer|min:1|max:31',
            'payment_status' => 'nullable|string',
        ]);

        $membership = Membership::updateOrCreate(
            ['user_id' => $user->id],
            [
                'tenant_id' => $user->tenant_id,
                'plan_name' => $validated['plan_name'],
                'price' => $validated['price'],
                'custom_price' => $validated['custom_price'] ?? null,
                'exception_reason' => $validated['exception_reason'] ?? null,
                'due_day' => $validated['due_day'] ?? 10,
                'payment_status' => $validated['payment_status'] ?? 'al_dia',
            ]
        );

        return response()->json([
            'success' => true,
            'message' => 'Tarifa y excepciones actualizadas para ' . $user->name,
            'membership' => $membership
        ]);
    }

    /**
     * Payments History & Registration (Módulo 4).
     */
    public function getPayments(Request $request)
    {
        $tenantId = $this->resolveTenantId($request, $request->query('tenant_id'));
        $userId = $request->query('user_id');

        $query = Payment::with(['user', 'receivedBy'])->orderBy('payment_date', 'desc');

        if ($tenantId) $query->where('tenant_id', $tenantId);
        if ($userId) $query->where('user_id', $userId);

        $payments = $query->get();

        return response()->json([
            'success' => true,
            'payments' => $payments
        ]);
    }

    public function storePayment(Request $request)
    {
        $validated = $request->validate([
            'tenant_id' => 'nullable|string',
            'user_id' => 'required|integer',
            'amount' => 'required|numeric|min:0',
            'payment_method' => 'required|string',
            'period_covered' => 'required|string',
            'payment_date' => 'required|date',
            'receipt_number' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $tenantId = $this->resolveTenantId($request, $validated['tenant_id'] ?? null);

        $payment = Payment::create([
            'id' => (string) Str::uuid(),
            'tenant_id' => $tenantId,
            'user_id' => $validated['user_id'],
            'amount' => $validated['amount'],
            'payment_method' => $validated['payment_method'],
            'period_covered' => $validated['period_covered'],
            'payment_date' => $validated['payment_date'],
            'receipt_number' => $validated['receipt_number'] ?? ('REC-' . rand(1000, 9999)),
            'notes' => $validated['notes'] ?? null,
            'received_by_id' => $request->user()?->id,
        ]);

        // Actualizar estado de cuota a 'al_dia'
        $membership = Membership::where('user_id', $validated['user_id'])->first();
        if ($membership) {
            $membership->update([
                'payment_status' => 'al_dia',
                'last_payment_date' => $validated['payment_date'],
                'payment_method' => $validated['payment_method'],
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Pago registrado con éxito',
            'payment' => $payment
        ]);
    }

    /**
     * Exercises Catalogue with Search & Muscle Filter (Módulo 5).
     */
    public function getExercises(Request $request)
    {
        $search = $request->query('search');
        $muscle = $request->query('muscle');

        $query = Exercise::query();

        if ($search) {
            $query->where('name', 'like', "%{$search}%");
        }

        if ($muscle && $muscle !== 'Todos') {
            $query->where('muscle_group', 'like', "%{$muscle}%");
        }

        $exercises = $query->orderBy('muscle_group')->orderBy('name')->get();

        return response()->json([
            'success' => true,
            'exercises' => $exercises
        ]);
    }

    /**
     * Store Routine (Módulo 5 - Planilla de Matías).
     */
    public function storeRoutine(Request $request)
    {
        $validated = $request->validate([
            'tenant_id' => 'nullable|string',
            'athlete_id' => 'required|integer',
            'name' => 'required|string|max:100',
            'week_cycle' => 'required|string',
            'blocks' => 'required|array',
        ]);

        $tenantId = $this->resolveTenantId($request, $validated['tenant_id'] ?? null);

        $routine = Routine::create([
            'id' => (string) Str::uuid(),
            'tenant_id' => $tenantId,
            'athlete_id' => $validated['athlete_id'],
            'coach_id' => $request->user()?->id,
            'name' => $validated['name'],
            'week_cycle' => $validated['week_cycle'],
            'status' => 'activa',
            'blocks' => $validated['blocks'],
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Rutina asignada exitosamente al alumno',
            'routine' => $routine
        ]);
    }

    /**
     * Staff / Instructors Management ABM (Módulo 6).
     */
    public function getStaff(Request $request)
    {
        $tenantId = $this->resolveTenantId($request, $request->query('tenant_id'));
        $query = User::whereIn('role', ['staff', 'admin']);

        if ($tenantId) $query->where('tenant_id', $tenantId);

        $staff = $query->orderBy('name')->get();

        return response()->json([
            'success' => true,
            'staff' => $staff
        ]);
    }

    public function storeStaff(Request $request)
    {
        $validated = $request->validate([
            'tenant_id' => 'nullable|string',
            'name' => 'required|string|max:100',
            'dni' => 'required|string|unique:users,dni',
            'email' => 'required|email|unique:users,email',
            'phone' => 'nullable|string',
            'role' => 'required|string|in:staff,admin',
            'password' => 'required|string|min:8',
        ], [
            'name.required' => 'El nombre completo es obligatorio.',
            'dni.required' => 'El DNI es obligatorio.',
            'dni.unique' => 'Ya existe un usuario registrado con ese DNI.',
            'email.required' => 'El correo electrónico es obligatorio.',
            'email.email' => 'Ingresá un correo electrónico válido.',
            'email.unique' => 'Ya existe un usuario registrado con ese correo electrónico.',
            'role.in' => 'El rol seleccionado no es válido.',
            'password.required' => 'La contraseña inicial es obligatoria.',
            'password.min' => 'La contraseña debe tener al menos 8 caracteres.',
        ]);

        $tenantId = $this->resolveTenantId($request, $validated['tenant_id'] ?? null);

        $staff = User::create([
            'tenant_id' => $tenantId,
            'name' => $validated['name'],
            'nickname' => explode(' ', $validated['name'])[0],
            'dni' => $validated['dni'],
            'email' => strtolower($validated['email']),
            'phone' => $validated['phone'] ?? null,
            'role' => $validated['role'],
            'status' => 'active',
            'password' => Hash::make($validated['password']),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Profesor registrado exitosamente',
            'staff' => $staff
        ]);
    }

    /**
     * Athlete Recognitions ABM (Módulo 7).
     */
    public function getRecognitions(Request $request)
    {
        $tenantId = $this->resolveTenantId($request, $request->query('tenant_id'));
        $query = AthleteRecognition::orderBy('achievement_date', 'desc');

        if ($tenantId) $query->where('tenant_id', $tenantId);

        $recognitions = $query->get();

        return response()->json([
            'success' => true,
            'recognitions' => $recognitions
        ]);
    }

    public function storeRecognition(Request $request)
    {
        $validated = $request->validate([
            'tenant_id' => 'nullable|string',
            'athlete_name' => 'required|string|max:100',
            'achievement_title' => 'required|string|max:150',
            'category' => 'required|string',
            'achievement_date' => 'required|date',
            'badge_label' => 'required|string',
            'technical_description' => 'required|string',
            'image_url' => ['nullable', 'string', 'max:500', 'regex:/^(https?:\/\/|\/?images\/)/i'],
        ]);

        $tenantId = $this->resolveTenantId($request, $validated['tenant_id'] ?? null);

        $rec = AthleteRecognition::create([
            'id' => (string) Str::uuid(),
            'tenant_id' => $tenantId,
            'athlete_name' => $validated['athlete_name'],
            'achievement_title' => $validated['achievement_title'],
            'category' => $validated['category'],
            'achievement_date' => $validated['achievement_date'],
            'badge_label' => $validated['badge_label'],
            'technical_description' => $validated['technical_description'],
            'image_url' => $validated['image_url'] ?? 'images/review-felipe.jpg',
            'is_featured' => true,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Reconocimiento publicado correctamente',
            'recognition' => $rec
        ]);
    }

    /**
     * Tenants Management (SuperAdmin).
     */
    public function getTenants()
    {
        $tenants = Tenant::withCount(['users' => function ($q) {
            $q->where('role', 'socio');
        }])->get();

        return response()->json([
            'success' => true,
            'tenants' => $tenants
        ]);
    }

    public function storeTenant(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'city' => 'nullable|string|max:100',
            'address' => 'nullable|string|max:150',
            'capacity_type' => 'required|string|in:fixed,unlimited',
            'capacity' => 'nullable|integer|min:1|max:500',
            'plan' => 'nullable|string',
        ]);

        $tenant = Tenant::create([
            'id' => (string) Str::uuid(),
            'slug' => Str::slug($validated['name']) . '-' . rand(100, 999),
            'brand_name' => $validated['name'],
            'legal_name' => $validated['name'],
            'city' => $validated['city'] ?? 'Córdoba, Argentina',
            'address' => $validated['address'] ?? 'Sede Central',
            'hourly_capacity_max' => $validated['capacity_type'] === 'unlimited' ? 999 : ($validated['capacity'] ?? 12),
            'capacity_type' => $validated['capacity_type'],
            'plan_name' => $validated['plan'] ?? 'Pro Multi-Tenant',
            'status' => 'Activo',
            'primary_color' => '#FF6B00',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Tenant creado exitosamente',
            'tenant' => $tenant
        ]);
    }

    /**
     * Gym Notices Management.
     */
    public function getNotices(Request $request)
    {
        $tenantId = $this->resolveTenantId($request, $request->query('tenant_id'));
        $query = GymNotice::with('author')->where('is_active', true);

        if ($tenantId) $query->where('tenant_id', $tenantId);

        $notices = $query->orderBy('created_at', 'desc')->get();

        return response()->json([
            'success' => true,
            'notices' => $notices
        ]);
    }

    public function storeNotice(Request $request)
    {
        $validated = $request->validate([
            'tenant_id' => 'nullable|string',
            'title' => 'required|string|max:150',
            'body' => 'required|string',
            'category' => 'nullable|string',
            'duration_type' => 'nullable|string',
        ]);

        $tenantId = $this->resolveTenantId($request, $validated['tenant_id'] ?? null);
        $duration = $validated['duration_type'] ?? '48hs';
        $expiresAt = null;
        if ($duration === '24hs') $expiresAt = Carbon::now()->addDay();
        elseif ($duration === '48hs') $expiresAt = Carbon::now()->addDays(2);
        elseif ($duration === '7dias') $expiresAt = Carbon::now()->addDays(7);

        $notice = GymNotice::create([
            'id' => (string) Str::uuid(),
            'tenant_id' => $tenantId,
            'author_id' => $request->user()?->id,
            'title' => $validated['title'],
            'body' => $validated['body'],
            'category' => $validated['category'] ?? 'general',
            'duration_type' => $duration,
            'expires_at' => $expiresAt,
            'is_active' => true,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Aviso publicado correctamente',
            'notice' => $notice
        ]);
    }
}
