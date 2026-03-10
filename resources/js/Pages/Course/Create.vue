<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Head, Link } from '@inertiajs/vue3'

const docentes = ["Juan Perez", "Ana López", "Luis Gómez"]
const periodos = ["Primero", "Segundo", "Tercero"]
const estados = ["active", "inactive"]
</script>

<template>
<AuthenticatedLayout>
  <Head title="Crear Curso" />

  <div class="p-6">
    <h1 class="text-2xl font-bold mb-6">Crear Curso</h1>

    <form class="bg-white p-6 rounded shadow-md space-y-4">
      <div>
        <label class="block font-semibold mb-1">Nombre</label>
        <input type="text" class="w-full border rounded px-3 py-2" />
      </div>

      <div>
        <label class="block font-semibold mb-1">Código</label>
        <input type="text" class="w-full border rounded px-3 py-2" />
      </div>

      <div>
        <label class="block font-semibold mb-1">Descripción</label>
        <textarea class="w-full border rounded px-3 py-2"></textarea>
      </div>

      <div>
        <label class="block font-semibold mb-1">Créditos</label>
        <input type="number" class="w-full border rounded px-3 py-2" />
      </div>

      <div>
        <label class="block font-semibold mb-1">Docente</label>
        <select class="w-full border rounded px-3 py-2">
          <option v-for="d in docentes" :key="d">{{ d }}</option>
        </select>
      </div>

      <div>
        <label class="block font-semibold mb-1">Periodo</label>
        <select class="w-full border rounded px-3 py-2">
          <option v-for="p in periodos" :key="p">{{ p }}</option>
        </select>
      </div>

      <div>
        <label class="block font-semibold mb-1">Capacidad</label>
        <input type="number" class="w-full border rounded px-3 py-2" />
      </div>

      <div>
        <label class="block font-semibold mb-1">Estado</label>
        <select class="w-full border rounded px-3 py-2">
          <option v-for="s in estados" :key="s">{{ s }}</option>
        </select>
      </div>

      <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
        Guardar Curso
      </button>
    </form>
  </div>
</AuthenticatedLayout>
</template>