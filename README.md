# EN.MOVIMIENTO / KineticOS

Plataforma integral y aplicación móvil instalable (PWA) para el **Centro de Actividad Física EN.MOVIMIENTO** (Santa Rosa de Calamuchita, Córdoba), orientada a la prescripción segura de entrenamiento, control de cupos por turno, prevención automática de lesiones y validación manual obligatoria (**Human-in-the-Loop**) por parte del kinesiólogo o profesor jefe.

---

## Accesos en Producción

- **Aplicación Web & PWA (Netlify):** https://enmovimiento-gym.netlify.app
- **Vista directa Modo Celular (`?mode=pwa`):** https://enmovimiento-gym.netlify.app/?mode=pwa
- **API en Producción (Railway):** https://kineticos-backend-production.up.railway.app/api/v1/room/live
- **Repositorio:** https://github.com/MarcosIscovich/kineticos

> En el modal de ingreso de la aplicación están disponibles botones de **acceso rápido** para probar los perfiles de **Administrador**, **Profesor** y **Socio** sin necesidad de recordar credenciales.

---

## Arquitectura en 3 Capas

1. **Frontend (Vue 3 + Vite + Tailwind + PWA — Netlify)**
   - Sitio informativo público, panel de administración/staff y portal móvil del alumno (`?mode=pwa`).
   - 23 láminas anatómicas uniformes con explicación amigable para principiantes y control de cargas/descansos.
   - Bloqueo anti doble envío táctil y Service Worker con estrategia *network-first*.

2. **Backend de Reglas y Auditoría Clínica (Laravel 13 + Sanctum — Railway)**
   - **Reglas deterministas invariables:** control estricto de cupo (máximo 12 personas por turno), tarifas y matriz cruzada de contraindicaciones médicas (bloqueo preventivo de ejercicios riesgosos según patología).
   - **Capa de asistencia con IA (Gemini / Ollama local):** redacta justificaciones biomecánicas y sugiere sustituciones seguras en formato JSON estructurado, dejando la rutina en estado **Pendiente de Validación** hasta la firma digital explícita del kinesiólogo.
   - Seguridad OWASP (roles `superadmin`/`admin`/`staff`/`socio`, sanitización contra prompt injection LLM01, rate limiting, validaciones en español).

3. **Base de Datos en la Nube (PostgreSQL 17 — Supabase)**
   - 21 tablas relacionales protegidas con **Row Level Security (RLS)** y conexiones persistentes desde Railway (`PHP_CLI_SERVER_WORKERS=8`).

---

## Estructura del Repositorio

```text
├── kinetic-os/          # Backend Laravel 13 + Frontend fuente Vue 3 (Vite)
│   ├── app/             # Controladores API v1, modelos y matriz clínica HITL
│   ├── database/        # Migraciones y seeders
│   ├── resources/js/    # App Vue 3 modularizada (composables + componentes)
│   ├── routes/api.php   # Endpoints REST protegidos con Sanctum
│   └── tests/           # Suite de pruebas automáticas (KineticOsApiTest)
├── site/                # Build estático de producción desplegado en Netlify
├── netlify.toml         # Configuración de despliegue frontend
└── README.md
```

---

## Cómo Ejecutar Localmente y Correr los Tests

### Requisitos
- PHP 8.2+ con extensiones `pdo_pgsql` / `pdo_sqlite`, `mbstring`, `bcmath`
- Composer 2
- Node.js 20+ y npm

### 1. Instalar dependencias y configurar entorno

```bash
cd kinetic-os
cp .env.example .env
composer install
npm install
php artisan key:generate
```

### 2. Ejecutar la batería de pruebas automáticas

```bash
cd kinetic-os
php artisan test
```

> Incluye `KineticOsApiTest.php` (10 tests, 49 assertions) validando autenticación, control de acceso por rol (API1/API5), cupos, matriz clínica HITL y mitigación de manipulación de prompts (LLM01).

### 3. Levantar entorno de desarrollo local

```bash
# Terminal 1: API Laravel
cd kinetic-os
php artisan serve

# Terminal 2: Frontend Vite
cd kinetic-os
npm run dev
```

---

## Documentación Técnica y Flujo de Trabajo

- **Diagramas UML y Métricas Verificadas:** [docs/ARCHITECTURE_UML.md](docs/ARCHITECTURE_UML.md)
- **Integración Continua (CI):** `.github/workflows/ci-tests.yml` ejecuta `php artisan test` y `npm run build` automáticamente en cada `push` o `pull_request` sobre `master` / `main`.
- **Keepalive Supabase:** `.github/workflows/supabase-keepalive.yml` ejecuta consultas `SELECT` reales cada 2 días para evitar pausas por inactividad.
- **Flujo de Ramas:** Nuevas funcionalidades se desarrollan en ramas `feat/*` o `fix/*` y se integran vía Pull Request tras aprobar el workflow de CI.

