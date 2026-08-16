<script setup lang="ts">
import type { ChartOfAccount, Paginated, Single, Transaction } from '~/types/api'

definePageMeta({ middleware: 'auth' })

const { $api } = useNuxtApp()

/* ---------- filter & paginasi ---------- */

const { input: searchInput, debounced: search, reset: resetSearch } = useDebouncedSearch()
const coaId = ref('')
const type = ref('')
const dateFrom = ref('')
const dateTo = ref('')
const page = ref(1)

watch([search, coaId, type, dateFrom, dateTo], () => (page.value = 1))

const { data, status, error, refresh } = useAsyncData(
  'transactions',
  () =>
    $api<Paginated<Transaction>>('/transactions', {
      query: {
        search: search.value || undefined,
        coa_id: coaId.value || undefined,
        type: type.value || undefined,
        date_from: dateFrom.value || undefined,
        date_to: dateTo.value || undefined,
        page: page.value,
        per_page: 10,
      },
    }),
  { watch: [search, coaId, type, dateFrom, dateTo, page] },
)

const { data: accounts } = useAsyncData('coa-options', () =>
  $api<Paginated<ChartOfAccount>>('/chart-of-accounts', { query: { per_page: 100 } }),
)

function resetFilters() {
  resetSearch()
  coaId.value = ''
  type.value = ''
  dateFrom.value = ''
  dateTo.value = ''
}

// Tanpa ini, gagal memuat tampil sebagai "tidak ada data" — menyesatkan.
const listError = computed(() => {
  const e = error.value as any
  if (!e) return ''
  return e.data?.message ?? 'Gagal memuat daftar transaksi.'
})

/* ---------- notifikasi ---------- */

const { feedback, notify } = useNotify()

/* ---------- tambah & ubah ---------- */

const showForm = ref(false)
const editing = ref<Transaction | null>(null)
const errors = ref<Record<string, string[]>>({})
const saving = ref(false)

const form = reactive({
  transaction_date: '',
  coa_id: '' as string | number,
  description: '',
  direction: 'debit' as 'debit' | 'credit',
  amount: 0,
})

function openCreate() {
  editing.value = null
  form.transaction_date = new Date().toISOString().slice(0, 10)
  form.coa_id = ''
  form.description = ''
  form.direction = 'debit'
  form.amount = 0
  errors.value = {}
  showForm.value = true
}

function openEdit(trx: Transaction) {
  editing.value = trx
  form.transaction_date = trx.transaction_date
  form.coa_id = trx.coa_id
  form.description = trx.description ?? ''
  // Arah disimpulkan dari sisi yang terisi — kebalikan dari pemetaan saat submit.
  form.direction = trx.debit > 0 ? 'debit' : 'credit'
  form.amount = trx.debit > 0 ? trx.debit : trx.credit
  errors.value = {}
  showForm.value = true
}

async function save() {
  saving.value = true
  errors.value = {}

  // Nominal + arah dipetakan jadi dua kolom yang diminta backend.
  const body = {
    transaction_date: form.transaction_date,
    coa_id: form.coa_id,
    description: form.description || null,
    debit: form.direction === 'debit' ? form.amount : 0,
    credit: form.direction === 'credit' ? form.amount : 0,
  }

  try {
    const res = editing.value
      ? await $api<Single<Transaction>>(`/transactions/${editing.value.id}`, {
          method: 'PUT',
          body,
        })
      : await $api<Single<Transaction>>('/transactions', { method: 'POST', body })

    showForm.value = false
    notify('ok', res.message)
    await refresh()
  } catch (error: any) {
    if (error?.status === 422) {
      errors.value = error.data?.errors ?? {}
    } else {
      notify('error', error.data?.message ?? 'Gagal menyimpan data.')
    }
  } finally {
    saving.value = false
  }
}

/* ---------- hapus ---------- */

const deleting = ref<Transaction | null>(null)
const removing = ref(false)

async function remove() {
  if (!deleting.value) return
  removing.value = true

  try {
    const res = await $api<{ message: string }>(`/transactions/${deleting.value.id}`, {
      method: 'DELETE',
    })

    deleting.value = null
    notify('ok', res.message)
    await refresh()

    if (data.value?.data.length === 0 && page.value > 1) {
      page.value -= 1
    }
  } catch (error: any) {
    deleting.value = null
    notify('error', error.data?.message ?? 'Gagal menghapus data.')
  } finally {
    removing.value = false
  }
}
</script>

