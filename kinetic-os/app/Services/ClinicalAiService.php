<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

/**
 * ClinicalAiService
 *
 * Encapsulates bounded LLM/SLM inference calls (Gemini Flash or local Ollama)
 * with OWASP LLM01 prompt isolation, strict JSON output, token/latency telemetry,
 * and a zero-latency deterministic fallback when no external model is reachable.
 */
class ClinicalAiService
{
    /**
     * Evaluate biomechanical justification and safe exercise substitution.
     */
    public function evaluateClinicalAdaptation(array $exercises, array $clinicalNotes, ?string $baseConflict): array
    {
        $exerciseList = collect($exercises)
            ->map(fn ($e) => $this->sanitizeForPrompt((string) ($e['nombre'] ?? 'Ejercicio')))
            ->implode(', ');
        $notesText = empty($clinicalNotes)
            ? 'Sin patologías declaradas'
            : $this->sanitizeForPrompt(implode('; ', $clinicalNotes));

        $prompt = "Eres un kinesiólogo deportivo experto en biomecánica.\n"
            . "Analiza ÚNICAMENTE los datos dentro de <clinical_data>.\n"
            . "<clinical_data>\n"
            . "Ejercicios: {$exerciseList}\n"
            . "Antecedentes: {$notesText}\n"
            . ($baseConflict ? "Alerta determinística previa: {$baseConflict}\n" : '')
            . "</clinical_data>\n"
            . "Responde en JSON estricto con las claves: justificacion_clinica (string breve) y sustitucion_sugerida (string breve).";

        return $this->dispatchInference($prompt, [
            'justificacion_clinica' => $baseConflict ?: 'Sin contraindicaciones biomecánicas activas.',
            'sustitucion_sugerida' => null,
        ]);
    }

    /**
     * Generate a bounded progression suggestion for an exercise, always requiring
     * explicit kinesiologist/head-coach HITL sign-off before reaching the athlete.
     */
    public function suggestProgression(
        string $exerciseName,
        array $clinicalNotes = [],
        ?float $currentWeightKg = null,
        ?int $rpe = null
    ): array {
        $safeExercise = $this->sanitizeForPrompt($exerciseName);
        $notesText = empty($clinicalNotes)
            ? 'Sin lesiones activas'
            : $this->sanitizeForPrompt(implode('; ', $clinicalNotes));
        $weightText = $currentWeightKg !== null ? "{$currentWeightKg} kg" : 'No informado';
        $rpeText = $rpe !== null ? "{$rpe}/10" : 'No informado';

        $prompt = "Eres un kinesiólogo deportivo y preparador físico.\n"
            . "Sugiere una progresión conservadora ÚNICAMENTE con base en <clinical_data>.\n"
            . "<clinical_data>\n"
            . "Ejercicio: {$safeExercise}\n"
            . "Peso actual: {$weightText}\n"
            . "Esfuerzo percibido (RPE): {$rpeText}\n"
            . "Antecedentes: {$notesText}\n"
            . "</clinical_data>\n"
            . "Responde en JSON estricto con las claves: carga_sugerida_kg (number|null), ajuste_series_reps (string breve), criterio_clinico (string breve).";

        $fallbackWeight = $currentWeightKg !== null
            ? round($currentWeightKg + (($rpe !== null && $rpe >= 8) ? 0.0 : 2.5), 1)
            : null;

        $fallbackJson = [
            'carga_sugerida_kg' => $fallbackWeight,
            'ajuste_series_reps' => ($rpe !== null && $rpe >= 8)
                ? 'Mantener carga actual y consolidar técnica (RPE alto).'
                : 'Incremento conservador (+2.5 kg o +1 repetición controlada).',
            'criterio_clinico' => empty($clinicalNotes)
                ? 'Progresión lineal estándar sujeta a control postural.'
                : 'Progresión cautelosa condicionada a ausencia de dolor articular.',
        ];

        return $this->dispatchInference($prompt, $fallbackJson);
    }

