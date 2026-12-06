<script setup>
import { Compass } from 'lucide-vue-next'
</script>

<template>
  <footer>
    <div class="footer-logo">
      <Compass :size="16" :stroke-width="1.5" style="color: var(--accent);" />
      <span class="footer-logo-name">FutureSelf</span>
    </div>
    <div class="footer-links">
      <a href="/#features">Features</a>
      <a href="/#how">How it works</a>
      <a href="/#pricing">Pricing</a>
      <a href="/#faq">FAQ</a>
      <router-link to="/privacy-policy">Privacy</router-link>
      <router-link to="/terms-of-service">Terms</router-link>
      <router-link to="/contact">Contact</router-link>
    </div>
    <div class="footer-copy">© 2026 FutureSelf</div>
  </footer>
</template>

<style scoped></style>