<template>
  <div>
    <div class="flex flex-wrap items-center justify-between gap-3">
      <div>
        <h1 class="text-xl font-semibold text-slate-900">Transaksi</h1>
        <p class="mt-1 text-sm text-slate-500">
          Setiap baris mengisi salah satu sisi saja: debit atau credit.
        </p>
      </div>

      <button
        type="button"
        class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-medium text-white transition hover:bg-slate-800"
        @click="openCreate"
      >
        Tambah Transaksi
      </button>
    </div>

    <p
      v-if="feedback"
      class="mt-4 rounded-lg px-3 py-2 text-sm"
      :class="feedback.kind === 'ok' ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700'"
    >
      {{ feedback.text }}
    </p>

    <div class="mt-4 rounded-xl border border-slate-200 bg-white">
      <div class="grid gap-3 border-b border-slate-200 p-4 sm:grid-cols-2 lg:grid-cols-6">
        <input
          v-model="searchInput"
          type="search"
          placeholder="Cari deskripsi…"
          class="rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none focus:border-slate-900 lg:col-span-2"
        >
        <select
          v-model="coaId"
          class="rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none focus:border-slate-900"
        >
          <option value="">Semua COA</option>
          <option v-for="a in accounts?.data" :key="a.id" :value="a.id">
            {{ a.code }} – {{ a.name }}
          </option>
        </select>
        <select
          v-model="type"
          class="rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none focus:border-slate-900"
        >
          <option value="">Semua tipe</option>
          <option value="income">Income</option>
          <option value="expense">Expense</option>
        </select>
        <input
          v-model="dateFrom"
          type="date"
          class="rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none focus:border-slate-900"
        >
        <input
          v-model="dateTo"
          type="date"
          class="rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none focus:border-slate-900"
        >
      </div>

      <div class="border-b border-slate-200 px-4 py-2">
        <button
          type="button"
          class="text-xs text-slate-500 transition hover:text-slate-900"
          @click="resetFilters"
        >
          Bersihkan filter
        </button>
      </div>

      <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
          <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
            <tr>
              <th class="px-4 py-3 font-medium">Tanggal</th>
              <th class="px-4 py-3 font-medium">COA</th>
              <th class="px-4 py-3 font-medium">Deskripsi</th>
              <th class="px-4 py-3 text-right font-medium">Debit</th>
              <th class="px-4 py-3 text-right font-medium">Credit</th>
              <th class="px-4 py-3 text-right font-medium">Aksi</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100">
            <tr v-if="status === 'pending'">
              <td colspan="6" class="px-4 py-8 text-center text-slate-400">Memuat…</td>
            </tr>
            <tr v-else-if="listError">
              <td colspan="6" class="px-4 py-8 text-center text-rose-600">{{ listError }}</td>
            </tr>
            <tr v-else-if="!data?.data.length">
              <td colspan="6" class="px-4 py-8 text-center text-slate-400">
                Tidak ada transaksi yang cocok.
              </td>
            </tr>
            <tr v-for="row in data?.data" v-else :key="row.id" class="hover:bg-slate-50">
              <td class="whitespace-nowrap px-4 py-3 text-slate-600">
                {{ formatDate(row.transaction_date) }}
              </td>
              <td class="px-4 py-3">
                <span class="font-mono text-slate-700">{{ row.coa?.code }}</span>
                <span class="ml-2 text-slate-600">{{ row.coa?.name }}</span>
              </td>
              <td class="px-4 py-3 text-slate-600">{{ row.description ?? '—' }}</td>
              <td class="px-4 py-3 text-right tabular-nums text-slate-900">
                {{ formatAmount(row.debit) }}
              </td>
              <td class="px-4 py-3 text-right tabular-nums text-slate-900">
                {{ formatAmount(row.credit) }}
              </td>
              <td class="whitespace-nowrap px-4 py-3 text-right">
                <button
                  type="button"
                  class="rounded-md px-2 py-1 font-medium text-slate-600 transition hover:bg-slate-200 hover:text-slate-900"
                  @click="openEdit(row)"
                >
                  Ubah
                </button>
                <button
                  type="button"
                  class="rounded-md px-2 py-1 font-medium text-rose-600 transition hover:bg-rose-100 hover:text-rose-800"
                  @click="deleting = row"
                >
                  Hapus
                </button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <AppPagination
        v-if="data?.meta"
        :current-page="data.meta.current_page"
        :last-page="data.meta.last_page"
        :total="data.meta.total"
        :from="data.meta.from"
        :to="data.meta.to"
        @update:current-page="page = $event"
      />
    </div>

    <AppModal
      v-if="showForm"
      :title="editing ? 'Ubah Transaksi' : 'Tambah Transaksi'"
      @close="showForm = false"
    >
      <form id="trx-form" class="space-y-4" @submit.prevent="save">
        <div>
          <label class="block text-sm font-medium text-slate-700" for="trx-date">Tanggal</label>
          <input
            id="trx-date"
            v-model="form.transaction_date"
            type="date"
            class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none focus:border-slate-900"
          >
          <p v-if="errors.transaction_date" class="mt-1 text-xs text-rose-600">
            {{ errors.transaction_date[0] }}
          </p>
        </div>

        <div>
          <label class="block text-sm font-medium text-slate-700" for="trx-coa">COA</label>
          <select
            id="trx-coa"
            v-model="form.coa_id"
            class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none focus:border-slate-900"
          >
            <option value="" disabled>Pilih COA…</option>
            <option v-for="a in accounts?.data" :key="a.id" :value="a.id">
              {{ a.code }} – {{ a.name }} ({{ a.category?.type }})
            </option>
          </select>
          <p v-if="errors.coa_id" class="mt-1 text-xs text-rose-600">{{ errors.coa_id[0] }}</p>
        </div>

        <div>
          <label class="block text-sm font-medium text-slate-700" for="trx-desc">Deskripsi</label>
          <input
            id="trx-desc"
            v-model="form.description"
            type="text"
            class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none focus:border-slate-900"
          >
          <p v-if="errors.description" class="mt-1 text-xs text-rose-600">
            {{ errors.description[0] }}
          </p>
        </div>

        <div class="grid grid-cols-2 gap-3">
          <div>
            <label class="block text-sm font-medium text-slate-700" for="trx-dir">Arah</label>
            <select
              id="trx-dir"
              v-model="form.direction"
              class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none focus:border-slate-900"
            >
              <option value="debit">Debit (beban / pengeluaran)</option>
              <option value="credit">Credit (pendapatan)</option>
            </select>
          </div>

          <div>
            <label class="block text-sm font-medium text-slate-700" for="trx-amount">Nominal</label>
            <input
              id="trx-amount"
              v-model.number="form.amount"
              type="number"
              min="0"
              step="1"
              class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-right text-sm tabular-nums outline-none focus:border-slate-900"
            >
          </div>
        </div>

        <p v-if="errors.debit || errors.credit" class="text-xs text-rose-600">
          {{ (errors.debit ?? errors.credit)![0] }}
        </p>
      </form>

      <template #footer>
        <button
          type="button"
          class="rounded-lg border border-slate-200 px-4 py-2 text-sm text-slate-700 transition hover:bg-slate-100"
          @click="showForm = false"
        >
          Batal
        </button>
        <button
          type="submit"
          form="trx-form"
          :disabled="saving"
          class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-medium text-white transition hover:bg-slate-800 disabled:opacity-50"
        >
          {{ saving ? 'Menyimpan…' : 'Simpan' }}
        </button>
      </template>
    </AppModal>

    <AppModal v-if="deleting" title="Hapus Transaksi" @close="deleting = null">
      <p class="text-sm text-slate-600">
        Hapus transaksi
        <strong class="text-slate-900">{{ deleting.description ?? '(tanpa deskripsi)' }}</strong>
        tanggal {{ formatDate(deleting.transaction_date) }}?
      </p>

      <template #footer>
        <button
          type="button"
          class="rounded-lg border border-slate-200 px-4 py-2 text-sm text-slate-700 transition hover:bg-slate-100"
          @click="deleting = null"
        >
          Batal
        </button>
        <button
          type="button"
          :disabled="removing"
          class="rounded-lg bg-rose-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-rose-700 disabled:opacity-50"
          @click="remove"
        >
          {{ removing ? 'Menghapus…' : 'Hapus' }}
        </button>
      </template>
    </AppModal>
  </div>
</template>
