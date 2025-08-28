<script setup>
import { defineProps } from 'vue'
import { router, Head } from '@inertiajs/vue3'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { usePage } from '@inertiajs/vue3'

const props = defineProps({
  employees: Array,
})

const { props: pageProps } = usePage()
const authUser = pageProps.auth.user

const handleCreate = () => {
  router.visit(route('employees.create'))
}

const handleEdit = (id) => {
  router.visit(route('employees.edit', id))
}

const handleDelete = async (id) => {
  if (confirm('¿Estás seguro de eliminar este empleado?')) {
    try {
      await router.delete(route('employees.destroy', id))
    } catch (error) {
      alert('Error al eliminar')
    }
  }
}

const handleViewReport = (id) => {
  router.visit(route('employees.report', id))
}

// Cambia este email por el tuyo o compara por id según necesites
const canEdit = authUser && authUser.email === 'lus@gmail.com'

</script>

<template>
  <AuthenticatedLayout>
    <Head title="Lista de Empleados" />

    <template #header>
      <div class="flex justify-between items-center mb-6">
        <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
          Lista de Empleados
        </h2>
        <button
          @click="handleCreate"
          class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700"
        >
          Crear Empleado
        </button>
      </div>
    </template>

    <div class="py-12 px-6 w-full">
      <div class="bg-white shadow-sm rounded-lg dark:bg-gray-800">
        <div class="p-6 text-gray-900 dark:text-gray-100">
          <table class="w-full table-fixed border-collapse border border-gray-300 text-sm">
            <thead>
              <tr class="bg-gray-200 text-gray-700">
                <th class="px-3 py-2 border w-[12%]">Nombre</th>
                <th class="px-3 py-2 border w-[8%]">DNI</th>
                <th class="px-3 py-2 border w-[20%]">Email</th>
                <th class="px-3 py-2 border w-[15%]">Cargo</th>
                <th class="px-3 py-2 border w-[7%]">ID Biométrico</th>
                <th class="px-3 py-2 border w-[8%]">Celular</th>
                <th class="px-3 py-2 border w-[10%]">Cumpleaños</th>
                <th class="px-3 py-2 border w-[10%]">Fecha de Ingreso</th>
                <th class="px-3 py-2 border w-[10%]">Acciones</th>
              </tr>
            </thead>
            <tbody>
              <tr
                v-for="emp in employees"
                :key="emp.id"
                class="hover:bg-gray-50 dark:hover:bg-gray-700"
              >
                <td class="px-3 py-2 border relative group" :title="emp.name">
                  <span class="block overflow-hidden text-ellipsis whitespace-nowrap select-text">
                    {{ emp.name }}
                  </span>
                  <button
                    @click="copyToClipboard(emp.name)"
                    class="absolute top-1 right-1 bg-gray-200 hover:bg-gray-300 text-xs px-1 rounded hidden group-hover:block"
                    aria-label="Copiar nombre"
                    title="Copiar nombre"
                  >
                    📋
                  </button>
                </td>

                <td class="px-3 py-2 border relative group" :title="emp.dni">
                  <span class="block select-text">{{ emp.dni }}</span>
                  <button
                    @click="copyToClipboard(emp.dni)"
                    class="absolute top-1 right-1 bg-gray-200 hover:bg-gray-300 text-xs px-1 rounded hidden group-hover:block"
                    aria-label="Copiar DNI"
                    title="Copiar DNI"
                  >
                    📋
                  </button>
                </td>

                <td class="px-3 py-2 border relative group" :title="emp.email">
                  <span class="block overflow-hidden text-ellipsis whitespace-nowrap select-text">
                    {{ emp.email }}
                  </span>
                  <button
                    @click="copyToClipboard(emp.email)"
                    class="absolute top-1 right-1 bg-gray-200 hover:bg-gray-300 text-xs px-1 rounded hidden group-hover:block"
                    aria-label="Copiar email"
                    title="Copiar email"
                  >
                    📋
                  </button>
                </td>

                <td class="px-3 py-2 border relative group" :title="emp.position">
                  <span class="block select-text">{{ emp.position }}</span>
                  <button
                    @click="copyToClipboard(emp.position)"
                    class="absolute top-1 right-1 bg-gray-200 hover:bg-gray-300 text-xs px-1 rounded hidden group-hover:block"
                    aria-label="Copiar cargo"
                    title="Copiar cargo"
                  >
                    📋
                  </button>
                </td>

                <td
                  class="px-3 py-2 border relative group text-center"
                  :title="String(emp.biometric_code)"
                >
                  <span class="block select-text">{{ emp.biometric_code }}</span>
                  <button
                    @click="copyToClipboard(String(emp.biometric_code))"
                    class="absolute top-1 right-1 bg-gray-200 hover:bg-gray-300 text-xs px-1 rounded hidden group-hover:block"
                    aria-label="Copiar ID biométrico"
                    title="Copiar ID biométrico"
                  >
                    📋
                  </button>
                </td>

                <td class="px-3 py-2 border relative group" :title="emp.cellphone || '-'">
                  <span class="block select-text">{{ emp.cellphone || '-' }}</span>
                  <button
                    @click="copyToClipboard(emp.cellphone || '-')"
                    class="absolute top-1 right-1 bg-gray-200 hover:bg-gray-300 text-xs px-1 rounded hidden group-hover:block"
                    aria-label="Copiar celular"
                    title="Copiar celular"
                  >
                    📋
                  </button>
                </td>

                <td class="px-3 py-2 border relative group" :title="emp.birthday || '-'">
                  <span class="block select-text">{{ emp.birthday || '-' }}</span>
                  <button
                    @click="copyToClipboard(emp.birthday || '-')"
                    class="absolute top-1 right-1 bg-gray-200 hover:bg-gray-300 text-xs px-1 rounded hidden group-hover:block"
                    aria-label="Copiar cumpleaños"
                    title="Copiar cumpleaños"
                  >
                    📋
                  </button>
                </td>

                <td class="px-3 py-2 border relative group" :title="emp.start_date || '-'">
                  <span class="block select-text">{{ emp.start_date || '-' }}</span>
                  <button
                    @click="copyToClipboard(emp.start_date || '-')"
                    class="absolute top-1 right-1 bg-gray-200 hover:bg-gray-300 text-xs px-1 rounded hidden group-hover:block"
                    aria-label="Copiar fecha de ingreso"
                    title="Copiar fecha de ingreso"
                  >
                    📋
                  </button>
                </td>

                <td class="px-3 py-2 border whitespace-nowrap">
                  <div class="flex flex-wrap gap-2 justify-center">
                    <button
                      v-if="canEdit"
                      @click="handleEdit(emp.id)"
                      class="bg-yellow-500 text-white px-2 py-1 rounded hover:bg-yellow-600"
                      title="Editar empleado"
                    >
                      Editar
                    </button>
                    <button
                      v-if="canEdit"
                      @click="handleDelete(emp.id)"
                      class="bg-red-600 text-white px-2 py-1 rounded hover:bg-red-700"
                      title="Eliminar empleado"
                    >
                      Eliminar
                    </button>
                  </div>
                </td>
              </tr>

              <tr v-if="employees.length === 0">
                <td colspan="9" class="text-center py-4 text-gray-500">
                  No hay empleados registrados.
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>
