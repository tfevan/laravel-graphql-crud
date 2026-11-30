<script setup lang="ts">
defineProps<{
    id: string
    label: string
    type?: string
    autocomplete?: string
    error?: string
}>()

const model = defineModel<string>({ required: true })
</script>

<template>
    <div>
        <label :for="id" class="block text-sm font-medium text-slate-700">{{ label }}</label>
        <input
            :id="id"
            v-model="model"
            :type="type ?? 'text'"
            :autocomplete="autocomplete"
            :aria-invalid="error ? 'true' : undefined"
            :aria-describedby="error ? `${id}-error` : undefined"
            class="mt-1 block w-full rounded-md border px-3 py-2 text-sm shadow-sm focus:ring-2 focus:outline-none"
            :class="
                error
                    ? 'border-red-500 focus:ring-red-200'
                    : 'border-slate-300 focus:border-indigo-500 focus:ring-indigo-200'
            "
        />
        <p v-if="error" :id="`${id}-error`" class="mt-1 text-sm text-red-600">{{ error }}</p>
    </div>
</template>
