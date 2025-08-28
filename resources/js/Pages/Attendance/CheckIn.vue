<template>
  <div>
    <h1>Registrar Asistencia</h1>
    <input v-model="biometricCode" placeholder="Código biométrico" />
    <button @click="checkIn">Registrar Entrada</button>

    <p v-if="message">{{ message }}</p>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import axios from 'axios'

const biometricCode = ref('')
const message = ref('')

const checkIn = async () => {
  try {
    const response = await axios.post('/attendance/check-in', {
      biometric_code: biometricCode.value,
    })
    message.value = response.data.message
  } catch (error) {
    message.value = error.response?.data?.message || 'Error inesperado'
  }
}
</script>
