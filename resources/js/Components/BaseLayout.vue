<template>
  <v-app>
    <v-navigation-drawer app permanent width="220" color="blue darken-3">
      <v-list dense>
        <v-list-item>
          <v-list-item-content>
            <v-list-item-title class="white--text text-h6">MENU</v-list-item-title>
          </v-list-item-content>
        </v-list-item>

        <v-divider class="mb-2"></v-divider>

        <v-list-item to="/courses" link>
          <v-list-item-title class="white--text">Cursos</v-list-item-title>
        </v-list-item>

        <v-list-item to="/enrollments" link>
          <v-list-item-title class="white--text">Inscripciones</v-list-item-title>
        </v-list-item>
      </v-list>
    </v-navigation-drawer>

    <v-main>
      <v-container class="pa-4">
        <slot></slot>
      </v-container>
    </v-main>
  </v-app>
</template>

<script setup>
</script>

<style scoped>
.v-navigation-drawer {
  border-right: 1px solid rgba(255,255,255,0.1);
}
</style>