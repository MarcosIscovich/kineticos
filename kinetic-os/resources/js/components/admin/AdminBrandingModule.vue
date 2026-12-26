<script setup>
import { ref, computed, watch, onMounted, inject } from 'vue';
import QRCode from 'qrcode';

const {
  activeTenant,
  applyTenantTheme,
  apiToken,
  apiUrl,
  showSweetAlert
} = inject('appState');

const isSavingBranding = ref(false);
const qrDataUrl = ref('');

const brandingForm = ref({
  brand_name: activeTenant.value?.brand_name || 'EN.MOVIMIENTO',
  primary_color: activeTenant.value?.primary_color || '#FF6B00',
  bg_color: activeTenant.value?.bg_color || '#000000',
  surface_color: activeTenant.value?.surface_color || '#141414',
  accent_color: activeTenant.value?.accent_color || '#10B981',
  logo_url: activeTenant.value?.logo_url || '/images/logoEnMovimientoV2.png',
  has_public_landing: activeTenant.value?.has_public_landing ?? true,
  ai_injury_suggestions_enabled: activeTenant.value?.ai_injury_suggestions_enabled ?? true,
});

const tenantSlug = computed(() => activeTenant.value?.slug || 'en-movimiento');
const gymDirectUrl = computed(() => {
  const origin = typeof window !== 'undefined' ? window.location.origin : 'https://enmovimiento-gym.netlify.app';
  return `${origin}/?tenant=${tenantSlug.value}&mode=pwa`;
});
const manifestPreviewUrl = computed(() => apiUrl(`/api/v1/tenants/${tenantSlug.value}/manifest.webmanifest`));

const generateQr = async () => {
  try {
    qrDataUrl.value = await QRCode.toDataURL(gymDirectUrl.value, {
      width: 320,
      margin: 2,
      color: {
        dark: '#090D16',
        light: '#FFFFFF',
      },
    });
  } catch (e) {
    qrDataUrl.value = '';
  }
};

watch(gymDirectUrl, generateQr);
watch(activeTenant, (val) => {
  if (!val) return;
  brandingForm.value = {
    brand_name: val.brand_name || brandingForm.value.brand_name,
    primary_color: val.primary_color || '#FF6B00',
    bg_color: val.bg_color || '#000000',
    surface_color: val.surface_color || '#141414',
    accent_color: val.accent_color || '#10B981',
    logo_url: val.logo_url || '/images/logoEnMovimientoV2.png',
    has_public_landing: val.has_public_landing ?? true,
    ai_injury_suggestions_enabled: val.ai_injury_suggestions_enabled ?? true,
  };
}, { deep: true });

onMounted(generateQr);

const applyPreset = (preset) => {
  if (preset === 'enmovimiento') {
    brandingForm.value.primary_color = '#FF6B00';
    brandingForm.value.bg_color = '#000000';
    brandingForm.value.surface_color = '#141414';
    brandingForm.value.accent_color = '#10B981';
  } else if (preset === 'kineticos') {
    brandingForm.value.primary_color = '#06B6D4';
    brandingForm.value.bg_color = '#090D16';
    brandingForm.value.surface_color = '#111827';
    brandingForm.value.accent_color = '#10B981';
  } else {
    brandingForm.value.primary_color = '#10B981';
    brandingForm.value.bg_color = '#0B1310';
    brandingForm.value.surface_color = '#13201B';
    brandingForm.value.accent_color = '#38BDF8';
  }
};

const handleLogoFileChange = (event) => {
  const file = event.target.files?.[0];
  if (!file) return;
  const reader = new FileReader();
  reader.onload = (e) => {
    const img = new Image();
    img.onload = () => {
      const canvas = document.createElement('canvas');
      canvas.width = 192;
      canvas.height = 192;
      const ctx = canvas.getContext('2d');
      ctx.clearRect(0, 0, 192, 192);
      const scale = Math.min(192 / img.width, 192 / img.height);
      const w = img.width * scale;
      const h = img.height * scale;
      ctx.drawImage(img, (192 - w) / 2, (192 - h) / 2, w, h);
      brandingForm.value.logo_url = canvas.toDataURL('image/png', 0.9);
    };
    img.src = e.target.result;
  };
  reader.readAsDataURL(file);
};

