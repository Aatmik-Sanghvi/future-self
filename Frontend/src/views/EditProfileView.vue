<script setup>
import { ref, computed, onMounted, onBeforeUnmount } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/auth'
import { useThemeStore } from '@/stores/theme'
import CountryFlag from 'vue-country-flag-next'
import countryTelephoneData from 'country-telephone-data'
import authService from '@/services/authService'
import paymentService from '@/services/paymentService'

const router = useRouter()
const auth = useAuthStore()
const themeStore = useThemeStore()
const selectedCountryIso2 = ref('in')
const countryMenuOpen = ref(false)
const countryMenuRef = ref(null)
const planPrice = ref('₹186')

const handleOutsideClick = (event) => {
  if (countryMenuOpen.value && countryMenuRef.value && !countryMenuRef.value.contains(event.target)) {
    countryMenuOpen.value = false
  }
}

onMounted(async () => {
  document.addEventListener('click', handleOutsideClick)
  paymentService.getPlan().then((res) => {
    if (res.data?.data?.amount_formatted) {
      planPrice.value = res.data.data.amount_formatted
    }
  }).catch(() => {})
  if (!auth.user) {
    await auth.fetchUser().catch(() => {})
  }
  if (auth.user) {
    form.value.name = auth.user.name || ''
    form.value.email = auth.user.email || ''
    form.value.country_code = auth.user.country_code || '+91'
    form.value.mobile = auth.user.mobile || ''
    avatarUrl.value = auth.user.profile_image || null
    joiningDate.value = auth.user.created_at || new Date()

    if (auth.user.country_code) {
      const match = countryOptions.find(c => c.dialCode === auth.user.country_code)
      if (match) {
        selectedCountryIso2.value = match.iso2
      }
    }
  }
})

onBeforeUnmount(() => {
  document.removeEventListener('click', handleOutsideClick)
})

const toggleCountryMenu = () => {
  countryMenuOpen.value = !countryMenuOpen.value
}

const selectCountry = (iso2) => {
  selectedCountryIso2.value = iso2
  countryMenuOpen.value = false
}

const countryOptions = (() => {
  const entries = new Map()
  ;(countryTelephoneData.allCountries || [])
    .filter((country) => country.dialCode)
    .forEach((country) => {
      const dialCode = `+${country.dialCode}`
      if (!entries.has(dialCode)) {
        entries.set(dialCode, {
          iso2: country.iso2,
          dialCode,
          label: dialCode,
        })
      }
    })
  return Array.from(entries.values()).sort((a, b) => {
    const aCode = parseInt(a.dialCode.replace('+', ''), 10)
    const bCode = parseInt(b.dialCode.replace('+', ''), 10)
    return aCode - bCode
  })
})()

const selectedCountry = computed(() =>
  countryOptions.find((option) => option.iso2 === selectedCountryIso2.value) || countryOptions[0]
)

const countryCode = computed(() => selectedCountry.value?.dialCode || '+1')
const mobileNumber = computed(() => (form.value.mobile || '').trim())
const fullMobile = computed(() => `${countryCode.value}${mobileNumber.value.replace(/^\+/, '')}`)

const form = ref({
  name: auth.user?.name || '',
  email: auth.user?.email || '',
  country_code: auth.user?.country_code || '+91',
  mobile: auth.user?.mobile || '',
  profile_image: null,
})

const joiningDate = ref(auth.user?.created_at || new Date())

const passwords = ref({
  old_password: '',
  new_password: '',
  confirm_password: '',
})

const showCurrentPw = ref(false)
const showNewPw = ref(false)
const showConfirmPw = ref(false)
const isSaving = ref(false)
const showSaved = ref(false)
const showDeleteModal = ref(false)
const isDeleting = ref(false)
const deleteConfirmText = ref('')
const imageLoadError = ref(false)
const avatarUrl = ref(auth.user?.profile_image || null)

// Computed
const userInitials = computed(() => {
  const name = (form.value.name || auth.user?.name || '').trim()
  if (!name) return '?'
  const parts = name.split(/\s+/).filter(Boolean)
  if (parts.length === 1) {
    return parts[0].slice(0, 2).toUpperCase()
  }
  return (parts[0][0] + parts[parts.length - 1][0]).toUpperCase()
})

const joinedDate = computed(() => {
  return new Date(joiningDate.value).toLocaleDateString('en-GB', {
    day: 'numeric',
    month: 'long',
    year: 'numeric'
  })
})

const passwordsMatch = computed(() => {
  if (!passwords.value.new_password || !passwords.value.confirm_password) return true
  return passwords.value.new_password === passwords.value.confirm_password
})

