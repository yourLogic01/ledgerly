<script setup lang="ts">
import type { Paginated, ProfitLossReport, Single, Transaction } from "~/types/api";

definePageMeta({ middleware: "auth" });

const { $api } = useNuxtApp();
const { download, downloading } = useDownload();

// Default ke periode data contoh agar halaman langsung berisi.
const startMonth = ref("2022-01");
const endMonth = ref("2022-03");

const { data, status, error } = useAsyncData(
  "profit-loss",
  () =>
    $api<Single<ProfitLossReport>>("/reports/profit-loss", {
      query: { start_month: startMonth.value, end_month: endMonth.value },
    }),
  { watch: [startMonth, endMonth] },
);

const report = computed(() => data.value?.data);

const rangeError = computed(() => {
  const e = error.value as any;
  if (!e) return "";
  return e.data?.errors?.end_month?.[0] ?? e.data?.message ?? "";
});

/* ---------- export ---------- */

const { feedback, notify } = useNotify();

async function exportFile(kind: "excel" | "pdf") {
  try {
    await download(`/reports/profit-loss/${kind}`, { start_month: startMonth.value, end_month: endMonth.value }, `profit-loss.${kind === "excel" ? "xlsx" : "pdf"}`);
  } catch {
    // Body error respons blob tidak terbaca sebagai JSON, jadi pesannya generik.
    notify("error", `Gagal mengunduh berkas ${kind === "excel" ? "Excel" : "PDF"}.`);
  }
}

/* ---------- drill-down ---------- */

const drill = ref<{ categoryId: number; category: string; period: string } | null>(null);
const drillRows = ref<Transaction[]>([]);
const drillCount = ref(0);
const drillError = ref("");
const drillLoading = ref(false);

async function openDrill(categoryId: number, category: string, period: string) {
  drill.value = { categoryId, category, period };
  drillRows.value = [];
  drillCount.value = 0;
  drillError.value = "";
  drillLoading.value = true;

  const { from, to } = monthRange(period);

  try {
    // Tanpa endpoint khusus: endpoint transaksi biasa + filter kategori dan rentang bulan.
    const res = await $api<Paginated<Transaction>>("/transactions", {
      query: { coa_category_id: categoryId, date_from: from, date_to: to, per_page: 100 },
    });
    drillRows.value = res.data;
    drillCount.value = res.meta.total;
  } catch (e: any) {
    // Tanpa catch, modal keliru menampilkan "tidak ada transaksi".
    drillError.value = e?.data?.message ?? "Gagal memuat transaksi.";
  } finally {
    drillLoading.value = false;
  }
}

const drillTotal = computed(() => drillRows.value.reduce((sum, row) => sum + row.debit + row.credit, 0));

// per_page dibatasi 100; lebih dari itu, total modal tidak sama dengan nilai sel.
const drillTruncated = computed(() => drillCount.value > drillRows.value.length);
</script>

