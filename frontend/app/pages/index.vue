<script setup lang="ts">
import type { ProfitLossReport, Single } from '~/types/api'

definePageMeta({ middleware: 'auth' })

const { $api } = useNuxtApp()
const auth = useAuthStore()

// Satu filter untuk kartu, grafik, dan tabel sekaligus.
const startMonth = ref('2022-01')
const endMonth = ref('2022-03')

const { data, status, error } = useAsyncData(
  'dashboard-trend',
  () =>
    $api<Single<ProfitLossReport>>('/reports/profit-loss', {
      query: { start_month: startMonth.value, end_month: endMonth.value },
    }),
  { watch: [startMonth, endMonth] },
)

const report = computed(() => data.value?.data)

const rangeError = computed(() => {
  const e = error.value as any
  if (!e) return ''
  return e.data?.errors?.end_month?.[0] ?? e.data?.message ?? ''
})

const series = computed(() => {
  const r = report.value
  if (!r) return { periods: [], income: [], expense: [], net: [] }

  return {
    periods: r.periods,
    income: r.periods.map((p) => r.sections.income.total.amounts[p] ?? 0),
    expense: r.periods.map((p) => r.sections.expense.total.amounts[p] ?? 0),
    net: r.periods.map((p) => r.net_income.amounts[p] ?? 0),
  }
})

const tiles = computed(() => {
  const r = report.value

  return [
    { label: 'Total Income', value: r?.sections.income.total.total ?? 0, negative: false },
    { label: 'Total Expense', value: r?.sections.expense.total.total ?? 0, negative: false },
    {
      label: 'Net Income',
      value: r?.net_income.total ?? 0,
      negative: (r?.net_income.total ?? 0) < 0,
    },
  ]
})

// Kembaran tabel dari grafik: nilai harus terbaca tanpa mengandalkan warna.
const showTable = ref(false)

// Render lama dipertahankan dengan opasitas turun; skeleton bikin layout melompat.
const refetching = computed(() => status.value === 'pending' && Boolean(report.value))
</script>

<template>
  <div>
    <div class="flex flex-wrap items-end justify-between gap-3">
      <div>
        <h1 class="text-xl font-semibold text-slate-900">Dashboard</h1>
        <p class="mt-1 text-sm text-slate-500">
          Masuk sebagai {{ auth.user?.name }} &middot; tren pendapatan dan beban per bulan
        </p>
      </div>

      <div class="flex flex-wrap items-end gap-2">
        <div>
          <label class="block text-xs text-slate-500" for="dash-from">Dari bulan</label>
          <input
            id="dash-from"
            v-model="startMonth"
            type="month"
            class="mt-1 h-10 rounded-lg border border-slate-300 px-3 text-sm outline-none focus:border-slate-900"
          >
        </div>
        <div>
          <label class="block text-xs text-slate-500" for="dash-to">Sampai bulan</label>
          <input
            id="dash-to"
            v-model="endMonth"
            type="month"
            class="mt-1 h-10 rounded-lg border border-slate-300 px-3 text-sm outline-none focus:border-slate-900"
          >
        </div>

        <button
          type="button"
          class="h-10 rounded-lg border border-slate-300 px-3.5 text-sm font-medium text-slate-700 transition hover:bg-slate-100"
          @click="showTable = !showTable"
        >
          {{ showTable ? 'Lihat grafik' : 'Lihat tabel' }}
        </button>
      </div>
    </div>

    <p v-if="rangeError" class="mt-4 rounded-lg bg-rose-50 px-3 py-2 text-sm text-rose-700">
      {{ rangeError }}
    </p>

    <div class="mt-4 grid gap-4 sm:grid-cols-3" :class="refetching ? 'opacity-60' : ''">
      <div
        v-for="tile in tiles"
        :key="tile.label"
        class="rounded-xl border border-slate-200 bg-white p-5"
      >
        <p class="text-sm text-slate-500">{{ tile.label }}</p>
        <!-- Tanpa tabular-nums: angka tunggal tidak perlu sejajar vertikal. -->
        <p
          class="mt-1 text-2xl font-semibold"
          :class="tile.negative ? 'text-rose-600' : 'text-slate-900'"
        >
          {{ formatAmount(tile.value, false) }}
        </p>
      </div>
    </div>

    <div class="mt-4 rounded-xl border border-slate-200 bg-white p-5" :class="refetching ? 'opacity-60' : ''">
      <h2 class="text-sm font-medium text-slate-900">Tren per bulan</h2>

      <p v-if="status === 'pending' && !report" class="py-16 text-center text-sm text-slate-400">
        Memuat data…
      </p>

      <p v-else-if="!series.periods.length" class="py-16 text-center text-sm text-slate-400">
        Tidak ada data pada periode ini.
      </p>

      <template v-else>
        <div v-if="!showTable" class="mt-3">
          <DashboardTrendChart
            :periods="series.periods"
            :income="series.income"
            :expense="series.expense"
            :net="series.net"
          />
        </div>

        <div v-else class="mt-3 overflow-x-auto">
          <table class="w-full text-left text-sm">
            <thead class="text-xs uppercase tracking-wide text-slate-500">
              <tr>
                <th class="py-2 font-medium">Bulan</th>
                <th class="py-2 text-right font-medium">Income</th>
                <th class="py-2 text-right font-medium">Expense</th>
                <th class="py-2 text-right font-medium">Net Income</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
              <tr v-for="(period, i) in series.periods" :key="period">
                <td class="py-2 text-slate-600">{{ formatMonth(period) }}</td>
                <td class="py-2 text-right tabular-nums text-slate-900">
                  {{ formatAmount(series.income[i], false) }}
                </td>
                <td class="py-2 text-right tabular-nums text-slate-900">
                  {{ formatAmount(series.expense[i], false) }}
                </td>
                <td
                  class="py-2 text-right tabular-nums"
                  :class="(series.net[i] ?? 0) < 0 ? 'text-rose-600' : 'text-slate-900'"
                >
                  {{ formatAmount(series.net[i], false) }}
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </template>
    </div>
  </div>
</template>
