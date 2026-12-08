<script setup>
import BrandLogo from '@/components/BrandLogo.vue'
</script>

<template>
  <section class="features" id="features">
    <div class="container">
      <div class="features-header">
        <span class="section-label">What You Get</span>
        <h2 class="section-title">
          Everything your future self needs<br />to guide you forward
        </h2>
        <p class="section-sub">
          Built for people serious about becoming who they're meant to be.
        </p>
      </div>
      <div class="features-grid">
        <div
          class="feature-card"
          style="
            background: linear-gradient(
              135deg,
              rgba(167, 139, 250, 0.1),
              rgba(255, 255, 255, 0.02)
            );
            border: 1px solid rgba(167, 139, 250, 0.18);
          "
        >
          <div
            class="feature-icon"
            style="
              background: rgba(167, 139, 250, 0.15);
              border: 1px solid rgba(167, 139, 250, 0.25);
            "
          >
            <BrandLogo size="72%" />
          </div>
          <div class="feature-title">Talk to Your Future Self</div>
          <div class="feature-desc">
            An AI version of you — trained on your goals, fears,
            and personality. Real conversations that feel personal.
          </div>
        </div>

        <div
          class="feature-card"
          style="
            background: linear-gradient(
              135deg,
              rgba(52, 211, 153, 0.08),
              rgba(255, 255, 255, 0.02)
            );
            border: 1px solid rgba(52, 211, 153, 0.15);
          "
        >
          <div
            class="feature-icon"
            style="
              background: rgba(52, 211, 153, 0.12);
              border: 1px solid rgba(52, 211, 153, 0.2);
            "
          >
            🎯
          </div>
          <div class="feature-title">Goal Architecture</div>
          <div class="feature-desc">
            Break down your biggest ambitions into clear, structured milestones
            with priority scoring and timeframes.
          </div>
        </div>

        <div
          class="feature-card"
          style="
            background: linear-gradient(
              135deg,
              rgba(244, 114, 182, 0.08),
              rgba(255, 255, 255, 0.02)
            );
            border: 1px solid rgba(244, 114, 182, 0.15);
          "
        >
          <div
            class="feature-icon"
            style="
              background: rgba(244, 114, 182, 0.12);
              border: 1px solid rgba(244, 114, 182, 0.2);
            "
          >
            🧠
          </div>
          <div class="feature-title">Fear Mapping</div>
          <div class="feature-desc">
            Identify and categorize what's holding you back. Your Future Self
            has already overcome every one of them.
          </div>
        </div>

        <div
          class="feature-card"
          style="
            background: linear-gradient(
              135deg,
              rgba(251, 146, 60, 0.08),
              rgba(255, 255, 255, 0.02)
            );
            border: 1px solid rgba(251, 146, 60, 0.15);
          "
        >
          <div
            class="feature-icon"
            style="
              background: rgba(251, 146, 60, 0.12);
              border: 1px solid rgba(251, 146, 60, 0.2);
            "
          >
            🔥
          </div>
          <div class="feature-title">Identity Building</div>
          <div class="feature-desc">
            Define the traits you want to embody. Confidence, discipline, focus
            — your AI reinforces them daily.
          </div>
        </div>

        <div
          class="feature-card"
          style="
            background: linear-gradient(
              135deg,
              rgba(96, 165, 250, 0.08),
              rgba(255, 255, 255, 0.02)
            );
            border: 1px solid rgba(96, 165, 250, 0.15);
          "
        >
          <div
            class="feature-icon"
            style="
              background: rgba(96, 165, 250, 0.12);
              border: 1px solid rgba(96, 165, 250, 0.2);
            "
          >
            🏆
          </div>
          <div class="feature-title">Role Model Wisdom</div>
          <div class="feature-desc">
            Your Future Self channels the mindset of the people you admire most
            — Kobe, Goggins, Aurelius.
          </div>
        </div>

        <div
          class="feature-card"
          style="
            background: linear-gradient(
              135deg,
              rgba(251, 191, 36, 0.08),
              rgba(255, 255, 255, 0.02)
            );
            border: 1px solid rgba(251, 191, 36, 0.15);
          "
        >
          <div
            class="feature-icon"
            style="
              background: rgba(251, 191, 36, 0.12);
              border: 1px solid rgba(251, 191, 36, 0.2);
            "
          >
            🎙️
          </div>
          <div class="feature-title">Voice &amp; Tone</div>
          <div class="feature-desc">
            Choose how your Future Self speaks to you — supportive, strict,
            motivational, or friendly.
          </div>
        </div>
      </div>
    </div>
  </section>
</template>

<style scoped></style>
