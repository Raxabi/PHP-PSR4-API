import { API_URL, CLIENT_URL, ERROR_TOAST, SERVER_URL, throwToast } from "./global.js"

document.addEventListener("DOMContentLoaded", () => {
  const form = document.querySelector("form")
  const loader = document.getElementById("loader")

  document
    .getElementById("miformulario")
    .addEventListener("submit", async (e) => {
      e.preventDefault()

      form.style.display = "none"
      loader.classList.toggle("hidden")

      const formData = new FormData(form)
      const queryParams = new URLSearchParams({
        dni:   formData.get("dni"),
        iban:  formData.get("iban"),
        token: "655e786674d9d3e77bc05ed1de37b4b6bc89f788829f9f3c679e7687b410c89b"
      })
      
      const API_FETCH_URL    = new URL(API_URL)
      const SERVER_FETCH_URL = new URL(SERVER_URL)

      API_FETCH_URL.search    = queryParams
      SERVER_FETCH_URL.search = queryParams

      const res = await fetch(API_FETCH_URL)
      const data = await res.json()

      queryParams.append("respuesta", data.success)

      fetch(SERVER_FETCH_URL)
        .then(res => res.json())
        .then(() => {
          location.href = `${CLIENT_URL}/pages/tabla.html?${queryParams.toString()}`
        })
    })
})
