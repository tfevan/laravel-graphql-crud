<script setup lang="ts">
import { onMounted, ref } from 'vue'

defineProps<{
    title: string
    message: string
    confirmLabel: string
    isBusy: boolean
    error?: string
}>()

const emit = defineEmits<{
    confirm: []
    cancel: []
}>()

const dialogRef = ref<HTMLDialogElement | null>(null)

onMounted(() => dialogRef.value?.showModal())
</script>

<template>
    <dialog
        ref="dialogRef"
        class="m-auto w-full max-w-md rounded-xl p-6 shadow-xl backdrop:bg-slate-900/50"
        @close="emit('cancel')"
    >
        <h2 class="text-lg font-semibold text-slate-900">{{ title }}</h2>
        <p class="mt-2 text-sm text-slate-600">{{ message }}</p>
        <p
            v-if="error"
            role="alert"
            class="mt-3 rounded-md bg-red-50 px-3 py-2 text-sm text-red-700"
        >
            {{ error }}
        </p>
        <div class="mt-6 flex justify-end gap-3">
            <button
                type="button"
                :disabled="isBusy"
                class="rounded-md border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100 disabled:opacity-60"
                @click="dialogRef?.close()"
            >
                Cancel
            </button>
            <button
                type="button"
                :disabled="isBusy"
                class="rounded-md bg-red-600 px-4 py-2 text-sm font-medium text-white hover:bg-red-500 disabled:cursor-not-allowed disabled:opacity-60"
                @click="emit('confirm')"
            >
                {{ confirmLabel }}
            </button>
        </div>
    </dialog>
</template>
