<script setup>
import { usePage } from '@inertiajs/vue3'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { router } from '@inertiajs/vue3'

const { props } = usePage()
const attendances = props.attendances

// Datos del usuario autenticado (asume que viene así)
const authUser = props.auth.user

const handleEdit = (id) => {
  router.visit(route('attendances.edit', id))
}

const handleViewReport = (employeeId) => {
  // Asumo que la ruta para ver reportes por empleado y mes es algo así:
  router.visit(route('attendances.report', { employee: employeeId }))
}

// Aquí cambia "tuEmail@ejemplo.com" por tu email real o compara con authUser.id si tienes
const canEdit = authUser && authUser.email === 'lus@gmail.com'
</script>

<template>
  <AuthenticatedLayout>
    <template #header>
      <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
        Control de Asistencias
      </h2>
    </template>

    <div class="p-6">
      <div class="bg-white dark:bg-gray-800 rounded-lg shadow overflow-x-auto">
        <table class="min-w-full text-sm text-left border-collapse">
          <thead class="bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 uppercase text-xs">
            <tr>
              <th class="px-4 py-3 border-b">Empleado</th>
              <th class="px-4 py-3 border-b">Fecha</th>
              <th class="px-4 py-3 border-b">Hora</th>
              <th class="px-4 py-3 border-b text-center">Acciones</th>
            </tr>
          </thead>
          <tbody>
            <tr
              v-for="item in attendances"
              :key="item.id"
              class="hover:bg-gray-50 dark:hover:bg-gray-700 border-t border-gray-200 dark:border-gray-600"
            >
              <td class="px-4 py-3 whitespace-nowrap truncate max-w-xs" :title="item.employee_name">
                {{ item.employee_name }}
              </td>
              <td class="px-4 py-3 whitespace-nowrap">
                {{ item.date }}
              </td>
              <td class="px-4 py-3 whitespace-nowrap">
                {{ item.time }}
              </td>
              <td class="px-4 py-3 whitespace-nowrap text-center space-x-2">
                <button
                  @click="handleViewReport(item.employee_id)"
                  class="bg-blue-600 text-white px-3 py-1 rounded hover:bg-blue-700"
                >
                  Visualizar
                </button>

                <button
                  v-if="canEdit"
                  @click="handleEdit(item.id)"
                  class="bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-600"
                >
                  Editar
                </button>
              </td>
            </tr>
          </tbody>
        </table>

        <div
          v-if="attendances.length === 0"
          class="p-6 text-center text-gray-500 dark:text-gray-400"
        >
          <div class="text-4xl mb-2">📄</div>
          No hay asistencias registradas.
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>