const handleAvatarChange = (event) => {
  const file = event.target.files[0]
  if (file) {
    imageLoadError.value = false
    avatarUrl.value = URL.createObjectURL(file)
    form.value.profile_image = file
  }
}

// Methods
async function handleSaveProfile() {
  isSaving.value = true
  try {
    form.value.country_code = countryCode.value;

    const formData = new FormData()
    formData.append('name', form.value.name || '')
    formData.append('email', form.value.email || '')
    formData.append('country_code', form.value.country_code || '')
    formData.append('mobile', form.value.mobile || '')

    if (form.value.profile_image instanceof File) {
      formData.append('profile_image', form.value.profile_image)
    }

    const response = await authService.updateProfile(formData)
    if (response.data?.data) {
      auth.user = response.data.data
      avatarUrl.value = response.data.data.profile_image || null
    }

    isSaving.value = false
    showSaved.value = true
    auth.toastMessage('Profile updated successfully', 'success')
    setTimeout(() => { showSaved.value = false }, 2500)
  } catch (err) {
    isSaving.value = false
    if (err.response?.status === 422) {
      const errs = err.response.data?.errors
      if (typeof errs === 'object' && errs !== null) {
        const firstErr = Object.values(errs).flat()[0]
        auth.toastMessage(firstErr || 'Validation error', 'error')
      } else {
        auth.toastMessage(err.response.data.message || 'Validation error', 'error')
      }
    } else {
      auth.toastMessage(err.response?.data?.message || 'Something went wrong', 'error')
    }
  }
}

async function handleChangePassword() {
  if (!passwordsMatch.value) {
    auth.toastMessage('Passwords do not match', 'error')
    return
  }
  // TODO: Call your API to change password
  // e.g. await ProfileService.changePassword(passwords.value)
  try{
    await authService.updatePassword(passwords.value)
    auth.toastMessage('Password changed successfully', 'success')
    passwords.value = { old_password: '', new_password: '', confirm_password: '' }
  }catch(err){
    console.log(err);
    
    if(err.response?.status === 422) {
      auth.toastMessage(err.response.data.errors, 'error')
    }else if(!passwords.value.old_password || !passwords.value.new_password || !passwords.value.confirm_password){
      auth.toastMessage('All password fields are required', 'error')
    }else{
      auth.toastMessage(err.response?.data?.message || 'Something went wrong', 'error')
    }
  }
}

function handleDeleteAccount() {
  showDeleteModal.value = true
  deleteConfirmText.value = ''
}

function cancelDelete() {
  showDeleteModal.value = false
  deleteConfirmText.value = ''
}

async function confirmDeleteAccount() {
  if (deleteConfirmText.value !== 'DELETE') return
  isDeleting.value = true
  try {
    await authService.deleteAccount()
    auth.toastMessage('Your account has been deleted.', 'success')
    auth.clearAuth();
    router.push({ name: 'Login' })
  } catch (err) {
    auth.toastMessage(err.response?.data?.message || 'Failed to delete account', 'error')
  } finally {
    isDeleting.value = false
    showDeleteModal.value = false
  }
}

function goBack() {
  router.back()
}

const showCancelModal = ref(false)
const isCancelling = ref(false)

function openCancelModal() {
  showCancelModal.value = true
}

function closeCancelModal() {
  showCancelModal.value = false
}

async function confirmCancelSubscription() {
  isCancelling.value = true
  try {
    await auth.cancelSubscription()
    showCancelModal.value = false
  } catch (err) {
    // Handled in auth store toast
  } finally {
    isCancelling.value = false
  }
}
</script>

