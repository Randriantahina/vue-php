import { defineStore } from 'pinia'
import { ref, computed } from 'vue'
import { apiFetch } from '@/services/api'
import type { User } from '@/models'

export const useAuthStore = defineStore('auth', () => {
  const token = ref<string | null>(localStorage.getItem('token'))
  const user = ref<User | null>(JSON.parse(localStorage.getItem('user') ?? 'null'))

  const isAuthenticated = computed(() => !!token.value)

  async function login(email: string, password: string): Promise<string | null> {
    const data = await apiFetch('/api/login', {
      method: 'POST',
      body: JSON.stringify({ email, password }),
    })
    if (data.error) return data.error
    token.value = data.token
    user.value = { username: data.username, email: data.email }
    localStorage.setItem('token', data.token)
    localStorage.setItem('user', JSON.stringify(user.value))
    return null
  }

  async function register(
    username: string,
    email: string,
    password: string,
  ): Promise<string | null> {
    const data = await apiFetch('/api/register', {
      method: 'POST',
      body: JSON.stringify({ username, email, password }),
    })
    if (data.error) return data.error
    return null
  }

  function logout() {
    token.value = null
    user.value = null
    localStorage.removeItem('token')
    localStorage.removeItem('user')
  }

  return { token, user, isAuthenticated, login, register, logout }
})
