<script setup lang="ts">
import type { ChartOfAccount, CoaCategory, Paginated, Single } from "~/types/api";

definePageMeta({ middleware: "auth" });

const { $api } = useNuxtApp();

/* ---------- filter & paginasi ---------- */

const { input: searchInput, debounced: search } = useDebouncedSearch();
const categoryId = ref("");
const type = ref("");
const page = ref(1);

watch([search, categoryId, type], () => (page.value = 1));

const { data, status, error, refresh } = useAsyncData(
  "chart-of-accounts",
  () =>
    $api<Paginated<ChartOfAccount>>("/chart-of-accounts", {
      query: {
        search: search.value || undefined,
        coa_category_id: categoryId.value || undefined,
        type: type.value || undefined,
        page: page.value,
        per_page: 10,
      },
    }),
  { watch: [search, categoryId, type, page] },
);

// Untuk dropdown filter dan form. Tidak di-watch: isinya tidak berubah saat menyaring.
const { data: categories } = useAsyncData("coa-categories-options", () => $api<Paginated<CoaCategory>>("/coa-categories", { query: { per_page: 100 } }));

// Tanpa ini, gagal memuat tampil sebagai "tidak ada data" — menyesatkan.
const listError = computed(() => {
  const e = error.value as any;
  if (!e) return "";
  return e.data?.message ?? "Gagal memuat daftar Chart of Account.";
});

/* ---------- notifikasi ---------- */

const { feedback, notify } = useNotify();

/* ---------- tambah & ubah ---------- */

const showForm = ref(false);
const editing = ref<ChartOfAccount | null>(null);
const form = reactive({ code: "", name: "", coa_category_id: "" as string | number });
const errors = ref<Record<string, string[]>>({});
const saving = ref(false);

function openCreate() {
  editing.value = null;
  form.code = "";
  form.name = "";
  form.coa_category_id = "";
  errors.value = {};
  showForm.value = true;
}

function openEdit(account: ChartOfAccount) {
  editing.value = account;
  form.code = account.code;
  form.name = account.name;
  form.coa_category_id = account.coa_category_id;
  errors.value = {};
  showForm.value = true;
}

async function save() {
  saving.value = true;
  errors.value = {};

  try {
    const res = editing.value
      ? await $api<Single<ChartOfAccount>>(`/chart-of-accounts/${editing.value.id}`, {
          method: "PUT",
          body: form,
        })
      : await $api<Single<ChartOfAccount>>("/chart-of-accounts", {
          method: "POST",
          body: form,
        });

    showForm.value = false;
    notify("ok", res.message);
    await refresh();
  } catch (error: any) {
    if (error?.status === 422) {
      errors.value = error.data?.errors ?? {};
    } else {
      notify("error", error.data?.message ?? "Gagal menyimpan data.");
    }
  } finally {
    saving.value = false;
  }
}

/* ---------- hapus ---------- */

const deleting = ref<ChartOfAccount | null>(null);
const removing = ref(false);

async function remove() {
  if (!deleting.value) return;
  removing.value = true;

  try {
    const res = await $api<{ message: string }>(`/chart-of-accounts/${deleting.value.id}`, {
      method: "DELETE",
    });

    deleting.value = null;
    notify("ok", res.message);
    await refresh();

    if (data.value?.data.length === 0 && page.value > 1) {
      page.value -= 1;
    }
  } catch (error: any) {
    // 409 = COA masih punya transaksi.
    deleting.value = null;
    notify("error", error.data?.message ?? "Gagal menghapus data.");
  } finally {
    removing.value = false;
  }
}
</script>

