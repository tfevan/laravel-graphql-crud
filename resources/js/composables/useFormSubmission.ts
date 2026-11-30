import { ref } from 'vue'
import { parseFormError } from '@/utils/graphqlErrors'

export function useFormSubmission() {
    const fieldErrors = ref<Record<string, string>>({})
    const formError = ref('')
    const isSubmitting = ref(false)

    async function submit(action: () => Promise<void>): Promise<boolean> {
        isSubmitting.value = true
        fieldErrors.value = {}
        formError.value = ''

        try {
            await action()
            return true
        } catch (error) {
            const parsed = parseFormError(error)
            fieldErrors.value = parsed.fieldErrors
            formError.value = parsed.message
            return false
        } finally {
            isSubmitting.value = false
        }
    }

    return { fieldErrors, formError, isSubmitting, submit }
}
