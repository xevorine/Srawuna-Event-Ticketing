<script setup lang="ts">
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Head } from '@inertiajs/vue3';
import type { PaginatedData } from '@/types';
import PrimaryButton from '@/Components/PrimaryButton.vue';

defineProps<{
    categories: PaginatedData<any>;
}>();
</script>

<template>
    <Head title="Kategori Event" />

    <AdminLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold leading-tight text-ink-950">
                    Kategori Event
                </h2>
                <PrimaryButton>Tambah Kategori</PrimaryButton>
            </div>
        </template>

        <div class="overflow-hidden bg-surface shadow-sm sm:rounded-lg">
            <div class="p-6 text-ink-950">
                <table class="min-w-full divide-y divide-border">
                    <thead>
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-ink-500">Nama Kategori</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-ink-500">Slug</th>
                            <th class="px-6 py-3 text-right text-xs font-medium uppercase tracking-wider text-ink-500">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border bg-surface">
                        <tr v-for="category in categories.data" :key="category.id">
                            <td class="whitespace-nowrap px-6 py-4 text-sm font-medium text-ink-950">{{ category.name }}</td>
                            <td class="whitespace-nowrap px-6 py-4 text-sm text-ink-500">{{ category.slug }}</td>
                            <td class="whitespace-nowrap px-6 py-4 text-right text-sm font-medium space-x-2">
                                <button class="text-brand-600 hover:text-brand-900">Edit</button>
                                <button class="text-red-600 hover:text-red-900">Hapus</button>
                            </td>
                        </tr>
                        <tr v-if="categories.data.length === 0">
                            <td colspan="3" class="px-6 py-4 text-center text-sm text-ink-500">Tidak ada data.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </AdminLayout>
</template>