<template>
  <div>
    <div class="flex flex-wrap items-end justify-between gap-3">
      <div>
        <h1 class="text-xl font-semibold text-slate-900">Laporan Profit/Loss</h1>
        <p class="mt-1 text-sm text-slate-500">Klik nominal mana pun untuk melihat transaksi penyusunnya.</p>
      </div>

      <!-- h-10 dikunci di input dan tombol: input[type=month] punya tinggi bawaan browser. -->
      <div class="flex flex-wrap items-end gap-2">
        <div>
          <label class="block text-xs text-slate-500" for="from">Dari bulan</label>
          <input
            id="from"
            v-model="startMonth"
            type="month"
            class="mt-1 h-10 rounded-lg border border-slate-300 px-3 text-sm outline-none focus:border-slate-900"
          >
        </div>
        <div>
          <label class="block text-xs text-slate-500" for="to">Sampai bulan</label>
          <input
            id="to"
            v-model="endMonth"
            type="month"
            class="mt-1 h-10 rounded-lg border border-slate-300 px-3 text-sm outline-none focus:border-slate-900"
          >
        </div>

        <button
          type="button"
          :disabled="downloading || !report"
          class="inline-flex h-10 items-center gap-2 rounded-lg bg-emerald-600 px-3.5 text-sm font-medium text-white transition hover:bg-emerald-700 disabled:cursor-not-allowed disabled:opacity-50"
          @click="exportFile('excel')"
        >
          <svg
            class="size-4"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="1.8"
            stroke-linecap="round"
            stroke-linejoin="round"
            aria-hidden="true"
          >
            <rect x="4" y="4" width="16" height="16" rx="1.5" />
            <path d="M4 10h16M4 15h16M10 4v16" />
          </svg>
          Excel
        </button>

        <button
          type="button"
          :disabled="downloading || !report"
          class="inline-flex h-10 items-center gap-2 rounded-lg bg-rose-600 px-3.5 text-sm font-medium text-white transition hover:bg-rose-700 disabled:cursor-not-allowed disabled:opacity-50"
          @click="exportFile('pdf')"
        >
          <svg
            class="size-4"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="1.8"
            stroke-linecap="round"
            stroke-linejoin="round"
            aria-hidden="true"
          >
            <path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8z" />
            <path d="M14 3v5h5" />
            <path d="M9 13h6M9 17h4" />
          </svg>
          PDF
        </button>
      </div>
    </div>

    <p v-if="rangeError" class="mt-4 rounded-lg bg-rose-50 px-3 py-2 text-sm text-rose-700">
      {{ rangeError }}
    </p>

    <p
      v-if="feedback"
      class="mt-4 rounded-lg px-3 py-2 text-sm"
      :class="feedback.kind === 'ok' ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700'"
    >
      {{ feedback.text }}
    </p>

    <div class="mt-4 overflow-x-auto rounded-xl border border-slate-200 bg-white">
      <table class="w-full min-w-max text-left text-sm">
        <thead>
          <tr class="bg-yellow-200 text-slate-900">
            <th class="px-4 py-3 font-semibold">Category</th>
            <th v-for="p in report?.periods" :key="p" class="px-4 py-3 text-right font-semibold">
              {{ formatMonth(p) }}
            </th>
            <th class="px-4 py-3 text-right font-semibold">Total</th>
          </tr>
        </thead>

        <tbody v-if="status === 'pending'">
          <tr>
            <td :colspan="(report?.periods.length ?? 3) + 2" class="px-4 py-10 text-center text-slate-400">Memuat laporan…</td>
          </tr>
        </tbody>

        <tbody v-else-if="report">
          <tr v-for="row in report.sections.income.rows" :key="`i-${row.category_id}`" class="bg-emerald-50">
            <td class="px-4 py-2.5 text-slate-800">{{ row.category }}</td>
            <td v-for="p in report.periods" :key="p" class="px-4 py-2.5 text-right tabular-nums">
              <button type="button" class="rounded px-1 underline-offset-2 transition hover:bg-emerald-200 hover:underline" @click="openDrill(row.category_id, row.category, p)">
                {{ formatAmount(row.amounts[p], false) }}
              </button>
            </td>
            <td class="px-4 py-2.5 text-right font-medium tabular-nums">
              {{ formatAmount(row.total, false) }}
            </td>
          </tr>

          <tr class="bg-emerald-200 font-semibold text-slate-900">
            <td class="px-4 py-2.5">Total Income</td>
            <td v-for="p in report.periods" :key="p" class="px-4 py-2.5 text-right tabular-nums">
              {{ formatAmount(report.sections.income.total.amounts[p], false) }}
            </td>
            <td class="px-4 py-2.5 text-right tabular-nums">
              {{ formatAmount(report.sections.income.total.total, false) }}
            </td>
          </tr>

          <tr v-for="row in report.sections.expense.rows" :key="`e-${row.category_id}`" class="bg-orange-50">
            <td class="px-4 py-2.5 text-slate-800">{{ row.category }}</td>
            <td v-for="p in report.periods" :key="p" class="px-4 py-2.5 text-right tabular-nums">
              <button type="button" class="rounded px-1 underline-offset-2 transition hover:bg-orange-200 hover:underline" @click="openDrill(row.category_id, row.category, p)">
                {{ formatAmount(row.amounts[p], false) }}
              </button>
            </td>
            <td class="px-4 py-2.5 text-right font-medium tabular-nums">
              {{ formatAmount(row.total, false) }}
            </td>
          </tr>

          <tr class="bg-orange-300 font-semibold text-slate-900">
            <td class="px-4 py-2.5">Total Expense</td>
            <td v-for="p in report.periods" :key="p" class="px-4 py-2.5 text-right tabular-nums">
              {{ formatAmount(report.sections.expense.total.amounts[p], false) }}
            </td>
            <td class="px-4 py-2.5 text-right tabular-nums">
              {{ formatAmount(report.sections.expense.total.total, false) }}
            </td>
          </tr>

          <tr class="border-t-2 border-slate-300 font-semibold text-slate-900">
            <td class="px-4 py-3">Net Income</td>
            <td v-for="p in report.periods" :key="p" class="px-4 py-3 text-right tabular-nums" :class="report.net_income.amounts[p]! < 0 ? 'text-rose-600' : ''">
              {{ formatAmount(report.net_income.amounts[p], false) }}
            </td>
            <td class="px-4 py-3 text-right tabular-nums">
              {{ formatAmount(report.net_income.total, false) }}
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <AppModal v-if="drill" :title="`${drill.category} — ${formatMonth(drill.period)}`" @close="drill = null">
      <p v-if="drillLoading" class="py-6 text-center text-sm text-slate-400">Memuat transaksi…</p>

      <p v-else-if="drillError" class="py-6 text-center text-sm text-rose-600">{{ drillError }}</p>

      <p v-else-if="!drillRows.length" class="py-6 text-center text-sm text-slate-400">Tidak ada transaksi pada periode ini.</p>

      <div v-else>
        <table class="w-full text-left text-sm">
          <thead class="text-xs uppercase tracking-wide text-slate-500">
            <tr>
              <th class="py-2 font-medium">Tanggal</th>
              <th class="py-2 font-medium">COA</th>
              <th class="py-2 text-right font-medium">Nominal</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100">
            <tr v-for="row in drillRows" :key="row.id">
              <td class="whitespace-nowrap py-2 text-slate-600">
                {{ formatDate(row.transaction_date) }}
              </td>
              <td class="py-2">
                <span class="font-mono text-slate-700">{{ row.coa?.code }}</span>
                <span class="ml-2 text-slate-600">{{ row.description ?? row.coa?.name }}</span>
              </td>
              <td class="py-2 text-right tabular-nums text-slate-900">
                {{ formatAmount(row.debit + row.credit) }}
              </td>
            </tr>
          </tbody>
          <tfoot>
            <tr class="border-t border-slate-200 font-semibold">
              <td class="py-2" colspan="2">Total</td>
              <td class="py-2 text-right tabular-nums">{{ formatAmount(drillTotal) }}</td>
            </tr>
          </tfoot>
        </table>

        <p v-if="drillTruncated" class="mt-3 rounded-lg bg-amber-50 px-3 py-2 text-xs text-amber-800">
          Menampilkan {{ drillRows.length }} dari {{ drillCount }} transaksi. Jumlah di atas
          hanya menghitung baris yang tampil, jadi belum tentu sama dengan nilai sel laporan.
        </p>
      </div>
    </AppModal>
  </div>
</template>
