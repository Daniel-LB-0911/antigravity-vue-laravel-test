import axios from 'axios'

let onUnauthorized = null
let onCsrfExpired = null

export function setUnauthorizedHandler(handler) {
  onUnauthorized = handler
}

export function setCsrfExpiredHandler(handler) {
  onCsrfExpired = handler
}

const api = axios.create({
  baseURL: import.meta.env.VITE_API_BASE_URL || '',
  timeout: 15000,
  withCredentials: true,
  withXSRFToken: true,
  headers: {
    Accept: 'application/json',
    'Content-Type': 'application/json',
  },
})

api.interceptors.response.use(
  (response) => response,
  async (error) => {
    const status = error.response?.status
    const originalRequest = error.config

    if (status === 401 && !originalRequest?._skipAuthRedirect) {
      if (typeof onUnauthorized === 'function') {
        onUnauthorized()
      }
    }

    if (
      status === 419 &&
      originalRequest &&
      !originalRequest._csrfRetry &&
      !originalRequest.url?.includes('/sanctum/csrf-cookie')
    ) {
      originalRequest._csrfRetry = true
      try {
        await api.get('/sanctum/csrf-cookie')
        return api(originalRequest)
      } catch (csrfError) {
        if (typeof onCsrfExpired === 'function') {
          onCsrfExpired(csrfError)
        }
        return Promise.reject(csrfError)
      }
    }

    if (status === 419 && typeof onCsrfExpired === 'function') {
      onCsrfExpired(error)
    }

    return Promise.reject(error)
  },
)

export default api
