<script setup lang="ts">
import { reactive } from 'vue'
import { RouterLink, useRouter } from 'vue-router'
import AuthCard from '@/components/AuthCard.vue'
import TextField from '@/components/TextField.vue'
import { useFormSubmission } from '@/composables/useFormSubmission'
import { useAuthStore } from '@/stores/auth'

const auth = useAuthStore()
const router = useRouter()
const { fieldErrors, formError, isSubmitting, submit } = useFormSubmission()

const form = reactive({ name: '', email: '', password: '' })

async function onSubmit(): Promise<void> {
    const isSuccessful = await submit(() => auth.register({ ...form }))

    if (isSuccessful) {
        await router.push({ name: 'dashboard' })
    }
}
</script>

<template>
    <AuthCard title="Create account">
        <form class="space-y-4" novalidate @submit.prevent="onSubmit">
            <p
                v-if="formError"
                role="alert"
                class="rounded-md bg-red-50 px-3 py-2 text-sm text-red-700"
            >
                {{ formError }}
            </p>
            <TextField
                id="name"
                v-model="form.name"
                label="Name"
                autocomplete="name"
                :error="fieldErrors.name"
            />
            <TextField
                id="email"
                v-model="form.email"
                label="Email"
                type="email"
                autocomplete="email"
                :error="fieldErrors.email"
            />
            <TextField
                id="password"
                v-model="form.password"
                label="Password"
                type="password"
                autocomplete="new-password"
                :error="fieldErrors.password"
            />
            <button
                type="submit"
                :disabled="isSubmitting"
                class="w-full rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-500 disabled:cursor-not-allowed disabled:opacity-60"
            >
                {{ isSubmitting ? 'Creating account...' : 'Create account' }}
            </button>
        </form>
        <template #footer>
            Already registered?
            <RouterLink :to="{ name: 'login' }" class="font-medium text-indigo-600 hover:underline">
                Sign in
            </RouterLink>
        </template>
    </AuthCard>
</template>