const saveBranding = async () => {
  if (isSavingBranding.value) return;
  isSavingBranding.value = true;
  try {
    if (apiToken.value) {
      const resp = await fetch(apiUrl('/api/v1/admin/tenant/branding'), {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
          'Authorization': 'Bearer ' + apiToken.value,
        },
        body: JSON.stringify(brandingForm.value),
      });
      const data = await resp.json().catch(() => ({}));
      if (!resp.ok) {
        const firstErr = data?.errors ? Object.values(data.errors).flat()[0] : null;
        showSweetAlert('Error al guardar identidad', firstErr || data.message || 'No se pudo actualizar.', 'error');
        return;
      }
      if (data.tenant) {
        activeTenant.value = { ...activeTenant.value, ...data.tenant };
        applyTenantTheme(activeTenant.value);
        showSweetAlert('¡Identidad Guardada!', 'Los colores y el logo del gimnasio ya quedaron guardados en Supabase.', 'success');
        return;
      }
    }

    activeTenant.value = { ...activeTenant.value, ...brandingForm.value };
    applyTenantTheme(activeTenant.value);
    showSweetAlert('Identidad Aplicada (Local)', 'Se aplicaron los colores en esta sesión.', 'info');
  } finally {
    isSavingBranding.value = false;
  }
};

const downloadQrPng = () => {
  if (!qrDataUrl.value) return;
  const a = document.createElement('a');
  a.href = qrDataUrl.value;
  a.download = `QR-${tenantSlug.value}-KineticOS.png`;
  a.click();
};

const copyDirectUrl = async () => {
  try {
    await navigator.clipboard.writeText(gymDirectUrl.value);
    showSweetAlert('Enlace copiado', gymDirectUrl.value, 'success');
  } catch {
    showSweetAlert('Enlace del gimnasio', gymDirectUrl.value, 'info');
  }
};
</script>

