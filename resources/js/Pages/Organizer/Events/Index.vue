<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import DataTable from '@/Components/DataTable.vue';
import StatusBadge from '@/Components/StatusBadge.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';

defineProps<{
    events: Array<{
        public_id: string;
        title: string;
        slug: string;
        status: string;
        starts_at: string | null;
    }>;
}>();
</script>

<template>
    <Head title="Daftar Event" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold leading-tight text-ink-950">
                    Event Anda
                </h2>
                <Link :href="route('organizer.events.create')">
                    <PrimaryButton>Buat Event</PrimaryButton>
                </Link>
            </div>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="bg-surface shadow sm:rounded-lg">
                    <div class="p-6 text-ink-950">
                        <div v-if="events.length === 0" class="text-center py-12">
                            <p class="text-ink-700 mb-4">Belum ada event yang dibuat.</p>
                            <Link :href="route('organizer.events.create')">
                                <PrimaryButton>Buat Event Pertama Anda</PrimaryButton>
                            </Link>
                        </div>
                        
                        <DataTable v-else>
                            <template #header>
                                <tr>
                                    <th>Nama Event</th>
                                    <th>Jadwal Mulai</th>
                                    <th>Status</th>
                                    <th class="text-right">Aksi</th>
                                </tr>
                            </template>
                            <tr v-for="event in events" :key="event.public_id">
                                <td>
                                    <div class="font-medium">{{ event.title }}</div>
                                </td>
                                <td>
                                    <span v-if="event.starts_at">{{ new Date(event.starts_at).toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' }) }}</span>
                                    <span v-else class="text-ink-700 italic">Belum diatur</span>
                                </td>
                                <td>
                                    <StatusBadge :status="event.status" />
                                </td>
                                <td class="text-right">
                                    <Link :href="route('organizer.events.edit', event.public_id)" class="text-brand-600 hover:text-brand-700 font-medium">
                                        Edit
                                    </Link>
                                </td>
                            </tr>
                        </DataTable>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
