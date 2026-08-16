<script setup lang="ts">
definePageMeta({ layout: "auth", middleware: "guest" });

const auth = useAuthStore();

const form = reactive({ email: "admin@ledgerly.test", password: "password" });
const errors = ref<Record<string, string[]>>({});
const generalError = ref("");
const loading = ref(false);

async function submit() {
  loading.value = true;
  errors.value = {};
  generalError.value = "";

  try {
    await auth.login(form.email, form.password);
    await navigateTo("/");
  } catch (error: any) {
    if (error?.status === 422) {
      // Backend selalu mengirim { message, errors: { field: [pesan] } }
      errors.value = error.data?.errors ?? {};
    } else {
      // 429 dari throttle, atau server mati sama sekali.
      generalError.value = error.data?.message ?? "Tidak dapat terhubung ke server.";
    }
  } finally {
    loading.value = false;
  }
}
</script>

<template>
  <form class="space-y-4" @submit.prevent="submit">
    <p v-if="generalError" class="rounded-lg bg-rose-50 px-3 py-2 text-sm text-rose-700">
      {{ generalError }}
    </p>

    <div>
      <label class="block text-sm font-medium text-slate-700" for="email">Email</label>
      <input id="email" v-model="form.email" type="email" autocomplete="username" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none focus:border-slate-900" />
      <p v-if="errors.email" class="mt-1 text-xs text-rose-600">{{ errors.email[0] }}</p>
    </div>

    <div>
      <label class="block text-sm font-medium text-slate-700" for="password">Password</label>
      <input id="password" v-model="form.password" type="password" autocomplete="current-password" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none focus:border-slate-900" />
      <p v-if="errors.password" class="mt-1 text-xs text-rose-600">{{ errors.password[0] }}</p>
    </div>

    <button type="submit" :disabled="loading" class="w-full rounded-lg bg-slate-900 px-4 py-2 text-sm font-medium text-white transition hover:bg-slate-800 disabled:opacity-50">
      {{ loading ? "Memproses…" : "Masuk" }}
    </button>
  </form>
</template>
