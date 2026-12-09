<script setup>
import BrandLogo from '@/components/BrandLogo.vue'

defineProps({
  show: { type: Boolean, default: false },
  message: { type: String, default: 'Loading...' },
})
</script>

<template>
  <Transition name="page-loader-fade">
    <div v-if="show" class="page-loader-overlay" role="status" aria-live="polite">
      <div class="page-loader-card">
        <div class="page-loader-orb">
          <div class="page-loader-ring"></div>
          <div class="page-loader-logo">
            <BrandLogo size="28px" />
          </div>
        </div>
        <p v-if="message" class="page-loader-text">{{ message }}</p>
      </div>
    </div>
  </Transition>
</template>

<style scoped>
.page-loader-overlay {
  position: fixed;
  inset: 0;
  z-index: 9999;
  display: flex;
  align-items: center;
  justify-content: center;
  background: rgba(11, 7, 22, 0.86);
  backdrop-filter: blur(12px);
}

.page-loader-card {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 16px;
}

.page-loader-orb {
  position: relative;
  width: 68px;
  height: 68px;
  display: flex;
  align-items: center;
  justify-content: center;
}

.page-loader-ring {
  position: absolute;
  inset: 0;
  border-radius: 50%;
  border: 3px solid rgba(167, 139, 250, 0.16);
  border-top-color: #a78bfa;
  border-right-color: #fbbf24;
  animation: pageLoaderSpin 0.85s linear infinite;
}

.page-loader-logo {
  width: 48px;
  height: 48px;
  border-radius: 14px;
  background: rgba(124, 58, 237, 0.22);
  border: 1px solid rgba(167, 139, 250, 0.35);
  display: flex;
  align-items: center;
  justify-content: center;
  box-shadow: 0 0 24px rgba(124, 58, 237, 0.35);
}

.page-loader-text {
  margin: 0;
  font-size: 13.5px;
  font-weight: 600;
  letter-spacing: 0.02em;
  color: rgba(226, 232, 240, 0.85);
}

@keyframes pageLoaderSpin {
  to {
    transform: rotate(360deg);
  }
}

.page-loader-fade-enter-active,
.page-loader-fade-leave-active {
  transition: opacity 0.2s ease;
}

.page-loader-fade-enter-from,
.page-loader-fade-leave-to {
  opacity: 0;
}
</style>
