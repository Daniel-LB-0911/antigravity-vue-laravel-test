import { computed, ref } from 'vue'
import { defineStore } from 'pinia'
import api from '@/api/axios'

export const useAuthStore = defineStore('auth', () => {
  const user = ref(null)
  const isInitialized = ref(false)
  const redirectPath = ref('')

  const isAuthenticated = computed(() => Boolean(user.value))

  function setRedirectPath(path) {
    redirectPath.value = typeof path === 'string' && path.startsWith('/') ? path : ''
  }

  function consumeRedirectPath() {
    const target = redirectPath.value || '/'
    redirectPath.value = ''
    return target
  }

  function clearAuth() {
    user.value = null
  }

  async function getCsrfCookie() {
    await api.get('/sanctum/csrf-cookie')
  }

  async function fetchUser() {
    try {
      const { data } = await api.get('/api/user', { _skipAuthRedirect: true })
      user.value = data
      return data
    } catch (error) {
      if (error.response?.status === 401) {
        user.value = null
        return null
      }
      throw error
    } finally {
      isInitialized.value = true
    }
  }

  async function login(credentials) {
    await getCsrfCookie()
    await api.post('/api/login', credentials)
    await fetchUser()
  }

  async function logout() {
    try {
      await api.post('/api/logout')
    } finally {
      clearAuth()
      redirectPath.value = ''
    }
  }

  return {
    user,
    isInitialized,
    redirectPath,
    isAuthenticated,
    setRedirectPath,
    consumeRedirectPath,
    clearAuth,
    getCsrfCookie,
    fetchUser,
    login,
    logout,
  }
})
