<script setup lang="ts">
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Head } from '@inertiajs/vue3';
import type { PaginatedData } from '@/types';

defineProps<{
    orders: PaginatedData<any>;
}>();
</script>

<template>
    <Head title="Transaksi" />

    <AdminLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-ink-950">
                Data Transaksi
            </h2>
        </template>

        <div class="overflow-hidden bg-surface shadow-sm sm:rounded-lg">
            <div class="p-6 text-ink-950">
                <p>Fitur pencarian dan timeline transaksi.</p>
                <div class="mt-4">
                    <table class="min-w-full divide-y divide-border">
                        <thead>
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-ink-500">Order ID</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-ink-500">Pembeli</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-ink-500">Event</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-ink-500">Total</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-ink-500">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-border bg-surface">
                            <tr v-for="order in orders.data" :key="order.id">
                                <td class="whitespace-nowrap px-6 py-4 text-sm font-medium text-ink-950">{{ order.order_number }}</td>
                                <td class="whitespace-nowrap px-6 py-4 text-sm text-ink-500">{{ order.user?.name }}</td>
                                <td class="whitespace-nowrap px-6 py-4 text-sm text-ink-500">{{ order.event?.title }}</td>
                                <td class="whitespace-nowrap px-6 py-4 text-sm text-ink-500">Rp {{ order.total_amount }}</td>
                                <td class="whitespace-nowrap px-6 py-4 text-sm text-ink-500">{{ order.status }}</td>
                            </tr>
                            <tr v-if="orders.data.length === 0">
                                <td colspan="5" class="px-6 py-4 text-center text-sm text-ink-500">Tidak ada data transaksi.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
