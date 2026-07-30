<script setup lang="ts">
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';
import DataTable from '@/Components/DataTable.vue';
import Button from '@/Components/Button.vue';
import Badge from '@/Components/Badge.vue';
import { Plus, UserX, UserCog } from 'lucide-vue-next';
import { ref } from 'vue';

const teamColumns = [
    { key: 'name', label: 'Nama' },
    { key: 'email', label: 'Email' },
    { key: 'role', label: 'Role' },
    { key: 'status', label: 'Status' },
    { key: 'actions', label: 'Aksi', align: 'right' },
];

const teamMembers = ref([
    {
        id: 1,
        name: 'Budi Santoso',
        email: 'budi@example.com',
        role: 'Owner',
        status: 'Active',
    },
    {
        id: 2,
        name: 'Siti Aminah',
        email: 'siti@example.com',
        role: 'Admin',
        status: 'Active',
    },
    {
        id: 3,
        name: 'Joko Widodo',
        email: 'joko@example.com',
        role: 'Finance',
        status: 'Pending',
    },
    {
        id: 4,
        name: 'Andi M',
        email: 'andi@example.com',
        role: 'Scanner',
        status: 'Active',
    },
]);

const getStatusVariant = (status: string) => {
    switch (status) {
        case 'Active':
            return 'success';
        case 'Pending':
            return 'warning';
        default:
            return 'neutral';
    }
};

const handleInvite = () => {
    alert('Buka dialog undangan (dummy)');
};

const handleEditRole = (member: any) => {
    alert(`Ubah role untuk ${member.name} (dummy)`);
};

const handleRemove = (member: any) => {
    if (confirm(`Hapus ${member.name} dari tim?`)) {
        alert('Penghapusan disimulasikan');
    }
};
</script>

<template>
    <Head title="Manajemen Tim Organizer" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold leading-tight text-ink-950">
                    Tim Saya
                </h2>
                <Button @click="handleInvite" class="flex items-center space-x-2">
                    <Plus class="h-4 w-4" />
                    <span>Undang Anggota</span>
                </Button>
            </div>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="rounded-lg border border-border bg-surface shadow-sm">
                    <div class="border-b border-border p-6">
                        <h3 class="text-lg font-medium text-ink-950">Daftar Anggota Tim</h3>
                        <p class="mt-1 text-sm text-ink-700">Kelola akses dan role staf yang membantu menyelenggarakan event Anda.</p>
                    </div>
                    
                    <div class="p-6">
                        <DataTable
                            :columns="teamColumns"
                            :rows="teamMembers"
                        >
                            <template #cell-name="{ row }">
                                <div class="font-medium text-ink-950">{{ row.name }}</div>
                            </template>
                            
                            <template #cell-status="{ row }">
                                <Badge :variant="getStatusVariant(row.status)">
                                    {{ row.status }}
                                </Badge>
                            </template>

                            <template #cell-actions="{ row }">
                                <div class="flex justify-end space-x-2">
                                    <Button
                                        variant="outline"
                                        size="sm"
                                        @click="handleEditRole(row)"
                                        :disabled="row.role === 'Owner'"
                                        title="Ubah Role"
                                        class="h-8 w-8 !p-0 flex items-center justify-center"
                                    >
                                        <UserCog class="h-4 w-4" />
                                    </Button>
                                    <Button
                                        variant="outline"
                                        size="sm"
                                        @click="handleRemove(row)"
                                        :disabled="row.role === 'Owner'"
                                        title="Hapus"
                                        class="h-8 w-8 !p-0 flex items-center justify-center text-danger hover:text-danger hover:bg-danger/10 border-border"
                                    >
                                        <UserX class="h-4 w-4" />
                                    </Button>
                                </div>
                            </template>
                        </DataTable>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
