import { defineStore } from 'pinia'
import { ref } from 'vue'
import { apiFetch } from '@/services/api'
import type { Materiel, Bilan } from '@/models'

export const useVentesStore = defineStore('ventes', () => {
  const materiels = ref<Materiel[]>([])
  const bilan = ref<Bilan | null>(null)
  const message = ref('')

  async function fetchMateriels() {
    materiels.value = await apiFetch('/api/materiels')
  }

  async function createMateriel(payload: Omit<Materiel, 'id'>) {
    const data = await apiFetch('/api/materiels', {
      method: 'POST',
      body: JSON.stringify(payload),
    })
    message.value = data.id ? 'Insertion réussie' : 'Insertion échouée'
    if (data.id) await fetchMateriels()
  }

  async function updateMateriel(id: number, payload: Omit<Materiel, 'id'>) {
    const data = await apiFetch(`/api/materiels/${id}`, {
      method: 'PUT',
      body: JSON.stringify(payload),
    })
    message.value = data.success ? 'Modification réussie' : 'Modification échouée'
    if (data.success) await fetchMateriels()
  }

  async function deleteMateriel(id: number) {
    const data = await apiFetch(`/api/materiels/${id}`, { method: 'DELETE' })
    message.value = data.success ? 'Suppression réussie' : 'Suppression échouée'
    if (data.success) await fetchMateriels()
  }

  async function fetchBilan() {
    bilan.value = await apiFetch('/api/bilan')
  }

  return { materiels, bilan, message, fetchMateriels, createMateriel, updateMateriel, deleteMateriel, fetchBilan }
})
