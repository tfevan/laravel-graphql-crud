import { gql } from '@apollo/client'

const ITEM_FIELDS = gql`
    fragment ItemFields on Item {
        id
        title
        description
        status
    }
`

export const ITEMS_QUERY = gql`
    ${ITEM_FIELDS}
    query Items {
        items {
            ...ItemFields
        }
    }
`

export const CREATE_ITEM_MUTATION = gql`
    ${ITEM_FIELDS}
    mutation CreateItem($input: ItemInput!) {
        createItem(input: $input) {
            ...ItemFields
        }
    }
`

export const UPDATE_ITEM_MUTATION = gql`
    ${ITEM_FIELDS}
    mutation UpdateItem($id: ID!, $input: ItemInput!) {
        updateItem(id: $id, input: $input) {
            ...ItemFields
        }
    }
`

export const DELETE_ITEM_MUTATION = gql`
    mutation DeleteItem($id: ID!) {
        deleteItem(id: $id)
    }
`
