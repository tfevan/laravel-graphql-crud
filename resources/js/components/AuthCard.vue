<script setup lang="ts">
defineProps<{
    title: string
}>()
</script>

<template>
    <main class="flex min-h-screen items-center justify-center bg-slate-50 px-4">
        <div class="w-full max-w-md rounded-xl bg-white p-8 shadow-sm ring-1 ring-slate-200">
            <h1 class="text-2xl font-semibold text-slate-900">{{ title }}</h1>
            <div class="mt-6">
                <slot />
            </div>
            <p class="mt-6 text-center text-sm text-slate-600">
                <slot name="footer" />
            </p>
        </div>
    </main>
</template>
