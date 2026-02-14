<template>

  <div class="auth-container" v-if="!isResponse">
    <div class="text-center">
      <h2>{{ formTitle }}</h2>
      <p>{{ formDescription }}</p>
    </div>

    <form @submit.prevent="handleSubmit">

      <div class="mb-3" v-if="isRegister">
        <label for="nombre">Nombre</label>
        <input v-model="formData.nombre" id="nombre" class="form-control" placeholder="Escribe su nombre" required
          autocomplete="off" />
      </div>

      <div class="mb-3" v-if="isRegister">
        <label for="apellido">Apellido</label>
        <input v-model="formData.apellido" id="apellido" class="form-control" placeholder="Escribe su apellido" required
          autocomplete="off" />
      </div>

      <div class="mb-3">
        <label for="correo">Correo electrónico</label>
        <input v-model="formData.correo" id="correo" class="form-control" type="correo" placeholder="micorreo@gmail.com"
          required autocomplete="off" />
      </div>

      <div class="mb-4">
        <label for="contraseña">Contraseña</label>
        <input v-model="formData.contraseña" id="contraseña" class="form-control" type="password"
          placeholder="Introduce una contraseña" required />
      </div>

      <button type="submit" class="form-control py-2">{{ buttonText }}</button>

      <div class="d-flex justify-content-center align-items-center mt-3">
        <span>{{ toggleText }}</span>
        <span>&nbsp;</span>
        <span @click="toggleForm" class="link">{{ toggleLink }}</span>
      </div>
    </form>
  </div>

  <Alert v-if="isResponse" :text="mensajeAlert"></Alert>
</template>

<script setup>
import router from '@/router'
import { ref, computed, Text } from 'vue'
import {api, apiErr} from '@/services/api'
import Alert from '@/components/Other/Alert.vue'
import { useAuthStore } from '@/stores/auth.js'

/* ---------------- VARIABLES ------------------------*/
// Estado local: login / registro
const isRegister = ref(false);
//Si hubo alguna interaccion con BD
const isResponse = ref(false);

// Estado del formulario
const formData = ref({ nombre: '', apellido: '', correo: 'kevin@gmail.com', contraseña: '123' });
// Textos dinámicos
const formTitle = computed(() => isRegister.value ? 'Regístrate' : 'Inicia sesión');
const formDescription = computed(() => isRegister.value ? 'Crea una cuenta para empezar' : 'Ingresa tus credenciales');
const buttonText = computed(() => isRegister.value ? 'Registrarme' : 'Iniciar sesión');
const toggleText = computed(() => isRegister.value ? '¿Ya tienes cuenta?' : '¿No tienes cuenta?');
const toggleLink = computed(() => isRegister.value ? 'Inicia sesión' : 'Regístrate');
const mensajeAlert = ref("")

const auth = useAuthStore()

/* ---------------- FUNCIONES ------------------------*/
// Submit
const handleSubmit = () => {
  const url = (isRegister.value) ? "/usuario" : "/login";

  api.post(url, formData.value)
    .then(response => {
      const res = response.data
      mensajeAlert.value = res;
      isResponse.value = true

      if (!isRegister.value && !!res.data.usuario.id) {
        auth.login(res.data.usuario, res.data.token)
        router.push('/dashboard');
      }
    })
    .catch(error => {
      let msg = 'Error de solicitud:'
      if (apiErr(error)) {
        switch (error.code) {
          case 'ERR_NETWORK':
            msg = error.code + " | " + 'Fallo de red o no se pudo conectar con el servidor: ' + error.message
            console.error(msg, error.message)
            break;
          case 'ERR_BAD_RESPONSE':
            msg = error.code + " | " + 'Respuesta inesperada del servidor: ' + error.response?.status
            console.error(msg, error.response?.status)
            break
          case 'ERR_CANCELED':
            msg = "La solicitud fue cancelada"
            console.warn(msg)
            break
          default:
            msg = 'Otro tipo de error Axios: ' + error.code + " | " + error.message
            console.error('Otro tipo de error Axios: ', error.code, error.message)
        }
      } else {
        msg = 'Error no relacionado con Axios: ' + error
        console.error('Error no relacionado con Axios:', error)
      }

      mensajeAlert.value = msg
      isResponse.value = true
    })
};

// Toggle entre login y registro
const toggleForm = () => {
  isRegister.value = !isRegister.value;
};
</script>

<!-- ---------------- ESTILOS ------------------------ -->
<style scoped>
.auth-container {
  color: white;
  max-width: 24rem;
  margin: 0 auto;
  padding: 1rem;
  min-width: 25rem;
  background-color: rgb(0, 0, 0);
  padding: 3.5rem 2.5rem;
  border-radius: 1.25rem;
  box-shadow: 0px 0px 20px rgb(110, 110, 110);
}

h2 {
  font-size: 1.5rem;
  margin-bottom: 0.5rem;
}

form {
  display: flex;
  flex-direction: column;
  color: white;
}

form input {
  color: white !important;
  background-color: black !important;
  border: solid .15rem rgb(11, 184, 118) !important;
  caret-color: white;
  cursor: text;
}

form input:focus {
  color: white !important;
  background-color: black !important;
  border: solid .15rem rgb(11, 184, 118) !important;
  caret-color: white;
  cursor: text;
  box-shadow: 0px 0px 20px 7px rgb(3, 168, 105);
}

form input::placeholder {
  color: rgba(255, 255, 255, 0.5) !important;
}

form button {
  color: white;
  border: none !important;
  background-color: rgb(11, 184, 118) !important;
}

.link {
  cursor: pointer;
  color: #007bff;
  text-decoration: underline;
}

.info {
  position: absolute;
  bottom: 8%;
}
</style>