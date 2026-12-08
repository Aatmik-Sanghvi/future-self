<script setup>
import { ref, computed, watch, onMounted, onBeforeUnmount } from 'vue'
import { useAuthStore } from '@/stores/auth'
import { useThemeStore } from '@/stores/theme'
import { useRouter, useRoute } from 'vue-router'
import FeedbackModal from '@/components/FeedbackModal.vue'
import ContactModal from '@/components/ContactModal.vue'
import feedbackService from '@/services/feedbackService'

const auth = useAuthStore()
const themeStore = useThemeStore()
const router = useRouter()
const route = useRoute()
const dropdownOpen = ref(false)
const dropdownRef = ref(null)
const menuOpen = ref(false)

// Modals state
const showFeedbackModal = ref(false)
const showContactModal = ref(false)
const existingFeedback = ref(null)
const feedbackStatusLoaded = ref(false)

const userInitials = computed(() => {
  if (!auth.user?.name) return '?'
  return auth.user.name
    .split(' ')
    .map(w => w[0])
    .join('')
    .toUpperCase()
    .slice(0, 2)
})

function toggleDropdown() {
  dropdownOpen.value = !dropdownOpen.value
}

function closeDropdown(e) {
  if (dropdownRef.value && !dropdownRef.value.contains(e.target)) {
    dropdownOpen.value = false
  }
}

function toggleMobileMenu() {
  menuOpen.value = !menuOpen.value
}

function closeMobileMenu() {
  menuOpen.value = false
}

// Lock body scroll when mobile menu is open
watch(menuOpen, (val) => {
  document.body.style.overflow = val ? 'hidden' : ''
})

async function openFeedbackModal() {
  dropdownOpen.value = false
  closeMobileMenu()
  if (auth.isAuthenticated && !feedbackStatusLoaded.value) {
    try {
      const res = await feedbackService.getFeedbackStatus()
      existingFeedback.value = res.data?.data?.feedback || null
      feedbackStatusLoaded.value = true
    } catch (e) {
      console.error('Failed to load feedback status', e)
    }
  }
  showFeedbackModal.value = true
}

function onFeedbackSubmitted(savedData) {
  existingFeedback.value = savedData
  showFeedbackModal.value = false
  if (auth.toastMessage) {
    auth.toastMessage('Feedback saved successfully. Thank you! ❤️', 'success')
  }
}

function openContactModal() {
  dropdownOpen.value = false
  closeMobileMenu()
  showContactModal.value = true
}

async function handleLogout() {
  dropdownOpen.value = false
  closeMobileMenu()
  await auth.logout()
  router.push({ name: 'Login' })
}

function navigateTo(routePath) {
  dropdownOpen.value = false
  closeMobileMenu()
  router.push(routePath)
}

onMounted(() => {
  document.addEventListener('click', closeDropdown)
})

onBeforeUnmount(() => {
  document.removeEventListener('click', closeDropdown)
  document.body.style.overflow = ''
})
</script>

