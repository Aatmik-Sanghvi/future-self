<script setup>
import { useAuthStore } from '@/stores/auth'
import { ArrowRight } from 'lucide-vue-next'

const auth = useAuthStore()

defineProps({
  register: {
    type: Function,
    required: true
  }
})
</script>

<template>
  <section class="cta-section">
    <span class="horizon-marker">Begin today</span>
    <h2 class="cta-h2">
      Your future self is already waiting
    </h2>
    <p class="cta-sub">Write down where you want to go, and start the conversation.</p>
    <div v-if="!auth.isAuthenticated">
      <router-link to="/register" class="btn-cta">
        <span class="btn-cta-link">
          <span>Start Your Journey Free</span>
          <ArrowRight :size="16" :stroke-width="1.5" />
        </span>
      </router-link>
      <p class="cta-note">No credit card · Free plan available</p>
    </div>
  </section>
</template>

<style scoped></style>
