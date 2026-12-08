import { defineStore } from 'pinia'
import { ref, computed } from 'vue'

export const useThemeStore = defineStore('theme', () => {
  const currentPreference = ref('light')
  const activeTheme = computed(() => 'light')

  function applyTheme() {
    if (typeof document === 'undefined') return
    document.documentElement.setAttribute('data-theme', 'light')
  }

  function setTheme() {
    currentPreference.value = 'light'
    localStorage.setItem('future_self_theme', 'light')
    applyTheme()
  }

  function initTheme() {
    localStorage.setItem('future_self_theme', 'light')
    applyTheme()
  }

  return {
    currentPreference,
    activeTheme,
    setTheme,
    initTheme,
  }
})