<template>
  <nav>
    <div class="nav-logo">
      <router-link to="/" class="nav-logo-link">
        <div class="nav-logo-icon">✨</div>
        <span class="nav-logo-name">Future Self</span>
      </router-link>
    </div>

    <div class="nav-links">
      <template v-if="!auth.isAuthenticated || route.path === '/'">
        <a href="/#features">Features</a>
        <a href="/#how">How It Works</a>
        <a href="/#testimonials">Testimonials</a>
        <a href="/#pricing">Pricing</a>
        <a href="/#faq">FAQ</a>
        <router-link to="/contact">Contact</router-link>
      </template>
      <div v-if="auth.isAuthenticated" class="nav-auth-links-group">
        <router-link to="/missions" class="nav-mission-btn" id="nav-missions-link">⚡ Missions</router-link>
        <router-link to="/goals" class="nav-goal-btn" id="nav-goals-link">🎯 Goal Tracking</router-link>
        <router-link to="/chat" class="nav-chat-btn" id="nav-chat-link">💬 Chat</router-link>
      </div>
    </div>

    <!-- Unauthenticated actions -->
    <div class="nav-actions" v-if="!auth.isAuthenticated">
      <!-- Theme Toggle Button -->
      <button
        type="button"
        class="nav-theme-toggle"
        @click="themeStore.setTheme(themeStore.activeTheme === 'light' ? 'dark' : 'light')"
        :title="themeStore.activeTheme === 'light' ? 'Switch to Dark Mode' : 'Switch to Light Mode'"
        aria-label="Toggle theme"
        id="nav-theme-toggle-guest"
      >
        <svg v-if="themeStore.activeTheme === 'dark'" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <circle cx="12" cy="12" r="5"></circle>
          <line x1="12" y1="1" x2="12" y2="3"></line>
          <line x1="12" y1="21" x2="12" y2="23"></line>
          <line x1="4.22" y1="4.22" x2="5.64" y2="5.64"></line>
          <line x1="18.36" y1="18.36" x2="19.78" y2="19.78"></line>
          <line x1="1" y1="12" x2="3" y2="12"></line>
          <line x1="21" y1="12" x2="23" y2="12"></line>
          <line x1="4.22" y1="19.78" x2="5.64" y2="18.36"></line>
          <line x1="18.36" y1="5.64" x2="19.78" y2="4.22"></line>
        </svg>
        <svg v-else xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path>
        </svg>
      </button>

      <router-link to="/login" class="btn-secondary">Login</router-link>
      <router-link to="/register" class="btn-primary">Start Free</router-link>

      <!-- Mobile hamburger -->
      <button class="nav-mobile-toggle" @click="toggleMobileMenu" type="button" aria-label="Open menu">
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/>
        </svg>
      </button>
    </div>

    <!-- Authenticated: user dropdown -->
    <div class="nav-actions" v-else>
      <!-- Theme Toggle Button -->
      <button
        type="button"
        class="nav-theme-toggle"
        @click="themeStore.setTheme(themeStore.activeTheme === 'light' ? 'dark' : 'light')"
        :title="themeStore.activeTheme === 'light' ? 'Switch to Dark Mode' : 'Switch to Light Mode'"
        aria-label="Toggle theme"
        id="nav-theme-toggle-auth"
      >
        <svg v-if="themeStore.activeTheme === 'dark'" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <circle cx="12" cy="12" r="5"></circle>
          <line x1="12" y1="1" x2="12" y2="3"></line>
          <line x1="12" y1="21" x2="12" y2="23"></line>
          <line x1="4.22" y1="4.22" x2="5.64" y2="5.64"></line>
          <line x1="18.36" y1="18.36" x2="19.78" y2="19.78"></line>
          <line x1="1" y1="12" x2="3" y2="12"></line>
          <line x1="21" y1="12" x2="23" y2="12"></line>
          <line x1="4.22" y1="19.78" x2="5.64" y2="18.36"></line>
          <line x1="18.36" y1="5.64" x2="19.78" y2="4.22"></line>
        </svg>
        <svg v-else xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path>
        </svg>
      </button>

      <!-- Streak Badge -->
      <div
        class="nav-streak-badge"
        :title="`Daily Streak: ${auth.dailyStreak} day(s)`"
        id="nav-daily-streak"
        v-if="auth.dailyStreak > 0"
      >
        <span class="streak-flame-wrapper">
          <span class="streak-flame-icon">🔥</span>
          <span class="streak-glow"></span>
        </span>
        <span class="streak-number">{{ auth.dailyStreak }}</span>
        <span class="streak-unit">day{{ auth.dailyStreak === 1 ? '' : 's' }}</span>
      </div>

      <!-- Mobile hamburger (authenticated) -->
      <button class="nav-mobile-toggle" @click="toggleMobileMenu" type="button" aria-label="Open menu">
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/>
        </svg>
      </button>

      <div class="nav-user-dropdown" ref="dropdownRef">
        <button
          class="nav-user-avatar"
          @click="toggleDropdown"
          id="nav-user-avatar"
          type="button"
        >
          <img v-if="auth.user?.profile_image" :src="auth.user.profile_image" class="profile-image"> 
          <span v-else>{{ userInitials }}</span>
        </button>

        <Transition name="dropdown-fade">
          <div v-if="dropdownOpen" class="nav-dropdown-menu" id="nav-dropdown-menu">
            <div class="nav-dropdown-header">
              <img v-if="auth.user?.profile_image" :src="auth.user.profile_image" class="profile-image"> 
              <div class="nav-dropdown-user-avatar" v-else>{{ userInitials }}</div>
              <div class="nav-dropdown-user-info">
                <div class="nav-dropdown-user-name">{{ auth.user?.name || 'User' }}</div>
                <div class="nav-dropdown-user-email">{{ auth.user?.email || '' }}</div>
                <div class="nav-dropdown-streak-tag" v-if="auth.dailyStreak > 0">
                  <span class="streak-mini-flame">🔥</span>
                  <span><strong>{{ auth.dailyStreak }}</strong> Day Streak</span>
                </div>
              </div>
            </div>

            <div class="nav-dropdown-divider"></div>

            <button class="nav-dropdown-item" @click="navigateTo('/edit-profile')" id="dropdown-profile">
              <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>
              </svg>
              Profile & Settings
            </button>

            <button class="nav-dropdown-item" @click="navigateTo('/onboarding')" id="dropdown-onboarding">
              <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/>
              </svg>
              Onboarding Steps
            </button>

            <div class="nav-dropdown-divider"></div>

            <button class="nav-dropdown-item" @click="openFeedbackModal" id="dropdown-feedback">
              <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/>
              </svg>
              Share Feedback
            </button>

            <button class="nav-dropdown-item" @click="openContactModal" id="dropdown-contact">
              <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/>
              </svg>
              Contact & Queries
            </button>

            <div class="nav-dropdown-divider"></div>

            <button class="nav-dropdown-item nav-dropdown-item-danger" @click="handleLogout" id="dropdown-logout">
              <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/>
              </svg>
              Logout
            </button>
          </div>
        </Transition>
      </div>
    </div>

    <!-- Mobile Menu Overlay -->
    <div
      class="nav-mobile-overlay"
      :class="{ show: menuOpen }"
      @click="closeMobileMenu"
    ></div>

    <!-- Mobile Slide-in Menu -->
    <div class="nav-mobile-menu" :class="{ open: menuOpen }">
      <button class="nav-mobile-close" @click="closeMobileMenu" type="button" aria-label="Close menu">
        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
        </svg>
      </button>

      <!-- Mobile theme toggle -->
      <button
        type="button"
        class="nav-mobile-link"
        @click="themeStore.setTheme(themeStore.activeTheme === 'light' ? 'dark' : 'light')"
      >
        <span v-if="themeStore.activeTheme === 'dark'">☀️ Switch to Light Mode</span>
        <span v-else>🌙 Switch to Dark Mode</span>
      </button>
      <div class="nav-mobile-divider"></div>

      <template v-if="auth.isAuthenticated">
        <div class="nav-mobile-user-profile">
          <img v-if="auth.user?.profile_image" :src="auth.user.profile_image" class="profile-image"> 
          <div class="nav-dropdown-user-avatar" v-else>{{ userInitials }}</div>
          <div class="nav-dropdown-user-info">
            <div class="nav-dropdown-user-name">{{ auth.user?.name || 'User' }}</div>
            <div class="nav-dropdown-user-email">{{ auth.user?.email || '' }}</div>
          </div>
        </div>
        <div class="nav-mobile-streak-row" v-if="auth.dailyStreak > 0">
          <span class="streak-flame-icon">🔥</span>
          <span>Daily Streak: <strong>{{ auth.dailyStreak }} day{{ auth.dailyStreak === 1 ? '' : 's' }}</strong></span>
        </div>
        <div class="nav-mobile-divider"></div>
        <router-link to="/missions" class="nav-mobile-link" @click="closeMobileMenu">⚡ Daily Missions</router-link>
        <router-link to="/goals" class="nav-mobile-link" @click="closeMobileMenu">🎯 Goal Tracking</router-link>
        <router-link to="/chat" class="nav-mobile-link" @click="closeMobileMenu">💬 Chat with Future Self</router-link>
        <router-link to="/edit-profile" class="nav-mobile-link" @click="closeMobileMenu">👤 Profile & Settings</router-link>
        <router-link to="/onboarding" class="nav-mobile-link" @click="closeMobileMenu">📋 Onboarding Steps</router-link>
        <div class="nav-mobile-divider"></div>
        <button class="nav-mobile-link nav-mobile-btn-action" @click="openFeedbackModal" id="mobile-feedback">
          💬 Share Feedback
        </button>
        <button class="nav-mobile-link nav-mobile-btn-action" @click="openContactModal" id="mobile-contact">
          📩 Contact & Queries
        </button>
        <div class="nav-mobile-divider"></div>
        <a href="/#features" class="nav-mobile-link" @click="closeMobileMenu">Features</a>
        <a href="/#how" class="nav-mobile-link" @click="closeMobileMenu">How It Works</a>
        <a href="/#pricing" class="nav-mobile-link" @click="closeMobileMenu">Pricing</a>
        <div class="nav-mobile-divider"></div>
        <button class="nav-mobile-link nav-mobile-logout-btn" @click="handleLogout">
          🚪 Logout
        </button>
      </template>

      <template v-else>
        <a href="/#features" class="nav-mobile-link" @click="closeMobileMenu">Features</a>
        <a href="/#how" class="nav-mobile-link" @click="closeMobileMenu">How It Works</a>
        <a href="/#testimonials" class="nav-mobile-link" @click="closeMobileMenu">Testimonials</a>
        <a href="/#pricing" class="nav-mobile-link" @click="closeMobileMenu">Pricing</a>
        <a href="/#faq" class="nav-mobile-link" @click="closeMobileMenu">FAQ</a>
        <router-link to="/contact" class="nav-mobile-link" @click="closeMobileMenu">📩 Contact Us</router-link>
        <div class="nav-mobile-divider"></div>
        <div class="nav-mobile-actions">
          <router-link to="/login" class="btn-mobile-login" @click="closeMobileMenu">Login</router-link>
          <router-link to="/register" class="btn-mobile-primary" @click="closeMobileMenu">Start Free</router-link>
        </div>
      </template>
    </div>

    <!-- Feedback Modal -->
    <FeedbackModal
      :show="showFeedbackModal"
      :initialData="existingFeedback"
      @close="showFeedbackModal = false"
      @submitted="onFeedbackSubmitted"
      @skipped="showFeedbackModal = false"
    />

    <!-- Contact & Queries Modal -->
    <ContactModal
      :show="showContactModal"
      @close="showContactModal = false"
    />
  </nav>
