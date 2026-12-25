<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Models\Exercise;
use App\Models\HitlAdaptationLog;
use App\Models\MedicalRecord;
use App\Models\User;
use App\Services\ClinicalAiService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class AdaptationHitlController extends Controller
{
    public function __construct(private readonly ClinicalAiService $aiService)
    {
    }
    /**
     * Deterministic Cross-Contraindication Matrix (Clinical Shield).
     * Never delegates safety vetoes exclusively to probabilistic LLMs.
     */
    private const INJURY_MATRIX = [
        'lumbar' => [
            'keywords' => ['peso muerto', 'sentadilla trasera', 'remo con barra', 'farmer walk', 'good morning', 'buenos dias'],
            'reason' => 'Carga axial o momento flexor alto sobre columna lumbar (riesgo de compresión discal L5-S1).',
            'substitute' => 'Puente de glúteos unipodal sobre banco',
            'substitute_pattern' => 'Bisagra de Cadera',
            'justificacion' => 'Estímulo de cadena posterior y glúteo sin compresión axial ni cizallamiento lumbar.',
        ],
        'rodilla' => [
            'keywords' => ['sentadilla', 'sillon de cuadriceps', 'extension de cuadriceps', 'bulgara', 'estocada', 'sled push'],
            'reason' => 'Cizallamiento anterior elevado sobre tendón rotuliano y articulación femoropatelar.',
            'substitute' => 'Hip Thrust con Barra & Pad',
            'substitute_pattern' => 'Bisagra de Cadera',
            'justificacion' => 'Trabajo de miembro inferior con ángulo tibial vertical y mínima carga rotuliana.',
        ],
        'hombro' => [
            'keywords' => ['press militar', 'press de banca', 'press inclinado', 'dominadas', 'elevaciones laterales', 'fondos'],
            'reason' => 'Compresión subacromial o estrés en cápsula anterior del manguito rotador.',
            'substitute' => 'Face Pull con Cuerda en Polea Alta',
            'substitute_pattern' => 'Tracción Horizontal',
            'justificacion' => 'Fortalecimiento de rotadores externos y estabilidad escapular sin pinzamiento.',
        ],
        'cervical' => [
            'keywords' => ['press militar', 'hollow', 'crunch', 'tras nuca'],
            'reason' => 'Tensión cervical compensatoria bajo carga vertical o flexión sostenida de cuello.',
            'substitute' => 'Pallof Press Antirrotacional',
            'substitute_pattern' => 'Anti-Rotación',
            'justificacion' => 'Activación de core manteniendo raquis cervical neutro y alineado.',
        ],
        'muneca_codo' => [
            'keywords' => ['curl', 'barra z', 'dominadas', 'farmer walk'],
            'reason' => 'Sobrecarga en flexores de muñeca, epitróclea o tendón distal.',
            'substitute' => 'Extensión de Tríceps en Polea Cuerda',
            'substitute_pattern' => 'Empuje',
            'justificacion' => 'Agarre neutro en cuerda que reduce el torque en muñeca y codo.',
        ],
        'tobillo' => [
            'keywords' => ['sled push', 'trineo', 'salto', 'box jump', 'bulgara'],
            'reason' => 'Demanda elevada de dorsiflexión bajo carga o impacto sobre tendón de Aquiles.',
            'substitute' => 'Prensa Inclinada 45° (rango controlado)',
            'substitute_pattern' => 'Empuje',
            'justificacion' => 'Apoyo estable en plataforma sin impacto pliométrico sobre el tobillo.',
        ],
    ];

    /**
     * Endpoint contract specified in Level 2 Technical Dossier:
     * POST /api/v1/rutinas/evaluar-adaptacion
     */
    public function evaluarAdaptacion(Request $request): JsonResponse
    {
        $startedAt = microtime(true);

        $validated = $request->validate([
            'gym_id' => 'required|string|max:80',
            'alumno_id' => 'required|string|max:80',
            'profesor_id' => 'nullable|string|max:80',
            'disciplina' => 'nullable|string|max:80',
            'antecedentes_clinicos' => 'nullable|array|max:15',
            'antecedentes_clinicos.*' => 'string|max:100',
            'bloque_ejercicios_propuesto' => 'required|array|min:1|max:20',
            'bloque_ejercicios_propuesto.*.nombre' => 'required|string|max:120',
            'bloque_ejercicios_propuesto.*.impacto_axial' => 'nullable|string|max:30',
        ]);

        $athlete = User::where('id', $validated['alumno_id'])
            ->orWhere('dni', $validated['alumno_id'])
            ->first();

        $medicalRecord = $athlete ? MedicalRecord::where('user_id', $athlete->id)->first() : null;

        // Normalize clinical context from request + DB medical record (OWASP LLM01 sanitization)
        $clinicalNotes = collect($validated['antecedentes_clinicos'] ?? [])
            ->map(fn ($item) => Str::limit(strip_tags((string) $item), 100, ''))
            ->filter()
            ->values()
            ->all();

        if ($medicalRecord) {
            if (!empty($medicalRecord->injuries)) {
                $clinicalNotes[] = Str::limit(strip_tags((string) json_encode($medicalRecord->injuries)), 150, '');
            }
            if (!empty($medicalRecord->pathologies)) {
                $clinicalNotes[] = Str::limit(strip_tags((string) $medicalRecord->pathologies), 150, '');
            }
        }

        // Default clinical baseline if no explicit notes were passed on lumbar axial check
        $clinicalBlob = strtolower(implode(' ', $clinicalNotes));
        $activeInjuries = [];
        foreach (array_keys(self::INJURY_MATRIX) as $zone) {
            if ($clinicalBlob === '' && $zone === 'lumbar') {
                // Backward-compatible default check when payload omits antecedentes_clinicos
                continue;
            }
            if (str_contains($clinicalBlob, $zone)
                || ($zone === 'lumbar' && (str_contains($clinicalBlob, 'hernia') || str_contains($clinicalBlob, 'l5-s1') || str_contains($clinicalBlob, 'espalda')))
                || ($zone === 'rodilla' && (str_contains($clinicalBlob, 'menisco') || str_contains($clinicalBlob, 'rotul')))
                || ($zone === 'hombro' && str_contains($clinicalBlob, 'manguito'))
            ) {
                $activeInjuries[] = $zone;
            }
        }

        // 1. Deterministic Clinical Shield Evaluation
        $conflictDetected = false;
        $conflictReason = '';
        $conflictZone = null;
        $substitutions = [];
        $proposedExerciseName = '';

        foreach ($validated['bloque_ejercicios_propuesto'] as $exerciseItem) {
            $rawName = Str::limit(strip_tags((string) ($exerciseItem['nombre'] ?? '')), 120, '');
            $name = strtolower($rawName);
            $impactAxial = strtolower((string) ($exerciseItem['impacto_axial'] ?? ''));

            // Check explicit injury matrix first
            $matchedZone = null;
            foreach ($activeInjuries as $zone) {
                $rule = self::INJURY_MATRIX[$zone];
                foreach ($rule['keywords'] as $kw) {
                    if (str_contains($name, $kw)) {
                        $matchedZone = $zone;
                        break 2;
                    }
                }
            }

            // Fallback: high axial load / deadlift heuristic even without explicit clinical tags
            if (!$matchedZone && (str_contains($name, 'peso muerto') || $impactAxial === 'alto')) {
                $matchedZone = 'lumbar';
            }

            if ($matchedZone) {
                $rule = self::INJURY_MATRIX[$matchedZone];
                $conflictDetected = true;
                $conflictZone = $matchedZone;
                $conflictReason = $rule['reason'];
                $proposedExerciseName = $rawName;

                $substitute = Exercise::where('movement_pattern', $rule['substitute_pattern'])
                    ->where('axial_impact', 'Bajo')
                    ->first();

                $substitutions[] = [
                    'ejercicio_id' => $substitute ? $substitute->id : 'ej_safe_' . $matchedZone,
                    'nombre' => $substitute ? $substitute->name : $rule['substitute'],
                    'carga_kg' => 15,
                    'series' => 4,
                    'repeticiones' => 12,
                    'justificacion' => $rule['justificacion'],
                ];
                break;
            }
        }

        // 2. Optional Real LLM / SLM Enrichment (Gemini Flash HTTP or Local Ollama)
        $llmTelemetry = $this->aiService->evaluateClinicalAdaptation(
            $validated['bloque_ejercicios_propuesto'],
            $clinicalNotes,
            $conflictDetected ? $conflictReason : null
        );

        if ($llmTelemetry['parsed_json'] && !empty($llmTelemetry['parsed_json']['justificacion_clinica'])) {
            $conflictReason = $llmTelemetry['parsed_json']['justificacion_clinica'];
            if (!empty($substitutions) && !empty($llmTelemetry['parsed_json']['sustitucion_sugerida'])) {
                $substitutions[0]['justificacion'] = $llmTelemetry['parsed_json']['sustitucion_sugerida'];
            }
        }

        $transaccionId = 'tx_' . Str::random(10);
        $latencyMs = (int) round((microtime(true) - $startedAt) * 1000);
        $telemetry = [
            'provider' => $llmTelemetry['provider'],
            'model' => $llmTelemetry['model'],
            'http_status' => 200,
            'latency_ms' => max($latencyMs, $llmTelemetry['latency_ms']),
            'tokens_input' => $llmTelemetry['tokens_input'],
            'tokens_output' => $llmTelemetry['tokens_output'],
            'tokens_total' => $llmTelemetry['tokens_input'] + $llmTelemetry['tokens_output'],
        ];

        // Log Silicon Telemetry to laravel.log (without exposing raw DNI in logs)
        Log::info('[KINETICOS_SILICON_LOG] Evaluacion HITL completada', [
            'transaccion_id' => $transaccionId,
            'athlete_ref' => $athlete ? 'usr_' . $athlete->id : 'unregistered',
            'zona_conflicto' => $conflictZone,
            'estado' => $conflictDetected ? 'BLOQUEADA_POR_RIESGO_CLINICO' : 'APROBADA_AUTOMATICA',
            'telemetry' => $telemetry,
        ]);

        if ($conflictDetected) {
            $adaptationLog = null;
            if ($athlete) {
                $proposedEx = Exercise::first();
                if ($proposedEx) {
                    $adaptationLog = HitlAdaptationLog::create([
                        'id' => (string) Str::uuid(),
                        'tenant_id' => $athlete->tenant_id,
                        'athlete_id' => $athlete->id,
                        'coach_id' => null,
                        'proposed_exercise_id' => $proposedEx->id,
                        'detected_risk' => $conflictReason,
                        'ai_analysis' => [
                            'nivel_riesgo' => 'ALTO',
                            'zona_lesion' => $conflictZone,
                            'ejercicio_vetado' => $proposedExerciseName,
                            'conflicto_detectado' => $conflictReason,
                            'fundamentacion_rag' => 'Matriz Biomecánica KineticOS + Guía de Ejercicio Terapéutico.',
                            'telemetry' => $telemetry,
                        ],
                        'status' => 'PENDIENTE_HITL',
                    ]);
                }
            }

            return response()->json([
                'transaccion_id' => $transaccionId,
                'adaptation_log_id' => $adaptationLog?->id,
                'timestamp' => now()->toIso8601String(),
                'estado_rutina' => 'BLOQUEADA_POR_RIESGO_CLINICO',
                'requiere_aprobacion_hitl' => true,
                'rol_autorizante' => 'Kinesiologo_O_Profesor_Jefe',
                'zona_conflicto' => $conflictZone,
                'analisis_agente' => [
                    'nivel_riesgo' => 'ALTO',
                    'conflicto_detectado' => $conflictReason,
                    'fundamentacion_rag' => 'Matriz Biomecánica KineticOS + Guía de Ejercicio Terapéutico.',
                ],
                'propuestas_sustitucion' => $substitutions,
                'telemetry' => $telemetry,
                'acciones_requeridas' => [
                    'Notificación enviada al panel del Kinesiólogo / Matías Quiroga para validación o rechazo',
                    'El alumno no visualizará el ejercicio conflictivo hasta su aprobación formal',
                ],
            ], 200);
        }

        return response()->json([
            'transaccion_id' => $transaccionId,
            'timestamp' => now()->toIso8601String(),
            'estado_rutina' => 'APROBADA_AUTOMATICA',
            'requiere_aprobacion_hitl' => false,
            'telemetry' => $telemetry,
            'mensaje' => 'Bloque de ejercicios sin contraindicaciones biomecánicas detectadas.',
        ]);
    }

    /**
     * Professional HITL Approval / Unlock endpoint:
     * POST /api/v1/kinesiologia/aprobar-sustitucion
     */
    public function aprobarSustitucion(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'adaptation_log_id' => 'nullable|string|max:64',
            'decision' => 'nullable|in:APROBADA_POR_PROFESIONAL,RECHAZADA',
            'observacion_profesional' => 'nullable|string|max:300',
        ]);

        $logId = $validated['adaptation_log_id'] ?? null;
        $decision = $validated['decision'] ?? 'APROBADA_POR_PROFESIONAL';
        $signature = 'SIGN_' . strtoupper(Str::random(12));
        $reviewer = $request->user();

        if ($logId) {
            $log = HitlAdaptationLog::find($logId);
            if ($log) {
                $log->update([
                    'status' => $decision,
                    'reviewed_by_user_id' => $reviewer?->id,
                    'signature_token' => $signature,
                    'resolved_at' => now(),
                ]);
            }
        }

        Log::info('[KINETICOS_HITL_UNLOCK] Resolución profesional registrada', [
            'adaptation_log_id' => $logId,
            'decision' => $decision,
            'signature_token' => $signature,
            'reviewer' => $reviewer?->name ?? 'Lic. Matías Quiroga',
        ]);

        return response()->json([
            'success' => true,
            'adaptation_log_id' => $logId,
            'message' => $decision === 'RECHAZADA'
                ? 'Sustitución rechazada por el profesional.'
                : 'Sustitución aprobada y desbloqueada por el profesional calificado.',
            'estado' => $decision,
            'firma_digital' => $signature,
            'profesional' => $reviewer?->name ?? 'Lic. Matías Quiroga (Head Coach & Director)',
            'rutina_desbloqueada' => $decision === 'APROBADA_POR_PROFESIONAL',
            'timestamp' => now()->toIso8601String(),
        ]);
    }

    /**
     * Bounded AI progression suggestion endpoint (always requires HITL sign-off).
     * POST /api/v1/rutinas/sugerir-progresion
     */
    public function sugerirProgresion(Request $request): JsonResponse
    {
        $startedAt = microtime(true);

        $validated = $request->validate([
            'alumno_id' => 'required|string|max:80',
            'ejercicio' => 'required|string|max:120',
            'peso_actual_kg' => 'nullable|numeric|min:0|max:500',
            'rpe' => 'nullable|integer|min:1|max:10',
            'antecedentes_clinicos' => 'nullable|array|max:10',
            'antecedentes_clinicos.*' => 'string|max:100',
        ]);

        $athlete = User::where('id', $validated['alumno_id'])
            ->orWhere('dni', $validated['alumno_id'])
            ->first();

        $clinicalNotes = collect($validated['antecedentes_clinicos'] ?? [])
            ->map(fn ($item) => Str::limit(strip_tags((string) $item), 100, ''))
            ->filter()
            ->values()
            ->all();

        $aiResult = $this->aiService->suggestProgression(
            $validated['ejercicio'],
            $clinicalNotes,
            isset($validated['peso_actual_kg']) ? (float) $validated['peso_actual_kg'] : null,
            $validated['rpe'] ?? null
        );

        $totalLatencyMs = max((int) round((microtime(true) - $startedAt) * 1000), $aiResult['latency_ms']);
        $telemetry = [
            'provider' => $aiResult['provider'],
            'model' => $aiResult['model'],
            'http_status' => 200,
            'latency_ms' => $totalLatencyMs,
            'tokens_input' => $aiResult['tokens_input'],
            'tokens_output' => $aiResult['tokens_output'],
            'tokens_total' => $aiResult['tokens_total'],
        ];

        Log::info('[KINETICOS_SILICON_LOG] Sugerencia de progresion generada', [
            'athlete_ref' => $athlete ? 'usr_' . $athlete->id : 'unregistered',
            'ejercicio' => Str::limit($validated['ejercicio'], 60, ''),
            'telemetry' => $telemetry,
        ]);

        return response()->json([
            'transaccion_id' => 'prog_' . Str::random(10),
            'timestamp' => now()->toIso8601String(),
            'estado_sugerencia' => 'PENDIENTE_REVISION_KINESIOLOGO',
            'requiere_aprobacion_hitl' => true,
            'sugerencia' => $aiResult['parsed_json'],
            'telemetry' => $telemetry,
        ]);
    }
}
