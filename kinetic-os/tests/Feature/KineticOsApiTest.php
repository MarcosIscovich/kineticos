<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class KineticOsApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }
    /**
     * Test landing page / PWA is rendered.
     */
    public function test_landing_page_returns_ok(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('EN.MOVIMIENTO');
    }

    /**
     * Test tenant API endpoint.
     */
    public function test_tenant_api_returns_en_movimiento_data(): void
    {
        $response = $this->getJson('/api/v1/tenant?slug=en-movimiento');
        $response->assertStatus(200);
        $response->assertJson([
            'slug' => 'en-movimiento',
            'brand_name' => 'EN.MOVIMIENTO',
            'hourly_capacity_max' => 12,
        ]);
    }

    /**
     * Test room live status endpoint.
     */
    public function test_room_live_status(): void
    {
        $response = $this->getJson('/api/v1/room/live');
        $response->assertStatus(200);
        $response->assertJsonStructure([
            'room',
            'time_slot',
            'capacity' => [
                'current_present',
                'max_capacity',
                'available_slots',
            ],
            'present_athletes',
        ]);
    }

    /**
     * Test OWASP API3 & API5: unauthenticated gets 401; socio gets 403 on admin/HITL/BOLA routes.
     */
    public function test_protected_clinical_routes_require_sanctum_token(): void
    {
        $this->postJson('/api/v1/rutinas/evaluar-adaptacion', [])->assertStatus(401);
        $this->getJson('/api/v1/admin/members')->assertStatus(401);

        // OWASP API5: Socio cannot access admin or HITL endpoints
        $socio = User::where('role', 'socio')->first();
        Sanctum::actingAs($socio);
        $this->getJson('/api/v1/admin/members')->assertStatus(403);
        $this->postJson('/api/v1/kinesiologia/aprobar-sustitucion', [])->assertStatus(403);

        // OWASP API1 (BOLA/IDOR): Socio cannot read another user's routine
        $admin = User::where('role', 'admin')->first();
        $this->getJson('/api/v1/athlete/' . $admin->id . '/routine')->assertStatus(403);
    }

    /**
     * Test HITL Adaptation logic (Level 2 Contract).
     */
    public function test_hitl_adaptation_detects_axial_conflict_and_blocks_routine(): void
    {
        $admin = User::where('role', 'admin')->first() ?? User::first();
        Sanctum::actingAs($admin);

        $payload = [
            'gym_id' => 'tenant_calamuchita_01',
            'alumno_id' => '38450123',
            'disciplina' => 'Entrenamiento Funcional',
            'bloque_ejercicios_propuesto' => [
                [
                    'nombre' => 'Peso muerto con barra hexagonal',
                    'carga_kg' => 70,
                    'series' => 4,
                    'repeticiones' => 8,
                    'impacto_axial' => 'Alto',
                ]
            ]
        ];

        $response = $this->postJson('/api/v1/rutinas/evaluar-adaptacion', $payload);
        $response->assertStatus(200);
        $response->assertJson([
            'estado_rutina' => 'BLOQUEADA_POR_RIESGO_CLINICO',
            'requiere_aprobacion_hitl' => true,
        ]);
        $response->assertJsonStructure([
            'transaccion_id',
            'adaptation_log_id',
            'telemetry' => ['provider', 'http_status', 'latency_ms', 'tokens_total'],
            'propuestas_sustitucion' => [
                '*' => ['ejercicio_id', 'nombre', 'justificacion']
            ]
        ]);

        $logId = $response->json('adaptation_log_id');
        $this->assertNotNull($logId);

        $unlock = $this->postJson('/api/v1/kinesiologia/aprobar-sustitucion', [
            'adaptation_log_id' => $logId,
            'decision' => 'APROBADA_POR_PROFESIONAL',
        ]);
        $unlock->assertStatus(200);
        $unlock->assertJson([
            'success' => true,
            'estado' => 'APROBADA_POR_PROFESIONAL',
            'rutina_desbloqueada' => true,
        ]);
        $this->assertDatabaseHas('hitl_adaptation_logs', [
            'id' => $logId,
            'status' => 'APROBADA_POR_PROFESIONAL',
        ]);
    }

    /**
     * Test registration requires legal terms and persists acceptance metadata.
     */
    public function test_register_persists_legal_terms_acceptance(): void
    {
        $response = $this->postJson('/api/v1/auth/register', [
            'name' => 'Sofía Test Legal',
            'dni' => '41999888',
            'email' => 'sofia.legal@example.com',
            'phone' => '3546990011',
            'password' => 'secreto123',
            'terms_accepted' => true,
            'terms_version' => 'v1.0-2026',
        ]);

        $response->assertStatus(201);
        $response->assertJson([
            'success' => true,
            'user' => [
                'dni' => '41999888',
                'terms_version' => 'v1.0-2026',
                'medical_waiver_accepted' => true,
            ],
        ]);
    }

    /**
     * Test logout revokes the active Sanctum token.
     */
    public function test_logout_revokes_sanctum_token(): void
    {
        $socio = User::where('role', 'socio')->first();
        $plainTextToken = $socio->createToken('test-device')->plainTextToken;

        $this->withHeader('Authorization', 'Bearer ' . $plainTextToken)
            ->postJson('/api/v1/auth/logout')
            ->assertStatus(200)
            ->assertJson(['success' => true]);

        $this->assertDatabaseCount('personal_access_tokens', 0);
    }

    /**
     * Test public /room/live hides clinical athlete data when unauthenticated.
     */
    public function test_live_room_hides_clinical_athletes_when_unauthenticated(): void
    {
        $publicRes = $this->getJson('/api/v1/room/live');
        $publicRes->assertStatus(200);
        $publicRes->assertJson([
            'present_athletes' => [],
        ]);
        $publicRes->assertJsonStructure(['room', 'time_slot', 'date', 'capacity', 'present_athletes']);
    }

    /**
     * Test bounded AI progression suggestion with Gemini HTTP trace & mandatory HITL gate.
     */
    public function test_ai_progression_suggestion_records_gemini_tokens_and_requires_hitl(): void
    {
        config(['services.gemini.key' => 'test-gemini-key']);
        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::response([
                'candidates' => [[
                    'content' => [[
                        'parts' => [[
                            'text' => json_encode([
                                'carga_sugerida_kg' => 62.5,
                                'ajuste_series_reps' => '3x8 controlado con pausa de 2 s.',
                                'criterio_clinico' => 'Progresión gradual de +2.5 kg sin dolor lumbar.',
                            ]),
                        ]],
                    ]],
                ]],
                'usageMetadata' => [
                    'promptTokenCount' => 145,
                    'candidatesTokenCount' => 52,
                ],
            ], 200),
        ]);

        $staff = User::where('role', 'staff')->firstOrFail();
        $socio = User::where('role', 'socio')->firstOrFail();
        Sanctum::actingAs($staff);

        $res = $this->postJson('/api/v1/rutinas/sugerir-progresion', [
            'alumno_id' => (string) $socio->id,
            'ejercicio' => 'Hip Thrust con Barra',
            'peso_actual_kg' => 60,
            'rpe' => 7,
            'antecedentes_clinicos' => ['Hernia Lumbar L5-S1'],
        ]);

        $res->assertStatus(200)
            ->assertJsonPath('estado_sugerencia', 'PENDIENTE_REVISION_KINESIOLOGO')
            ->assertJsonPath('requiere_aprobacion_hitl', true)
            ->assertJsonPath('sugerencia.carga_sugerida_kg', 62.5)
            ->assertJsonPath('telemetry.provider', 'gemini-flash')
            ->assertJsonPath('telemetry.model', 'gemini-2.0-flash')
            ->assertJsonPath('telemetry.tokens_input', 145)
            ->assertJsonPath('telemetry.tokens_output', 52)
            ->assertJsonPath('telemetry.tokens_total', 197);
    }

    /**
     * Test bounded AI progression suggestion with local Ollama telemetry and socio 403 block.
     */
    public function test_ai_progression_suggestion_supports_ollama_and_blocks_socio(): void
    {
        $socio = User::where('role', 'socio')->firstOrFail();
        Sanctum::actingAs($socio);
        $this->postJson('/api/v1/rutinas/sugerir-progresion', [
            'alumno_id' => (string) $socio->id,
            'ejercicio' => 'Prensa 45',
        ])->assertStatus(403);

        config([
            'services.gemini.key' => null,
            'services.ollama.enabled' => true,
            'services.ollama.url' => 'http://127.0.0.1:11434/api/generate',
            'services.ollama.model' => 'qwen3.5:4b',
        ]);
        Http::fake([
            '127.0.0.1:11434/*' => Http::response([
                'response' => json_encode([
                    'carga_sugerida_kg' => 80,
                    'ajuste_series_reps' => 'Mantener 4x10 con foco excéntrico.',
                    'criterio_clinico' => 'RPE elevado: consolidar antes de subir carga.',
                ]),
                'prompt_eval_count' => 118,
                'eval_count' => 44,
            ], 200),
        ]);

        $admin = User::where('role', 'admin')->firstOrFail();
        Sanctum::actingAs($admin);

        $res = $this->postJson('/api/v1/rutinas/sugerir-progresion', [
            'alumno_id' => (string) $socio->id,
            'ejercicio' => 'Prensa 45',
            'peso_actual_kg' => 80,
            'rpe' => 9,
        ]);

        $res->assertStatus(200)
            ->assertJsonPath('telemetry.provider', 'ollama-local')
            ->assertJsonPath('telemetry.model', 'qwen3.5:4b')
            ->assertJsonPath('telemetry.tokens_input', 118)
            ->assertJsonPath('telemetry.tokens_output', 44)
            ->assertJsonPath('telemetry.tokens_total', 162);
    }

    /**
     * Test dynamic PWA manifest and admin tenant branding persistence.
     */
    public function test_tenant_manifest_and_admin_branding_update(): void
    {
        $this->getJson('/api/v1/tenants/en-movimiento/manifest.webmanifest')
            ->assertStatus(200)
            ->assertJsonPath('short_name', 'EN.MOVIMIENTO');

        $socio = User::where('role', 'socio')->firstOrFail();
        Sanctum::actingAs($socio);
        $this->postJson('/api/v1/admin/tenant/branding', [
            'primary_color' => '#06B6D4',
            'bg_color' => '#090D16',
            'surface_color' => '#111827',
            'accent_color' => '#10B981',
        ])->assertStatus(403);

        $admin = User::where('role', 'admin')->firstOrFail();
        Sanctum::actingAs($admin);
        $this->postJson('/api/v1/admin/tenant/branding', [
            'brand_name' => 'EN.MOVIMIENTO',
            'primary_color' => '#FF6B00',
            'bg_color' => '#000000',
            'surface_color' => '#141414',
            'accent_color' => '#10B981',
            'has_public_landing' => true,
            'ai_injury_suggestions_enabled' => true,
        ])
            ->assertStatus(200)
            ->assertJsonPath('tenant.primary_color', '#FF6B00')
            ->assertJsonPath('tenant.bg_color', '#000000');
    }

    /**
     * Test first-login temporary password flow forces password change.
     */
    public function test_first_login_temporary_password_requires_change(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $admin->update(['must_change_password' => true]);

        $loginRes = $this->postJson('/api/v1/auth/login', [
            'identifier' => $admin->email,
            'password' => 'admin123',
        ]);

        $loginRes->assertStatus(200)
            ->assertJsonPath('user.must_change_password', true);

        $token = $loginRes->json('token');

        $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson('/api/v1/auth/change-password', [
                'password' => 'NuevaClave2026!',
                'password_confirmation' => 'NuevaClave2026!',
            ])
            ->assertStatus(200)
            ->assertJsonPath('must_change_password', false);

        $this->assertFalse((bool) $admin->fresh()->must_change_password);
    }
}
