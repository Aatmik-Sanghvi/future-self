<script setup>
import { useId } from 'vue'

defineProps({
  size: {
    type: [Number, String],
    default: '100%'
  }
})

const uid = useId()
const futureGradId = `fs-future-${uid}`
const presentGradId = `fs-present-${uid}`
const horizonGradId = `fs-horizon-${uid}`
</script>

<template>
  <svg
    xmlns="http://www.w3.org/2000/svg"
    viewBox="0 0 64 64"
    :width="size"
    :height="size"
    fill="none"
    aria-hidden="true"
    class="brand-logo-svg"
  >
    <defs>
      <linearGradient :id="presentGradId" x1="12" y1="18" x2="30" y2="48" gradientUnits="userSpaceOnUse">
        <stop offset="0%" stop-color="#ddd6fe" stop-opacity="0.78" />
        <stop offset="100%" stop-color="#a78bfa" stop-opacity="0.48" />
      </linearGradient>

      <linearGradient :id="futureGradId" x1="30" y1="10" x2="52" y2="46" gradientUnits="userSpaceOnUse">
        <stop offset="0%" stop-color="#ffffff" />
        <stop offset="48%" stop-color="#fef08a" />
        <stop offset="100%" stop-color="#f59e0b" />
      </linearGradient>

      <linearGradient :id="horizonGradId" x1="10" y1="49" x2="54" y2="39" gradientUnits="userSpaceOnUse">
        <stop offset="0%" stop-color="#a78bfa" stop-opacity="0.45" />
        <stop offset="55%" stop-color="#fde68a" stop-opacity="0.85" />
        <stop offset="100%" stop-color="#f59e0b" stop-opacity="0.95" />
      </linearGradient>
    </defs>

    <!-- Present Self (grounded, looking forward) -->
    <circle cx="21" cy="23.5" r="5.5" :fill="`url(#${presentGradId})`" />
    <path
      d="M 11 44.5 C 11 36 15.4 31.8 21 31.8 C 26.6 31.8 31 36 31 44.5 Z"
      :fill="`url(#${presentGradId})`"
    />

    <!-- Future Self (elevated, luminous, stepping ahead) -->
    <circle cx="40.5" cy="16.5" r="6.5" :fill="`url(#${futureGradId})`" />
    <path
      d="M 27.5 41.5 C 27.5 31 33.2 26 40.5 26 C 47.8 26 53.5 31 53.5 41.5 Z"
      :fill="`url(#${futureGradId})`"
    />

    <!-- Rising Horizon Path connecting today to tomorrow -->
    <path
      d="M 10 50.5 Q 32 48.5 54 44"
      :stroke="`url(#${horizonGradId})`"
      stroke-width="2.8"
      stroke-linecap="round"
    />
  </svg>
</template>

<style scoped>
.brand-logo-svg {
  display: block;
  flex-shrink: 0;
}
</style>
