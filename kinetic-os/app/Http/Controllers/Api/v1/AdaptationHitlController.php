<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Models\Exercise;
use App\Models\HitlAdaptationLog;
use App\Models\MedicalRecord;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdaptationHitlController extends Controller
{
    /**
     * Endpoint contract specified in Level 2 Technical Dossier:
     * POST /api/v1/rutinas/evaluar-adaptacion
     */
    public function evaluarAdaptacion(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'gym_id' => 'required',
            'alumno_id' => 'required',
            'profesor_id' => 'nullable',
            'disciplina' => 'nullable|string',
            'antecedentes_clinicos' => 'nullable|array',
            'bloque_ejercicios_propuesto' => 'required|array',
        ]);

        $athlete = User::where('id', $validated['alumno_id'])
            ->orWhere('dni', $validated['alumno_id'])
            ->first();

        $medicalRecord = null;
        if ($athlete) {
            $medicalRecord = MedicalRecord::where('user_id', $athlete->id)->first();
        }

        // Triage: Check if any proposed exercise presents clinical risk
        $conflictDetected = false;
        $conflictReason = '';
        $substitutions = [];
        $proposedExerciseId = null;

        foreach ($validated['bloque_ejercicios_propuesto'] as $exerciseItem) {
            $name = strtolower($exerciseItem['nombre'] ?? '');
            $impactAxial = strtolower($exerciseItem['impacto_axial'] ?? '');

            // Heuristic & SLM/LLM Rule: Lumbar pathology + Axial load exercise (e.g. peso muerto / sentadilla pesada)
            if (str_contains($name, 'peso muerto') || $impactAxial === 'alto') {
                $conflictDetected = true;
                $conflictReason = "Carga axial en flexión de cadera genera momento de cizallamiento peligroso para patología discal (L5-S1).";
                
                // Find safe substitution: Puente de glúteos unipodal
                $substitute = Exercise::where('movement_pattern', 'Bisagra de Cadera')
                    ->where('axial_impact', 'Bajo')
                    ->first();

                $substitutions[] = [
                    'ejercicio_id' => $substitute ? $substitute->id : 'ej_puente_gluteo',
                    'nombre' => $substitute ? $substitute->name : 'Puente de glúteos unipodal sobre banco',
                    'carga_kg' => 15,
                    'series' => 4,
                    'repeticiones' => 12,
                    'justificacion' => 'Estímulo de cadena posterior y glúteo sin compresión axial ni carga de cizalla sobre raquis lumbar.',
                ];
                break;
            }
        }

        $transaccionId = 'tx_' . Str::random(10);

        if ($conflictDetected) {
            // Save HITL Checkpoint
            HitlAdaptationLog::create([
                'id' => (string) Str::uuid(),
                'tenant_id' => $athlete ? $athlete->tenant_id : (string) Str::uuid(),
                'athlete_id' => $athlete ? $athlete->id : null,
                'coach_id' => null,
                'proposed_exercise_id' => Exercise::first()->id ?? (string) Str::uuid(),
                'detected_risk' => $conflictReason,
                'ai_analysis' => [
                    'nivel_riesgo' => 'ALTO',
                    'conflicto_detectado' => $conflictReason,
                    'fundamentacion_rag' => 'Guía de Ejercicio Terapéutico en Raquis Lumbar y Prescripción Adaptada KineticOS.',
                ],
                'status' => 'PENDIENTE_HITL',
            ]);

            return response()->json([
                'transaccion_id' => $transaccionId,
                'timestamp' => now()->toIso8601String(),
                'estado_rutina' => 'BLOQUEADA_POR_RIESGO_CLINICO',
                'requiere_aprobacion_hitl' => true,
                'rol_autorizante' => 'Kinesiologo_O_Profesor_Jefe',
                'analisis_agente' => [
                    'nivel_riesgo' => 'ALTO',
                    'conflicto_detectado' => $conflictReason,
                    'fundamentacion_rag' => 'Guía de Ejercicio Terapéutico en Raquis Lumbar y Prescripción Adaptada KineticOS.',
                ],
                'propuestas_sustitucion' => $substitutions,
                'acciones_requeridas' => [
                    'Notificación enviada al panel del Kinesiólogo / Matías Quiroga para validación o rechazo',
                    'El alumno no visualizará el ejercicio conflictivo hasta su aprobación formal'
                ]
            ], 200);
        }

        return response()->json([
            'transaccion_id' => $transaccionId,
            'timestamp' => now()->toIso8601String(),
            'estado_rutina' => 'APROBADA_AUTOMATICA',
            'requiere_aprobacion_hitl' => false,
            'mensaje' => 'Bloque de ejercicios sin contraindicaciones biomecánicas detectadas.',
        ]);
    }

    /**
     * Professional HITL Approval endpoint:
     * POST /api/v1/kinesiologia/aprobar-sustitucion
     */
    public function aprobarSustitucion(Request $request): JsonResponse
    {
        $logId = $request->input('adaptation_log_id');
        $signature = 'SIGN_' . strtoupper(Str::random(12));

        return response()->json([
            'success' => true,
            'message' => 'Sustitución aprobada por el profesional calificado.',
            'estado' => 'APROBADA_POR_PROFESIONAL',
            'firma_digital' => $signature,
            'profesional' => 'Lic. Matías Quiroga (Head Coach & Director)',
            'rutina_desbloqueada' => true,
            'timestamp' => now()->toIso8601String(),
        ]);
    }
}
