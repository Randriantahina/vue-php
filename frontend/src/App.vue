<script setup lang="ts">
import { useAuthStore } from '@/stores/auth'
import AppNav from '@/components/AppNav.vue'

const authStore = useAuthStore()
</script>

<template>
  <AppNav v-if="authStore.isAuthenticated" />
  <RouterView />
</template>

<style>
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

body {
  font-family: system-ui, -apple-system, sans-serif;
  background: #f5f7fa;
  color: #1a1a1a;
}
</style>
