<script setup>
import { ref, computed, watch, onMounted, onBeforeUnmount } from 'vue'
import { useAuthStore } from '@/stores/auth'
import { useRouter, useRoute } from 'vue-router'
import FeedbackModal from '@/components/FeedbackModal.vue'
import ContactModal from '@/components/ContactModal.vue'
import feedbackService from '@/services/feedbackService'
import {
  Compass,
  Target,
  Zap,
  MessageSquare,
  Flame,
  User,
  FileText,
  Mail,
  LogOut,
  Menu,
  X
} from 'lucide-vue-next'

const auth = useAuthStore()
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
    auth.toastMessage('Feedback saved. Thank you.', 'success')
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
        <div class="nav-logo-mark">
          <Compass :size="16" :stroke-width="1.5" />
        </div>
        <span class="nav-logo-name">FutureSelf</span>
      </router-link>
    </div>

    <div class="nav-links">
      <template v-if="!auth.isAuthenticated || route.path === '/'">
        <a href="/#features">Features</a>
        <a href="/#how">How it works</a>
        <a href="/#testimonials">Stories</a>
        <a href="/#pricing">Pricing</a>
        <a href="/#faq">FAQ</a>
        <router-link to="/contact">Contact</router-link>
      </template>
      <div v-if="auth.isAuthenticated" class="nav-auth-links-group">
        <router-link to="/missions" class="nav-app-link" id="nav-missions-link">
          <Zap :size="16" :stroke-width="1.5" />
          <span>Missions</span>
        </router-link>
        <router-link to="/goals" class="nav-app-link" id="nav-goals-link">
          <Target :size="16" :stroke-width="1.5" />
          <span>Goals</span>
        </router-link>
        <router-link to="/chat" class="nav-app-link" id="nav-chat-link">
          <MessageSquare :size="16" :stroke-width="1.5" />
          <span>Chat</span>
        </router-link>
      </div>
    </div>

    <!-- Unauthenticated actions -->
    <div class="nav-actions" v-if="!auth.isAuthenticated">
      <router-link to="/login" class="btn-ghost">Sign in</router-link>
      <router-link to="/register" class="btn-primary">Start Free</router-link>

      <button class="nav-mobile-toggle" @click="toggleMobileMenu" type="button" aria-label="Open menu">
        <Menu :size="18" :stroke-width="1.5" />
      </button>
    </div>

    <!-- Authenticated: user dropdown -->
    <div class="nav-actions" v-else>
      <div
        class="nav-streak-badge tabular-nums"
        :title="`Daily streak: ${auth.dailyStreak} day(s)`"
        id="nav-daily-streak"
        v-if="auth.dailyStreak > 0"
      >
        <Flame :size="14" :stroke-width="1.5" class="streak-icon" />
        <span class="streak-number">{{ auth.dailyStreak }}d</span>
      </div>

      <button class="nav-mobile-toggle" @click="toggleMobileMenu" type="button" aria-label="Open menu">
        <Menu :size="18" :stroke-width="1.5" />
      </button>

      <div class="nav-user-dropdown" ref="dropdownRef">
        <button
          class="nav-user-avatar"
          @click="toggleDropdown"
          id="nav-user-avatar"
          type="button"
        >
          <img v-if="auth.user?.profile_image" :src="auth.user.profile_image" class="profile-image" alt="Profile">
          <span v-else>{{ userInitials }}</span>
        </button>

        <Transition name="dropdown-fade">
          <div v-if="dropdownOpen" class="nav-dropdown-menu" id="nav-dropdown-menu">
            <div class="nav-dropdown-header">
              <img v-if="auth.user?.profile_image" :src="auth.user.profile_image" class="profile-image" alt="Profile">
              <div class="nav-dropdown-user-avatar" v-else>{{ userInitials }}</div>
              <div class="nav-dropdown-user-info">
                <div class="nav-dropdown-user-name">{{ auth.user?.name || 'User' }}</div>
                <div class="nav-dropdown-user-email">{{ auth.user?.email || '' }}</div>
                <div class="nav-dropdown-streak-tag tabular-nums" v-if="auth.dailyStreak > 0">
                  <Flame :size="12" :stroke-width="1.5" />
                  <span>{{ auth.dailyStreak }} day streak</span>
                </div>
              </div>
            </div>

            <div class="nav-dropdown-divider"></div>

            <button class="nav-dropdown-item" @click="navigateTo('/edit-profile')" id="dropdown-profile">
              <User :size="16" :stroke-width="1.5" />
              <span>Profile &amp; settings</span>
            </button>

            <button class="nav-dropdown-item" @click="navigateTo('/onboarding')" id="dropdown-onboarding">
              <FileText :size="16" :stroke-width="1.5" />
              <span>Onboarding steps</span>
            </button>

            <div class="nav-dropdown-divider"></div>

            <button class="nav-dropdown-item" @click="openFeedbackModal" id="dropdown-feedback">
              <MessageSquare :size="16" :stroke-width="1.5" />
              <span>Share feedback</span>
            </button>

            <button class="nav-dropdown-item" @click="openContactModal" id="dropdown-contact">
              <Mail :size="16" :stroke-width="1.5" />
              <span>Contact &amp; queries</span>
            </button>

            <div class="nav-dropdown-divider"></div>

            <button class="nav-dropdown-item nav-dropdown-item-danger" @click="handleLogout" id="dropdown-logout">
              <LogOut :size="16" :stroke-width="1.5" />
              <span>Sign out</span>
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
        <X :size="18" :stroke-width="1.5" />
      </button>

      <template v-if="auth.isAuthenticated">
        <div class="nav-mobile-user-profile">
          <img v-if="auth.user?.profile_image" :src="auth.user.profile_image" class="profile-image" alt="Profile">
          <div class="nav-dropdown-user-avatar" v-else>{{ userInitials }}</div>
          <div class="nav-dropdown-user-info">
            <div class="nav-dropdown-user-name">{{ auth.user?.name || 'User' }}</div>
            <div class="nav-dropdown-user-email">{{ auth.user?.email || '' }}</div>
          </div>
        </div>
        <div class="nav-mobile-streak-row tabular-nums" v-if="auth.dailyStreak > 0">
          <Flame :size="16" :stroke-width="1.5" />
          <span>Daily streak: {{ auth.dailyStreak }} day{{ auth.dailyStreak === 1 ? '' : 's' }}</span>
        </div>
        <div class="nav-mobile-divider"></div>
        <router-link to="/missions" class="nav-mobile-link" @click="closeMobileMenu">
          <Zap :size="16" :stroke-width="1.5" />
          <span>Daily missions</span>
        </router-link>
        <router-link to="/goals" class="nav-mobile-link" @click="closeMobileMenu">
          <Target :size="16" :stroke-width="1.5" />
          <span>Goal tracking</span>
        </router-link>
        <router-link to="/chat" class="nav-mobile-link" @click="closeMobileMenu">
          <MessageSquare :size="16" :stroke-width="1.5" />
          <span>Chat with FutureSelf</span>
        </router-link>
        <router-link to="/edit-profile" class="nav-mobile-link" @click="closeMobileMenu">
          <User :size="16" :stroke-width="1.5" />
          <span>Profile &amp; settings</span>
        </router-link>
        <router-link to="/onboarding" class="nav-mobile-link" @click="closeMobileMenu">
          <FileText :size="16" :stroke-width="1.5" />
          <span>Onboarding steps</span>
        </router-link>
        <div class="nav-mobile-divider"></div>
        <button class="nav-mobile-link nav-mobile-btn-action" @click="openFeedbackModal" id="mobile-feedback">
          <MessageSquare :size="16" :stroke-width="1.5" />
          <span>Share feedback</span>
        </button>
        <button class="nav-mobile-link nav-mobile-btn-action" @click="openContactModal" id="mobile-contact">
          <Mail :size="16" :stroke-width="1.5" />
          <span>Contact &amp; queries</span>
        </button>
        <div class="nav-mobile-divider"></div>
        <a href="/#features" class="nav-mobile-link" @click="closeMobileMenu">Features</a>
        <a href="/#how" class="nav-mobile-link" @click="closeMobileMenu">How it works</a>
        <a href="/#pricing" class="nav-mobile-link" @click="closeMobileMenu">Pricing</a>
        <div class="nav-mobile-divider"></div>
        <button class="nav-mobile-link nav-mobile-logout-btn" @click="handleLogout">
          <LogOut :size="16" :stroke-width="1.5" />
          <span>Sign out</span>
        </button>
      </template>

      <template v-else>
        <a href="/#features" class="nav-mobile-link" @click="closeMobileMenu">Features</a>
        <a href="/#how" class="nav-mobile-link" @click="closeMobileMenu">How it works</a>
        <a href="/#testimonials" class="nav-mobile-link" @click="closeMobileMenu">Stories</a>
        <a href="/#pricing" class="nav-mobile-link" @click="closeMobileMenu">Pricing</a>
        <a href="/#faq" class="nav-mobile-link" @click="closeMobileMenu">FAQ</a>
        <router-link to="/contact" class="nav-mobile-link" @click="closeMobileMenu">Contact</router-link>
        <div class="nav-mobile-divider"></div>
        <div class="nav-mobile-actions">
          <router-link to="/login" class="btn-mobile-login" @click="closeMobileMenu">Sign in</router-link>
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
.nav-streak-badge {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  height: 32px;
  padding: 0 10px;
  border-radius: 6px;
  background: var(--accent-soft);
  border: 1px solid var(--accent-border);
  cursor: default;
  user-select: none;
}

