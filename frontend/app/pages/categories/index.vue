<script setup lang="ts">
import type { CoaCategory, Paginated, Single } from "~/types/api";

definePageMeta({ middleware: "auth" });

const { $api } = useNuxtApp();

// filter & paginasi
const { input: searchInput, debounced: search } = useDebouncedSearch();
const type = ref("");
const page = ref(1);

// Wajib reset ke halaman 1: mencari dari halaman 3 menghasilkan tabel kosong.
watch([search, type], () => (page.value = 1));

const { data, status, error, refresh } = useAsyncData(
  "coa-categories",
  () =>
    $api<Paginated<CoaCategory>>("/coa-categories", {
      query: {
        search: search.value || undefined,
        type: type.value || undefined,
        page: page.value,
        per_page: 10,
      },
    }),
  { watch: [search, type, page] },
);

// Tanpa ini, gagal memuat tampil sebagai "tidak ada data" — menyesatkan.
const listError = computed(() => {
  const e = error.value as any;
  if (!e) return "";
  return e.data?.message ?? "Gagal memuat daftar kategori.";
});

const { feedback, notify } = useNotify();
const showForm = ref(false);
const editing = ref<CoaCategory | null>(null);
const form = reactive({ name: "", type: "income" as "income" | "expense" });
const errors = ref<Record<string, string[]>>({});
const saving = ref(false);

function openCreate() {
  editing.value = null;
  form.name = "";
  form.type = "income";
  errors.value = {};
  showForm.value = true;
}

function openEdit(category: CoaCategory) {
  editing.value = category;
  form.name = category.name;
  form.type = category.type;
  errors.value = {};
  showForm.value = true;
}

async function save() {
  saving.value = true;
  errors.value = {};

  try {
    const res = editing.value
      ? await $api<Single<CoaCategory>>(`/coa-categories/${editing.value.id}`, {
          method: "PUT",
          body: form,
        })
      : await $api<Single<CoaCategory>>("/coa-categories", {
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

const deleting = ref<CoaCategory | null>(null);
const removing = ref(false);

async function remove() {
  if (!deleting.value) return;
  removing.value = true;

  try {
    const res = await $api<{ message: string }>(`/coa-categories/${deleting.value.id}`, {
      method: "DELETE",
    });

    deleting.value = null;
    notify("ok", res.message);
    await refresh();

    // Baris terakhir di halaman terakhir menyisakan halaman kosong.
    if (data.value?.data.length === 0 && page.value > 1) {
      page.value -= 1;
    }
  } catch (error: any) {
    // 409 = kategori masih dipakai COA; pesan backend sudah spesifik.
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
        <h1 class="text-xl font-semibold text-slate-900">Kategori COA</h1>
        <p class="mt-1 text-sm text-slate-500">Menentukan sebuah akun masuk blok Income atau Expense di laporan.</p>
      </div>

      <button type="button" class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-medium text-white transition hover:bg-slate-800" @click="openCreate">Tambah Kategori</button>
    </div>

    <p v-if="feedback" class="mt-4 rounded-lg px-3 py-2 text-sm" :class="feedback.kind === 'ok' ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700'">
      {{ feedback.text }}
    </p>

    <div class="mt-4 rounded-xl border border-slate-200 bg-white">
      <div class="flex flex-wrap gap-3 border-b border-slate-200 p-4">
        <input v-model="searchInput" type="search" placeholder="Cari nama kategori…" class="min-w-0 flex-1 rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none focus:border-slate-900" />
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
              <th class="px-4 py-3 font-medium">Nama</th>
              <th class="px-4 py-3 font-medium">Tipe</th>
              <th class="px-4 py-3 font-medium">Jumlah COA</th>
              <th class="px-4 py-3 text-right font-medium">Aksi</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100">
            <tr v-if="status === 'pending'">
              <td colspan="4" class="px-4 py-8 text-center text-slate-400">Memuat…</td>
            </tr>
            <tr v-else-if="listError">
              <td colspan="4" class="px-4 py-8 text-center text-rose-600">{{ listError }}</td>
            </tr>
            <tr v-else-if="!data?.data.length">
              <td colspan="4" class="px-4 py-8 text-center text-slate-400">Tidak ada kategori yang cocok.</td>
            </tr>
            <tr v-for="row in data?.data" v-else :key="row.id" class="hover:bg-slate-50">
              <td class="px-4 py-3 font-medium text-slate-900">{{ row.name }}</td>
              <td class="px-4 py-3">
                <span class="rounded-full px-2 py-0.5 text-xs font-medium" :class="row.type === 'income' ? 'bg-emerald-100 text-emerald-700' : 'bg-orange-100 text-orange-700'">
                  {{ row.type }}
                </span>
              </td>
              <td class="px-4 py-3 text-slate-600">{{ row.accounts_count ?? 0 }}</td>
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

    <AppModal v-if="showForm" :title="editing ? 'Ubah Kategori' : 'Tambah Kategori'" @close="showForm = false">
      <form id="category-form" class="space-y-4" @submit.prevent="save">
        <div>
          <label class="block text-sm font-medium text-slate-700" for="name">Nama</label>
          <input id="name" v-model="form.name" type="text" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none focus:border-slate-900" />
          <p v-if="errors.name" class="mt-1 text-xs text-rose-600">{{ errors.name[0] }}</p>
        </div>

        <div>
          <label class="block text-sm font-medium text-slate-700" for="type">Tipe</label>
          <select id="type" v-model="form.type" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none focus:border-slate-900">
            <option value="income">Income</option>
            <option value="expense">Expense</option>
          </select>
          <p v-if="errors.type" class="mt-1 text-xs text-rose-600">{{ errors.type[0] }}</p>
        </div>
      </form>

      <template #footer>
        <button type="button" class="rounded-lg border border-slate-200 px-4 py-2 text-sm text-slate-700 transition hover:bg-slate-100" @click="showForm = false">Batal</button>
        <button type="submit" form="category-form" :disabled="saving" class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-medium text-white transition hover:bg-slate-800 disabled:opacity-50">
          {{ saving ? "Menyimpan…" : "Simpan" }}
        </button>
      </template>
    </AppModal>

    <AppModal v-if="deleting" title="Hapus Kategori" @close="deleting = null">
      <p class="text-sm text-slate-600">
        Hapus kategori <strong class="text-slate-900">{{ deleting.name }}</strong
        >? Kategori yang masih dipakai Chart of Account tidak dapat dihapus.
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
