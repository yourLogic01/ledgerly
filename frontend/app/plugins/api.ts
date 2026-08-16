export default defineNuxtPlugin((nuxtApp) => {
  const config = useRuntimeConfig();
  const token = useAuthToken();

  const api = $fetch.create({
    baseURL: config.public.apiBase,
    headers: { Accept: "application/json" },

    onRequest({ options }) {
      if (token.value) {
        // Bentuk options.headers berbeda antar pemanggilan; dibungkus Headers agar seragam.
        const headers = new Headers(options.headers);
        headers.set("Authorization", `Bearer ${token.value}`);
        options.headers = headers;
      }
    },

    async onResponseError({ response }) {
      // Token sudah tidak berlaku — bersihkan dan lempar ke login.
      if (response.status === 401) {
        token.value = null;
        await nuxtApp.runWithContext(() => navigateTo("/login"));
      }
    },
  });

  return { provide: { api } };
});
