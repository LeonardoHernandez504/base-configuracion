<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Head, Link } from '@inertiajs/vue3'

const enrollments = [
  { id: 1, enrollment_date: '2026-01-10', status: 'inscrito', final_average: 0, student: { name: 'Juan Pérez' }, course: { name: 'Matemáticas I' } },
  { id: 2, enrollment_date: '2026-01-12', status: 'inscrito', final_average: 0, student: { name: 'María Gómez' }, course: { name: 'Física I' } },
  { id: 3, enrollment_date: '2026-01-15', status: 'finalizado', final_average: 85.5, student: { name: 'Carlos López' }, course: { name: 'Química' } },
  { id: 4, enrollment_date: '2026-01-18', status: 'finalizado', final_average: 90.0, student: { name: 'Ana Torres' }, course: { name: 'Historia' } },
  { id: 5, enrollment_date: '2026-01-20', status: 'inscrito', final_average: 0, student: { name: 'Luis Ramírez' }, course: { name: 'Literatura' } },
  { id: 6, enrollment_date: '2026-01-22', status: 'retirado', final_average: 0, student: { name: 'Sofía Díaz' }, course: { name: 'Biología' } },
  { id: 7, enrollment_date: '2026-01-25', status: 'finalizado', final_average: 78.5, student: { name: 'Pedro Martínez' }, course: { name: 'Geografía' } },
  { id: 8, enrollment_date: '2026-01-28', status: 'inscrito', final_average: 0, student: { name: 'Laura Sánchez' }, course: { name: 'Inglés' } },
  { id: 9, enrollment_date: '2026-01-30', status: 'finalizado', final_average: 92.0, student: { name: 'Diego Fernández' }, course: { name: 'Filosofía' } },
  { id: 10, enrollment_date: '2026-02-01', status: 'inscrito', final_average: 0, student: { name: 'Isabel Morales' }, course: { name: 'Arte' } },
]
</script>

<template>
<AuthenticatedLayout>
  <Head title="Inscripciones" />
  <div class="p-6">
    <div class="flex justify-between items-center mb-6">
      <h1 class="text-2xl font-bold">Lista de Inscripciones</h1>
      <Link href="/enrollments/create" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
        Crear Inscripción
      </Link>
    </div>

    <div class="overflow-x-auto bg-white shadow-md rounded-lg">
      <table class="min-w-full border border-gray-200">
        <thead class="bg-gray-100">
          <tr>
            <th>ID</th><th>Fecha</th><th>Estado</th><th>Promedio Final</th><th>Estudiante</th><th>Curso</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="enroll in enrollments" :key="enroll.id">
            <td>{{ enroll.id }}</td>
            <td>{{ enroll.enrollment_date }}</td>
            <td>
              <span :class="enroll.status === 'inscrito' ? 'bg-blue-500' : enroll.status === 'finalizado' ? 'bg-green-500' : 'bg-red-500'"
                    class="px-2 py-1 text-white text-sm rounded">{{ enroll.status }}</span>
            </td>
            <td>{{ enroll.final_average }}</td>
            <td>{{ enroll.student.name }}</td>
            <td>{{ enroll.course.name }}</td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</AuthenticatedLayout>
</template>