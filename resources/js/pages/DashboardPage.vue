<script setup lang="ts">
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/auth'

const auth = useAuthStore()
const router = useRouter()
const isLoggingOut = ref(false)

async function onLogout(): Promise<void> {
    isLoggingOut.value = true
    await auth.logout()
    await router.push({ name: 'login' })
}
</script>

<template>
    <div class="min-h-screen bg-slate-50">
        <header class="border-b border-slate-200 bg-white">
            <div class="mx-auto flex max-w-5xl items-center justify-between px-4 py-4">
                <span class="text-lg font-semibold text-slate-900">Dashboard</span>
                <div class="flex items-center gap-4">
                    <span class="text-sm text-slate-600">{{ auth.user?.name }}</span>
                    <button
                        type="button"
                        :disabled="isLoggingOut"
                        class="rounded-md border border-slate-300 px-3 py-1.5 text-sm font-medium text-slate-700 hover:bg-slate-100 disabled:opacity-60"
                        @click="onLogout"
                    >
                        Log out
                    </button>
                </div>
            </div>
        </header>
        <main class="mx-auto max-w-5xl px-4 py-8">
            <div class="rounded-xl border border-dashed border-slate-300 bg-white p-12 text-center">
                <p class="text-slate-500">Your items will be listed here.</p>
            </div>
        </main>
    </div>
</template>
