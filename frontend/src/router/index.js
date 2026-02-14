import { createRouter, createWebHistory } from 'vue-router'

// Importamos las páginas
import Login from "../views/Login.vue"
import Dashboard from "../views/Dashboard.vue"
import { useAuthStore } from "@/stores/auth.js"

const routes = [
  { path: "/", name: "login", component: Login, meta: { "needsAuth": false } },
  { path: "/dashboard", name: "dashboard", component: Dashboard, meta: { "needsAuth": true } },
]

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes
})

router.beforeEach((to, from, next) => {
  const auth = useAuthStore()
  console.log("Needs Auth: ", JSON.stringify(to.meta.needsAuth), "\n" + "Token: ", JSON.stringify(auth.token), "\n");
  if (to.meta.needsAuth && !auth.token) {
    return next({ name: 'login' })
  }

  if (!to.meta.needsAuth && auth.token) {
    return next({ name: 'dashboard' })
  }

  next()
})
export default router
