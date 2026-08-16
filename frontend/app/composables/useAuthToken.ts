/** Satu tempat definisi cookie token, dipakai store maupun plugin api. */
export function useAuthToken() {
  return useCookie<string | null>('ledgerly_token', {
    maxAge: 60 * 60 * 24 * 7,
    sameSite: 'lax',
    secure: !import.meta.dev,
  })
}
