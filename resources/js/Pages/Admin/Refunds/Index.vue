<script setup lang="ts">
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Head } from '@inertiajs/vue3';
import { ref } from 'vue';
import type { PaginatedData } from '@/types';

defineProps<{
    refunds: PaginatedData<any>;
}>();

const activeTab = ref('requests'); // 'requests' or 'all'
</script>

<template>
    <Head title="Manajemen Refund" />

    <AdminLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-ink-950">
                Manajemen Refund
            </h2>
        </template>

        <div class="bg-surface shadow-sm sm:rounded-lg">
            <div class="border-b border-border">
                <nav class="-mb-px flex space-x-8 px-6" aria-label="Tabs">
                    <button @click="activeTab = 'requests'" :class="[activeTab === 'requests' ? 'border-brand-500 text-brand-600' : 'border-transparent text-ink-500 hover:border-ink-300 hover:text-ink-700', 'whitespace-nowrap border-b-2 py-4 px-1 text-sm font-medium']">
                        Request Organizer
                    </button>
                    <button @click="activeTab = 'all'" :class="[activeTab === 'all' ? 'border-brand-500 text-brand-600' : 'border-transparent text-ink-500 hover:border-ink-300 hover:text-ink-700', 'whitespace-nowrap border-b-2 py-4 px-1 text-sm font-medium']">
                        Semua Refund
                    </button>
                </nav>
            </div>
            
            <div class="p-6 text-ink-950">
                <table class="min-w-full divide-y divide-border mt-4">
                    <thead>
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-ink-500">Order ID</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-ink-500">Event</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-ink-500">Jumlah</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-ink-500">Status</th>
                            <th class="px-6 py-3 text-right text-xs font-medium uppercase tracking-wider text-ink-500">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border bg-surface">
                        <tr v-for="refund in refunds.data" :key="refund.id">
                            <td class="whitespace-nowrap px-6 py-4 text-sm font-medium text-ink-950">{{ refund.order?.order_number }}</td>
                            <td class="whitespace-nowrap px-6 py-4 text-sm text-ink-500">{{ refund.event?.title }}</td>
                            <td class="whitespace-nowrap px-6 py-4 text-sm text-ink-500">Rp {{ refund.amount }}</td>
                            <td class="whitespace-nowrap px-6 py-4 text-sm text-ink-500">{{ refund.status }}</td>
                            <td class="whitespace-nowrap px-6 py-4 text-right text-sm font-medium">
                                <button class="text-brand-600 hover:text-brand-900">Proses</button>
                            </td>
                        </tr>
                        <tr v-if="refunds.data.length === 0">
                            <td colspan="5" class="px-6 py-4 text-center text-sm text-ink-500">Tidak ada data refund.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </AdminLayout>
</template>
