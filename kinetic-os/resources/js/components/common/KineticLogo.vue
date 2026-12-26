<script setup>
defineProps({
  collapsed: {
    type: Boolean,
    default: false,
  },
  showText: {
    type: Boolean,
    default: true,
  },
});
</script>

<template>
  <div class="inline-flex items-center gap-2.5 min-w-0 select-none">
    <img
      src="/logo-kineticos.png"
      alt="KineticOS"
      class="w-8 h-8 sm:w-9 sm:h-9 rounded-xl object-contain bg-[#13111C] border border-[#2E2844] p-1 shrink-0"
    >
    <span
      v-if="!collapsed && showText"
      class="font-display font-bold text-base sm:text-lg tracking-tight truncate"
    >
      <span class="text-[#F5F3FF]">Kinetic</span><span class="text-[#8B5CF6]">OS</span>
    </span>
  </div>
</template>
