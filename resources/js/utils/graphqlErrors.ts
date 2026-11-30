import { CombinedGraphQLErrors } from '@apollo/client/errors'

export interface ParsedFormError {
    message: string
    fieldErrors: Record<string, string>
}

const DEFAULT_MESSAGE = 'Something went wrong. Please try again.'

function isRecord(value: unknown): value is Record<string, unknown> {
    return typeof value === 'object' && value !== null
}

export function parseFormError(error: unknown): ParsedFormError {
    if (!CombinedGraphQLErrors.is(error)) {
        return { message: DEFAULT_MESSAGE, fieldErrors: {} }
    }

    const fieldErrors: Record<string, string> = {}

    for (const graphQLError of error.errors) {
        const validation = graphQLError.extensions?.validation

        if (!isRecord(validation)) {
            continue
        }

        for (const [path, messages] of Object.entries(validation)) {
            const field = path.split('.').pop() ?? path
            const firstMessage = Array.isArray(messages) ? messages[0] : undefined

            if (typeof firstMessage === 'string') {
                fieldErrors[field] = firstMessage
            }
        }
    }

    if (Object.keys(fieldErrors).length > 0) {
        return { message: '', fieldErrors }
    }

    return { message: error.errors[0]?.message ?? DEFAULT_MESSAGE, fieldErrors }
}
