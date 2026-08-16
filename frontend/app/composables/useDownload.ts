/** Unduh file dari endpoint ber-token. <a href> biasa tidak bisa: navigasi tidak membawa Authorization. */
export function useDownload() {
  const { $api } = useNuxtApp()

  const downloading = ref(false)

  async function download(
    path: string,
    query: Record<string, string | number>,
    fallbackName: string,
  ) {
    downloading.value = true

    try {
      // .raw() agar header respons ikut terbaca, bukan hanya body.
      const response = await $api.raw(path, { query, responseType: 'blob' })

      // Terbaca hanya karena backend meng-expose header ini di config CORS.
      const disposition = response.headers.get('content-disposition') ?? ''
      const matched = /filename\*?=(?:UTF-8'')?"?([^";]+)"?/i.exec(disposition)
      const filename = matched?.[1]?.trim() || fallbackName

      const url = URL.createObjectURL(response._data as Blob)
      const link = document.createElement('a')
      link.href = url
      link.download = filename
      document.body.appendChild(link)
      link.click()
      link.remove()

      URL.revokeObjectURL(url)
    } finally {
      downloading.value = false
    }
  }

  return { download, downloading }
}
