<script setup>
import { useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/auth'

const router = useRouter()
const authStore = useAuthStore()

async function handleLogout() {
  await authStore.logout()
  router.push({ name: 'login' })
}
</script>

<template>
  <main class="min-h-screen bg-slate-50 text-slate-900">
    <header class="border-b border-slate-200 bg-white">
      <div class="mx-auto flex max-w-5xl items-center justify-between px-6 py-4">
        <h1 class="text-lg font-semibold">Vue 3 App</h1>
        <button
          type="button"
          class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-medium text-white hover:bg-slate-700"
          @click="handleLogout"
        >
          登出
        </button>
      </div>
    </header>

    <section class="mx-auto max-w-5xl px-6 py-10">
      <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-xs">
        <h2 class="text-xl font-semibold">首頁</h2>
        <p class="mt-2 text-sm text-slate-600">
          目前登入使用者：{{ authStore.user?.email || authStore.user?.name || '已驗證使用者' }}
        </p>
      </div>
    </section>
  </main>
</template>
