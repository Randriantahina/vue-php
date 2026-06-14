import { createRouter, createWebHistory } from 'vue-router'
import LoginView from '@/views/LoginView.vue'
import AjoutView from '@/views/AjoutView.vue'
import ListeView from '@/views/ListeView.vue'
import BilanView from '@/views/BilanView.vue'

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes: [
    { path: '/', redirect: '/login' },
    { path: '/login', component: LoginView },
    { path: '/ajout', component: AjoutView, meta: { requiresAuth: true } },
    { path: '/liste', component: ListeView, meta: { requiresAuth: true } },
    { path: '/bilan', component: BilanView, meta: { requiresAuth: true } },
  ],
})

router.beforeEach((to) => {
  const token = localStorage.getItem('token')
  if (to.meta.requiresAuth && !token) return '/login'
})

export default router
