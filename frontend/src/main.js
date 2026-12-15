import { createApp } from 'vue'
import { createPinia } from 'pinia'
import App from './App.vue'
import router from './router'
import { setCsrfExpiredHandler, setUnauthorizedHandler } from './api/axios'
import { useAuthStore } from './stores/auth'
import './style.css'

const app = createApp(App)
const pinia = createPinia()

app.use(pinia)
app.use(router)

setUnauthorizedHandler(() => {
  const authStore = useAuthStore(pinia)
  authStore.clearAuth()
  if (router.currentRoute.value.name !== 'login') {
    authStore.setRedirectPath(router.currentRoute.value.fullPath)
    router.replace({ name: 'login' })
  }
})

setCsrfExpiredHandler(() => {
  console.warn('CSRF token 已過期，請重新整理或再次送出請求。')
})

app.mount('#app')
