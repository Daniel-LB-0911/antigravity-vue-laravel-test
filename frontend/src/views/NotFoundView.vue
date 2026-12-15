<script setup>
import { RouterLink } from 'vue-router'
</script>

<template>
  <main class="flex min-h-screen flex-col items-center justify-center bg-slate-50 px-4 text-center">
    <p class="text-sm font-semibold text-slate-500">404</p>
    <h1 class="mt-2 text-3xl font-bold text-slate-900">找不到頁面</h1>
    <RouterLink
      to="/"
      class="mt-6 rounded-lg bg-slate-900 px-4 py-2 text-sm font-medium text-white hover:bg-slate-700"
    >
      返回首頁
    </RouterLink>
  </main>
</template>
