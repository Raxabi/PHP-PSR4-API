import createToast from "../../libs/toastify.js"

export const API_URL    = `${location.protocol}//${location.host}/php/api.php`
export const SERVER_URL = `${location.protocol}//${location.host}/php/server.php`
export const CLIENT_URL = `${location.protocol}//${location.host}`

export const ERROR_TOAST = createToast({
    text: "Los datos no coinciden", duration: 3000,
    style: { background: "rgb(255, 99, 71)" }
})

export const SUCCESS_TOAST = createToast({
    text: "Los datos coinciden correctamente", duration: 3000
})

/**
 * 
 * @param {string} text 
 * @returns 
 */
export function throwToast(text) {
    createToast({
        text: text, duration: 3000,
        style: { background: "rgb(255, 99, 71)" }
    }).showToast
}