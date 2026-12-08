<script setup>
import BrandLogo from '@/components/BrandLogo.vue'
</script>

<template>
    <footer>
        <div class="footer-logo">
            <div class="footer-logo-icon">
                <BrandLogo size="78%" />
            </div>
            <span class="footer-logo-name">FutureSelf</span>
        </div>
        <div class="footer-links">
            <a href="/#features">Features</a>
            <a href="/#how-it-works">How It Works</a>
            <a href="/#pricing">Pricing</a>
            <a href="/#faq">FAQ</a>
            <router-link to="/privacy-policy">Privacy</router-link>
            <router-link to="/terms-of-service">Terms</router-link>
            <router-link to="/contact">Contact</router-link>
        </div>
        <div class="footer-copy">© 2026 FutureSelf. All rights reserved.</div>
    </footer>
</template>

<style scoped></style>