<script setup>
import { ref, inject, onMounted, onUnmounted } from 'vue';

const {
  openLoginModal,
  quickLogin,
  showKineticOsLanding,
  showSweetAlert
} = inject('appState');

const previewTheme = ref('kineticos');
const installPlatform = ref('android');
const deferredPrompt = ref(null);

const themePresets = {
  kineticos: {
    name: 'KineticOS Base',
    badge: 'Identidad Neutra B2B',
    bg: '#090D16',
    surface: '#111827',
    primary: '#06B6D4',
    accent: '#10B981',
    tagline: 'Login neutro y panel estándar para gimnasios sin web propia'
  },
  enmovimiento: {
    name: 'EN.MOVIMIENTO',
    badge: 'Tenant #1 · Córdoba',
    bg: '#000000',
    surface: '#141414',
    primary: '#FF6B00',
    accent: '#10B981',
    tagline: 'Colores negro + naranja cargados automáticamente desde Supabase'
  },
  studio: {
    name: 'Box Norte Studio',
    badge: 'Ejemplo White-Label',
    bg: '#0B1310',
    surface: '#13201B',
    primary: '#10B981',
    accent: '#38BDF8',
    tagline: 'Tema personalizado desde el Panel Admin en 1 clic'
  }
};

const handleBeforeInstall = (e) => {
  e.preventDefault();
  deferredPrompt.value = e;
};

onMounted(() => {
  window.addEventListener('beforeinstallprompt', handleBeforeInstall);
  const ua = navigator.userAgent || '';
  if (/iPhone|iPad|iPod/i.test(ua)) installPlatform.value = 'ios';
  else if (/Android/i.test(ua)) installPlatform.value = 'android';
  else installPlatform.value = 'desktop';
});

onUnmounted(() => {
  window.removeEventListener('beforeinstallprompt', handleBeforeInstall);
});

const triggerPwaInstall = async () => {
  if (deferredPrompt.value) {
    deferredPrompt.value.prompt();
    await deferredPrompt.value.userChoice;
    deferredPrompt.value = null;
    return;
  }
  const el = document.getElementById('kineticos-install-guide');
  if (el) el.scrollIntoView({ behavior: 'smooth' });
  showSweetAlert(
    'Instalar KineticOS (PWA)',
    'Seguí los 3 pasos indicados abajo según tu celular o PC. Luego iniciá sesión y la app tomará automáticamente los colores y logo de tu gimnasio.',
    'info'
  );
};

const goToTenantDemo = () => {
  showKineticOsLanding.value = false;
};
</script>

