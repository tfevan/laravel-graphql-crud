<script setup lang="ts">
import { onMounted, ref } from 'vue'
import { useRouter } from 'vue-router'
import ConfirmDialog from '@/components/ConfirmDialog.vue'
import ItemFormDialog from '@/components/ItemFormDialog.vue'
import ItemTable from '@/components/ItemTable.vue'
import { useAuthStore } from '@/stores/auth'
import { useItemsStore } from '@/stores/items'
import type { Item } from '@/types/item'
import { parseFormError } from '@/utils/graphqlErrors'

const auth = useAuthStore()
const items = useItemsStore()
const router = useRouter()

const isLoggingOut = ref(false)
const isFormOpen = ref(false)
const editingItem = ref<Item | null>(null)
const itemToDelete = ref<Item | null>(null)
const isDeleting = ref(false)
const deleteError = ref('')

onMounted(() => items.fetchItems())

async function onLogout(): Promise<void> {
    isLoggingOut.value = true
    await auth.logout()
    await router.push({ name: 'login' })
}

function openCreateForm(): void {
    editingItem.value = null
    isFormOpen.value = true
}

function openEditForm(item: Item): void {
    editingItem.value = item
    isFormOpen.value = true
}

function askToDelete(item: Item): void {
    deleteError.value = ''
    itemToDelete.value = item
}

async function confirmDelete(): Promise<void> {
    if (!itemToDelete.value) {
        return
    }

    isDeleting.value = true
    deleteError.value = ''

    try {
        await items.deleteItem(itemToDelete.value.id)
        itemToDelete.value = null
    } catch (error) {
        deleteError.value = parseFormError(error).message
    } finally {
        isDeleting.value = false
    }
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
            <div class="mb-4 flex items-center justify-between">
                <h1 class="text-xl font-semibold text-slate-900">Items</h1>
                <button
                    type="button"
                    class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-500"
                    @click="openCreateForm"
                >
                    New item
                </button>
            </div>

            <p v-if="items.isLoading" class="py-12 text-center text-slate-500">Loading items...</p>

            <div
                v-else-if="items.loadError"
                role="alert"
                class="rounded-xl bg-red-50 p-6 text-center text-sm text-red-700"
            >
                <p>{{ items.loadError }}</p>
                <button
                    type="button"
                    class="mt-3 font-medium underline"
                    @click="items.fetchItems()"
                >
                    Try again
                </button>
            </div>

            <div
                v-else-if="items.items.length === 0"
                class="rounded-xl border border-dashed border-slate-300 bg-white p-12 text-center"
            >
                <p class="text-slate-500">No items yet. Create your first one.</p>
            </div>

            <ItemTable v-else :items="items.items" @edit="openEditForm" @remove="askToDelete" />
        </main>

        <ItemFormDialog v-if="isFormOpen" :item="editingItem" @close="isFormOpen = false" />

        <ConfirmDialog
            v-if="itemToDelete"
            title="Delete item"
            :message="`“${itemToDelete.title}” will be permanently deleted.`"
            confirm-label="Delete"
            :is-busy="isDeleting"
            :error="deleteError"
            @confirm="confirmDelete"
            @cancel="itemToDelete = null"
        />
    </div>
</template>
