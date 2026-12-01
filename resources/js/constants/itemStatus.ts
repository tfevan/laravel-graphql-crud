import type { ItemStatus } from '@/types/item'

export const DEFAULT_ITEM_STATUS: ItemStatus = 'DRAFT'

export const ITEM_STATUS_OPTIONS: ReadonlyArray<{ value: ItemStatus; label: string }> = [
    { value: 'DRAFT', label: 'Draft' },
    { value: 'ACTIVE', label: 'Active' },
    { value: 'ARCHIVED', label: 'Archived' },
]

export const ITEM_STATUS_LABELS: Record<ItemStatus, string> = {
    DRAFT: 'Draft',
    ACTIVE: 'Active',
    ARCHIVED: 'Archived',
}

export const ITEM_STATUS_STYLES: Record<ItemStatus, string> = {
    DRAFT: 'bg-slate-100 text-slate-700',
    ACTIVE: 'bg-emerald-100 text-emerald-700',
    ARCHIVED: 'bg-amber-100 text-amber-700',
}
