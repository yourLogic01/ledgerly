<script setup lang="ts">
import {
  CategoryScale,
  Chart as ChartJS,
  Legend,
  LineElement,
  LinearScale,
  PointElement,
  Tooltip,
  type Chart,
  type ChartOptions,
  type Plugin,
} from 'chart.js'
import { Line } from 'vue-chartjs'

ChartJS.register(CategoryScale, LinearScale, PointElement, LineElement, Tooltip, Legend)

const props = defineProps<{
  periods: string[]
  income: number[]
  expense: number[]
  net: number[]
}>()

// Warna mengikuti entitas, bukan peringkat — Income tetap biru walau nilainya di bawah Expense.
const SERIES = {
  income: '#2a78d6',
  expense: '#eb6834',
  net: '#1baf7a',
} as const

const INK = {
  secondary: '#52514e',
  muted: '#898781',
  grid: '#e1e0d9',
  axis: '#c3c2b7',
  surface: '#ffffff',
} as const

const legend = [
  { key: 'income', label: 'Income', color: SERIES.income },
  { key: 'expense', label: 'Expense', color: SERIES.expense },
  { key: 'net', label: 'Net Income', color: SERIES.net },
]

/** 12500000 -> "12,5 jt" untuk tick sumbu Y. */
function compact(value: number): string {
  const abs = Math.abs(value)

  if (abs >= 1_000_000_000) return `${(value / 1_000_000_000).toLocaleString('id-ID', { maximumFractionDigits: 1 })} m`
  if (abs >= 1_000_000) return `${(value / 1_000_000).toLocaleString('id-ID', { maximumFractionDigits: 1 })} jt`
  if (abs >= 1_000) return `${(value / 1_000).toLocaleString('id-ID', { maximumFractionDigits: 0 })} rb`

  return value.toLocaleString('id-ID')
}

const chartData = computed(() => ({
  labels: props.periods.map(formatMonth),
  datasets: [
    { label: 'Income', data: props.income, borderColor: SERIES.income, backgroundColor: SERIES.income },
    { label: 'Expense', data: props.expense, borderColor: SERIES.expense, backgroundColor: SERIES.expense },
    { label: 'Net Income', data: props.net, borderColor: SERIES.net, backgroundColor: SERIES.net },
  ],
}))

/** Garis bidik vertikal — tidak ada bawaan di Chart.js. */
const crosshair: Plugin<'line'> = {
  id: 'crosshair',
  afterDatasetsDraw(chart: Chart) {
    const active = chart.getActiveElements()
    if (!active.length) return

    const x = active[0]!.element.x
    const { top, bottom } = chart.chartArea
    const ctx = chart.ctx

    ctx.save()
    ctx.beginPath()
    ctx.moveTo(x, top)
    ctx.lineTo(x, bottom)
    ctx.lineWidth = 1
    ctx.strokeStyle = INK.axis
    ctx.stroke()
    ctx.restore()
  },
}

/**
 * Nama seri di ujung garis. Warna Net Income hanya 2,82:1 terhadap latar putih,
 * di bawah ambang 3:1, jadi identitas seri tidak boleh bergantung pada warna saja.
 */
const endLabels: Plugin<'line'> = {
  id: 'endLabels',
  afterDatasetsDraw(chart: Chart) {
    const ctx = chart.ctx
    const placed: { y: number; text: string }[] = []

    chart.data.datasets.forEach((dataset, index) => {
      const meta = chart.getDatasetMeta(index)
      const last = meta.data[meta.data.length - 1]
      if (!last) return

      placed.push({ y: last.y, text: String(dataset.label ?? '') })
    })

    // Dorong label yang bertumpuk saat garis berdekatan.
    placed.sort((a, b) => a.y - b.y)
    for (let i = 1; i < placed.length; i++) {
      const gap = placed[i]!.y - placed[i - 1]!.y
      if (gap < 14) placed[i]!.y = placed[i - 1]!.y + 14
    }

    ctx.save()
    ctx.font = '500 11px system-ui, -apple-system, "Segoe UI", sans-serif'
    ctx.fillStyle = INK.secondary
    ctx.textAlign = 'left'
    ctx.textBaseline = 'middle'

    const x = chart.chartArea.right + 8
    placed.forEach((item) => ctx.fillText(item.text, x, item.y))

    ctx.restore()
  },
}

const options = computed<ChartOptions<'line'>>(() => ({
  responsive: true,
  maintainAspectRatio: false,
  // Ruang kanan untuk label ujung garis.
  layout: { padding: { right: 76, top: 8 } },
  interaction: { mode: 'index', intersect: false },
  plugins: {
    // Legend digambar sebagai HTML di bawah, bukan di canvas.
    legend: { display: false },
    tooltip: {
      backgroundColor: '#0b0b0b',
      padding: 10,
      cornerRadius: 8,
      titleFont: { size: 12, weight: 'normal' },
      bodyFont: { size: 12 },
      displayColors: true,
      boxWidth: 8,
      boxHeight: 8,
      boxPadding: 4,
      callbacks: {
        label: (ctx) => ` ${ctx.dataset.label}: ${formatAmount(ctx.parsed.y, false)}`,
      },
    },
  },
  elements: {
    line: { borderWidth: 2, tension: 0 },
    // Cincin putih memisahkan titik yang saling bertumpuk.
    point: {
      radius: 4,
      hoverRadius: 6,
      borderWidth: 2,
      borderColor: INK.surface,
      hitRadius: 12,
    },
  },
  scales: {
    x: {
      grid: { display: false },
      border: { color: INK.axis },
      ticks: { color: INK.muted, font: { size: 11 } },
    },
    y: {
      beginAtZero: true,
      grid: { color: INK.grid },
      border: { display: false },
      ticks: {
        color: INK.muted,
        font: { size: 11 },
        callback: (value) => compact(Number(value)),
      },
    },
  },
}))
</script>

<template>
  <div>
    <div class="h-72">
      <Line :data="chartData" :options="options" :plugins="[crosshair, endLabels]" />
    </div>

    <ul class="mt-4 flex flex-wrap items-center gap-x-5 gap-y-2">
      <li v-for="item in legend" :key="item.key" class="flex items-center gap-2 text-sm text-slate-600">
        <span class="size-2.5 rounded-full" :style="{ backgroundColor: item.color }" />
        {{ item.label }}
      </li>
    </ul>
  </div>
</template>
