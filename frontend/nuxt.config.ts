import tailwindcss from '@tailwindcss/vite'

// https://nuxt.com/docs/api/configuration/nuxt-config
export default defineNuxtConfig({
  compatibilityDate: '2025-07-15',
  devtools: { enabled: true },

  // Semua halaman di balik login, jadi SSR tidak memberi manfaat SEO maupun first paint.
  ssr: false,

  modules: ['@pinia/nuxt'],

  css: ['~/assets/css/main.css'],

  vite: {
    plugins: [tailwindcss()],
  },

  runtimeConfig: {
    public: {
      // Ditimpa lewat NUXT_PUBLIC_API_BASE di .env
      apiBase: 'http://localhost:8000/api',
    },
  },

  devServer: {
    port: 3000,
  },

  app: {
    head: {
      title: 'Ledgerly',
      htmlAttrs: { lang: 'id' },
      meta: [
        { name: 'viewport', content: 'width=device-width, initial-scale=1' },
        { name: 'description', content: 'Pencatatan Chart of Account dan laporan Profit/Loss' },
      ],
    },
  },
})
