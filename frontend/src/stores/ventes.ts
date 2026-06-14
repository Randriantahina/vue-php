import { defineStore } from 'pinia'
import { ref } from 'vue'
import { apiFetch } from '@/services/api'
import type { Vente, Bilan } from '@/models'

export const useVentesStore = defineStore('ventes', () => {
  const ventes = ref<Vente[]>([])
  const bilan = ref<Bilan | null>(null)
  const message = ref('')

  async function fetchVentes() {
    ventes.value = await apiFetch('/api/ventes')
  }

  async function createVente(payload: Omit<Vente, 'id'>) {
    const data = await apiFetch('/api/ventes', {
      method: 'POST',
      body: JSON.stringify(payload),
    })
    message.value = data.id ? 'Insertion réussie' : 'Insertion échouée'
    if (data.id) await fetchVentes()
  }

  async function updateVente(id: number, payload: Omit<Vente, 'id'>) {
    const data = await apiFetch(`/api/ventes/${id}`, {
      method: 'PUT',
      body: JSON.stringify(payload),
    })
    message.value = data.success ? 'Modification réussie' : 'Modification échouée'
    if (data.success) await fetchVentes()
  }

  async function deleteVente(id: number) {
    const data = await apiFetch(`/api/ventes/${id}`, { method: 'DELETE' })
    message.value = data.success ? 'Suppression réussie' : 'Suppression échouée'
    if (data.success) await fetchVentes()
  }

  async function fetchBilan() {
    bilan.value = await apiFetch('/api/bilan')
  }

  return { ventes, bilan, message, fetchVentes, createVente, updateVente, deleteVente, fetchBilan }
})
