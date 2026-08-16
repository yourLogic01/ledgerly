<script setup lang="ts">
defineProps<{ title: string }>()

const emit = defineEmits<{ close: [] }>()

const titleId = useId()
const panel = ref<HTMLElement | null>(null)

onMounted(() => {
  window.addEventListener('keydown', onKey)

  document.body.style.overflow = 'hidden'

  // Agar pembaca layar mengumumkan judulnya dan Tab dimulai dari dalam modal.
  panel.value?.focus()
})

onBeforeUnmount(() => {
  window.removeEventListener('keydown', onKey)
  document.body.style.overflow = ''
})

function onKey(event: KeyboardEvent) {
  if (event.key === 'Escape') emit('close')
}
</script>

<template>
  <div
    class="fixed inset-0 z-50 flex items-start justify-center overflow-y-auto bg-slate-900/40 p-4 sm:items-center"
    @click.self="emit('close')"
  >
    <div
      ref="panel"
      role="dialog"
      aria-modal="true"
      :aria-labelledby="titleId"
      tabindex="-1"
      class="w-full max-w-md rounded-xl bg-white shadow-lg outline-none"
    >
      <div class="flex items-center justify-between border-b border-slate-200 px-5 py-3">
        <h2 :id="titleId" class="font-medium text-slate-900">{{ title }}</h2>
        <button
          type="button"
          class="rounded-md p-1 text-slate-400 transition hover:bg-slate-100 hover:text-slate-700"
          aria-label="Tutup"
          @click="emit('close')"
        >
          &times;
        </button>
      </div>

      <div class="px-5 py-4">
        <slot />
      </div>

      <div v-if="$slots.footer" class="flex justify-end gap-2 border-t border-slate-200 px-5 py-3">
        <slot name="footer" />
      </div>
    </div>
  </div>
</template>