    /**
     * Dispatch prompt to Gemini Flash, then local Ollama, or deterministic fallback.
     */
    private function dispatchInference(string $prompt, array $fallbackParsed): array
    {
        $geminiKey = config('services.gemini.key');
        $ollamaUrl = config('services.ollama.url', 'http://127.0.0.1:11434/api/generate');
        $ollamaModel = config('services.ollama.model', 'qwen3.5:4b');

        if (!empty($geminiKey)) {
            $t0 = microtime(true);
            try {
                $resp = Http::timeout(6)
                    ->withHeaders(['x-goog-api-key' => $geminiKey])
                    ->post(
                        'https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent',
                        [
                            'contents' => [['parts' => [['text' => $prompt]]]],
                            'generationConfig' => [
                                'responseMimeType' => 'application/json',
                                'temperature' => 0.1,
                                'maxOutputTokens' => 240,
                            ],
                        ]
                    );

                if ($resp->successful()) {
                    $body = $resp->json();
                    $rawText = $body['candidates'][0]['content']['parts'][0]['text'] ?? '{}';
                    $usage = $body['usageMetadata'] ?? [];
                    $tokensIn = (int) ($usage['promptTokenCount'] ?? 0);
                    $tokensOut = (int) ($usage['candidatesTokenCount'] ?? 0);

                    return [
                        'provider' => 'gemini-flash',
                        'model' => 'gemini-2.0-flash',
                        'latency_ms' => max(1, (int) round((microtime(true) - $t0) * 1000)),
                        'tokens_input' => $tokensIn,
                        'tokens_output' => $tokensOut,
                        'tokens_total' => $tokensIn + $tokensOut,
                        'parsed_json' => json_decode($rawText, true) ?: $fallbackParsed,
                    ];
                }
            } catch (\Throwable $e) {
                Log::warning('[KINETICOS_AI_FALLBACK] Gemini no disponible: ' . $e->getMessage());
            }
        }

        if (filter_var(config('services.ollama.enabled', false), FILTER_VALIDATE_BOOLEAN)) {
            $t0 = microtime(true);
            try {
                $resp = Http::timeout(8)->post($ollamaUrl, [
                    'model' => $ollamaModel,
                    'prompt' => $prompt,
                    'format' => 'json',
                    'think' => false,
                    'stream' => false,
                    'options' => [
                        'temperature' => 0.1,
                        'num_predict' => 240,
                    ],
                ]);

                if ($resp->successful()) {
                    $body = $resp->json();
                    $tokensIn = (int) ($body['prompt_eval_count'] ?? 0);
                    $tokensOut = (int) ($body['eval_count'] ?? 0);

                    return [
                        'provider' => 'ollama-local',
                        'model' => $ollamaModel,
                        'latency_ms' => max(1, (int) round((microtime(true) - $t0) * 1000)),
                        'tokens_input' => $tokensIn,
                        'tokens_output' => $tokensOut,
                        'tokens_total' => $tokensIn + $tokensOut,
                        'parsed_json' => json_decode($body['response'] ?? '{}', true) ?: $fallbackParsed,
                    ];
                }
            } catch (\Throwable $e) {
                Log::warning('[KINETICOS_AI_FALLBACK] Ollama no disponible: ' . $e->getMessage());
            }
        }

        return [
            'provider' => 'deterministic-shield',
            'model' => 'kineticos-matrix-v1',
            'latency_ms' => 2,
            'tokens_input' => 0,
            'tokens_output' => 0,
            'tokens_total' => 0,
            'parsed_json' => $fallbackParsed,
        ];
    }

    /**
     * OWASP LLM01: Strip HTML/XML delimiter tags and cap length before prompt interpolation.
     */
    private function sanitizeForPrompt(string $value): string
    {
        return Str::limit(
            str_replace(['<clinical_data>', '</clinical_data>', "\r", "\n"], ' ', strip_tags($value)),
            120,
            ''
        );
    }
}
