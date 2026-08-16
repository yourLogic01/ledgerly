<script setup lang="ts">
const auth = useAuthStore()

const nav = [
  { to: '/', label: 'Dashboard' },
  { to: '/categories', label: 'Kategori COA' },
  { to: '/accounts', label: 'Chart of Account' },
  { to: '/transactions', label: 'Transaksi' },
  { to: '/reports/profit-loss', label: 'Laporan Profit/Loss' },
]
</script>

<template>
  <div class="min-h-screen bg-slate-50">
    <div class="flex">
      <aside class="hidden w-60 shrink-0 border-r border-slate-200 bg-white md:block">
        <div class="flex h-16 items-center border-b border-slate-200 px-5">
          <span class="text-lg font-semibold tracking-tight text-slate-900">Ledgerly</span>
        </div>

        <nav class="space-y-1 p-3">
          <NuxtLink
            v-for="item in nav"
            :key="item.to"
            :to="item.to"
            class="block rounded-lg px-3 py-2 text-sm text-slate-600 transition hover:bg-slate-100 hover:text-slate-900"
            active-class="bg-slate-900 text-white hover:bg-slate-900 hover:text-white"
          >
            {{ item.label }}
          </NuxtLink>
        </nav>
      </aside>

      <div class="flex min-w-0 flex-1 flex-col">
        <header class="flex h-16 items-center justify-between border-b border-slate-200 bg-white px-6">
          <div class="md:hidden">
            <span class="font-semibold text-slate-900">Ledgerly</span>
          </div>

          <div class="ml-auto flex items-center gap-4">
            <span class="text-sm text-slate-600">{{ auth.user?.name ?? '—' }}</span>
            <button
              type="button"
              class="rounded-lg border border-slate-200 px-3 py-1.5 text-sm text-slate-700 transition hover:bg-slate-100"
              @click="auth.logout()"
            >
              Keluar
            </button>
          </div>
        </header>

        <main class="min-w-0 flex-1 p-6">
          <slot />
        </main>
      </div>
    </div>
  </div>
</template>
