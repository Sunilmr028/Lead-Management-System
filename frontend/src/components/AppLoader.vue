<template>
  <div v-if="loading" class="flex flex-col items-center justify-center p-12 w-full min-h-[200px]">
    <div class="relative w-16 h-16">
      <!-- Outer ring -->
      <div class="absolute inset-0 rounded-full border-4 border-indigo-100"></div>
      <!-- Spinning ring -->
      <div class="absolute inset-0 rounded-full border-4 border-t-indigo-600 border-r-transparent border-b-transparent border-l-transparent animate-spin"></div>
      <!-- Pulsing center -->
      <div class="absolute inset-4 rounded-full bg-indigo-500/20 animate-pulse"></div>
    </div>
    <p v-if="text" class="mt-4 text-sm font-semibold text-gray-500 animate-pulse tracking-wide uppercase">{{ text }}</p>
  </div>
</template>

<script setup>
defineProps({
  loading: {
    type: Boolean,
    default: true
  },
  text: {
    type: String,
    default: 'Loading data...'
  }
})
</script>

<style scoped>
@keyframes spin {
  from { transform: rotate(0deg); }
  to { transform: rotate(360deg); }
}
.animate-spin {
  animation: spin 1s linear infinite;
}
</style>
