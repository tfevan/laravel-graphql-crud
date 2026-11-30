import { defineStore } from 'pinia'
import { computed, ref } from 'vue'
import { LOGIN_MUTATION, LOGOUT_MUTATION, ME_QUERY, REGISTER_MUTATION } from '@/graphql/auth'
import { apolloClient } from '@/lib/apollo'
import { ensureCsrfCookie } from '@/lib/csrf'
import type { LoginInput, RegisterInput, User } from '@/types/auth'

function requireUser(user: User | undefined): User {
    if (!user) {
        throw new Error('The server returned no user.')
    }

    return user
}

export const useAuthStore = defineStore('auth', () => {
    const user = ref<User | null>(null)
    const isInitialized = ref(false)
    const isAuthenticated = computed(() => user.value !== null)

    async function initialize(): Promise<void> {
        if (isInitialized.value) {
            return
        }

        try {
            await ensureCsrfCookie()
            const { data } = await apolloClient.query<{ me: User | null }>({
                query: ME_QUERY,
                fetchPolicy: 'network-only',
            })
            user.value = data?.me ?? null
        } catch {
            user.value = null
        } finally {
            isInitialized.value = true
        }
    }

    async function login(input: LoginInput): Promise<void> {
        await ensureCsrfCookie()
        const { data } = await apolloClient.mutate<{ login: User }>({
            mutation: LOGIN_MUTATION,
            variables: { input },
        })
        user.value = requireUser(data?.login)
    }

    async function register(input: RegisterInput): Promise<void> {
        await ensureCsrfCookie()
        const { data } = await apolloClient.mutate<{ register: User }>({
            mutation: REGISTER_MUTATION,
            variables: { input },
        })
        user.value = requireUser(data?.register)
    }

    async function logout(): Promise<void> {
        try {
            await apolloClient.mutate({ mutation: LOGOUT_MUTATION })
        } catch {
            // The session is already invalid on the server, so only local state needs clearing.
        } finally {
            user.value = null
            await apolloClient.clearStore()
        }
    }

    return { user, isInitialized, isAuthenticated, initialize, login, register, logout }
})
