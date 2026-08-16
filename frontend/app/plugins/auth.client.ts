export default defineNuxtPlugin(async () => {
  const auth = useAuthStore();

  if (!auth.token) return;

  try {
    await auth.fetchUser();
  } catch {}
});
