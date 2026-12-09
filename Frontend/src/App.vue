<script setup>
  import { onMounted } from 'vue'
  import ToastContainer from 'vue3-toastify'
  import { useAuthStore } from '@/stores/auth'
  import { isRouteLoading } from '@/router'
  import ScrollToTop from '@/components/ScrollToTop.vue'
  import PageLoader from '@/components/PageLoader.vue'

  const auth = useAuthStore()

  onMounted(async () => {
    await auth.checkAuth()
  })
</script>

<template>
  <PageLoader :show="isRouteLoading" message="Loading..." />
  <router-view v-slot="{ Component }">
    <transition name="auth-fade" mode="out-in">
      <component :is="Component" />
    </transition>
  </router-view>
  <ToastContainer />
  <ScrollToTop />
</template>

<style scoped>
/* Global app-level styling handled by auth.css */
</style>
