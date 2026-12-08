<script setup>
import { computed } from 'vue'
import { useAuthStore } from '@/stores/auth'
import BrandLogo from '@/components/BrandLogo.vue'

const auth = useAuthStore()

const props = defineProps({
  register: {
    type: Function,
    required: true,
  },
  users: {
    type: [Number, String],
    default: 0,
  },
})

// Format user count with comma separators, or fallback to 12,000 if not yet loaded or 0
const displayUsers = computed(() => {
  const count = Number(props.users)
  if (count && count > 0) {
    return count.toLocaleString()
  }
  return '0'
})
</script>

<template>
  <section class="hero">
    <div class="hero-orb hero-orb-1"></div>
    <div class="hero-orb hero-orb-2"></div>
    <div class="hero-orb hero-orb-3"></div>

    <div class="hero-badge">
      <span class="hero-badge-dot">●</span>
      Join {{ displayUsers }}+ users shaping their future
    </div>

    <h1 class="hero-h1 grad-text">
      Meet your future self.<br />
      <!-- <span class="grad-text">5 years from now.</span> -->
    </h1>

    <p class="hero-sub">
      An AI that knows your goals, fears, and dreams — and talks to you like the
      future version of yourself who already made it.
    </p>

    <div v-if="!auth.isAuthenticated">
      <div class="hero-form">
        <!-- <input class="hero-input" type="email" placeholder="Enter your email" /> -->
        <button @click="register" class="btn-hero">Start Free</button>
      </div>
      <p class="hero-disclaimer">
        No credit card required · Free plan available · Cancel anytime
      </p>
    </div>

    <!-- Chat preview -->
    <div class="chat-preview">
      <div class="chat-header">
        <div class="chat-avatar">
          <BrandLogo size="78%" />
        </div>
        <div>
          <div class="chat-name">Future Self</div>
          <div class="chat-status">
            <div class="chat-status-dot"></div>
            <span class="chat-status-text"></span>
          </div>
        </div>
      </div>
      <div class="chat-messages">
        <div class="chat-msg-user">
          <div class="bubble">I feel like I'm not making progress.</div>
        </div>
        <div class="chat-msg-ai">
          <div class="avatar-sm">
            <BrandLogo size="78%" />
          </div>
          <div class="bubble">
            I felt exactly the same at your stage. Here's what you're missing —
            progress isn't always visible. You've been building the foundation.
            <span class="bubble-accent">
              What's one thing you've improved at this month?</span
            >
          </div>
        </div>
        <div class="chat-prompts">
          <span class="chat-prompt">I feel lost</span>
          <span class="chat-prompt">Motivate me</span>
          <span class="chat-prompt">Calm my anxiety</span>
        </div>
      </div>
    </div>
  </section>
</template>

<style scoped></style>
