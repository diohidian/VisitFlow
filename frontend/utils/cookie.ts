import { getCookie, setCookie, removeCookie } from 'typescript-cookie'

export function storeCookie(key: string, value: string) {
    setCookie(key, value) 
}

export function dataCookie(key: string) {
    return getCookie(key)
}

export function deleteCookie(key: string) {
    removeCookie(key)
}