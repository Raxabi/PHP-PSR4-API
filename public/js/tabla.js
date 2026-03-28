import { SERVER_URL, SUCCESS_TOAST, ERROR_TOAST, throwToast } from "./global.js"

/**
 * @param {HTMLTableRowElement} row 
 * @param {any} data 
 */
function appendRowData(row, data) {
    const celdaDni = document.createElement("td")
    celdaDni.textContent = data
    row.appendChild(celdaDni)
}

/**
 * 
 * @param {string} iban 
 * @returns 
 */
function parseShowedIban(iban) {
    if (/\s/.test(iban))
        return iban
    
    return iban
        .replace(/\s/g, "")
        .match(/.{1,4}/g)
        .join(' ');
}

document.addEventListener("DOMContentLoaded", () => {
    const queryParams = new URL(location.href).searchParams
    const cuerpoTabla = document.getElementById("tabla-datos")

    const iban           = queryParams.get("iban")
    const isSuccessfully = queryParams.get("respuesta") === "true"

    const fila = document.createElement("tr")
        appendRowData(fila, queryParams.get("dni") ?? "---")
        appendRowData(fila, iban ? parseShowedIban(iban) : "---")
        appendRowData(fila, isSuccessfully ? "OK" : "KO")
    cuerpoTabla.appendChild(fila)

    if (queryParams.size !== 3)
        return throwToast("No se han enviado datos")

    if (!isSuccessfully)
        return ERROR_TOAST.showToast()

    SUCCESS_TOAST.showToast()
})