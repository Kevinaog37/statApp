import axios from 'axios'

// Configura la URL base de Laravel
export const api = axios.create({
  baseURL: 'http://127.0.0.1:8000/api',
  withCredentials: true
})

export const apiErr = axios.isAxiosError

