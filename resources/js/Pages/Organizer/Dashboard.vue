<template>
  <div>Dashboard</div>
</template>

<script setup>
defineProps({
  metrics: Object,
  recentOrders: Array,
  salesChart: Array,
  upcomingEvents: Array,
  ticketTypes: Object,
  ticketsAttended: Number,
})
</script>
