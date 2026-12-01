<script setup>
import { ref, watch } from 'vue';

const props = defineProps({
  exercise: {
    type: Object,
    default: null
  },
  getInjuryLabel: {
    type: Function,
    required: true
  }
});

const emit = defineEmits(['close']);

const activePhaseIdx = ref(0);

watch(() => props.exercise, () => {
  activePhaseIdx.value = 0;
});

const getMuscleFill = (keys) => {
  if (!props.exercise) return '#2B2B2B';
  const prim = props.exercise.primaryKeys || [];
  const sec = props.exercise.secondaryKeys || [];
  if (keys.some(k => prim.includes(k))) return '#FF6B00';
  if (keys.some(k => sec.includes(k))) return '#F59E0B';
  return '#2B2B2B';
};

const phaseLabel = (idx, total) => {
  if (total === 1) return 'Lámina Anatómica de Ejecución';
  if (idx === 0) return 'Fase 1: Posición Inicial';
  if (idx === total - 1) return `Fase ${idx + 1}: Activación / Final`;
  return `Fase ${idx + 1}: Transición Técnica`;
};
</script>

<template>
  <div
    v-if="exercise"
    @click.self="emit('close')"
    class="fixed inset-0 bg-black/90 backdrop-blur-sm z-[70] flex items-center justify-center p-3 sm:p-5 overflow-y-auto"
  >
    <div class="bg-[#141414] border border-[#2E2E2E] rounded-3xl max-w-2xl w-full p-5 sm:p-6 space-y-5 shadow-2xl animate-fadeIn my-auto">
      <!-- Header -->
      <div class="flex items-start justify-between gap-3 border-b border-[#252525] pb-3">
        <div>
          <span class="text-[10px] font-black uppercase tracking-widest text-[#FF6B00]">
            Secuencia Anatómica & Biomecánica
          </span>
          <h3 class="text-lg sm:text-xl font-black text-white mt-0.5">{{ exercise.name }}</h3>
        </div>
        <button
          type="button"
          @click="emit('close')"
          class="w-9 h-9 rounded-xl bg-[#222] text-gray-300 hover:text-white font-bold cursor-pointer shrink-0"
          aria-label="Cerrar modal"
        >
          ✕
        </button>
      </div>

      <!-- Visor Secuencial de Láminas Anatómicas (1, 2 o 3 fases) -->
      <div v-if="exercise.images && exercise.images.length" class="space-y-3">
        <div class="relative rounded-2xl overflow-hidden border border-[#FF6B00]/40 bg-[#121212] flex items-center justify-center">
          <img
            :src="exercise.images[activePhaseIdx] || exercise.images[0]"
            class="w-full max-h-72 object-contain"
            :alt="exercise.name"
          >
          <span class="absolute bottom-2.5 left-2.5 px-2.5 py-1 rounded-lg bg-black/85 text-[10px] font-bold text-[#FF6B00] border border-[#FF6B00]/40">
            {{ phaseLabel(activePhaseIdx, exercise.images.length) }}
          </span>
        </div>

        <!-- Selector de Fases cuando hay 2 o 3 láminas -->
        <div v-if="exercise.images.length > 1" class="grid gap-2" :class="exercise.images.length === 2 ? 'grid-cols-2' : 'grid-cols-3'">
          <button
            v-for="(img, idx) in exercise.images"
            :key="img"
            type="button"
            @click="activePhaseIdx = idx"
            :class="[
              'p-1.5 rounded-xl border-2 transition flex items-center gap-2 cursor-pointer text-left',
              activePhaseIdx === idx ? 'border-[#FF6B00] bg-[#1C1C1C]' : 'border-[#262626] bg-[#111] opacity-70 hover:opacity-100'
            ]"
          >
            <img :src="img" class="w-10 h-10 rounded-lg object-cover shrink-0 bg-[#121212]" alt="">
            <span class="text-[10px] font-bold text-white leading-tight">{{ phaseLabel(idx, exercise.images.length) }}</span>
          </button>
        </div>
      </div>

      <div v-else class="p-4 rounded-2xl bg-[#111] border border-[#262626] text-center text-xs text-gray-400">
        Lámina anatómica en postura en preparación para este ejercicio. Consultá el mapa muscular general debajo.
      </div>

      <!-- Mapa Anatómico SVG Dinámico + Músculos Activados -->
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 bg-[#101010] p-4 rounded-2xl border border-[#242424] items-center">
        <div class="flex items-center justify-center gap-4">
          <div class="text-center space-y-1">
            <svg viewBox="0 0 120 220" class="w-24 h-44 mx-auto">
              <circle cx="60" cy="20" r="13" fill="#262626" stroke="#444" stroke-width="1.5"/>
              <rect x="54" y="33" width="12" height="8" rx="3" :fill="getMuscleFill(['neck'])"/>
              <ellipse cx="32" cy="52" rx="11" ry="9" :fill="getMuscleFill(['shoulders'])"/>
              <ellipse cx="88" cy="52" rx="11" ry="9" :fill="getMuscleFill(['shoulders'])"/>
              <path d="M40 45 Q60 52 80 45 L78 66 Q60 70 42 66 Z" :fill="getMuscleFill(['chest'])"/>
              <rect x="22" y="62" width="10" height="26" rx="5" :fill="getMuscleFill(['biceps'])"/>
              <rect x="88" y="62" width="10" height="26" rx="5" :fill="getMuscleFill(['biceps'])"/>
              <rect x="20" y="90" width="9" height="26" rx="4" :fill="getMuscleFill(['forearms'])"/>
              <rect x="91" y="90" width="9" height="26" rx="4" :fill="getMuscleFill(['forearms'])"/>
              <rect x="46" y="70" width="28" height="42" rx="6" :fill="getMuscleFill(['abdominals'])"/>
              <rect x="40" y="114" width="16" height="14" rx="4" :fill="getMuscleFill(['abductors', 'adductors'])"/>
              <rect x="64" y="114" width="16" height="14" rx="4" :fill="getMuscleFill(['abductors', 'adductors'])"/>
              <rect x="40" y="128" width="17" height="44" rx="7" :fill="getMuscleFill(['quadriceps'])"/>
              <rect x="63" y="128" width="17" height="44" rx="7" :fill="getMuscleFill(['quadriceps'])"/>
              <rect x="42" y="175" width="13" height="36" rx="5" fill="#262626"/>
              <rect x="65" y="175" width="13" height="36" rx="5" fill="#262626"/>
            </svg>
            <span class="text-[9px] uppercase tracking-wider text-gray-500 font-bold block">Vista Frontal</span>
          </div>

          <div class="text-center space-y-1">
            <svg viewBox="0 0 120 220" class="w-24 h-44 mx-auto">
              <circle cx="60" cy="20" r="13" fill="#262626" stroke="#444" stroke-width="1.5"/>
              <path d="M44 36 L60 32 L76 36 L70 54 L50 54 Z" :fill="getMuscleFill(['traps'])"/>
              <ellipse cx="32" cy="52" rx="10" ry="8" :fill="getMuscleFill(['shoulders'])"/>
              <ellipse cx="88" cy="52" rx="10" ry="8" :fill="getMuscleFill(['shoulders'])"/>
              <path d="M40 50 L80 50 L74 84 L46 84 Z" :fill="getMuscleFill(['lats', 'middle back'])"/>
              <rect x="48" y="86" width="24" height="22" rx="5" :fill="getMuscleFill(['lower back'])"/>
              <rect x="22" y="62" width="10" height="26" rx="5" :fill="getMuscleFill(['triceps'])"/>
              <rect x="88" y="62" width="10" height="26" rx="5" :fill="getMuscleFill(['triceps'])"/>
              <rect x="20" y="90" width="9" height="26" rx="4" :fill="getMuscleFill(['forearms'])"/>
              <rect x="91" y="90" width="9" height="26" rx="4" :fill="getMuscleFill(['forearms'])"/>
              <ellipse cx="50" cy="118" rx="12" ry="11" :fill="getMuscleFill(['glutes'])"/>
              <ellipse cx="70" cy="118" rx="12" ry="11" :fill="getMuscleFill(['glutes'])"/>
              <rect x="40" y="132" width="17" height="38" rx="7" :fill="getMuscleFill(['hamstrings'])"/>
              <rect x="63" y="132" width="17" height="38" rx="7" :fill="getMuscleFill(['hamstrings'])"/>
              <ellipse cx="48" cy="188" rx="7" ry="16" :fill="getMuscleFill(['calves'])"/>
              <ellipse cx="72" cy="188" rx="7" ry="16" :fill="getMuscleFill(['calves'])"/>
            </svg>
            <span class="text-[9px] uppercase tracking-wider text-gray-500 font-bold block">Vista Posterior</span>
          </div>
        </div>

        <div class="space-y-3 text-xs">
          <div>
            <span class="text-[10px] font-black uppercase tracking-wider text-[#FF6B00] block mb-1">🔥 Músculos Principales</span>
            <div class="flex flex-wrap gap-1.5">
              <span v-for="m in (exercise.primaryMuscles || [])" :key="m" class="px-2.5 py-1 rounded-lg bg-[#FF6B00]/20 border border-[#FF6B00] text-[#FF6B00] font-bold text-[11px]">{{ m }}</span>
            </div>
          </div>
          <div v-if="exercise.secondaryMuscles && exercise.secondaryMuscles.length">
            <span class="text-[10px] font-black uppercase tracking-wider text-amber-400 block mb-1">⚡ Músculos Secundarios</span>
            <div class="flex flex-wrap gap-1.5">
              <span v-for="m in exercise.secondaryMuscles" :key="m" class="px-2 py-0.5 rounded-lg bg-amber-500/15 border border-amber-500/40 text-amber-300 font-semibold text-[11px]">{{ m }}</span>
            </div>
          </div>
          <div v-if="exercise.description" class="text-[11px] text-gray-300 leading-relaxed bg-[#161616] p-2.5 rounded-xl border border-[#262626]">
            {{ exercise.description }}
          </div>
          <div v-if="exercise.contraindications && exercise.contraindications.length" class="p-2.5 rounded-xl bg-rose-950/30 border border-rose-500/40 text-[11px] text-rose-200">
            <strong class="text-rose-300 block">⚠️ Contraindicaciones Clínicas:</strong>
            <span>Evitar si hay lesión en: {{ exercise.contraindications.map(c => getInjuryLabel(c)).join(', ') }}.</span>
            <span v-if="exercise.safeAlternative" class="block text-emerald-300 mt-0.5 font-semibold">Alternativa segura: {{ exercise.safeAlternative }}</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>
