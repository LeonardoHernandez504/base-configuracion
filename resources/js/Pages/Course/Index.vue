<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Head, Link } from '@inertiajs/vue3'


const courses = [
  { id: 1, name: 'Matemáticas I', code: 'C-101', description: 'Curso de matemáticas básicas', credits: 4, teacher: { name: 'Juan Pérez' }, academicPeriod: { name: 'Primero' }, capacity: 30, status: 'active' },
  { id: 2, name: 'Física I', code: 'C-102', description: 'Fundamentos de física', credits: 3, teacher: { name: 'María Gómez' }, academicPeriod: { name: 'Primero' }, capacity: 25, status: 'active' },
  { id: 3, name: 'Química', code: 'C-103', description: 'Introducción a química', credits: 4, teacher: { name: 'Carlos López' }, academicPeriod: { name: 'Segundo' }, capacity: 20, status: 'inactive' },
  { id: 4, name: 'Historia', code: 'C-104', description: 'Historia universal', credits: 3, teacher: { name: 'Ana Torres' }, academicPeriod: { name: 'Segundo' }, capacity: 35, status: 'active' },
  { id: 5, name: 'Literatura', code: 'C-105', description: 'Literatura clásica', credits: 2, teacher: { name: 'Luis Ramírez' }, academicPeriod: { name: 'Tercero' }, capacity: 40, status: 'active' },
  { id: 6, name: 'Biología', code: 'C-106', description: 'Biología general', credits: 4, teacher: { name: 'Sofía Díaz' }, academicPeriod: { name: 'Tercero' }, capacity: 25, status: 'inactive' },
  { id: 7, name: 'Geografía', code: 'C-107', description: 'Geografía mundial', credits: 3, teacher: { name: 'Pedro Martínez' }, academicPeriod: { name: 'Cuarto' }, capacity: 30, status: 'active' },
  { id: 8, name: 'Inglés', code: 'C-108', description: 'Curso de inglés básico', credits: 2, teacher: { name: 'Laura Sánchez' }, academicPeriod: { name: 'Cuarto' }, capacity: 20, status: 'active' },
  { id: 9, name: 'Filosofía', code: 'C-109', description: 'Filosofía antigua y moderna', credits: 3, teacher: { name: 'Diego Fernández' }, academicPeriod: { name: 'Quinto' }, capacity: 25, status: 'active' },
  { id: 10, name: 'Arte', code: 'C-110', description: 'Historia del arte', credits: 2, teacher: { name: 'Isabel Morales' }, academicPeriod: { name: 'Quinto' }, capacity: 30, status: 'active' },
]
</script>

<template>
<AuthenticatedLayout>
  <Head title="Cursos" />
  <div class="p-6">
    <div class="flex justify-between items-center mb-6">
      <h1 class="text-2xl font-bold">Lista de Cursos</h1>
      <Link href="/courses/create" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
        Crear Curso
      </Link>
    </div>

    <div class="overflow-x-auto bg-white shadow-md rounded-lg">
      <table class="min-w-full border border-gray-200">
        <thead class="bg-gray-100">
          <tr>
            <th>ID</th><th>Nombre</th><th>Código</th><th>Descripción</th>
            <th>Créditos</th><th>Docente</th><th>Periodo</th><th>Capacidad</th><th>Estado</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="course in courses" :key="course.id">
            <td>{{ course.id }}</td>
            <td>{{ course.name }}</td>
            <td>{{ course.code }}</td>
            <td>{{ course.description }}</td>
            <td>{{ course.credits }}</td>
            <td>{{ course.teacher.name }}</td>
            <td>{{ course.academicPeriod.name }}</td>
            <td>{{ course.capacity }}</td>
            <td>
              <span :class="course.status === 'active' ? 'bg-green-500' : 'bg-red-500'"
                    class="px-2 py-1 text-white text-sm rounded">{{ course.status }}</span>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</AuthenticatedLayout>
</template>