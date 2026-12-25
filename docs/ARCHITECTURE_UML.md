# Arquitectura UML y Métricas Verificadas — EN.MOVIMIENTO / KineticOS

Este documento formaliza la arquitectura del sistema mediante diagramas UML (Clases y Secuencia) y unifica las métricas empíricas medidas en entorno real de producción y pruebas locales.

---

## 1. Diagrama UML de Clases (Dominio Clínico, Reglas e IA)

```mermaid
classDiagram
    class Tenant {
        +uuid id
        +string name
        +string slug
        +int hourly_capacity_max
        +string capacity_type
    }

    class User {
        +bigint id
        +uuid tenant_id
        +string name
        +string dni
        +string email
        +string role
        +string status
        +datetime terms_accepted_at
    }

    class MedicalRecord {
        +bigint id
        +bigint user_id
        +json pathologies
        +string medical_clearance_status
        +text kinesiologist_notes
    }

    class Membership {
        +bigint id
        +bigint user_id
        +string plan_name
        +decimal price
        +decimal custom_price
        +string payment_status
    }

    class Exercise {
        +bigint id
        +string name
        +string muscle_group
        +string anatomical_image
        +text instructions_beginner
    }

    class HitlAdaptationLog {
        +uuid id
        +bigint athlete_id
        +bigint coach_id
        +bigint proposed_exercise_id
        +text detected_risk
        +json ai_analysis
        +string status
        +datetime approved_at
    }

    class ClinicalAiService {
        +evaluateClinicalAdaptation(exercises, notes, conflict) array
        +suggestProgression(exercise, notes, weightKg, rpe) array
        -dispatchInference(prompt, fallback) array
        -sanitizeForPrompt(value) string
    }

    class AdaptationHitlController {
        +evaluarAdaptacion(Request) JsonResponse
        +sugerirProgresion(Request) JsonResponse
        +aprobarSustitucion(Request) JsonResponse
    }

    Tenant "1" --> "*" User : agrupa
    User "1" --> "0..1" MedicalRecord : posee ficha
    User "1" --> "0..1" Membership : contrata
    User "1" --> "*" HitlAdaptationLog : genera auditoría
    Exercise "1" --> "*" HitlAdaptationLog : referenciado en
    AdaptationHitlController --> ClinicalAiService : inyecta
    AdaptationHitlController --> HitlAdaptationLog : persiste y firma
```

---

## 2. Diagrama UML de Secuencia (Evaluación Clínica + Sugerencia IA + Firma HITL)

```mermaid
sequenceDiagram
    autonumber
    actor P as Profesor / Kinesiólogo
    participant UI as Vue 3 PWA (Netlify)
    participant API as AdaptationHitlController (Railway)
    participant Shield as Matriz Clínica Determinista
    participant AI as ClinicalAiService (Gemini / Ollama)
    participant DB as Supabase PostgreSQL 17 (RLS)

    P->>UI: Prescribe rutina o solicita progresión
    UI->>API: POST /api/v1/rutinas/evaluar-adaptacion (Bearer Sanctum)
    API->>DB: Consulta MedicalRecord del alumno
    DB-->>API: Patologías activas (ej. Hernia Lumbar L5-S1)
    API->>Shield: Evalúa contraindicaciones cruzadas
    Shield-->>API: Veto determinista si hay riesgo + sustituto seguro
    API->>AI: Solicita justificación / progresión (<clinical_data> sanitizado)
    alt GEMINI_API_KEY activa
        AI-->>API: JSON + telemetry (provider=gemini-flash, tokens, ms)
    else Ollama local habilitado
        AI-->>API: JSON + telemetry (provider=ollama-local, tokens, ms)
    else Sin proveedor externo
        AI-->>API: Fallback determinista (provider=deterministic-shield, 2 ms)
    end
    API->>DB: Guarda HitlAdaptationLog (status = PENDIENTE_HITL)
    API-->>UI: HTTP 200 (requiere_aprobacion_hitl=true + telemetry)
    UI-->>P: Muestra alerta clínica y botón de firma manual
    P->>UI: Confirma sustitución segura
    UI->>API: POST /api/v1/kinesiologia/aprobar-sustitucion
    API->>DB: Registra coach_id, approved_at y status = APROBADO_HITL
    API-->>UI: HTTP 200 (Rutina desbloqueada)
```

---

## 3. Consistencia de Métricas Verificadas

| Componente / Escenario | Proveedor / Entorno | Latencia Medida | Consumo / Resultado |
| :--- | :--- | :--- | :--- |
| **Inferencia Local (SLM)** | Ollama `qwen3.5:4b` (hardware estándar) | `49.950 ms` (~49,95 s) | `2.575 tokens` totales (salida JSON estructurada) |
| **Inferencia Nube** | Gemini Flash (`gemini-2.0-flash`) | `~1.100 ms` (1,1 s) | Salida JSON acotada + `usageMetadata` |
| **Escudo Determinista (Fallback)** | Matriz Clínica KineticOS (`kineticos-matrix-v1`) | `2 ms` | `0 tokens` — garantía offline 100% determinista |
| **API en Producción (Lectura DB)** | Railway (8 workers `--no-reload`) ↔ Supabase PG 17 | `1.921 – 2.842 ms` | `/admin/staff` y `/admin/members` HTTP 200 |
| **Login con Hashing Bcrypt** | Railway ↔ Supabase PG 17 | `3.620 ms` | Emisión de token Sanctum HTTP 200 |
| **Suite Automatizada** | PHPUnit (`KineticOsApiTest.php`) | `< 15 s` | 12 tests automatizados (incluyendo fakes Gemini/Ollama) |
