import { getCookie, setCookie, removeCookie } from 'typescript-cookie'

export function storeCookie(key: string, value: string) {
    setCookie(key, value) 
}

export function dataCookie(key: string) {
    return getCookie(key)
}

export function authToken(): string | null {
    if (typeof document === "undefined") {
        return null;
    }

    const userDataCookie = dataCookie("userData");
    if (!userDataCookie) {
        return null;
    }

    try {
        const userData: unknown = JSON.parse(userDataCookie);
        if (typeof userData !== "object" || userData === null || Array.isArray(userData)) {
            return null;
        }

        const token = (userData as Record<string, unknown>).token;
        return typeof token === "string" && token.length > 0 ? token : null;
    } catch {
        return null;
    }
}

export function deleteCookie(key: string) {
    removeCookie(key)
}