<template>
  <div class="profile-page">
    <!-- ── NAV ──────────────────────────────────── -->
    <nav class="profile-nav">
      <div class="profile-nav-left">
        <router-link to="/" class="profile-nav-logo">
          <div class="profile-nav-logo-icon">✨</div>
          <span class="profile-nav-logo-name">Future Self</span>
        </router-link>
        <div class="profile-nav-divider"></div>
        <span class="profile-nav-title">Edit Profile</span>
      </div>

      <div class="profile-nav-actions">
        <button class="profile-nav-btn" @click="goBack" id="btn-back">
          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <line x1="19" y1="12" x2="5" y2="12" /><polyline points="12 19 5 12 12 5" />
          </svg>
          Back
        </button>
      </div>
    </nav>

    <!-- ── MAIN CONTENT ────────────────────────── -->
    <div class="profile-content">
      <div class="profile-wrapper">

        <!-- ── AVATAR / HEADER CARD ──────────── -->
        <div class="profile-header-card">
          <div class="profile-avatar-wrapper">
            <img
              v-if="avatarUrl && !imageLoadError"
              :src="avatarUrl"
              alt="User Avatar"
              class="profile-avatar"
              @error="imageLoadError = true"
            />
            <div v-else class="profile-avatar" aria-label="User Initials">
              {{ userInitials }}
            </div>
            <div class="profile-avatar-ring"></div>
            <input
              type="file"
              name="profile_image"
              id="uploadAvatar"
              ref="avatarInput"
              accept="image/*"
              style="display: none;"
              @change="handleAvatarChange"
            />
            <div class="profile-avatar-badge" title="Change photo" id="btn-change-avatar" @click="$refs.avatarInput.click()">
              <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M23 19a2 2 0 01-2 2H3a2 2 0 01-2-2V8a2 2 0 012-2h4l2-3h6l2 3h4a2 2 0 012 2z" />
                <circle cx="12" cy="13" r="4" />
              </svg>
            </div>
          </div>
          <h2 class="profile-header-name">{{ form.name || 'Your Name' }}</h2>
          <p class="profile-header-email">{{ form.email }}</p>
          <div class="profile-header-badges">
            <span class="profile-badge profile-badge-onboarded">
              <span class="profile-badge-dot"></span>
              Onboarded
            </span>
            <span class="profile-badge profile-badge-member">
              <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M20.84 4.61a5.5 5.5 0 00-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 00-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 000-7.78z" />
              </svg>
              Member since {{ joinedDate }}
            </span>
          </div>
        </div>

        <!-- ── PERSONAL INFO SECTION ─────────── -->
        <div class="profile-section">
          <div class="profile-section-header">
            <div class="profile-section-icon violet">👤</div>
            <div>
              <div class="profile-section-title">Personal Information</div>
              <div class="profile-section-desc">Update your basic details</div>
            </div>
          </div>

          <div class="profile-form-grid">
            <!-- Full Name -->
            <div class="profile-field">
              <label class="profile-field-label" for="profile-name">
                Full Name <span class="required">*</span>
              </label>
              <div class="profile-input-wrapper">
                <input
                  v-model="form.name"
                  type="text"
                  class="profile-input"
                  id="profile-name"
                  placeholder="Enter your full name"
                />
                <svg class="profile-input-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2" /><circle cx="12" cy="7" r="4" />
                </svg>
              </div>
            </div>

            <!-- Email -->
            <div class="profile-field">
              <label class="profile-field-label" for="profile-email">
                Email Address <span class="required">*</span>
              </label>
              <div class="profile-input-wrapper">
                <input
                  v-model="form.email"
                  type="email"
                  class="profile-input"
                  id="profile-email"
                  placeholder="you@example.com"
                />
                <svg class="profile-input-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <rect x="2" y="4" width="20" height="16" rx="3" /><path d="M22 7l-8.97 5.7a1.94 1.94 0 01-2.06 0L2 7" />
                </svg>
              </div>
            </div>

            <div class="auth-field">
          <label class="auth-field__label" for="register-mobile">Mobile</label>
          <div class="auth-field__wrapper auth-field__phone-row">
            <div class="auth-field__country-wrapper" ref="countryMenuRef">
              <button type="button" class="auth-field__country-button" @click="toggleCountryMenu" aria-label="Select country code">
                <CountryFlag :country="selectedCountryIso2" size="small" rounded class="auth-field__country-flag" />
                <span class="auth-field__country-code">
                  {{ selectedCountry.dialCode }}
                </span>
              </button>
              <div v-if="countryMenuOpen" class="auth-field__country-dropdown">
                <button
                  v-for="country in countryOptions"
                  :key="country.iso2"
                  type="button"
                  class="auth-field__country-item"
                  @click="selectCountry(country.iso2)"
                >
                  <CountryFlag :country="country.iso2" size="small" rounded class="auth-field__country-flag" />
                  <span>{{ country.dialCode }}</span>
                </button>
              </div>
            </div>
            <input
              id="register-mobile"
              v-model="form.mobile"
              type="tel"
              class="auth-field__input auth-field__input--mobile"
              placeholder="9876543210"
              autocomplete="tel-national"
              required
            />
          </div>
        </div>

            <!-- Phone -->
            <!-- <div class="profile-field">
              <label class="profile-field-label" for="profile-phone">Phone</label>
              <div class="profile-input-wrapper">
                <input
                  v-model="form.phone"
                  type="tel"
                  class="profile-input"
                  id="profile-phone"
                  placeholder="XXXXX XXXXX"
                />
                <svg class="profile-input-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <rect x="5" y="2" width="14" height="20" rx="2" ry="2" /><line x1="12" y1="18" x2="12.01" y2="18" />
                </svg>
              </div>
            </div> -->

            <!-- Location -->
            <!-- <div class="profile-field">
              <label class="profile-field-label" for="profile-location">Location</label>
              <div class="profile-input-wrapper">
                <input
                  v-model="form.location"
                  type="text"
                  class="profile-input"
                  id="profile-location"
                  placeholder="City, Country"
                />
                <svg class="profile-input-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z" /><circle cx="12" cy="10" r="3" />
                </svg>
              </div>
            </div> -->

            <!-- Date of Birth -->
            <!-- <div class="profile-field">
              <label class="profile-field-label" for="profile-dob">Date of Birth</label>
              <div class="profile-input-wrapper">
                <input
                  v-model="form.dateOfBirth"
                  type="date"
                  class="profile-input"
                  id="profile-dob"
                />
                <svg class="profile-input-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <rect x="3" y="4" width="18" height="18" rx="2" ry="2" /><line x1="16" y1="2" x2="16" y2="6" /><line x1="8" y1="2" x2="8" y2="6" /><line x1="3" y1="10" x2="21" y2="10" />
                </svg>
              </div>
            </div> -->

            <!-- Gender -->
            <!-- <div class="profile-field">
              <label class="profile-field-label" for="profile-gender">Gender</label>
              <select v-model="form.gender" class="profile-select" id="profile-gender">
                <option value="" disabled>Select gender</option>
                <option value="male">Male</option>
                <option value="female">Female</option>
                <option value="non-binary">Non-Binary</option>
                <option value="prefer-not">Prefer not to say</option>
              </select>
            </div> -->

            <!-- Bio -->
            <!-- <div class="profile-field field-full">
              <label class="profile-field-label" for="profile-bio">Bio</label>
              <textarea
                v-model="form.bio"
                class="profile-textarea"
                id="profile-bio"
                rows="3"
                placeholder="Tell your future self a little about who you are today..."
              ></textarea>
            </div> -->
          </div>

          <!-- Actions -->
          <div class="profile-actions">
            <div class="profile-saved-indicator" :class="{ visible: showSaved }">
              <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="20 6 9 17 4 12" />
              </svg>
              Saved!
            </div>
            <button class="profile-btn profile-btn-ghost" @click="goBack" id="btn-cancel-profile">
              Cancel
            </button>
            <button
              class="profile-btn profile-btn-primary"
              @click="handleSaveProfile"
              :disabled="isSaving"
              id="btn-save-profile"
            >
              <span v-if="isSaving" class="profile-btn-spinner"></span>
              <svg v-else xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M19 21H5a2 2 0 01-2-2V5a2 2 0 012-2h11l5 5v11a2 2 0 01-2 2z" />
                <polyline points="17 21 17 13 7 13 7 21" /><polyline points="7 3 7 8 15 8" />
              </svg>
              {{ isSaving ? 'Saving...' : 'Save Changes' }}
            </button>
          </div>
        </div>

        <!-- ── APPEARANCE & THEME SECTION ────── -->
        <div class="profile-section">
          <div class="profile-section-header">
            <div class="profile-section-icon amber">🎨</div>
            <div>
              <div class="profile-section-title">Appearance & Theme</div>
              <div class="profile-section-desc">Choose your preferred viewing mode</div>
            </div>
          </div>

          <div class="profile-theme-grid">
            <!-- Dark Theme -->
            <button
              type="button"
              class="profile-theme-card"
              :class="{ active: themeStore.currentPreference === 'dark' }"
              @click="themeStore.setTheme('dark')"
              id="theme-card-dark"
            >
              <div class="profile-theme-preview theme-preview-dark">
                <div class="theme-preview-header">
                  <div class="theme-preview-dots">
                    <span></span><span></span><span></span>
                  </div>
                </div>
                <div class="theme-preview-body">
                  <div class="theme-preview-sidebar"></div>
                  <div class="theme-preview-content">
                    <div class="theme-preview-line accent"></div>
                    <div class="theme-preview-line"></div>
                    <div class="theme-preview-line short"></div>
                  </div>
                </div>
              </div>
              <div class="profile-theme-meta">
                <div class="profile-theme-title">
                  <span class="profile-theme-icon">🌙</span> Dark Cosmic
                </div>
                <span class="profile-theme-tag" v-if="themeStore.currentPreference === 'dark'">Active</span>
              </div>
            </button>

            <!-- Light Theme -->
            <button
              type="button"
              class="profile-theme-card"
              :class="{ active: themeStore.currentPreference === 'light' }"
              @click="themeStore.setTheme('light')"
              id="theme-card-light"
            >
              <div class="profile-theme-preview theme-preview-light">
                <div class="theme-preview-header">
                  <div class="theme-preview-dots">
                    <span></span><span></span><span></span>
                  </div>
                </div>
                <div class="theme-preview-body">
                  <div class="theme-preview-sidebar"></div>
                  <div class="theme-preview-content">
                    <div class="theme-preview-line accent"></div>
                    <div class="theme-preview-line"></div>
                    <div class="theme-preview-line short"></div>
                  </div>
                </div>
              </div>
              <div class="profile-theme-meta">
                <div class="profile-theme-title">
                  <span class="profile-theme-icon">☀️</span> Light Ethereal
                </div>
                <span class="profile-theme-tag" v-if="themeStore.currentPreference === 'light'">Active</span>
              </div>
            </button>

            <!-- System Sync -->
            <button
              type="button"
              class="profile-theme-card"
              :class="{ active: themeStore.currentPreference === 'system' }"
              @click="themeStore.setTheme('system')"
              id="theme-card-system"
            >
              <div class="profile-theme-preview theme-preview-system">
                <div class="theme-preview-half theme-preview-dark-half">
                  <div class="theme-preview-line accent"></div>
                  <div class="theme-preview-line"></div>
                </div>
                <div class="theme-preview-half theme-preview-light-half">
                  <div class="theme-preview-line accent"></div>
                  <div class="theme-preview-line"></div>
                </div>
              </div>
              <div class="profile-theme-meta">
                <div class="profile-theme-title">
                  <span class="profile-theme-icon">💻</span> System Sync
                </div>
                <span class="profile-theme-tag" v-if="themeStore.currentPreference === 'system'">Active</span>
              </div>
            </button>
          </div>
        </div>

        <!-- ── CHANGE PASSWORD SECTION ───────── -->
        <div class="profile-section">
          <div class="profile-section-header">
            <div class="profile-section-icon pink">🔒</div>
            <div>
              <div class="profile-section-title">Change Password</div>
              <div class="profile-section-desc">Secure your account with a new password</div>
            </div>
          </div>

          <div class="profile-form-grid">
            <!-- Current Password -->
            <div class="profile-field field-full">
              <label class="profile-field-label" for="profile-current-pw">Current Password</label>
              <div class="profile-input-wrapper">
                <input
                  v-model="passwords.old_password"
                  :type="showCurrentPw ? 'text' : 'password'"
                  class="profile-input"
                  id="profile-current-pw"
                  placeholder="Enter current password"
                />
                <svg class="profile-input-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <rect x="3" y="11" width="18" height="11" rx="2" ry="2" /><path d="M7 11V7a5 5 0 0110 0v4" />
                </svg>
                <button
                  class="profile-password-toggle"
                  type="button"
                  @click="showCurrentPw = !showCurrentPw"
                  id="btn-toggle-current-pw"
                >
                  <svg v-if="!showCurrentPw" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" /><circle cx="12" cy="12" r="3" />
                  </svg>
                  <svg v-else xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M17.94 17.94A10.07 10.07 0 0112 20c-7 0-11-8-11-8a18.45 18.45 0 015.06-5.94M9.9 4.24A9.12 9.12 0 0112 4c7 0 11 8 11 8a18.5 18.5 0 01-2.16 3.19m-6.72-1.07a3 3 0 11-4.24-4.24" />
                    <line x1="1" y1="1" x2="23" y2="23" />
                  </svg>
                </button>
              </div>
            </div>

            <!-- New Password -->
            <div class="profile-field">
              <label class="profile-field-label" for="profile-new-pw">New Password</label>
              <div class="profile-input-wrapper">
                <input
                  v-model="passwords.new_password"
                  :type="showNewPw ? 'text' : 'password'"
                  class="profile-input"
                  id="profile-new-pw"
                  placeholder="Enter new password"
                />
                <svg class="profile-input-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <rect x="3" y="11" width="18" height="11" rx="2" ry="2" /><path d="M7 11V7a5 5 0 0110 0v4" />
                </svg>
                <button
                  class="profile-password-toggle"
                  type="button"
                  @click="showNewPw = !showNewPw"
                  id="btn-toggle-new-pw"
                >
                  <svg v-if="!showNewPw" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" /><circle cx="12" cy="12" r="3" />
                  </svg>
                  <svg v-else xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M17.94 17.94A10.07 10.07 0 0112 20c-7 0-11-8-11-8a18.45 18.45 0 015.06-5.94M9.9 4.24A9.12 9.12 0 0112 4c7 0 11 8 11 8a18.5 18.5 0 01-2.16 3.19m-6.72-1.07a3 3 0 11-4.24-4.24" />
                    <line x1="1" y1="1" x2="23" y2="23" />
                  </svg>
                </button>
              </div>
            </div>

            <!-- Confirm Password -->
            <div class="profile-field">
              <label class="profile-field-label" for="profile-confirm-pw">
                Confirm Password
                <span v-if="!passwordsMatch" class="profile-pw-mismatch-text">
                  — doesn't match
                </span>
              </label>
              <div class="profile-input-wrapper">
                <input
                  v-model="passwords.confirm_password"
                  :type="showConfirmPw ? 'text' : 'password'"
                  class="profile-input"
                  :class="{ 'profile-input-error': !passwordsMatch }"
                  id="profile-confirm-pw"
                  placeholder="Re-enter new password"
                />
                <svg class="profile-input-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <rect x="3" y="11" width="18" height="11" rx="2" ry="2" /><path d="M7 11V7a5 5 0 0110 0v4" />
                </svg>
                <button
                  class="profile-password-toggle"
                  type="button"
                  @click="showConfirmPw = !showConfirmPw"
                  id="btn-toggle-confirm-pw"
                >
                  <svg v-if="!showConfirmPw" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" /><circle cx="12" cy="12" r="3" />
                  </svg>
                  <svg v-else xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M17.94 17.94A10.07 10.07 0 0112 20c-7 0-11-8-11-8a18.45 18.45 0 015.06-5.94M9.9 4.24A9.12 9.12 0 0112 4c7 0 11 8 11 8a18.5 18.5 0 01-2.16 3.19m-6.72-1.07a3 3 0 11-4.24-4.24" />
                    <line x1="1" y1="1" x2="23" y2="23" />
                  </svg>
                </button>
              </div>
            </div>
          </div>

          <!-- Actions -->
          <div class="profile-actions">
            <button
              class="profile-btn profile-btn-primary"
              @click="handleChangePassword"
              :disabled="!passwords.old_password || !passwords.new_password || !passwordsMatch"
              id="btn-change-password"
            >
              <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="11" width="18" height="11" rx="2" ry="2" /><path d="M7 11V7a5 5 0 0110 0v4" />
              </svg>
              Update Password
            </button>
          </div>
        </div>

        <!-- ── SUBSCRIPTION & PRO PLAN SECTION ─ -->
        <div class="profile-section">
          <div class="profile-section-header">
            <div class="profile-section-icon violet">💎</div>
            <div>
              <div class="profile-section-title">Subscription & Pro Features</div>
              <div class="profile-section-desc">Manage your access to Daily Missions and Goal Tracking</div>
            </div>
          </div>

          <div class="profile-sub-box">
            <div class="profile-sub-info">
              <div class="profile-sub-status-line">
                <span class="profile-sub-status-title">Current Status:</span>
                <span v-if="auth.isPro && auth.isTrial" class="sub-badge trial">⚡ 7-Day Free Trial (Active)</span>
                <span v-else-if="auth.isPro" class="sub-badge active">✨ Pro Active</span>
                <span v-else-if="auth.hasUsedTrial" class="sub-badge restricted">Free Plan (Trial Used / Restricted)</span>
                <span v-else class="sub-badge free">Free Plan (7-Day Trial Available)</span>
              </div>

              <p class="profile-sub-text" v-if="auth.isPro && auth.isTrial">
                You have full access to Daily Missions and Goal Tracking during your 7-day free trial.
                <span v-if="auth.trialEndsAt" class="profile-sub-date">
                  Ends {{ new Date(auth.trialEndsAt).toLocaleDateString() }}.
                </span>
              </p>
              <p class="profile-sub-text" v-else-if="auth.isPro">
                You have full access to Daily Missions and Goal Tracking.
                <span v-if="auth.proExpiresAt" class="profile-sub-date">
                  Expires/Renews {{ new Date(auth.proExpiresAt).toLocaleDateString() }}.
                </span>
              </p>
              <p class="profile-sub-text" v-else-if="auth.hasUsedTrial">
                Daily Missions and Goal Tracking are restricted. Your one-time 7-day trial has been used. Purchase the Pro plan to unlock these features.
              </p>
              <p class="profile-sub-text" v-else>
                Daily Missions and Goal Tracking are restricted to Pro users. You can activate a 7-day free trial!
              </p>
            </div>

            <div class="profile-sub-action">
              <button
                v-if="auth.isPro"
                class="profile-btn profile-btn-cancel-plan"
                :disabled="isCancelling"
                @click="openCancelModal"
                id="btn-cancel-plan"
              >
                <span v-if="isCancelling" class="profile-btn-spinner"></span>
                <span v-else>{{ auth.isTrial ? 'Cancel 7-Day Trial' : 'Cancel Subscription' }}</span>
              </button>
              <router-link
                v-else
                to="/#pricing"
                class="profile-btn profile-btn-primary"
                id="btn-go-pricing"
                style="text-decoration: none;"
              >
                {{ !auth.hasUsedTrial ? 'Start 7-Day Free Trial' : `Unlock Pro — ${planPrice}/month` }}
              </router-link>
            </div>
          </div>
        </div>

        <!-- ── DANGER ZONE ───────────────────── -->
        <div class="profile-danger-section">
          <div class="profile-danger-header">
            <div class="profile-danger-icon">⚠️</div>
            <div>
              <div class="profile-danger-title">Danger Zone</div>
              <div class="profile-danger-desc">Irreversible and destructive actions</div>
            </div>
          </div>

          <div class="profile-danger-items">
            <div class="profile-danger-item">
              <div class="profile-danger-item-info">
                <h4>Delete your account</h4>
                <p>Once deleted, all of your data — conversations, goals, and profile — will be permanently removed.</p>
              </div>
              <button
                class="profile-btn profile-btn-danger"
                @click="handleDeleteAccount"
                id="btn-delete-account"
              >
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <polyline points="3 6 5 6 21 6" /><path d="M19 6l-1 14a2 2 0 01-2 2H8a2 2 0 01-2-2L5 6" /><path d="M10 11v6" /><path d="M14 11v6" /><path d="M9 6V4a1 1 0 011-1h4a1 1 0 011 1v2" />
                </svg>
                Delete Account
              </button>
            </div>
          </div>
        </div>

      </div>
    </div>

    <!-- ── DELETE ACCOUNT CONFIRMATION MODAL ── -->
    <Teleport to="body">
      <Transition name="modal">
        <div v-if="showDeleteModal" class="delete-modal-overlay" @click.self="cancelDelete" id="delete-modal-overlay">
          <div class="delete-modal">
            <!-- Danger glow -->
            <div class="delete-modal-glow"></div>

            <!-- Icon -->
            <div class="delete-modal-icon-wrapper">
              <div class="delete-modal-icon">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z" />
                  <line x1="12" y1="9" x2="12" y2="13" />
                  <line x1="12" y1="17" x2="12.01" y2="17" />
                </svg>
              </div>
              <div class="delete-modal-icon-ring"></div>
            </div>

            <!-- Content -->
            <h3 class="delete-modal-title">Delete your account?</h3>
            <p class="delete-modal-desc">
              This action is <strong>permanent and irreversible</strong>. All your conversations, goals, onboarding data, and profile information will be erased forever.
            </p>

            <!-- Confirmation input -->
            <div class="delete-modal-confirm-field">
              <label class="delete-modal-confirm-label" for="delete-confirm-input">
                Type <span class="delete-modal-keyword">DELETE</span> to confirm
              </label>
              <input
                v-model="deleteConfirmText"
                type="text"
                class="delete-modal-confirm-input"
                id="delete-confirm-input"
                placeholder="DELETE"
                autocomplete="off"
                spellcheck="false"
              />
            </div>

            <!-- Actions -->
            <div class="delete-modal-actions">
              <button class="profile-btn profile-btn-ghost" @click="cancelDelete" id="btn-cancel-delete">
                Cancel
              </button>
              <button
                class="profile-btn delete-modal-btn-confirm"
                :disabled="deleteConfirmText !== 'DELETE' || isDeleting"
                @click="confirmDeleteAccount"
                id="btn-confirm-delete"
              >
                <span v-if="isDeleting" class="profile-btn-spinner"></span>
                <svg v-else xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <polyline points="3 6 5 6 21 6" />
                  <path d="M19 6l-1 14a2 2 0 01-2 2H8a2 2 0 01-2-2L5 6" />
                  <path d="M10 11v6" /><path d="M14 11v6" />
                  <path d="M9 6V4a1 1 0 011-1h4a1 1 0 011 1v2" />
                </svg>
                {{ isDeleting ? 'Deleting...' : 'Delete Forever' }}
              </button>
            </div>
          </div>
        </div>
      </Transition>
    </Teleport>

    <!-- ── CANCEL SUBSCRIPTION CONFIRMATION MODAL ── -->
    <Teleport to="body">
      <Transition name="modal">
        <div v-if="showCancelModal" class="delete-modal-overlay" @click.self="closeCancelModal" id="cancel-modal-overlay">
          <div class="cancel-modal">
            <!-- Warning glow -->
            <div class="cancel-modal-glow"></div>

            <!-- Icon -->
            <div class="cancel-modal-icon-wrapper">
              <div class="cancel-modal-icon">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z" />
                  <line x1="12" y1="9" x2="12" y2="13" />
                  <line x1="12" y1="17" x2="12.01" y2="17" />
                </svg>
              </div>
              <div class="cancel-modal-icon-ring"></div>
            </div>

            <!-- Content -->
            <h3 class="cancel-modal-title">
              {{ auth.isTrial ? 'Cancel Free Trial?' : 'Cancel Subscription?' }}
            </h3>
            <p class="cancel-modal-desc">
              Are you sure you want to cancel your {{ auth.isTrial ? '7-day trial' : 'Pro subscription' }}?
            </p>

            <div class="cancel-modal-consequences">
              <div class="cancel-modal-consequence-item">
                <span class="cancel-modal-consequence-icon">🔒</span>
                <span>Access to <strong>Daily Missions</strong> will be locked</span>
              </div>
              <div class="cancel-modal-consequence-item">
                <span class="cancel-modal-consequence-icon">🎯</span>
                <span><strong>Goal Tracking</strong> progress will be restricted</span>
              </div>
              <div class="cancel-modal-consequence-item">
                <span class="cancel-modal-consequence-icon">💳</span>
                <span>No recurring charges will be made to your account</span>
              </div>
            </div>

            <!-- Actions -->
            <div class="cancel-modal-actions">
              <button class="profile-btn profile-btn-ghost" @click="closeCancelModal" id="btn-keep-sub">
                Keep {{ auth.isTrial ? 'Trial' : 'Pro' }}
              </button>
              <button
                class="profile-btn cancel-modal-btn-confirm"
                :disabled="isCancelling"
                @click="confirmCancelSubscription"
                id="btn-confirm-cancel-sub"
              >
                <span v-if="isCancelling" class="profile-btn-spinner"></span>
                <span v-else>Yes, Cancel Plan</span>
              </button>
            </div>
          </div>
        </div>
      </Transition>
    </Teleport>
  </div>
