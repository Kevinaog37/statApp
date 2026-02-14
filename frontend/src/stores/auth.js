// stores/auth.js
import { defineStore } from 'pinia'
import { ref, computed } from 'vue'

export const useAuthStore = defineStore('auth', () => {
  // --- STATE ---
  const usuario = ref(JSON.parse(localStorage.getItem('usuario')) || null)
  const token = ref(localStorage.getItem('token') || null)

  // --- GETTERS ---
  const isAuthenticated = computed(() => !!token.value)

  // --- ACTIONS ---
  function login(userData, newToken) {
    localStorage.setItem('usuario', JSON.stringify(userData))
    localStorage.setItem('token', newToken)

    usuario.value = userData
    token.value = newToken
  }

  function logout() {
    localStorage.removeItem('usuario')
    localStorage.removeItem('token')

    usuario.value = null
    token.value = null
  }

  // --- RETURN ---
  return { usuario, token, isAuthenticated, login, logout }
})
