<script setup>
import { ref } from 'vue'
import { Plus, Minus } from 'lucide-vue-next'

const faqs = ref([
  {
    question: "What is FutureSelf and how does it work?",
    answer: "FutureSelf builds a conversational model grounded in your long-term goals, personal values, and current obstacles — 5 to 10 years ahead — so you can talk through decisions with perspective and accountability.",
    open: false
  },
  {
    question: "Is FutureSelf free to use?",
    answer: "FutureSelf offers a free tier with onboarding, goal mapping, and daily chat sessions. Pro adds daily missions and goal momentum tracking, with a 7-day free trial.",
    open: false
  },
  {
    question: "How does talking to your future self help with goals?",
    answer: "Prospective reflection clarifies what actually matters today, reduces friction around short-term fears, and connects long-term identity to daily habits.",
    open: false
  },
  {
    question: "Is my goal data and chat history private?",
    answer: "Your goals, fear maps, and chat history are stored privately with encryption. We never sell your personal data or use your conversations to train public models.",
    open: false
  },
  {
    question: "Can I customize the tone of my Future Self?",
    answer: "You can set your Future Self's coaching style — supportive, strict, direct, or modeled after thinkers and practitioners you admire.",
    open: false
  }
])

const toggleFaq = (index) => {
  faqs.value[index].open = !faqs.value[index].open
}
</script>

<template>
  <section class="faq-section" id="faq">
    <div class="container">
      <div class="faq-header">
        <span class="section-label">Questions</span>
        <h2 class="section-title">Frequently asked questions</h2>
        <p class="section-sub">
          Everything you need to know about connecting with your future self.
        </p>
      </div>

      <div class="faq-grid">
        <button
          v-for="(faq, index) in faqs"
          :key="index"
          type="button"
          class="faq-card"
          :class="{ active: faq.open }"
          @click="toggleFaq(index)"
        >
          <div class="faq-question">
            <h3>{{ faq.question }}</h3>
            <span class="faq-icon">
              <Minus v-if="faq.open" :size="16" :stroke-width="1.5" />
              <Plus v-else :size="16" :stroke-width="1.5" />
            </span>
          </div>
          <div v-show="faq.open" class="faq-answer">
            <p>{{ faq.answer }}</p>
          </div>
        </button>
      </div>
    </div>
  </section>
</template>

<style scoped>
.faq-section {
  padding: 96px 0;
}

.container {
  max-width: 760px;
  margin: 0 auto;
}

.faq-header {
  text-align: center;
  margin-bottom: 48px;
}

.faq-grid {
  display: flex;
  flex-direction: column;
  gap: 12px;
}

.faq-card {
  width: 100%;
  text-align: left;
  background: var(--bg-card);
  border: 1px solid var(--border);
  border-radius: 14px;
  padding: 20px 24px;
  cursor: pointer;
  transition: background-color 150ms var(--ease), border-color 150ms var(--ease);
}

.faq-card:hover {
  background: var(--bg-raised);
  border-color: var(--border-strong);
}

.faq-card.active {
  border-color: var(--accent-border);
}

.faq-question {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 16px;
}

.faq-question h3 {
  font-size: 16px;
  font-weight: 500;
  color: var(--text);
  margin: 0;
  line-height: 1.4;
}

.faq-icon {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  color: var(--text-muted);
  flex-shrink: 0;
}

.faq-card.active .faq-icon {
  color: var(--accent);
}

.faq-answer {
  margin-top: 12px;
  padding-top: 12px;
  border-top: 1px solid var(--border);
}

.faq-answer p {
  font-size: 14px;
  line-height: 1.65;
  color: var(--text-secondary);
  margin: 0;
}

@media (max-width: 640px) {
  .faq-section {
    padding: 64px 0;
  }
  .faq-card {
    padding: 16px 20px;
  }
}
</style>