<template>
  <div class="space-y-6 animate-fadeIn">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-[#222] pb-4">
      <div>
        <h2 class="text-xl sm:text-2xl font-black text-white">Identidad Visual del Gimnasio &amp; QR</h2>
        <p class="text-xs text-gray-400">Personalizá los colores y el logo que ven tus alumnos al iniciar sesión, separados de la marca base KineticOS.</p>
      </div>
      <div class="flex flex-wrap gap-2">
        <button type="button" @click="applyPreset('enmovimiento')" class="px-3 py-1.5 rounded-lg bg-[#1A1A1A] border border-orange-500/40 text-[11px] font-bold text-[#FF6B00] cursor-pointer">Preset EN.MOVIMIENTO</button>
        <button type="button" @click="applyPreset('kineticos')" class="px-3 py-1.5 rounded-lg bg-[#1A1A1A] border border-cyan-500/40 text-[11px] font-bold text-cyan-400 cursor-pointer">Preset KineticOS</button>
        <button type="button" @click="applyPreset('studio')" class="px-3 py-1.5 rounded-lg bg-[#1A1A1A] border border-emerald-500/40 text-[11px] font-bold text-emerald-400 cursor-pointer">Preset Esmeralda</button>
      </div>
    </div>

    <div class="grid lg:grid-cols-12 gap-6">
      <!-- Formulario Colores y Logo -->
      <div class="lg:col-span-7 bg-[#141414] border border-[#242424] rounded-2xl p-5 space-y-4">
        <div>
          <label class="block text-xs font-bold text-gray-300 uppercase mb-1">Nombre Comercial del Gimnasio</label>
          <input v-model="brandingForm.brand_name" type="text" class="w-full bg-[#1C1C1C] border border-[#2E2E2E] rounded-xl px-3 py-2 text-sm text-white">
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
          <div class="bg-[#1A1A1A] p-3 rounded-xl border border-[#2A2A2A]">
            <label class="block text-[10px] font-bold text-gray-400 uppercase mb-1.5">Color Primario</label>
            <div class="flex items-center gap-2">
              <input v-model="brandingForm.primary_color" type="color" class="w-8 h-8 rounded cursor-pointer bg-transparent border-0">
              <span class="text-xs font-mono text-white">{{ brandingForm.primary_color }}</span>
            </div>
          </div>
          <div class="bg-[#1A1A1A] p-3 rounded-xl border border-[#2A2A2A]">
            <label class="block text-[10px] font-bold text-gray-400 uppercase mb-1.5">Fondo App</label>
            <div class="flex items-center gap-2">
              <input v-model="brandingForm.bg_color" type="color" class="w-8 h-8 rounded cursor-pointer bg-transparent border-0">
              <span class="text-xs font-mono text-white">{{ brandingForm.bg_color }}</span>
            </div>
          </div>
          <div class="bg-[#1A1A1A] p-3 rounded-xl border border-[#2A2A2A]">
            <label class="block text-[10px] font-bold text-gray-400 uppercase mb-1.5">Tarjetas</label>
            <div class="flex items-center gap-2">
              <input v-model="brandingForm.surface_color" type="color" class="w-8 h-8 rounded cursor-pointer bg-transparent border-0">
              <span class="text-xs font-mono text-white">{{ brandingForm.surface_color }}</span>
            </div>
          </div>
          <div class="bg-[#1A1A1A] p-3 rounded-xl border border-[#2A2A2A]">
            <label class="block text-[10px] font-bold text-gray-400 uppercase mb-1.5">Acento / Estado</label>
            <div class="flex items-center gap-2">
              <input v-model="brandingForm.accent_color" type="color" class="w-8 h-8 rounded cursor-pointer bg-transparent border-0">
              <span class="text-xs font-mono text-white">{{ brandingForm.accent_color }}</span>
            </div>
          </div>
        </div>

        <div class="bg-[#1A1A1A] p-4 rounded-xl border border-[#2A2A2A] flex flex-col sm:flex-row items-center gap-4">
          <img
            v-if="brandingForm.logo_url"
            :src="brandingForm.logo_url"
            alt="Logo del gimnasio"
            class="w-16 h-16 rounded-xl object-contain bg-black/50 border border-[#333] p-1 shrink-0"
          >
          <div class="flex-1 w-full space-y-2">
            <label class="block text-xs font-bold text-gray-300 uppercase">Logo del Gimnasio (para la App e Ícono PWA)</label>
            <input type="file" accept="image/*" @change="handleLogoFileChange" class="block w-full text-xs text-gray-400 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-[#262626] file:text-white hover:file:bg-[#333] cursor-pointer">
            <input v-model="brandingForm.logo_url" type="text" placeholder="O pegá la URL del logo (/images/...)" class="w-full bg-[#121212] border border-[#2E2E2E] rounded-lg px-2.5 py-1.5 text-[11px] font-mono text-gray-300">
          </div>
        </div>

        <div class="grid sm:grid-cols-2 gap-3 text-xs">
          <label class="flex items-center gap-2.5 p-3 rounded-xl bg-[#1A1A1A] border border-[#2A2A2A] cursor-pointer">
            <input v-model="brandingForm.ai_injury_suggestions_enabled" type="checkbox" class="accent-emerald-500">
            <span class="text-gray-200 font-semibold">Activar sugerencias IA si un alumno declara lesión</span>
          </label>
          <label class="flex items-center gap-2.5 p-3 rounded-xl bg-[#1A1A1A] border border-[#2A2A2A] cursor-pointer">
            <input v-model="brandingForm.has_public_landing" type="checkbox" class="accent-cyan-500">
            <span class="text-gray-200 font-semibold">Mostrar Landing web pública del gimnasio</span>
          </label>
        </div>

        <button
          type="button"
          :disabled="isSavingBranding"
          @click="saveBranding"
          class="w-full py-3 rounded-xl bg-[#FF6B00] hover:bg-orange-500 disabled:opacity-50 text-black font-black text-sm transition cursor-pointer"
        >
          {{ isSavingBranding ? 'Guardando en Supabase...' : 'Guardar Identidad en Base de Datos' }}
        </button>
      </div>

      <!-- Generador de QR Fijo por Gimnasio -->
      <div class="lg:col-span-5 bg-[#141414] border border-[#242424] rounded-2xl p-5 flex flex-col items-center text-center space-y-4">
        <div class="w-full text-left">
          <span class="text-[10px] font-mono uppercase tracking-wider text-cyan-400">QR Fijo para Recepción</span>
          <h3 class="text-base font-bold text-white">Instalación directa con tu marca</h3>
          <p class="text-xs text-gray-400 mt-1">Al escanear este QR, el alumno instala la app con el nombre y logo de <strong>{{ brandingForm.brand_name }}</strong>.</p>
        </div>

        <div class="bg-white p-4 rounded-2xl shadow-lg">
          <img v-if="qrDataUrl" :src="qrDataUrl" alt="QR del gimnasio" class="w-48 h-48 object-contain">
        </div>

        <div class="w-full bg-[#1C1C1C] border border-[#2A2A2A] rounded-xl p-2.5 text-[11px] font-mono text-gray-300 break-all">
          {{ gymDirectUrl }}
        </div>

        <div class="grid grid-cols-2 gap-2 w-full">
          <button type="button" @click="downloadQrPng" class="py-2.5 rounded-xl bg-cyan-500 hover:bg-cyan-400 text-[#090D16] font-extrabold text-xs transition cursor-pointer">
            ⬇ Descargar QR (PNG)
          </button>
          <button type="button" @click="copyDirectUrl" class="py-2.5 rounded-xl bg-[#1F1F1F] hover:bg-[#2A2A2A] border border-[#333] text-white font-bold text-xs transition cursor-pointer">
            Copiar Enlace
          </button>
        </div>

        <a :href="manifestPreviewUrl" target="_blank" class="text-[11px] text-cyan-400 hover:underline font-mono">
          Ver manifest.webmanifest dinámico →
        </a>
      </div>
    </div>
  </div>
</template>
