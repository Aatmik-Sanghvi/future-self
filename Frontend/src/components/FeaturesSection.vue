<script setup>
import {
  MessageSquare,
  Target,
  ShieldAlert,
  Flame,
  Award,
  Mic
} from 'lucide-vue-next'
</script>

<template>
  <section class="features" id="features">
    <div class="container">
      <div class="features-header">
        <span class="section-label">What you get</span>
        <h2 class="section-title">
          Built to keep your long-term self in the room
        </h2>
        <p class="section-sub">
          Structured goals, fear mapping, and daily accountability in one place.
        </p>
      </div>

      <div class="features-grid">
        <div class="feature-card">
          <div class="feature-icon">
            <MessageSquare :size="18" :stroke-width="1.5" />
          </div>
          <div class="feature-title">Talk to your future self</div>
          <div class="feature-desc">
            A conversational partner grounded in your goals, fears, and
            personality so every reply stays personal.
          </div>
        </div>

        <div class="feature-card">
          <div class="feature-icon">
            <Target :size="18" :stroke-width="1.5" />
          </div>
          <div class="feature-title">Goal architecture</div>
          <div class="feature-desc">
            Break long-term ambitions into structured milestones with priority
            scoring and clear timeframes.
          </div>
        </div>

        <div class="feature-card">
          <div class="feature-icon">
            <ShieldAlert :size="18" :stroke-width="1.5" />
          </div>
          <div class="feature-title">Fear mapping</div>
          <div class="feature-desc">
            Name and categorize what holds you back so your future self can walk
            you through concrete responses.
          </div>
        </div>

        <div class="feature-card">
          <div class="feature-icon">
            <Flame :size="18" :stroke-width="1.5" />
          </div>
          <div class="feature-title">Identity building</div>
          <div class="feature-desc">
            Define the traits you want to practice — discipline, focus, calm —
            and reinforce them through daily missions.
          </div>
        </div>

        <div class="feature-card">
          <div class="feature-icon">
            <Award :size="18" :stroke-width="1.5" />
          </div>
          <div class="feature-title">Role model perspective</div>
          <div class="feature-desc">
            Shape your future self's mental models around thinkers and
            practitioners you respect.
          </div>
        </div>

        <div class="feature-card">
          <div class="feature-icon">
            <Mic :size="18" :stroke-width="1.5" />
          </div>
          <div class="feature-title">Voice &amp; tone</div>
          <div class="feature-desc">
            Choose how your future self speaks to you — supportive, strict,
            direct, or reflective.
          </div>
        </div>
      </div>
    </div>
  </section>
</template>

<style scoped></style>