.streak-icon {
  color: var(--accent);
}

.streak-number {
  font-family: var(--font-mono);
  font-size: 13px;
  font-weight: 500;
  color: var(--text);
}

.nav-dropdown-streak-tag {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  margin-top: 6px;
  padding: 2px 8px;
  border-radius: 6px;
  background: var(--accent-soft);
  border: 1px solid var(--accent-border);
  font-family: var(--font-mono);
  font-size: 12px;
  color: var(--accent);
}

.nav-mobile-user-profile {
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 12px;
  background: var(--bg-card);
  border: 1px solid var(--border);
  border-radius: 12px;
  margin-bottom: 8px;
}

.nav-mobile-user-profile .profile-image,
.nav-mobile-user-profile .nav-dropdown-user-avatar {
  width: 36px;
  height: 36px;
  border-radius: 8px;
  flex-shrink: 0;
}

.nav-mobile-streak-row {
  display: flex;
  align-items: center;
  gap: 8px;
  padding: 8px 12px;
  margin: 4px 0;
  border-radius: 8px;
  background: var(--accent-soft);
  border: 1px solid var(--accent-border);
  color: var(--accent);
  font-family: var(--font-mono);
  font-size: 13px;
}

.nav-mobile-btn-action {
  width: 100%;
  text-align: left;
  background: transparent;
  border: none;
  font-family: inherit;
  cursor: pointer;
}

.nav-mobile-logout-btn {
  width: 100%;
  text-align: left;
  background: transparent;
  border: none;
  font-family: inherit;
  cursor: pointer;
  color: var(--negative);
}

.nav-mobile-logout-btn svg {
  color: var(--negative);
}
</style>
