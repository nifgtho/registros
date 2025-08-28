<script setup>
import { useForm } from '@inertiajs/inertia-vue3'
import { route } from 'ziggy-js'

// Props
const { employee } = defineProps({
  employee: Object
})

// Formulario reactivo con valores por defecto del empleado
const form = useForm({
  name: employee.name || '',
  dni: employee.dni || '',
  email: employee.email || '',
  position: employee.position || '',
  biometric_code: employee.biometric_code || '',
  cellphone: employee.cellphone || '',
  birthday: employee.birthday || '',
  start_date: employee.start_date || '',
})

// Submit
function submit() {
  form.put(route('employees.update', employee.id), {
    onSuccess: () => {
      alert('Empleado actualizado correctamente')
    },
    onError: () => {
      alert('Error al actualizar empleado')
    }
  })
}
</script>

<template>
  <div class="max-w-2xl mx-auto p-6 bg-white dark:bg-gray-800 rounded shadow">
    <h1 class="text-2xl font-bold mb-6 text-gray-800 dark:text-gray-100">Editar Empleado</h1>

    <form @submit.prevent="submit" class="space-y-5">
      <!-- Nombre -->
      <div>
        <label class="block font-medium text-sm mb-1">Nombre</label>
        <input v-model="form.name" type="text" class="border rounded w-full p-2" />
        <div v-if="form.errors.name" class="text-red-600 text-sm mt-1">{{ form.errors.name }}</div>
      </div>

      <!-- DNI -->
      <div>
        <label class="block font-medium text-sm mb-1">DNI</label>
        <input v-model="form.dni" type="text" class="border rounded w-full p-2" />
        <div v-if="form.errors.dni" class="text-red-600 text-sm mt-1">{{ form.errors.dni }}</div>
      </div>

      <!-- Email -->
      <div>
        <label class="block font-medium text-sm mb-1">Email</label>
        <input v-model="form.email" type="email" class="border rounded w-full p-2" />
        <div v-if="form.errors.email" class="text-red-600 text-sm mt-1">{{ form.errors.email }}</div>
      </div>

      <!-- Cargo -->
      <div>
        <label class="block font-medium text-sm mb-1">Cargo</label>
        <input v-model="form.position" type="text" class="border rounded w-full p-2" />
        <div v-if="form.errors.position" class="text-red-600 text-sm mt-1">{{ form.errors.position }}</div>
      </div>

      <!-- ID Biométrico -->
      <div>
        <label class="block font-medium text-sm mb-1">ID Biométrico</label>
        <input v-model="form.biometric_code" type="text" class="border rounded w-full p-2" />
        <div v-if="form.errors.biometric_code" class="text-red-600 text-sm mt-1">{{ form.errors.biometric_code }}</div>
      </div>

      <!-- Celular -->
      <div>
        <label class="block font-medium text-sm mb-1">Celular</label>
        <input v-model="form.cellphone" type="text" class="border rounded w-full p-2" placeholder="Ej: 987654321" />
        <div v-if="form.errors.cellphone" class="text-red-600 text-sm mt-1">{{ form.errors.cellphone }}</div>
      </div>

      <!-- Cumpleaños -->
      <div>
        <label class="block font-medium text-sm mb-1">Cumpleaños</label>
        <input v-model="form.birthday" type="date" class="border rounded w-full p-2" />
        <div v-if="form.errors.birthday" class="text-red-600 text-sm mt-1">{{ form.errors.birthday }}</div>
      </div>

      <!-- Fecha de Ingreso -->
      <div>
        <label class="block font-medium text-sm mb-1">Fecha de Ingreso</label>
        <input v-model="form.start_date" type="date" class="border rounded w-full p-2" />
        <div v-if="form.errors.start_date" class="text-red-600 text-sm mt-1">{{ form.errors.start_date }}</div>
      </div>

      <!-- Botón -->
      <div class="pt-4">
        <button type="submit" class="bg-blue-600 text-white rounded px-4 py-2 hover:bg-blue-700">
          Actualizar
        </button>
      </div>
    </form>
  </div>
</template>