<template>
  <div class="min-h-screen w-full bg-[#090D16] text-[#F8FAFC] font-sans selection:bg-[#06B6D4] selection:text-[#090D16]">
    <!-- Navbar Sticky -->
    <header class="sticky top-0 z-40 bg-[#090D16]/90 backdrop-blur-md border-b border-[#263248]">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-4">
        <div class="flex items-center gap-3">
          <!-- Isotipo The Vector Pivot -->
          <div class="w-9 h-9 rounded-xl bg-[#111827] border border-[#263248] flex items-center justify-center shadow-lg shadow-cyan-500/10">
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none">
              <path d="M6 4V20" stroke="#F8FAFC" stroke-width="2.5" stroke-linecap="round" />
              <path d="M18 5L10.5 12L18 19" stroke="#F8FAFC" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" />
              <circle cx="10.5" cy="12" r="2.5" fill="#06B6D4" />
            </svg>
          </div>
          <div>
            <div class="flex items-center gap-2">
              <span class="font-extrabold text-base tracking-tight text-[#F8FAFC]">Kinetic<span class="text-[#06B6D4]">OS</span></span>
              <span class="hidden sm:inline-block text-[10px] font-mono uppercase px-2 py-0.5 rounded-full bg-[#111827] border border-[#263248] text-[#94A3B8]">SaaS Multi-Tenant</span>
            </div>
            <p class="text-[11px] text-[#94A3B8] hidden md:block">Sistema Operativo para Gimnasios &amp; Centros de Entrenamiento</p>
          </div>
        </div>

        <nav class="hidden md:flex items-center gap-6 text-xs font-semibold text-[#94A3B8]">
          <a href="#kineticos-modulos" class="hover:text-[#06B6D4] transition">Módulos</a>
          <a href="#kineticos-ia" class="hover:text-[#06B6D4] transition">IA &amp; Lesiones</a>
          <a href="#kineticos-install-guide" class="hover:text-[#06B6D4] transition">Instalar App</a>
          <button type="button" @click="goToTenantDemo" class="hover:text-white transition cursor-pointer">Ver Ejemplo (EN.MOVIMIENTO)</button>
        </nav>

        <div class="flex items-center gap-2">
          <button
            type="button"
            @click="openLoginModal('login')"
            class="px-3.5 py-2 rounded-xl bg-[#1A2333] hover:bg-[#263248] border border-[#263248] text-xs font-semibold text-[#F8FAFC] transition cursor-pointer"
          >
            Ya tengo cuenta
          </button>
          <button
            type="button"
            @click="triggerPwaInstall"
            class="px-4 py-2 rounded-xl bg-[#06B6D4] hover:bg-[#22D3EE] text-[#090D16] text-xs font-extrabold transition shadow-lg shadow-cyan-500/20 cursor-pointer"
          >
            Instalar App
          </button>
        </div>
      </div>
    </header>

    <!-- Hero -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 pt-12 pb-16 grid lg:grid-cols-12 gap-10 items-center">
      <div class="lg:col-span-7 space-y-6">
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#111827] border border-[#263248] text-xs font-semibold text-[#10B981]">
          <span class="w-2 h-2 rounded-full bg-[#10B981] animate-pulse"></span>
          <span>Cupos en vivo · Rutinas guiadas · Multi-gimnasio</span>
        </div>

        <h1 class="text-3xl sm:text-5xl font-black tracking-tight leading-[1.1] text-[#F8FAFC]">
          El Sistema Operativo Inteligente para
          <span class="text-[#06B6D4]">Gimnasios y Centros de Entrenamiento</span>
        </h1>

        <p class="text-sm sm:text-base text-[#94A3B8] leading-relaxed max-w-2xl">
          Ordená los cupos por turno, entregá rutinas con <strong class="text-[#F8FAFC]">23 láminas anatómicas claras</strong>, controlá cuotas sin planillas y sumá <strong class="text-[#F8FAFC]">asistencia opcional con IA</strong> cuando un alumno declara una lesión o limitación. Todo desde una única app instalable que adopta los colores y el logo de cada gimnasio.
        </p>

        <div class="flex flex-wrap gap-3 pt-1">
          <button
            type="button"
            @click="triggerPwaInstall"
            class="px-5 py-3 rounded-xl bg-[#06B6D4] hover:bg-[#22D3EE] text-[#090D16] text-sm font-extrabold transition shadow-lg shadow-cyan-500/25 flex items-center gap-2 cursor-pointer"
          >
            <span>⬇ Instalar App (PWA)</span>
          </button>
          <button
            type="button"
            @click="openLoginModal('login')"
            class="px-5 py-3 rounded-xl bg-[#111827] hover:bg-[#1A2333] border border-[#263248] text-[#F8FAFC] text-sm font-bold transition cursor-pointer"
          >
            ▶ Probar Demo 1-Clic
          </button>
          <button
            type="button"
            @click="goToTenantDemo"
            class="px-4 py-3 rounded-xl bg-transparent hover:bg-[#111827] border border-[#263248] text-[#94A3B8] hover:text-white text-xs font-semibold transition cursor-pointer"
          >
            Ver Web de EN.MOVIMIENTO →
          </button>
        </div>

        <p class="text-xs text-[#64748B]">
          Login neutro unificado: al ingresar con tu DNI o correo, la app consulta tu gimnasio en la base de datos y aplica sus colores y logo automáticamente.
        </p>
      </div>

      <!-- Theme Switcher Preview -->
      <div class="lg:col-span-5">
        <div class="bg-[#111827] border border-[#263248] rounded-3xl p-5 space-y-4 shadow-2xl">
          <div class="flex items-center justify-between gap-2">
            <span class="text-[11px] font-mono uppercase tracking-wider text-[#94A3B8]">Vista Previa Multi-Marca</span>
            <span class="text-[10px] px-2 py-0.5 rounded-full bg-[#1A2333] border border-[#263248] text-[#06B6D4] font-semibold">
              {{ themePresets[previewTheme].badge }}
            </span>
          </div>

          <div class="grid grid-cols-3 gap-2">
            <button
              v-for="(preset, key) in themePresets"
              :key="key"
              type="button"
              @click="previewTheme = key"
              :class="[
                'px-2.5 py-2 rounded-xl text-[11px] font-bold border transition cursor-pointer',
                previewTheme === key
                  ? 'bg-[#1A2333] border-[#06B6D4] text-white'
                  : 'bg-[#090D16] border-[#263248] text-[#94A3B8] hover:text-white'
              ]"
            >
              {{ preset.name }}
            </button>
          </div>

          <div
            class="rounded-2xl p-5 border transition-all duration-300 space-y-4"
            :style="{
              backgroundColor: themePresets[previewTheme].bg,
              borderColor: themePresets[previewTheme].primary + '55'
            }"
          >
            <div class="flex items-center justify-between">
              <div class="flex items-center gap-2.5">
                <div
                  class="w-8 h-8 rounded-lg flex items-center justify-center font-black text-xs text-black"
                  :style="{ backgroundColor: themePresets[previewTheme].primary }"
                >
                  {{ themePresets[previewTheme].name.slice(0, 2).toUpperCase() }}
                </div>
                <div>
                  <div class="text-sm font-bold text-white">{{ themePresets[previewTheme].name }}</div>
                  <div class="text-[10px] text-gray-400">Sala en Vivo · 10/12 cupos</div>
                </div>
              </div>
              <span
                class="text-[10px] font-mono font-bold px-2 py-0.5 rounded-full"
                :style="{
                  backgroundColor: themePresets[previewTheme].accent + '22',
                  color: themePresets[previewTheme].accent
                }"
              >
                Activo
              </span>
            </div>

            <div
              class="rounded-xl p-3 border border-white/10 space-y-2"
              :style="{ backgroundColor: themePresets[previewTheme].surface }"
            >
              <div class="text-xs font-bold text-white">Día A · Empuje &amp; Cadena Posterior</div>
              <div class="text-[11px] text-gray-400">4 series × 10 reps · Carga sugerida precargada</div>
              <div class="flex items-center gap-2 pt-1">
                <span
                  class="px-2.5 py-1 rounded-lg text-[10px] font-bold text-black"
                  :style="{ backgroundColor: themePresets[previewTheme].primary }"
                >
                  Registrar Serie
                </span>
                <span class="px-2.5 py-1 rounded-lg text-[10px] font-semibold bg-white/5 text-gray-300">
                  Ver Lámina
                </span>
              </div>
            </div>

            <p class="text-[11px] text-gray-400 leading-relaxed">
              {{ themePresets[previewTheme].tagline }}
            </p>
          </div>
        </div>
      </div>
    </section>

    <!-- Módulos Bento Grid -->
    <section id="kineticos-modulos" class="max-w-7xl mx-auto px-4 sm:px-6 py-12 border-t border-[#263248]">
      <div class="mb-8">
        <span class="text-xs font-mono uppercase tracking-wider text-[#06B6D4]">Todo lo que incluye la plataforma</span>
        <h2 class="text-2xl sm:text-3xl font-black text-[#F8FAFC] mt-1">Diseñado para la operación diaria real</h2>
      </div>

      <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
        <div class="bg-[#111827] border border-[#263248] rounded-2xl p-5 space-y-2">
          <div class="text-xs font-mono font-bold text-[#06B6D4]">01 · SALA EN VIVO</div>
          <h3 class="text-base font-bold text-white">Control estricto de cupos por turno</h3>
          <p class="text-xs text-[#94A3B8] leading-relaxed">Definí la capacidad máxima por hora (ej. 12 alumnos), evitá sobrecarga en horarios pico y gestioná asistencias fijas o por día.</p>
        </div>

        <div class="bg-[#111827] border border-[#263248] rounded-2xl p-5 space-y-2">
          <div class="text-xs font-mono font-bold text-[#06B6D4]">02 · RUTINAS &amp; ANATOMÍA</div>
          <h3 class="text-base font-bold text-white">23 láminas anatómicas uniformes</h3>
          <p class="text-xs text-[#94A3B8] leading-relaxed">Tus alumnos ven exactamente qué músculo trabaja, postura inicial, ejecución y explicaciones simples para principiantes.</p>
        </div>

        <div id="kineticos-ia" class="bg-[#111827] border border-[#263248] rounded-2xl p-5 space-y-2">
          <div class="text-xs font-mono font-bold text-[#10B981]">03 · ASISTENCIA IA OPCIONAL</div>
          <h3 class="text-base font-bold text-white">Sugerencias inteligentes ante lesiones</h3>
          <p class="text-xs text-[#94A3B8] leading-relaxed">Si un alumno tiene cargada una molestia o limitación, la IA sugiere al profesor alternativas seguras de ejercicio y progresión de carga.</p>
        </div>

        <div class="bg-[#111827] border border-[#263248] rounded-2xl p-5 space-y-2">
          <div class="text-xs font-mono font-bold text-[#06B6D4]">04 · COBRANZAS &amp; ACUERDOS</div>
          <h3 class="text-base font-bold text-white">Cuotas, vencimientos y excepciones</h3>
          <p class="text-xs text-[#94A3B8] leading-relaxed">Registrá pagos en efectivo o transferencia, aplicá aranceles especiales con motivo y mantené claro el estado de cada socio.</p>
        </div>

        <div class="bg-[#111827] border border-[#263248] rounded-2xl p-5 space-y-2">
          <div class="text-xs font-mono font-bold text-[#06B6D4]">05 · BRANDING &amp; QR</div>
          <h3 class="text-base font-bold text-white">Colores, logo y QR propios por gimnasio</h3>
          <p class="text-xs text-[#94A3B8] leading-relaxed">Cada gimnasio configura sus colores y logo desde el panel Admin y descarga un QR fijo para pegar en recepción.</p>
        </div>

        <div class="bg-[#111827] border border-[#263248] rounded-2xl p-5 space-y-2">
          <div class="text-xs font-mono font-bold text-[#10B981]">06 · CON O SIN WEB PROPIA</div>
          <h3 class="text-base font-bold text-white">Modo "Solo App" o "App + Landing"</h3>
          <p class="text-xs text-[#94A3B8] leading-relaxed">Podés usar únicamente la app instalada en el celular o activar una página pública completa con tu marca, como EN.MOVIMIENTO.</p>
        </div>
      </div>
    </section>

    <!-- Guía Instalación PWA -->
    <section id="kineticos-install-guide" class="max-w-7xl mx-auto px-4 sm:px-6 py-12 border-t border-[#263248]">
      <div class="bg-[#111827] border border-[#263248] rounded-3xl p-6 sm:p-8 space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
          <div>
            <span class="text-xs font-mono uppercase tracking-wider text-[#06B6D4]">Instalación directa sin Play Store ni App Store</span>
            <h2 class="text-xl sm:text-2xl font-black text-white mt-1">Instalá KineticOS en 10 segundos</h2>
            <p class="text-xs text-[#94A3B8] mt-1">Cuando abras la app e inicies sesión, se cargan automáticamente los colores y el logo de tu gimnasio.</p>
          </div>
          <button
            type="button"
            @click="triggerPwaInstall"
            class="px-5 py-2.5 rounded-xl bg-[#06B6D4] hover:bg-[#22D3EE] text-[#090D16] text-xs font-extrabold transition shrink-0 cursor-pointer"
          >
            ⬇ Instalar Ahora
          </button>
        </div>

        <div class="flex gap-2">
          <button
            v-for="tab in [{ id: 'android', label: 'Android (Chrome)' }, { id: 'ios', label: 'iPhone / iPad (Safari)' }, { id: 'desktop', label: 'PC / Mac (Chrome o Edge)' }]"
            :key="tab.id"
            type="button"
            @click="installPlatform = tab.id"
            :class="[
              'px-3.5 py-2 rounded-xl text-xs font-bold border transition cursor-pointer',
              installPlatform === tab.id
                ? 'bg-[#1A2333] border-[#06B6D4] text-[#06B6D4]'
                : 'bg-[#090D16] border-[#263248] text-[#94A3B8] hover:text-white'
            ]"
          >
            {{ tab.label }}
          </button>
        </div>

        <div v-if="installPlatform === 'android'" class="grid sm:grid-cols-3 gap-4 text-xs text-[#94A3B8]">
          <div class="bg-[#090D16] border border-[#263248] rounded-xl p-4"><strong class="text-white block mb-1">1. Abrí en Chrome</strong>Tocá el menú <code class="text-[#06B6D4]">⋮</code> arriba a la derecha.</div>
          <div class="bg-[#090D16] border border-[#263248] rounded-xl p-4"><strong class="text-white block mb-1">2. Instalar aplicación</strong>Elegí <em>"Instalar aplicación"</em> o <em>"Agregar a pantalla principal"</em>.</div>
          <div class="bg-[#090D16] border border-[#263248] rounded-xl p-4"><strong class="text-white block mb-1">3. Iniciá sesión</strong>Entrá con tu DNI o correo y la app adapta la marca de tu gym.</div>
        </div>

        <div v-if="installPlatform === 'ios'" class="grid sm:grid-cols-3 gap-4 text-xs text-[#94A3B8]">
          <div class="bg-[#090D16] border border-[#263248] rounded-xl p-4"><strong class="text-white block mb-1">1. Abrí en Safari</strong>Importante: usá Safari (no el navegador de Instagram/WhatsApp).</div>
          <div class="bg-[#090D16] border border-[#263248] rounded-xl p-4"><strong class="text-white block mb-1">2. Compartir → Inicio</strong>Tocá el botón Compartir y elegí <em>"Agregar a inicio"</em>.</div>
          <div class="bg-[#090D16] border border-[#263248] rounded-xl p-4"><strong class="text-white block mb-1">3. Listo en tu pantalla</strong>Si escaneaste el QR de tu gym, ya queda con su logo y nombre.</div>
        </div>

        <div v-if="installPlatform === 'desktop'" class="grid sm:grid-cols-3 gap-4 text-xs text-[#94A3B8]">
          <div class="bg-[#090D16] border border-[#263248] rounded-xl p-4"><strong class="text-white block mb-1">1. Barra de direcciones</strong>Hacé clic en el ícono de instalar (<code class="text-[#06B6D4]">⊕</code>) a la derecha de la URL.</div>
          <div class="bg-[#090D16] border border-[#263248] rounded-xl p-4"><strong class="text-white block mb-1">2. Confirmá</strong>Presioná <em>"Instalar"</em> para abrirla como ventana independiente.</div>
          <div class="bg-[#090D16] border border-[#263248] rounded-xl p-4"><strong class="text-white block mb-1">3. Acceso rápido</strong>Probá los 3 perfiles de demo (Admin, Profe y Socio) en 1 clic.</div>
        </div>
      </div>
    </section>

    <!-- Footer -->
    <footer class="border-t border-[#263248] bg-[#090D16] py-8">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-[#64748B]">
        <div>
          <strong class="text-[#F8FAFC]">KineticOS</strong> · Plataforma Multi-Tenant para Gimnasios &amp; Entrenamiento
        </div>
        <div class="flex items-center gap-4">
          <button type="button" @click="goToTenantDemo" class="text-[#06B6D4] hover:underline cursor-pointer">
            Ir al portal de EN.MOVIMIENTO →
          </button>
          <button type="button" @click="openLoginModal('login')" class="text-[#94A3B8] hover:text-white cursor-pointer">
            Iniciar Sesión
          </button>
        </div>
      </div>
    </footer>
  </div>
</template>
