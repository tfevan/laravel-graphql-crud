<script setup lang="ts">
import { onMounted, reactive, ref } from 'vue'
import TextField from '@/components/TextField.vue'
import { DEFAULT_ITEM_STATUS, ITEM_STATUS_OPTIONS } from '@/constants/itemStatus'
import { useFormSubmission } from '@/composables/useFormSubmission'
import { useItemsStore } from '@/stores/items'
import type { Item, ItemStatus } from '@/types/item'

const props = defineProps<{
    item: Item | null
}>()

const emit = defineEmits<{
    close: []
}>()

const items = useItemsStore()
const { fieldErrors, formError, isSubmitting, submit } = useFormSubmission()
const dialogRef = ref<HTMLDialogElement | null>(null)

const form = reactive<{ title: string; description: string; status: ItemStatus }>({
    title: props.item?.title ?? '',
    description: props.item?.description ?? '',
    status: props.item?.status ?? DEFAULT_ITEM_STATUS,
})

onMounted(() => dialogRef.value?.showModal())

async function onSubmit(): Promise<void> {
    const isSuccessful = await submit(async () => {
        const input = {
            title: form.title,
            description: form.description.trim() === '' ? null : form.description,
            status: form.status,
        }

        if (props.item) {
            await items.updateItem(props.item.id, input)
        } else {
            await items.createItem(input)
        }
    })

    if (isSuccessful) {
        dialogRef.value?.close()
    }
}
</script>

<template>
    <dialog
        ref="dialogRef"
        class="m-auto w-full max-w-lg rounded-xl p-6 shadow-xl backdrop:bg-slate-900/50"
        @close="emit('close')"
    >
        <h2 class="text-lg font-semibold text-slate-900">
            {{ item ? 'Edit item' : 'New item' }}
        </h2>
        <form class="mt-4 space-y-4" novalidate @submit.prevent="onSubmit">
            <p
                v-if="formError"
                role="alert"
                class="rounded-md bg-red-50 px-3 py-2 text-sm text-red-700"
            >
                {{ formError }}
            </p>
            <TextField id="title" v-model="form.title" label="Title" :error="fieldErrors.title" />
            <div>
                <label for="description" class="block text-sm font-medium text-slate-700">
                    Description
                </label>
                <textarea
                    id="description"
                    v-model="form.description"
                    rows="4"
                    :aria-invalid="fieldErrors.description ? 'true' : undefined"
                    class="mt-1 block w-full rounded-md border px-3 py-2 text-sm shadow-sm focus:ring-2 focus:outline-none"
                    :class="
                        fieldErrors.description
                            ? 'border-red-500 focus:ring-red-200'
                            : 'border-slate-300 focus:border-indigo-500 focus:ring-indigo-200'
                    "
                />
                <p v-if="fieldErrors.description" class="mt-1 text-sm text-red-600">
                    {{ fieldErrors.description }}
                </p>
            </div>
            <div>
                <label for="status" class="block text-sm font-medium text-slate-700">Status</label>
                <select
                    id="status"
                    v-model="form.status"
                    class="mt-1 block w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 focus:outline-none"
                >
                    <option
                        v-for="option in ITEM_STATUS_OPTIONS"
                        :key="option.value"
                        :value="option.value"
                    >
                        {{ option.label }}
                    </option>
                </select>
            </div>
            <div class="flex justify-end gap-3 pt-2">
                <button
                    type="button"
                    :disabled="isSubmitting"
                    class="rounded-md border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100 disabled:opacity-60"
                    @click="dialogRef?.close()"
                >
                    Cancel
                </button>
                <button
                    type="submit"
                    :disabled="isSubmitting"
                    class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-500 disabled:cursor-not-allowed disabled:opacity-60"
                >
                    {{ isSubmitting ? 'Saving...' : 'Save' }}
                </button>
            </div>
        </form>
    </dialog>
</template>
