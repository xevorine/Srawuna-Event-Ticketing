<script setup lang="ts">
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Head, router } from '@inertiajs/vue3';
import type { PaginatedData } from '@/types';

defineProps<{
    users: PaginatedData<any>;
}>();

const toggleOrganizer = (user: any) => {
    if (confirm(`Apakah Anda yakin ingin mengubah status organizer untuk ${user.name}?`)) {
        router.post(route('admin.users.toggle-organizer', user.public_id), {}, {
            preserveScroll: true,
        });
    }
};
</script>

<template>
    <Head title="Manajemen Pengguna" />

    <AdminLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-ink-950">
                Manajemen Pengguna
            </h2>
        </template>

        <div class="overflow-hidden bg-surface shadow-sm sm:rounded-lg">
            <div class="p-6 text-ink-950">
                <div class="mt-4">
                    <table class="min-w-full divide-y divide-border">
                        <thead>
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-ink-500">Nama</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-ink-500">Email</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-ink-500">Terdaftar Pada</th>
                                <th class="px-6 py-3 text-right text-xs font-medium uppercase tracking-wider text-ink-500">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-border bg-surface">
                            <tr v-for="user in users.data" :key="user.id">
                                <td class="whitespace-nowrap px-6 py-4 text-sm font-medium text-ink-950">
                                    {{ user.name }}
                                    <span v-if="user.roles.some((r: any) => r.name === 'admin')" class="ml-2 inline-flex items-center rounded-full bg-brand-100 px-2.5 py-0.5 text-xs font-medium text-brand-800">Admin</span>
                                    <span v-if="user.roles.some((r: any) => r.name === 'organizer')" class="ml-2 inline-flex items-center rounded-full bg-blue-100 px-2.5 py-0.5 text-xs font-medium text-blue-800">Organizer</span>
                                </td>
                                <td class="whitespace-nowrap px-6 py-4 text-sm text-ink-500">{{ user.email }}</td>
                                <td class="whitespace-nowrap px-6 py-4 text-sm text-ink-500">{{ new Date(user.created_at).toLocaleDateString() }}</td>
                                <td class="whitespace-nowrap px-6 py-4 text-right text-sm font-medium">
                                    <button 
                                        @click="toggleOrganizer(user)"
                                        class="text-brand-600 hover:text-brand-900"
                                        :disabled="user.roles.some((r: any) => r.name === 'admin')"
                                    >
                                        {{ user.roles.some((r: any) => r.name === 'organizer') ? 'Hapus Akses Organizer' : 'Jadikan Organizer' }}
                                    </button>
                                </td>
                            </tr>
                            <tr v-if="users.data.length === 0">
                                <td colspan="4" class="px-6 py-4 text-center text-sm text-ink-500">Tidak ada data pengguna.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
