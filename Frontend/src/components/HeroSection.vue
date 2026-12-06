<script setup>
import { useAuthStore } from '@/stores/auth'
import { Compass, ArrowRight } from 'lucide-vue-next'

const auth = useAuthStore()

defineProps({
  register: {
    type: Function,
    required: true,
  },
  users: {
    type: [Number, String],
    default: 0,
  },
})
</script>

<template>
  <section class="hero">
    <div class="hero-inner">
      <div class="hero-copy">
        <span class="horizon-marker">+5y horizon</span>

        <h1 class="hero-h1">
          Meet your future self
        </h1>

        <p class="hero-sub">
          An AI trained on your goals, fears, and values — speaking with you
          like the version of yourself who already followed through.
        </p>

        <div v-if="!auth.isAuthenticated">
          <div class="hero-actions">
            <button @click="register" class="btn-hero">
              <span>Start Free</span>
              <ArrowRight :size="16" :stroke-width="1.5" />
            </button>
            <a href="#how" class="btn-hero-secondary">How it works</a>
          </div>
          <p class="hero-disclaimer">
            No credit card required · Free plan available
          </p>
        </div>
        <div v-else class="hero-actions">
          <router-link to="/chat" class="btn-hero">
            <span>Open Chat</span>
            <ArrowRight :size="16" :stroke-width="1.5" />
          </router-link>
          <router-link to="/missions" class="btn-hero-secondary">Today's Mission</router-link>
        </div>
      </div>

      <!-- Chat preview -->
      <div class="chat-preview">
        <div class="chat-header">
          <div class="chat-header-left">
            <div class="chat-avatar">
              <Compass :size="18" :stroke-width="1.5" />
            </div>
            <div>
              <div class="chat-name">Future Self</div>
              <div class="chat-status">
                <div class="chat-status-dot"></div>
                <span class="chat-status-text">2031 · Direct mode</span>
              </div>
            </div>
          </div>
          <span class="chat-horizon-tag">+5y</span>
        </div>

        <div class="chat-messages">
          <div class="chat-msg-user">
            <div class="bubble">I feel like I'm not making progress.</div>
          </div>
          <div class="chat-msg-ai">
            <div class="avatar-sm">
              <Compass :size="14" :stroke-width="1.5" />
            </div>
            <div class="bubble">
              I felt the exact same way at your stage. Progress rarely feels
              visible while you are laying the foundation.
              <span class="bubble-accent">
                What is one habit you kept this week even when it was inconvenient?
              </span>
            </div>
          </div>
          <div class="chat-prompts">
            <span class="chat-prompt">I feel lost</span>
            <span class="chat-prompt">Hold me accountable</span>
            <span class="chat-prompt">Clarify today's priority</span>
          </div>
        </div>
      </div>
    </div>
  </section>
</template>

<style scoped></style>
