import { ApolloClient, HttpLink, InMemoryCache } from '@apollo/client'
import { readXsrfToken } from '@/lib/csrf'

const csrfAwareFetch: typeof fetch = (input, init) => {
    const headers = new Headers(init?.headers)
    const token = readXsrfToken()

    if (token) {
        headers.set('X-XSRF-TOKEN', token)
    }

    return fetch(input, { ...init, headers })
}

const httpLink = new HttpLink({
    uri: '/graphql',
    credentials: 'same-origin',
    fetch: csrfAwareFetch,
})

export const apolloClient = new ApolloClient({
    link: httpLink,
    cache: new InMemoryCache(),
})
