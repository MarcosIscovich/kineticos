<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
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
}
