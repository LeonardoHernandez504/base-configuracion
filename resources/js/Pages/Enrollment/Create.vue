<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Head } from '@inertiajs/vue3'

const estados = ["inscrito","finalizado","retirado"]
const students = ["Pedro López","María Pérez","Luis Gómez"]
const courses = ["Matemática","Programación","Historia"]
</script>

<template>
<AuthenticatedLayout>
  <Head title="Crear Inscripción" />

  <div class="p-6">
    <h1 class="text-2xl font-bold mb-6">Crear Inscripción</h1>

    <form class="bg-white p-6 rounded shadow-md space-y-4">
      <div>
        <label class="block font-semibold mb-1">Fecha</label>
        <input type="date" class="w-full border rounded px-3 py-2" />
      </div>

      <div>
        <label class="block font-semibold mb-1">Estado</label>
        <select class="w-full border rounded px-3 py-2">
          <option v-for="s in estados" :key="s">{{ s }}</option>
        </select>
      </div>

      <div>
        <label class="block font-semibold mb-1">Promedio Final</label>
        <input type="number" class="w-full border rounded px-3 py-2" />
      </div>

      <div>
        <label class="block font-semibold mb-1">Estudiante</label>
        <select class="w-full border rounded px-3 py-2">
          <option v-for="s in students" :key="s">{{ s }}</option>
        </select>
      </div>

      <div>
        <label class="block font-semibold mb-1">Curso</label>
        <select class="w-full border rounded px-3 py-2">
          <option v-for="c in courses" :key="c">{{ c }}</option>
        </select>
      </div>

      <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
        Guardar Inscripción
      </button>
    </form>
  </div>
</AuthenticatedLayout>
</template>