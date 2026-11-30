import { gql } from '@apollo/client'

export const ME_QUERY = gql`
    query Me {
        me {
            id
            name
            email
            createdAt
        }
    }
`

export const LOGIN_MUTATION = gql`
    mutation Login($input: LoginInput!) {
        login(input: $input) {
            id
            name
            email
            createdAt
        }
    }
`

export const REGISTER_MUTATION = gql`
    mutation Register($input: RegisterInput!) {
        register(input: $input) {
            id
            name
            email
            createdAt
        }
    }
`

export const LOGOUT_MUTATION = gql`
    mutation Logout {
        logout
    }
`
