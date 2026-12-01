export type ItemStatus = 'DRAFT' | 'ACTIVE' | 'ARCHIVED'

export interface Item {
    id: string
    title: string
    description: string | null
    status: ItemStatus
}

export interface ItemInput {
    title: string
    description: string | null
    status: ItemStatus
}
