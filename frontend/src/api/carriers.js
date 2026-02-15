import { fetchJson } from '../utils/api'

export function listCarriers({ showDeleted = false } = {}) {
    const qs = new URLSearchParams()
    qs.set('show_deleted', showDeleted ? '1' : '0')
    return fetchJson(`/api/carriers?${qs.toString()}`)
}

export function createCarrier(payload) {
    return fetchJson('/api/carriers', { method: 'POST', body: JSON.stringify(payload) })
}

export function updateCarrier(id, payload) {
    return fetchJson(`/api/carriers/${encodeURIComponent(id)}`, { method: 'PUT', body: JSON.stringify(payload) })
}

export function softDeleteCarrier(id) {
    return fetchJson(`/api/carriers/${encodeURIComponent(id)}`, { method: 'DELETE' })
}

export function restoreCarrier(id) {
    return fetchJson(`/api/carriers/${encodeURIComponent(id)}/restore`, { method: 'POST' })
}
