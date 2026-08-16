import { defineStore } from "pinia";
import type { ApiUser, Single } from "~/types/api";

export const useAuthStore = defineStore("auth", () => {
  const { $api } = useNuxtApp();

  const token = useAuthToken();

  const user = ref<ApiUser | null>(null);
  const isLoggedIn = computed(() => Boolean(token.value));

  async function login(email: string, password: string) {
    const res = await $api<Single<{ token: string; user: ApiUser }>>("/login", {
      method: "POST",
      body: { email, password },
    });

    token.value = res.data.token;
    user.value = res.data.user;
  }

  async function fetchUser() {
    if (!token.value) return;
    const res = await $api<Single<ApiUser>>("/me");
    user.value = res.data;
  }

  async function logout() {
    try {
      await $api("/logout", { method: "POST" });
    } finally {
      token.value = null;
      user.value = null;
      await navigateTo("/login");
    }
  }

  return { token, user, isLoggedIn, login, fetchUser, logout };
});