</template>

<style scoped>
/* Subscription card styles */
.profile-sub-box {
  background: rgba(255, 255, 255, 0.02);
  border: 1px solid rgba(255, 255, 255, 0.06);
  border-radius: 14px;
  padding: 20px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 20px;
  flex-wrap: wrap;
}

.profile-sub-info {
  flex: 1;
  min-width: 260px;
}

.profile-sub-status-line {
  display: flex;
  align-items: center;
  gap: 10px;
  margin-bottom: 8px;
}

.profile-sub-status-title {
  font-size: 14px;
  font-weight: 500;
  color: rgba(255, 255, 255, 0.7);
}

.sub-badge {
  display: inline-flex;
  align-items: center;
  padding: 3px 10px;
  border-radius: 20px;
  font-size: 12px;
  font-weight: 600;
}

.sub-badge.trial {
  background: rgba(168, 85, 247, 0.15);
  border: 1px solid rgba(168, 85, 247, 0.4);
  color: #c084fc;
}

.sub-badge.active {
  background: rgba(34, 197, 94, 0.15);
  border: 1px solid rgba(34, 197, 94, 0.4);
  color: #4ade80;
}

.sub-badge.restricted {
  background: rgba(239, 68, 68, 0.15);
  border: 1px solid rgba(239, 68, 68, 0.4);
  color: #f87171;
}

.sub-badge.free {
  background: rgba(255, 255, 255, 0.08);
  border: 1px solid rgba(255, 255, 255, 0.15);
  color: rgba(255, 255, 255, 0.7);
}

.profile-sub-text {
  font-size: 13px;
  color: rgba(255, 255, 255, 0.5);
  line-height: 1.5;
  margin: 0;
}

.profile-sub-date {
  color: rgba(255, 255, 255, 0.8);
  font-weight: 500;
}

.profile-btn-cancel-plan {
  background: transparent;
  border: 1px solid rgba(239, 68, 68, 0.35);
  color: #f87171;
  padding: 10px 18px;
  border-radius: 10px;
  font-size: 13px;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.2s ease;
}

.profile-btn-cancel-plan:hover:not(:disabled) {
  background: rgba(239, 68, 68, 0.12);
  border-color: #ef4444;
}

.profile-btn-cancel-plan:disabled {
  opacity: 0.5;
  cursor: not-allowed;
}
</style>