<template>
  <div>
    <div class="flex flex-wrap items-center justify-between gap-3">
      <div>
        <h1 class="text-xl font-semibold text-slate-900">Chart of Account</h1>
        <p class="mt-1 text-sm text-slate-500">Daftar akun beserta kategori yang menaunginya.</p>
      </div>

      <button type="button" class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-medium text-white transition hover:bg-slate-800" @click="openCreate">Tambah COA</button>
    </div>

    <p v-if="feedback" class="mt-4 rounded-lg px-3 py-2 text-sm" :class="feedback.kind === 'ok' ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700'">
      {{ feedback.text }}
    </p>

    <div class="mt-4 rounded-xl border border-slate-200 bg-white">
      <div class="flex flex-wrap gap-3 border-b border-slate-200 p-4">
        <input v-model="searchInput" type="search" placeholder="Cari kode atau nama COA…" class="min-w-0 flex-1 rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none focus:border-slate-900" />
        <select v-model="categoryId" class="rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none focus:border-slate-900">
          <option value="">Semua kategori</option>
          <option v-for="c in categories?.data" :key="c.id" :value="c.id">{{ c.name }}</option>
        </select>
        <select v-model="type" class="rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none focus:border-slate-900">
          <option value="">Semua tipe</option>
          <option value="income">Income</option>
          <option value="expense">Expense</option>
        </select>
      </div>

      <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
          <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
            <tr>
              <th class="px-4 py-3 font-medium">Kode</th>
              <th class="px-4 py-3 font-medium">Nama</th>
              <th class="px-4 py-3 font-medium">Kategori</th>
              <th class="px-4 py-3 font-medium">Tipe</th>
              <th class="px-4 py-3 font-medium">Transaksi</th>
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
              <td colspan="6" class="px-4 py-8 text-center text-slate-400">Tidak ada COA yang cocok.</td>
            </tr>
            <tr v-for="row in data?.data" v-else :key="row.id" class="hover:bg-slate-50">
              <td class="px-4 py-3 font-mono text-slate-700">{{ row.code }}</td>
              <td class="px-4 py-3 font-medium text-slate-900">{{ row.name }}</td>
              <td class="px-4 py-3 text-slate-600">{{ row.category?.name }}</td>
              <td class="px-4 py-3">
                <span class="rounded-full px-2 py-0.5 text-xs font-medium" :class="row.category?.type === 'income' ? 'bg-emerald-100 text-emerald-700' : 'bg-orange-100 text-orange-700'">
                  {{ row.category?.type }}
                </span>
              </td>
              <td class="px-4 py-3 text-slate-600">{{ row.transactions_count ?? 0 }}</td>
              <td class="px-4 py-3 text-right">
                <button type="button" class="rounded-md px-2 py-1 font-medium text-slate-600 transition hover:bg-slate-200 hover:text-slate-900" @click="openEdit(row)">Ubah</button>
                <button type="button" class="rounded-md px-2 py-1 font-medium text-rose-600 transition hover:bg-rose-100 hover:text-rose-800" @click="deleting = row">Hapus</button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <AppPagination v-if="data?.meta" :current-page="data.meta.current_page" :last-page="data.meta.last_page" :total="data.meta.total" :from="data.meta.from" :to="data.meta.to" @update:current-page="page = $event" />
    </div>

    <AppModal v-if="showForm" :title="editing ? 'Ubah COA' : 'Tambah COA'" @close="showForm = false">
      <form id="account-form" class="space-y-4" @submit.prevent="save">
        <div>
          <label class="block text-sm font-medium text-slate-700" for="code">Kode</label>
          <input id="code" v-model="form.code" type="text" placeholder="401" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none focus:border-slate-900" />
          <p v-if="errors.code" class="mt-1 text-xs text-rose-600">{{ errors.code[0] }}</p>
        </div>

        <div>
          <label class="block text-sm font-medium text-slate-700" for="acc-name">Nama</label>
          <input id="acc-name" v-model="form.name" type="text" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none focus:border-slate-900" />
          <p v-if="errors.name" class="mt-1 text-xs text-rose-600">{{ errors.name[0] }}</p>
        </div>

        <div>
          <label class="block text-sm font-medium text-slate-700" for="acc-category">Kategori</label>
          <select id="acc-category" v-model="form.coa_category_id" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none focus:border-slate-900">
            <option value="" disabled>Pilih kategori…</option>
            <option v-for="c in categories?.data" :key="c.id" :value="c.id">{{ c.name }} ({{ c.type }})</option>
          </select>
          <p v-if="errors.coa_category_id" class="mt-1 text-xs text-rose-600">
            {{ errors.coa_category_id[0] }}
          </p>
        </div>
      </form>

      <template #footer>
        <button type="button" class="rounded-lg border border-slate-200 px-4 py-2 text-sm text-slate-700 transition hover:bg-slate-100" @click="showForm = false">Batal</button>
        <button type="submit" form="account-form" :disabled="saving" class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-medium text-white transition hover:bg-slate-800 disabled:opacity-50">
          {{ saving ? "Menyimpan…" : "Simpan" }}
        </button>
      </template>
    </AppModal>

    <AppModal v-if="deleting" title="Hapus COA" @close="deleting = null">
      <p class="text-sm text-slate-600">
        Hapus <strong class="text-slate-900">{{ deleting.code }} &ndash; {{ deleting.name }}</strong
        >? COA yang masih memiliki transaksi tidak dapat dihapus.
      </p>

      <template #footer>
        <button type="button" class="rounded-lg border border-slate-200 px-4 py-2 text-sm text-slate-700 transition hover:bg-slate-100" @click="deleting = null">Batal</button>
        <button type="button" :disabled="removing" class="rounded-lg bg-rose-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-rose-700 disabled:opacity-50" @click="remove">
          {{ removing ? "Menghapus…" : "Hapus" }}
        </button>
      </template>
    </AppModal>
  </div>
</template>
