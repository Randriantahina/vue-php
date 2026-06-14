<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { useVentesStore } from '@/stores/ventes'
import type { Vente } from '@/models'

const store = useVentesStore()
const editing = ref<Vente | null>(null)

onMounted(() => store.fetchVentes())

function startEdit(vente: Vente) {
  editing.value = { ...vente }
}

async function saveEdit() {
  if (!editing.value) return
  const { id, ...payload } = editing.value
  await store.updateVente(id, payload)
  editing.value = null
}

async function remove(id: number) {
  if (confirm('Supprimer cette vente ?')) {
    store.message = ''
    await store.deleteVente(id)
  }
}
</script>

<template>
  <div class="page">
    <div class="card">
      <h2>Liste des ventes</h2>

      <div v-if="editing" class="edit-form">
        <h3>Modifier la vente</h3>
        <div class="row">
          <div class="field">
            <label>N° Produit</label>
            <input v-model="editing.product_number" type="text" />
          </div>
          <div class="field">
            <label>Désignation</label>
            <input v-model="editing.design" type="text" />
          </div>
        </div>
        <div class="row">
          <div class="field">
            <label>Prix (€)</label>
            <input v-model.number="editing.price" type="number" step="0.01" />
          </div>
          <div class="field">
            <label>Quantité</label>
            <input v-model.number="editing.quantity" type="number" />
          </div>
        </div>
        <div class="edit-actions">
          <button class="btn-save" @click="saveEdit">Enregistrer</button>
          <button class="btn-cancel" @click="editing = null">Annuler</button>
        </div>
      </div>

      <table v-if="store.ventes.length">
        <thead>
          <tr>
            <th>Désignation</th>
            <th>Prix (€)</th>
            <th>Quantité</th>
            <th>Montant (€)</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="v in store.ventes" :key="v.id">
            <td>{{ v.design }}</td>
            <td>{{ Number(v.price).toFixed(2) }}</td>
            <td>{{ v.quantity }}</td>
            <td>{{ (Number(v.price) * Number(v.quantity)).toFixed(2) }}</td>
            <td class="actions">
              <button class="btn-edit" @click="startEdit(v)">Modifier</button>
              <button class="btn-delete" @click="remove(v.id)">Supprimer</button>
            </td>
          </tr>
        </tbody>
      </table>
      <p v-else class="empty">Aucune vente enregistrée.</p>

      <p v-if="store.message" :class="store.message.includes('réussie') ? 'success' : 'error'">
        {{ store.message }}
      </p>
    </div>
  </div>
</template>

<style scoped>
.page {
  padding: 2rem;
}

.card {
  background: white;
  padding: 2rem;
  border-radius: 10px;
  box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
}

h2 {
  margin: 0 0 1.5rem;
  color: #1e3a5f;
}

h3 {
  margin: 0 0 1rem;
  color: #1e3a5f;
  font-size: 1rem;
}

.edit-form {
  background: #f5f7fa;
  padding: 1.25rem;
  border-radius: 8px;
  margin-bottom: 1.5rem;
  border: 1px solid #e2e8f0;
}

.row {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 1rem;
  margin-bottom: 1rem;
}

.field label {
  display: block;
  font-size: 0.82rem;
  color: #555;
  margin-bottom: 0.25rem;
}

.field input {
  width: 100%;
  padding: 0.5rem 0.7rem;
  border: 1px solid #ddd;
  border-radius: 6px;
  font-size: 0.9rem;
  box-sizing: border-box;
}

.edit-actions {
  display: flex;
  gap: 0.75rem;
}

table {
  width: 100%;
  border-collapse: collapse;
}

th {
  text-align: left;
  padding: 0.6rem 0.8rem;
  background: #f5f7fa;
  color: #555;
  font-size: 0.85rem;
  border-bottom: 2px solid #e2e8f0;
}

td {
  padding: 0.7rem 0.8rem;
  border-bottom: 1px solid #f0f0f0;
  font-size: 0.9rem;
}

tr:hover td {
  background: #fafbfc;
}

.actions {
  display: flex;
  gap: 0.5rem;
}

button {
  padding: 0.35rem 0.75rem;
  border: none;
  border-radius: 5px;
  cursor: pointer;
  font-size: 0.82rem;
  transition: opacity 0.2s;
}

button:hover {
  opacity: 0.85;
}

.btn-edit {
  background: #2563eb;
  color: white;
}

.btn-delete {
  background: #dc2626;
  color: white;
}

.btn-save {
  background: #16a34a;
  color: white;
}

.btn-cancel {
  background: #6b7280;
  color: white;
}

.empty {
  color: #999;
  text-align: center;
  padding: 2rem 0;
}

.success {
  color: #16a34a;
  font-size: 0.9rem;
  margin-top: 1rem;
}

.error {
  color: #dc2626;
  font-size: 0.9rem;
  margin-top: 1rem;
}
</style>
