# KineticOS — Sistema de Diseño Visual (*Midnight Violet & Coral*)

Este documento define la identidad visual oficial y las reglas de interfaz de usuario de **KineticOS** (plataforma SaaS multi-tenant para gestión de gimnasios y centros de entrenamiento), con estética contemporánea en modo oscuro inspirada en Linear y Framer.

> **Alcance Multi-Tenant:** Esta identidad corresponde exclusivamente a la plataforma **KineticOS** (landing, login unificado neutro y base UI). Cada gimnasio cliente (por ejemplo *EN.MOVIMIENTO*) aplica su propia paleta y logo guardados en la base de datos una vez iniciada la sesión.

---

## 1. Marca y Reglas de Uso del Logo

### Construcción del Isotipo `"K"`
- **Formato:** Isotipo geométrico minimalista de la letra `"K"` dentro de contenedor `rounded-xl`.
- **Trazo vertical izquierdo:** `#F5F3FF` (Blanco Lavanda).
- **Brazos diagonales:** `#8B5CF6` (Violeta Vibrante).
- **Punto focal en el vértice:** `#FB7185` (Coral Suave).

### Reglas por Contexto
| Contexto | Logo Permitido | Badge `"PLATAFORMA SAAS"` |
| :--- | :--- | :--- |
| **Sidebar colapsado, Favicon e Ícono Móvil (PWA)** | Solo isotipo `"K"` | **No** |
| **Dashboard (sidebar expandido), Login y Correos** | `"K"` + wordmark `KineticOS` | **No** |
| **Landing Page pública** | `"K"` + wordmark `KineticOS` | **Permitido** |

---

## 2. Paleta de Colores

| Token CSS | Nombre | Valor | Uso Principal |
| :--- | :--- | :--- | :--- |
| `--ko-bg` | Noche Profunda | `#13111C` | Fondo base de la aplicación y landing |
| `--ko-surface` | Ciruela Oscuro | `#1D192B` | Tarjetas, sidebar, modales y contenedores |
| `--ko-surface-hover` | Ciruela Elevado | `#241F36` | Hover de filas en tablas y tarjetas interactivas |
| `--ko-border` | Borde Violeta Sutil | `#2E2844` | Bordes `1px solid` y divisores finos |
| `--ko-primary` | Violeta Vibrante | `#8B5CF6` | CTAs principales, foco activo y marca |
| `--ko-primary-hover` | Violeta Intenso | `#7C3AED` | Hover de botones primarios + glow `0 0 16px rgba(139, 92, 246, 0.35)` |
| `--ko-coral` | Coral Suave | `#FB7185` | Acento visual, alertas focales y punto del isotipo |
| `--ko-text` | Blanco Lavanda | `#F5F3FF` | Títulos, métricas y texto principal |
| `--ko-text-secondary` | Lavanda Suave | `#A78BFA` | Subtítulos, labels y metadata |

---

## 3. Estados Semánticos (Gestión de Gimnasios)

| Estado | Texto | Fondo | Uso |
| :--- | :--- | :--- | :--- |
| **Al día / Acceso permitido** | `#34D399` | `rgba(16, 185, 129, 0.15)` | Cuota al día, turno confirmado, sala habilitada |
| **Próximo a vencer** | `#FBBF24` | `rgba(251, 191, 36, 0.15)` | Cuota próxima a vencer, revisión pendiente |
| **Vencido / Bloqueado** | `#FB7185` | `rgba(251, 113, 133, 0.15)` | Cuota vencida, acceso restringido, cupo completo |

---

## 4. Tipografía

- **Títulos y marca (`--font-display`):** `Space Grotesk` (pesos `600` y `700`).
- **Cuerpo, interfaz y tablas (`--font-sans`):** `Inter` (pesos `400`, `500` y `600`).
- **Métricas, KPIs, cupos, fechas numéricas y montos:** obligatorio aplicar `font-variant-numeric: tabular-nums` (clase `.tabular-nums`) para evitar saltos horizontales y alinear columnas.

---

## 5. Reglas de Componentes y Layout

- **Tarjetas:** fondo `#1D192B`, borde `1px solid #2E2844`, esquinas `rounded-xl` o `rounded-2xl`, **sin sombras pesadas**.
- **Botones primarios:** fondo `#8B5CF6`, hover `#7C3AED` con glow sutil `0 0 16px rgba(139, 92, 246, 0.35)`.
- **Tablas:** divisores finos `1px solid #2E2844`, filas con hover sutil `#241F36`, y montos/números con `.tabular-nums`.
- **Sidebar colapsable:** muestra únicamente el isotipo `"K"` cuando está colapsado y `"K + KineticOS"` (sin badge `"PLATAFORMA SAAS"`) cuando está expandido.
