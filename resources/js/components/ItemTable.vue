<script setup lang="ts">
import StatusBadge from '@/components/StatusBadge.vue'
import type { Item } from '@/types/item'

defineProps<{
    items: Item[]
}>()

const emit = defineEmits<{
    edit: [item: Item]
    remove: [item: Item]
}>()
</script>

<template>
    <div class="overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-slate-200">
        <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
            <thead class="bg-slate-50 text-xs font-semibold tracking-wide text-slate-500 uppercase">
                <tr>
                    <th scope="col" class="px-4 py-3">Title</th>
                    <th scope="col" class="px-4 py-3">Status</th>
                    <th scope="col" class="px-4 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                <tr v-for="item in items" :key="item.id">
                    <td class="px-4 py-3">
                        <p class="font-medium text-slate-900">{{ item.title }}</p>
                        <p v-if="item.description" class="mt-0.5 line-clamp-2 text-slate-500">
                            {{ item.description }}
                        </p>
                    </td>
                    <td class="px-4 py-3 align-top">
                        <StatusBadge :status="item.status" />
                    </td>
                    <td class="px-4 py-3 text-right align-top whitespace-nowrap">
                        <button
                            type="button"
                            class="rounded-md px-2 py-1 font-medium text-indigo-600 hover:bg-indigo-50"
                            @click="emit('edit', item)"
                        >
                            Edit
                        </button>
                        <button
                            type="button"
                            class="ml-1 rounded-md px-2 py-1 font-medium text-red-600 hover:bg-red-50"
                            @click="emit('remove', item)"
                        >
                            Delete
                        </button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</template>
