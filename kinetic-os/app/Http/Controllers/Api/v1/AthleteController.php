<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Models\Routine;
use App\Models\TrainingLog;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AthleteController extends Controller
{
    /**
     * Get active routine for an athlete.
     */
    public function getActiveRoutine(Request $request, string $id): JsonResponse
    {
        $athlete = User::where('id', $id)->orWhere('dni', $id)->first();

        if (!$athlete) {
            return response()->json(['error' => 'Alumno no encontrado'], 404);
        }

        // OWASP API1 (BOLA / IDOR): un socio solo puede ver su propia rutina
        $actor = $request->user();
        if ($actor && $actor->role === 'socio' && (string) $actor->id !== (string) $athlete->id) {
            return response()->json(['error' => 'Acceso denegado a rutina de otro socio.'], 403);
        }

        $routine = Routine::where('athlete_id', $athlete->id)
            ->where('status', 'activa')
            ->latest()
            ->first();

        if (!$routine) {
            return response()->json([
                'athlete' => [
                    'id' => $athlete->id,
                    'dni' => $athlete->dni,
                    'name' => $athlete->name,
                ],
                'routine' => null,
                'message' => 'No hay una rutina activa asignada para este alumno.',
            ]);
        }

        return response()->json([
            'athlete' => [
                'id' => $athlete->id,
                'dni' => $athlete->dni,
                'name' => $athlete->name,
            ],
            'routine' => [
                'id' => $routine->id,
                'name' => $routine->name,
                'week_cycle' => $routine->week_cycle,
                'status' => $routine->status,
                'blocks' => $routine->blocks,
            ]
        ]);
    }

    /**
     * Log a completed training series.
     */
    public function logSeries(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'tenant_id' => 'nullable',
            'athlete_id' => 'nullable',
            'routine_id' => 'required',
            'day_letter' => 'required|string|max:5',
            'exercise_id' => 'required',
            'set_number' => 'required|integer',
            'weight_kg' => 'required|numeric',
            'reps_performed' => 'required|integer',
            'rpe_rating' => 'nullable|integer',
            'rir_estimated' => 'nullable|integer',
        ]);

        $actor = $request->user();
        $targetAthleteId = ($actor && $actor->role === 'socio') ? $actor->id : ($validated['athlete_id'] ?? $actor?->id);
        $targetTenantId = $actor?->tenant_id ?? $validated['tenant_id'];

        $log = TrainingLog::create([
            'id' => (string) Str::uuid(),
            'tenant_id' => $targetTenantId,
            'athlete_id' => $targetAthleteId,
            'routine_id' => $validated['routine_id'],
            'day_letter' => $validated['day_letter'],
            'exercise_id' => $validated['exercise_id'],
            'set_number' => $validated['set_number'],
            'weight_kg' => $validated['weight_kg'],
            'reps_performed' => $validated['reps_performed'],
            'rpe_rating' => $validated['rpe_rating'] ?? null,
            'rir_estimated' => $validated['rir_estimated'] ?? null,
            'logged_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Serie registrada exitosamente en KineticOS',
            'log' => $log,
        ], 201);
    }
}
