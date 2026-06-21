<script setup lang="ts">
import { ref } from 'vue'
import { useVentesStore } from '@/stores/ventes'

const store = useVentesStore()

const form = ref({ numero_materiel: '', design: '', etat: 'Bon' as 'Mauvais' | 'Bon' | 'Abîmé', quantite: 1 })

async function submit() {
  store.message = ''
  await store.createMateriel({ ...form.value })
  if (store.message === 'Insertion réussie') {
    form.value = { numero_materiel: '', design: '', etat: 'Bon', quantite: 1 }
  }
}
</script>

<template>
  <div class="page">
    <div class="card">
      <h2>Ajouter un matériel</h2>
      <form @submit.prevent="submit">
        <div class="field">
          <label>N° Matériel</label>
          <input v-model="form.numero_materiel" type="text" placeholder="M001" required />
        </div>
        <div class="field">
          <label>Désignation</label>
          <input v-model="form.design" type="text" placeholder="Nom du matériel" required />
        </div>
        <div class="row">
          <div class="field">
            <label>État</label>
            <select v-model="form.etat" required>
              <option value="Bon">Bon</option>
              <option value="Mauvais">Mauvais</option>
              <option value="Abîmé">Abîmé</option>
            </select>
          </div>
          <div class="field">
            <label>Quantité</label>
            <input v-model.number="form.quantite" type="number" min="1" required />
          </div>
        </div>
        <button type="submit">Ajouter</button>
        <p v-if="store.message" :class="store.message.includes('réussie') ? 'success' : 'error'">
          {{ store.message }}
        </p>
      </form>
    </div>
  </div>
</template>

<style scoped>
.page {
  padding: 2rem;
  display: flex;
  justify-content: center;
}

.card {
  background: white;
  padding: 2rem;
  border-radius: 10px;
  box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
  width: 100%;
  max-width: 480px;
}

h2 {
  margin: 0 0 1.5rem;
  color: #1e3a5f;
}

.field {
  margin-bottom: 1rem;
}

.row {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 1rem;
}

label {
  display: block;
  font-size: 0.85rem;
  color: #555;
  margin-bottom: 0.3rem;
}

input,
select {
  width: 100%;
  padding: 0.6rem 0.8rem;
  border: 1px solid #ddd;
  border-radius: 6px;
  font-size: 0.95rem;
  box-sizing: border-box;
  transition: border-color 0.2s;
  background: white;
}

input:focus,
select:focus {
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

.success {
  color: #16a34a;
  font-size: 0.9rem;
  margin-top: 0.75rem;
}

.error {
  color: #dc2626;
  font-size: 0.9rem;
  margin-top: 0.75rem;
}
</style>
