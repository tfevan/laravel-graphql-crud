import { defineStore } from 'pinia'
import { ref } from 'vue'
import {
    CREATE_ITEM_MUTATION,
    DELETE_ITEM_MUTATION,
    ITEMS_QUERY,
    UPDATE_ITEM_MUTATION,
} from '@/graphql/items'
import { apolloClient } from '@/lib/apollo'
import type { Item, ItemInput } from '@/types/item'
import { parseFormError } from '@/utils/graphqlErrors'
import { requireData } from '@/utils/requireData'

export const useItemsStore = defineStore('items', () => {
    const items = ref<Item[]>([])
    const isLoading = ref(false)
    const loadError = ref('')

    async function fetchItems(): Promise<void> {
        isLoading.value = true
        loadError.value = ''
        items.value = []

        try {
            const { data } = await apolloClient.query<{ items: Item[] }>({
                query: ITEMS_QUERY,
                fetchPolicy: 'network-only',
            })
            items.value = [...requireData(data?.items)]
        } catch (error) {
            loadError.value = parseFormError(error).message
        } finally {
            isLoading.value = false
        }
    }

    async function createItem(input: ItemInput): Promise<void> {
        const { data } = await apolloClient.mutate<{ createItem: Item }>({
            mutation: CREATE_ITEM_MUTATION,
            variables: { input },
        })
        items.value = [requireData(data?.createItem), ...items.value]
    }

    async function updateItem(id: string, input: ItemInput): Promise<void> {
        const { data } = await apolloClient.mutate<{ updateItem: Item }>({
            mutation: UPDATE_ITEM_MUTATION,
            variables: { id, input },
        })
        const updated = requireData(data?.updateItem)
        items.value = items.value.map((item) => (item.id === id ? updated : item))
    }

    async function deleteItem(id: string): Promise<void> {
        await apolloClient.mutate<{ deleteItem: boolean }>({
            mutation: DELETE_ITEM_MUTATION,
            variables: { id },
        })
        items.value = items.value.filter((item) => item.id !== id)
    }

    return { items, isLoading, loadError, fetchItems, createItem, updateItem, deleteItem }
})
