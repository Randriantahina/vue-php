<script setup lang="ts">
import { onMounted, ref, watch } from 'vue'
import { Chart, BarController, BarElement, CategoryScale, LinearScale, Tooltip, Legend } from 'chart.js'
import { useVentesStore } from '@/stores/ventes'

Chart.register(BarController, BarElement, CategoryScale, LinearScale, Tooltip, Legend)

const store = useVentesStore()
const canvas = ref<HTMLCanvasElement | null>(null)
let chart: Chart | null = null

function buildChart() {
  if (!canvas.value || !store.bilan?.items?.length) return
  if (chart) chart.destroy()
  chart = new Chart(canvas.value, {
    type: 'bar',
    data: {
      labels: store.bilan.items.map((i) => i.design),
      datasets: [
        {
          label: 'Montant (€)',
          data: store.bilan.items.map((i) => i.montant),
          backgroundColor: '#2563eb',
          borderRadius: 6,
        },
      ],
    },
    options: {
      responsive: true,
      plugins: { legend: { display: false } },
      scales: { y: { beginAtZero: true } },
    },
  })
}

onMounted(async () => {
  await store.fetchBilan()
  buildChart()
})

watch(() => store.bilan, buildChart)
</script>

<template>
  <div class="page">
    <div class="stats">
      <div class="stat-card">
        <span class="label">Montant minimal</span>
        <span class="value">{{ store.bilan ? Number(store.bilan.min).toFixed(2) : '—' }} €</span>
      </div>
      <div class="stat-card">
        <span class="label">Montant maximal</span>
        <span class="value">{{ store.bilan ? Number(store.bilan.max).toFixed(2) : '—' }} €</span>
      </div>
      <div class="stat-card highlight">
        <span class="label">Total</span>
        <span class="value">{{ store.bilan ? Number(store.bilan.total).toFixed(2) : '—' }} €</span>
      </div>
    </div>

    <div class="chart-card">
      <h3>Montant par produit</h3>
      <canvas ref="canvas"></canvas>
    </div>
  </div>
</template>

<style scoped>
.page {
  padding: 2rem;
}

.stats {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 1.25rem;
  margin-bottom: 1.5rem;
}

.stat-card {
  background: white;
  border-radius: 10px;
  padding: 1.5rem;
  box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
  display: flex;
  flex-direction: column;
  gap: 0.5rem;
}

.stat-card.highlight {
  background: #1e3a5f;
  color: white;
}

.label {
  font-size: 0.82rem;
  color: #888;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

.highlight .label {
  color: rgba(255, 255, 255, 0.6);
}

.value {
  font-size: 1.6rem;
  font-weight: 700;
  color: #1e3a5f;
}

.highlight .value {
  color: white;
}

.chart-card {
  background: white;
  border-radius: 10px;
  padding: 1.5rem;
  box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
}

h3 {
  margin: 0 0 1.25rem;
  color: #1e3a5f;
  font-size: 1rem;
}
</style>
