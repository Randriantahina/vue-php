<script setup lang="ts">
import { onMounted, ref, watch } from 'vue'
import {
  Chart,
  BarController,
  BarElement,
  CategoryScale,
  LinearScale,
  Tooltip,
  Legend,
} from 'chart.js'
import { useVentesStore } from '@/stores/ventes'

Chart.register(BarController, BarElement, CategoryScale, LinearScale, Tooltip, Legend)

const store = useVentesStore()
const canvas = ref<HTMLCanvasElement | null>(null)
let chart: Chart | null = null

function buildChart() {
  if (!canvas.value || !store.bilan) return
  if (chart) chart.destroy()
  chart = new Chart(canvas.value, {
    type: 'bar',
    data: {
      labels: ['Mauvais', 'Bon', 'Abîmé'],
      datasets: [
        {
          label: 'Quantité',
          data: [store.bilan.nb_mauvais, store.bilan.nb_bon, store.bilan.nb_abime],
          backgroundColor: ['#dc2626', '#16a34a', '#d97706'],
          borderRadius: 6,
        },
      ],
    },
    options: {
      responsive: true,
      plugins: { legend: { display: false } },
      scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } },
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
        <span class="label">Quantité totale</span>
        <span class="value">{{ store.bilan ? store.bilan.total_quantite : '—' }}</span>
      </div>
      <div class="stat-card mauvais">
        <span class="label">Mauvais</span>
        <span class="value">{{ store.bilan ? store.bilan.nb_mauvais : '—' }}</span>
      </div>
      <div class="stat-card bon">
        <span class="label">Bon</span>
        <span class="value">{{ store.bilan ? store.bilan.nb_bon : '—' }}</span>
      </div>
      <div class="stat-card abime">
        <span class="label">Abîmé</span>
        <span class="value">{{ store.bilan ? store.bilan.nb_abime : '—' }}</span>
      </div>
    </div>

    <div class="chart-card">
      <h3>Quantité par état</h3>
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
  grid-template-columns: repeat(4, 1fr);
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

.stat-card.mauvais {
  border-left: 4px solid #dc2626;
}

.stat-card.bon {
  border-left: 4px solid #16a34a;
}

.stat-card.abime {
  border-left: 4px solid #d97706;
}

.label {
  font-size: 0.82rem;
  color: #888;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

.value {
  font-size: 1.6rem;
  font-weight: 700;
  color: #1e3a5f;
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