</template>

<style scoped>
/* ── Streak Badge in Navbar ───────────────────────── */
.nav-streak-badge {
  display: flex;
  align-items: center;
  gap: 6px;
  padding: 6px 14px;
  border-radius: 9999px;
  background: linear-gradient(135deg, rgba(255, 107, 0, 0.12) 0%, rgba(255, 170, 0, 0.06) 100%);
  border: 1px solid rgba(255, 140, 0, 0.35);
  box-shadow:
    0 2px 12px rgba(255, 107, 0, 0.15),
    inset 0 1px 1px rgba(255, 255, 255, 0.1);
  cursor: default;
  transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
  user-select: none;
}

.nav-streak-badge:hover {
  transform: translateY(-1px) scale(1.03);
  border-color: rgba(255, 160, 0, 0.6);
  box-shadow:
    0 4px 18px rgba(255, 107, 0, 0.3),
    inset 0 1px 2px rgba(255, 255, 255, 0.2);
}

/* ── Flame Icon & Pulse Animation ────────────────── */
.streak-flame-wrapper {
  position: relative;
  display: inline-flex;
  align-items: center;
  justify-content: center;
}

.streak-flame-icon {
  font-size: 1.15rem;
  line-height: 1;
  display: inline-block;
  animation: flameFlicker 1.8s ease-in-out infinite alternate;
  filter: drop-shadow(0 0 6px rgba(255, 107, 0, 0.7));
  transform-origin: bottom center;
}

