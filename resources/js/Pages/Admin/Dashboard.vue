<script setup lang="ts">
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Head } from '@inertiajs/vue3';

defineProps<{
    stats: {
        total_users: number;
        total_events: number;
        total_orders: number;
        total_organizers: number;
    }
}>();
</script>

<template>
    <Head title="Admin Dashboard" />

    <AdminLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-ink-950">
                Dashboard Overview
            </h2>
        </template>

        <div class="overflow-hidden bg-surface shadow-sm sm:rounded-lg">
            <div class="p-6 text-ink-950">
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    <div class="rounded-lg border border-border p-4 shadow-sm">
                        <div class="text-sm font-medium text-ink-500">Total Users</div>
                        <div class="mt-2 text-3xl font-bold text-ink-950">{{ stats.total_users }}</div>
                    </div>
                    <div class="rounded-lg border border-border p-4 shadow-sm">
                        <div class="text-sm font-medium text-ink-500">Total Organizers</div>
                        <div class="mt-2 text-3xl font-bold text-ink-950">{{ stats.total_organizers }}</div>
                    </div>
                    <div class="rounded-lg border border-border p-4 shadow-sm">
                        <div class="text-sm font-medium text-ink-500">Total Events</div>
                        <div class="mt-2 text-3xl font-bold text-ink-950">{{ stats.total_events }}</div>
                    </div>
                    <div class="rounded-lg border border-border p-4 shadow-sm">
                        <div class="text-sm font-medium text-ink-500">Total Orders</div>
                        <div class="mt-2 text-3xl font-bold text-ink-950">{{ stats.total_orders }}</div>
                    </div>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
