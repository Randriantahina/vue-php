<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { useVentesStore } from '@/stores/ventes'
import type { Materiel } from '@/models'

const store = useVentesStore()
const editing = ref<Materiel | null>(null)

onMounted(() => store.fetchMateriels())

function startEdit(m: Materiel) {
  editing.value = { ...m }
}

async function saveEdit() {
  if (!editing.value) return
  const { id, ...payload } = editing.value
  await store.updateMateriel(id, payload)
  editing.value = null
}

async function remove(id: number) {
  if (confirm('Supprimer ce matériel ?')) {
    store.message = ''
    await store.deleteMateriel(id)
  }
}
</script>

<template>
  <div class="page">
    <div class="card">
      <h2>Liste des matériels</h2>

      <div v-if="editing" class="edit-form">
        <h3>Modifier le matériel</h3>
        <div class="row">
          <div class="field">
            <label>N° Matériel</label>
            <input v-model="editing.numero_materiel" type="text" />
          </div>
          <div class="field">
            <label>Désignation</label>
            <input v-model="editing.design" type="text" />
          </div>
        </div>
        <div class="row">
          <div class="field">
            <label>État</label>
            <select v-model="editing.etat">
              <option value="Bon">Bon</option>
              <option value="Mauvais">Mauvais</option>
              <option value="Abîmé">Abîmé</option>
            </select>
          </div>
          <div class="field">
            <label>Quantité</label>
            <input v-model.number="editing.quantite" type="number" min="1" />
          </div>
        </div>
        <div class="edit-actions">
          <button class="btn-save" @click="saveEdit">Enregistrer</button>
          <button class="btn-cancel" @click="editing = null">Annuler</button>
        </div>
      </div>

      <table v-if="store.materiels.length">
        <thead>
          <tr>
            <th>N° Matériel</th>
            <th>Désignation</th>
            <th>État</th>
            <th>Quantité</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="m in store.materiels" :key="m.id">
            <td>{{ m.numero_materiel }}</td>
            <td>{{ m.design }}</td>
            <td>
              <span :class="['badge', m.etat.toLowerCase().replace('î', 'i')]">{{ m.etat }}</span>
            </td>
            <td>{{ m.quantite }}</td>
            <td class="actions">
              <button class="btn-edit" @click="startEdit(m)">Modifier</button>
              <button class="btn-delete" @click="remove(m.id)">Supprimer</button>
            </td>
          </tr>
        </tbody>
      </table>
      <p v-else class="empty">Aucun matériel enregistré.</p>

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

.field input,
.field select {
  width: 100%;
  padding: 0.5rem 0.7rem;
  border: 1px solid #ddd;
  border-radius: 6px;
  font-size: 0.9rem;
  box-sizing: border-box;
  background: white;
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

.badge {
  display: inline-block;
  padding: 0.2rem 0.6rem;
  border-radius: 12px;
  font-size: 0.8rem;
  font-weight: 600;
}

.badge.bon {
  background: #dcfce7;
  color: #16a34a;
}

.badge.mauvais {
  background: #fee2e2;
  color: #dc2626;
}

.badge.abime {
  background: #fef3c7;
  color: #d97706;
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
