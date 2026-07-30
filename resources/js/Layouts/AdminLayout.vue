<script setup>
import { Head } from '@inertiajs/vue3';
import AdminSidebar from '@/Components/AdminSidebar.vue';
</script>

<template>
  <div class="flex h-screen bg-canvas overflow-hidden">
    <AdminSidebar />
    <main class="flex-1 overflow-y-auto">
      <slot />
    </main>
  </div>
</template>