.streak-glow {
  position: absolute;
  width: 14px;
  height: 14px;
  border-radius: 50%;
  background: radial-gradient(circle, rgba(255, 130, 0, 0.6) 0%, transparent 70%);
  animation: glowPulse 2s ease-in-out infinite;
  pointer-events: none;
}

/* ── Streak Number & Unit ────────────────────────── */
.streak-number {
  font-family: 'Inter', system-ui, -apple-system, sans-serif;
  font-size: 0.95rem;
  font-weight: 800;
  background: linear-gradient(135deg, #ff9f43 0%, #ff5252 100%);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
  letter-spacing: -0.01em;
}

.streak-unit {
  font-family: 'Inter', system-ui, -apple-system, sans-serif;
  font-size: 0.75rem;
  font-weight: 600;
  color: rgba(255, 200, 150, 0.85);
  text-transform: uppercase;
  letter-spacing: 0.04em;
}

/* ── Dropdown Tag ────────────────────────────────── */
.nav-dropdown-streak-tag {
  display: inline-flex;
  align-items: center;
  gap: 5px;
  margin-top: 6px;
  padding: 3px 8px;
  border-radius: 6px;
  background: rgba(255, 107, 0, 0.12);
  border: 1px solid rgba(255, 140, 0, 0.25);
  font-size: 0.75rem;
  color: #ff9f43;
}

.streak-mini-flame {
  font-size: 0.85rem;
  animation: flameFlicker 1.8s ease-in-out infinite alternate;
}

/* ── Mobile Streak Row ───────────────────────────── */
.nav-mobile-user-profile {
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 12px 14px;
  background: rgba(124, 58, 237, 0.08);
  border: 1px solid rgba(167, 139, 250, 0.15);
  border-radius: 14px;
  margin-bottom: 6px;
}

.nav-mobile-user-profile .profile-image,
.nav-mobile-user-profile .nav-dropdown-user-avatar {
  width: 40px;
  height: 40px;
  border-radius: 50%;
  flex-shrink: 0;
  display: flex;
  align-items: center;
  justify-content: center;
  font-weight: 700;
  font-size: 14px;
  background: linear-gradient(135deg, var(--violet), var(--violet-mid));
  color: #fff;
}

.nav-mobile-streak-row {
  display: flex;
  align-items: center;
  gap: 8px;
  padding: 10px 14px;
  margin: 6px 0;
  border-radius: 10px;
  background: rgba(255, 107, 0, 0.1);
  border: 1px solid rgba(255, 140, 0, 0.2);
  color: #ff9f43;
  font-size: 0.88rem;
}

.nav-mobile-link-sub {
  display: block;
  padding: 8px 14px;
  font-size: 13px;
  color: rgba(255, 255, 255, 0.4);
  transition: all 0.15s ease;
}

.nav-mobile-link-sub:hover {
  color: rgba(255, 255, 255, 0.8);
}

/* ── Keyframes ───────────────────────────────────── */
@keyframes flameFlicker {
  0% {
    transform: scale(1) rotate(-2deg);
    filter: drop-shadow(0 0 5px rgba(255, 107, 0, 0.6));
  }
  50% {
    transform: scale(1.12) rotate(2deg) translateY(-1px);
    filter: drop-shadow(0 0 10px rgba(255, 140, 0, 0.85));
  }
  100% {
    transform: scale(1.04) rotate(-1deg);
    filter: drop-shadow(0 0 7px rgba(255, 80, 0, 0.7));
  }
}

@keyframes glowPulse {
  0%, 100% {
    opacity: 0.4;
    transform: scale(0.9);
  }
  50% {
    opacity: 0.9;
    transform: scale(1.4);
  }
}

@media (max-width: 1024px) {
  nav {
    padding: 12px 20px !important;
  }
  .nav-links {
    display: none !important;
  }
  .nav-user-dropdown {
    display: none !important;
  }
  .nav-mobile-toggle {
    display: flex !important;
  }
}

@media (max-width: 768px) {
  nav {
    padding: 10px 16px !important;
  }
  .nav-streak-badge {
    padding: 4px 10px !important;
    gap: 5px !important;
  }
  .streak-flame-icon {
    font-size: 1rem !important;
  }
  .streak-number {
    font-size: 0.9rem !important;
  }
  .streak-unit {
    display: none !important;
  }
}

@media (max-width: 640px) {
  nav {
    padding: 10px 14px !important;
    width: 100% !important;
    max-width: 100vw !important;
    box-sizing: border-box !important;
    overflow-x: clip !important;
  }
  .nav-actions {
    gap: 6px !important;
  }
  .nav-logo-icon {
    width: 28px !important;
    height: 28px !important;
    font-size: 13px !important;
  }
  .nav-logo-name {
    font-size: 15px !important;
  }
  .nav-user-dropdown {
    display: none !important;
  }
  .nav-mobile-toggle {
    width: 34px !important;
    height: 34px !important;
    padding: 5px !important;
    display: flex !important;
  }
  .nav-streak-badge {
    padding: 3px 8px !important;
    gap: 4px !important;
  }
  .streak-flame-icon {
    font-size: 0.95rem !important;
  }
  .streak-number {
    font-size: 0.85rem !important;
  }
  .streak-unit {
    display: none !important;
  }
}

.nav-mobile-btn-action {
  width: 100%;
  text-align: left;
  background: transparent;
  border: none;
  font-family: inherit;
  font-size: 15px;
  cursor: pointer;
  color: rgba(255, 255, 255, 0.85);
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 10px 14px;
  border-radius: 10px;
  transition: all 0.2s ease;
}

.nav-mobile-btn-action:hover {
  background: rgba(139, 92, 246, 0.12);
  color: #fff;
}

.nav-mobile-logout-btn {
  width: 100%;
  text-align: left;
  background: transparent;
  border: none;
  font-family: inherit;
  cursor: pointer;
  color: #f87171;
  font-weight: 600;
}

@media (max-width: 360px) {
  nav {
    padding: 8px 10px !important;
  }
  .nav-actions {
    gap: 4px !important;
  }
  .nav-logo-name {
    font-size: 14px !important;
  }
  .nav-logo {
    gap: 6px !important;
  }
  .nav-streak-badge {
    padding: 2px 6px !important;
  }
}
</style>

