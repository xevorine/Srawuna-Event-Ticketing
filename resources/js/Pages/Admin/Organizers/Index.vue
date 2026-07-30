<script setup lang="ts">
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Head } from '@inertiajs/vue3';
import type { PaginatedData } from '@/types';

defineProps<{
    organizers: PaginatedData<any>;
}>();
</script>

<template>
    <Head title="Verifikasi Organizer" />

    <AdminLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-ink-950">
                Verifikasi Organizer
            </h2>
        </template>

        <div class="overflow-hidden bg-surface shadow-sm sm:rounded-lg">
            <div class="p-6 text-ink-950">
                <p>Fitur verifikasi organizer dan manajemen daftar organizer.</p>
                <div class="mt-4">
                    <table class="min-w-full divide-y divide-border">
                        <thead>
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-ink-500">Nama Organizer</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-ink-500">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-ink-500">Tanggal Daftar</th>
                                <th class="px-6 py-3 text-right text-xs font-medium uppercase tracking-wider text-ink-500">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-border bg-surface">
                            <tr v-for="org in organizers.data" :key="org.id">
                                <td class="whitespace-nowrap px-6 py-4 text-sm font-medium text-ink-950">{{ org.name }}</td>
                                <td class="whitespace-nowrap px-6 py-4 text-sm text-ink-500">{{ org.status || 'Pending' }}</td>
                                <td class="whitespace-nowrap px-6 py-4 text-sm text-ink-500">{{ new Date(org.created_at).toLocaleDateString() }}</td>
                                <td class="whitespace-nowrap px-6 py-4 text-right text-sm font-medium">
                                    <button class="text-brand-600 hover:text-brand-900">Verifikasi</button>
                                </td>
                            </tr>
                            <tr v-if="organizers.data.length === 0">
                                <td colspan="4" class="px-6 py-4 text-center text-sm text-ink-500">Tidak ada data.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
