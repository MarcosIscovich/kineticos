<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * Handle user login by DNI or Email.
     */
    public function login(Request $request)
    {
        $validated = $request->validate([
            'identifier' => 'required|string',
            'password' => 'required|string',
        ]);

        $identifier = trim($validated['identifier']);
        $password = trim($validated['password']);

        $user = User::where('dni', $identifier)
            ->orWhere('email', strtolower($identifier))
            ->first();

        if (!$user || !Hash::check($password, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Credenciales incorrectas. Verificá tu DNI o Correo y Contraseña.',
            ], 401);
        }

        // Cargar relación de tenant si existe
        $tenant = $user->tenant_id ? Tenant::find($user->tenant_id) : null;
        $token = $user->createToken('kineticos-pwa')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => '¡Bienvenido, ' . ($user->nickname ?: $user->name) . '!',
            'token' => $token,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'nickname' => $user->nickname,
                'dni' => $user->dni,
                'email' => $user->email,
                'phone' => $user->phone,
                'role' => $user->role,
                'status' => $user->status,
                'birthdate' => $user->birthdate ? $user->birthdate->format('Y-m-d') : null,
                'emergency_contact_name' => $user->emergency_contact_name,
                'emergency_contact_phone' => $user->emergency_contact_phone,
                'terms_accepted_at' => $user->terms_accepted_at?->toIso8601String(),
                'terms_version' => $user->terms_version,
                'medical_waiver_accepted' => (bool) $user->medical_waiver_accepted,
                'must_change_password' => (bool) $user->must_change_password,
            ],
            'tenant' => $tenant,
        ]);
    }

    /**
     * Register a new socio with mandatory legal terms & medical waiver persistence.
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:120',
            'nickname' => 'nullable|string|max:60',
            'dni' => 'required|string|max:20|unique:users,dni',
            'email' => 'required|email|max:120|unique:users,email',
            'phone' => 'nullable|string|max:40',
            'password' => 'required|string|min:8',
            'terms_accepted' => 'required|accepted',
            'terms_version' => 'nullable|string|max:32',
        ], [
            'name.required' => 'El nombre completo es obligatorio.',
            'dni.required' => 'El DNI es obligatorio.',
            'dni.unique' => 'Ya existe un usuario registrado con ese DNI.',
            'email.required' => 'El correo electrónico es obligatorio.',
            'email.email' => 'Ingresá un correo electrónico válido.',
            'email.unique' => 'Ya existe un usuario registrado con ese correo electrónico.',
            'password.required' => 'La contraseña es obligatoria.',
            'password.min' => 'La contraseña debe tener al menos 8 caracteres.',
            'terms_accepted.accepted' => 'Debés aceptar los términos y condiciones.',
        ]);

        $tenant = Tenant::where('slug', 'en-movimiento')->first() ?? Tenant::first();

        $user = User::create([
            'tenant_id' => $tenant?->id,
            'dni' => trim($validated['dni']),
            'name' => trim($validated['name']),
            'nickname' => !empty($validated['nickname']) ? trim($validated['nickname']) : null,
            'email' => strtolower(trim($validated['email'])),
            'phone' => $validated['phone'] ?? null,
            'role' => 'socio',
            'status' => 'activo',
            'terms_accepted_at' => now(),
            'terms_version' => $validated['terms_version'] ?? 'v1.0-2026',
            'medical_waiver_accepted' => true,
            'legal_accepted_ip' => $request->ip(),
            'password' => $validated['password'],
        ]);

        $token = $user->createToken('kineticos-pwa')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Cuenta registrada con consentimiento legal persistido.',
            'token' => $token,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'nickname' => $user->nickname,
                'dni' => $user->dni,
                'email' => $user->email,
                'phone' => $user->phone,
                'role' => $user->role,
                'status' => $user->status,
                'terms_accepted_at' => $user->terms_accepted_at->toIso8601String(),
                'terms_version' => $user->terms_version,
                'medical_waiver_accepted' => true,
            ],
        ], 201);
    }

    /**
     * Revoke current Sanctum access token (OWASP API2).
     */
    public function logout(Request $request)
    {
        $request->user()?->currentAccessToken()?->delete();

        return response()->json([
            'success' => true,
            'message' => 'Sesión revocada correctamente.',
        ]);
    }

    /**
     * Force password update on first login when provisioned with a temporary password.
     */
    public function changePassword(Request $request)
    {
        $validated = $request->validate([
            'password' => 'required|string|min:8|confirmed',
        ], [
            'password.required' => 'Ingresá tu nueva contraseña.',
            'password.min' => 'La contraseña debe tener al menos 8 caracteres.',
            'password.confirmed' => 'Las contraseñas no coinciden.',
        ]);

        $user = $request->user();
        $user->update([
            'password' => Hash::make($validated['password']),
            'must_change_password' => false,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Contraseña actualizada correctamente.',
            'must_change_password' => false,
        ]);
    }
}
