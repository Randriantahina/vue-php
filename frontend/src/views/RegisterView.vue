<script setup lang="ts">
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/auth'

const router = useRouter()
const authStore = useAuthStore()

const username = ref('')
const email = ref('')
const password = ref('')
const confirm = ref('')
const error = ref('')
const success = ref('')

async function submit() {
  error.value = ''
  success.value = ''

  if (password.value !== confirm.value) {
    error.value = 'Les mots de passe ne correspondent pas'
    return
  }

  const err = await authStore.register(username.value, email.value, password.value)
  if (err) {
    error.value = err
  } else {
    success.value = 'Inscription réussie ! Redirection...'
    setTimeout(() => router.push('/login'), 1500)
  }
}
</script>

<template>
  <div class="register-page">
    <div class="card">
      <h2>Inscription</h2>
      <form @submit.prevent="submit">
        <div class="field">
          <label>Nom d'utilisateur</label>
          <input v-model="username" type="text" placeholder="Jean Dupont" required />
        </div>
        <div class="field">
          <label>Email</label>
          <input v-model="email" type="email" placeholder="email@exemple.com" required />
        </div>
        <div class="field">
          <label>Mot de passe</label>
          <input v-model="password" type="password" placeholder="••••••••" required />
        </div>
        <div class="field">
          <label>Confirmer le mot de passe</label>
          <input v-model="confirm" type="password" placeholder="••••••••" required />
        </div>
        <p v-if="error" class="error">{{ error }}</p>
        <p v-if="success" class="success">{{ success }}</p>
        <button type="submit">S'inscrire</button>
      </form>
      <p class="link">
        Déjà un compte ? <RouterLink to="/login">Se connecter</RouterLink>
      </p>
    </div>
  </div>
</template>

<style scoped>
.register-page {
  min-height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
  background: #f5f7fa;
}

.card {
  background: white;
  padding: 2.5rem;
  border-radius: 10px;
  box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
  width: 100%;
  max-width: 380px;
}

h2 {
  margin: 0 0 1.5rem;
  color: #1e3a5f;
  font-size: 1.5rem;
  text-align: center;
}

.field {
  margin-bottom: 1rem;
}

label {
  display: block;
  font-size: 0.85rem;
  color: #555;
  margin-bottom: 0.3rem;
}

input {
  width: 100%;
  padding: 0.6rem 0.8rem;
  border: 1px solid #ddd;
  border-radius: 6px;
  font-size: 0.95rem;
  box-sizing: border-box;
  transition: border-color 0.2s;
}

input:focus {
  outline: none;
  border-color: #2563eb;
}

button {
  width: 100%;
  padding: 0.7rem;
  background: #2563eb;
  color: white;
  border: none;
  border-radius: 6px;
  font-size: 1rem;
  cursor: pointer;
  margin-top: 0.5rem;
  transition: background 0.2s;
}

button:hover {
  background: #1d4ed8;
}

.error {
  color: #dc2626;
  font-size: 0.85rem;
  margin: 0.5rem 0;
}

.success {
  color: #16a34a;
  font-size: 0.85rem;
  margin: 0.5rem 0;
}

.link {
  text-align: center;
  margin-top: 1.25rem;
  font-size: 0.85rem;
  color: #666;
}

.link a {
  color: #2563eb;
  text-decoration: none;
  font-weight: 500;
}

.link a:hover {
  text-decoration: underline;
}
</style>
