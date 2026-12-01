<script setup lang="ts">
import { ITEM_STATUS_LABELS, ITEM_STATUS_STYLES } from '@/constants/itemStatus'
import type { ItemStatus } from '@/types/item'

defineProps<{
    status: ItemStatus
}>()
</script>

<template>
    <span
        class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-medium"
        :class="ITEM_STATUS_STYLES[status]"
    >
        {{ ITEM_STATUS_LABELS[status] }}
    </span>
</template>
