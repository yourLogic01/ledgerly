export type Feedback = { kind: 'ok' | 'error'; text: string }

export function useNotify(duration = 4000) {
  const feedback = ref<Feedback | null>(null)

  let timer: ReturnType<typeof setTimeout> | undefined

  function notify(kind: Feedback['kind'], text: string) {
    // Dibersihkan dulu, kalau tidak timer pesan lama ikut menghapus pesan baru.
    clearTimeout(timer)
    feedback.value = { kind, text }
    timer = setTimeout(() => (feedback.value = null), duration)
  }

  onScopeDispose(() => clearTimeout(timer))

  return { feedback, notify }
}
