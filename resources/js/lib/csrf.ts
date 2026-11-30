const XSRF_COOKIE_NAME = 'XSRF-TOKEN'

export function readXsrfToken(): string | null {
    const entry = document.cookie
        .split('; ')
        .find((cookie) => cookie.startsWith(`${XSRF_COOKIE_NAME}=`))

    return entry ? decodeURIComponent(entry.slice(XSRF_COOKIE_NAME.length + 1)) : null
}

export async function ensureCsrfCookie(): Promise<void> {
    await fetch('/sanctum/csrf-cookie', {
        credentials: 'same-origin',
        headers: { Accept: 'application/json' },
    })
}
