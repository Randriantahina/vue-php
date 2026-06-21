<script setup lang="ts">
import { useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/auth'

const router = useRouter()
const authStore = useAuthStore()

function logout() {
  authStore.logout()
  router.push('/login')
}
</script>

<template>
  <nav class="navbar">
    <span class="brand">Gestion Matériels</span>
    <div class="links">
      <RouterLink to="/ajout">Ajout</RouterLink>
      <RouterLink to="/liste">Liste</RouterLink>
      <RouterLink to="/bilan">Bilan</RouterLink>
    </div>
    <div class="user-info">
      <span>{{ authStore.user?.email }}</span>
      <button @click="logout">Déconnexion</button>
    </div>
  </nav>
</template>

<style scoped>
.navbar {
  display: flex;
  align-items: center;
  justify-content: space-between;
  background: #1e3a5f;
  color: white;
  padding: 0 2rem;
  height: 56px;
}

.brand {
  font-weight: 700;
  font-size: 1.1rem;
  letter-spacing: 0.5px;
}

.links {
  display: flex;
  gap: 2rem;
}

.links a {
  color: rgba(255, 255, 255, 0.8);
  text-decoration: none;
  font-size: 0.95rem;
  padding: 0.25rem 0;
  border-bottom: 2px solid transparent;
  transition: all 0.2s;
}

.links a:hover,
.links a.router-link-active {
  color: white;
  border-bottom-color: #60a5fa;
}

.user-info {
  display: flex;
  align-items: center;
  gap: 1rem;
  font-size: 0.85rem;
}

.user-info span {
  opacity: 0.7;
}

.user-info button {
  background: rgba(255, 255, 255, 0.15);
  border: 1px solid rgba(255, 255, 255, 0.3);
  color: white;
  padding: 0.3rem 0.8rem;
  border-radius: 4px;
  cursor: pointer;
  font-size: 0.85rem;
  transition: background 0.2s;
}

.user-info button:hover {
  background: rgba(255, 255, 255, 0.25);
}
</style>
