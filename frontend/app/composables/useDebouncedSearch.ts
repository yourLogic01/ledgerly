/** `input` diikat ke elemen, `debounced` yang memicu request. */
export function useDebouncedSearch(delay = 300) {
  const input = ref('')
  const debounced = ref('')

  let timer: ReturnType<typeof setTimeout> | undefined

  watch(input, (value) => {
    clearTimeout(timer)
    timer = setTimeout(() => (debounced.value = value), delay)
  })

  function reset() {
    clearTimeout(timer)
    input.value = ''
    debounced.value = ''
  }

  onScopeDispose(() => clearTimeout(timer))

  return { input, debounced, reset }
}
