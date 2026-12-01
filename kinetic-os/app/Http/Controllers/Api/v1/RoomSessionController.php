<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Models\Tenant;
use App\Models\TurnReservation;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class RoomSessionController extends Controller
{
    /**
     * Get live room status and occupancy.
     */
    public function getLiveStatus(Request $request): JsonResponse
    {
        $slot = $request->query('slot', '17:00');
        $date = $request->query('date', now()->toDateString());

        $tenant = Tenant::where('slug', 'en-movimiento')->first();
        $maxCapacity = $tenant ? $tenant->hourly_capacity_max : 12;

        // OWASP Privacidad: solo exponer nombres y alertas clínicas a Admin/Staff autenticado
        $user = $request->user('sanctum');
        $isStaffOrAdmin = $user && in_array($user->role, ['admin', 'staff', 'superadmin'], true);

        if (!$isStaffOrAdmin) {
            return response()->json([
                'room' => 'Sala Principal de Musculación & Funcional',
                'time_slot' => $slot . ' hs',
                'date' => $date,
                'capacity' => [
                    'current_present' => 0,
                    'max_capacity' => $maxCapacity,
                    'available_slots' => $maxCapacity,
                    'occupancy_status' => 'OPTIMA_CONTROLADA',
                ],
                'present_athletes' => [],
            ]);
        }

        return response()->json([
            'room' => 'Sala Principal de Musculación & Funcional',
            'time_slot' => $slot . ' hs',
            'date' => $date,
            'capacity' => [
                'current_present' => 10,
                'max_capacity' => $maxCapacity,
                'available_slots' => 2,
                'occupancy_status' => 'OPTIMA_CONTROLADA', // VERDE / AMARILLO
            ],
            'present_athletes' => [
                [
                    'id' => 1,
                    'name' => 'Lucas "Colo" Martínez',
                    'checkin_time' => '17:04 hs',
                    'routine' => 'Día A (Empuje & Cadena Posterior)',
                    'status' => 'presente',
                    'alert' => null,
                ],
                [
                    'id' => 2,
                    'name' => 'Ana "Ani" Suárez',
                    'checkin_time' => '17:08 hs',
                    'routine' => 'Readaptación Lumbar',
                    'status' => 'presente',
                    'alert' => [
                        'type' => 'CLINICAL_RISK',
                        'message' => 'Dolor Grado 3 en Bisagra de Cadera (Hernia L5-S1)',
                        'action' => 'Sustituir peso muerto por puente de glúteos',
                    ],
                ],
                [
                    'id' => 3,
                    'name' => 'Pedro "Pico" Gómez',
                    'checkin_time' => null,
                    'routine' => 'Acondicionamiento Físico',
                    'status' => 'reservado_sin_checkin',
                    'alert' => null,
                ]
            ],
            'pending_overcapacity' => [
                'applicant_name' => 'Juan "Pipa" Rossi',
                'target_slot' => '18:00 hs',
                'reason' => 'Salgo tarde del trabajo y solo llego a esa hora',
                'overcapacity_number' => 13,
            ]
        ]);
    }

    /**
     * Approve overcapacity (13th slot).
     */
    public function approveOvercapacity(Request $request): JsonResponse
    {
        $applicantName = $request->input('applicant_name', 'Juan Rossi');
        $slot = $request->input('slot', '18:00');

        return response()->json([
            'success' => true,
            'message' => "Sobrecupo autorizado formalmente para {$applicantName} en el turno {$slot} hs.",
            'authorized_slot' => 13,
            'authorized_by' => 'Lic. Matías Quiroga (Head Coach)',
            'timestamp' => now()->toIso8601String(),
        ]);
    }
}
