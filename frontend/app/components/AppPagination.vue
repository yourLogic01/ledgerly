<script setup lang="ts">
const props = defineProps<{
  currentPage: number
  lastPage: number
  total: number
  from: number | null
  to: number | null
}>()

const emit = defineEmits<{ 'update:currentPage': [value: number] }>()

function go(page: number) {
  if (page < 1 || page > props.lastPage || page === props.currentPage) return
  emit('update:currentPage', page)
}
</script>

<template>
  <div class="flex flex-wrap items-center justify-between gap-3 border-t border-slate-200 px-4 py-3 text-sm">
    <p class="text-slate-500">
      <template v-if="total > 0">
        Menampilkan {{ from }}&ndash;{{ to }} dari {{ total }} data
      </template>
      <template v-else>Tidak ada data</template>
    </p>

    <div class="flex items-center gap-1">
      <button
        type="button"
        class="rounded-md border border-slate-200 px-2.5 py-1 text-slate-600 transition hover:bg-slate-100 disabled:opacity-40 disabled:hover:bg-transparent"
        :disabled="currentPage <= 1"
        @click="go(currentPage - 1)"
      >
        Sebelumnya
      </button>

      <span class="px-2 text-slate-600">
        Halaman {{ currentPage }} dari {{ Math.max(lastPage, 1) }}
      </span>

      <button
        type="button"
        class="rounded-md border border-slate-200 px-2.5 py-1 text-slate-600 transition hover:bg-slate-100 disabled:opacity-40 disabled:hover:bg-transparent"
        :disabled="currentPage >= lastPage"
        @click="go(currentPage + 1)"
      >
        Berikutnya
      </button>
    </div>
  </div>
</template>
