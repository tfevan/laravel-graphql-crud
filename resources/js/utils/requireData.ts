export function requireData<T>(value: T | null | undefined): T {
    if (value === null || value === undefined) {
        throw new Error('The server returned an empty response.')
    }

    return value
}
