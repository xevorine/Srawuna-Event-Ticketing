<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { Plus, MoreHorizontal, Search } from 'lucide-vue-next';
import OrgLayout from '@/Layouts/OrgLayout.vue';
import Button from '@/Components/ui/Button.vue';
import Card from '@/Components/ui/Card.vue';
import Badge from '@/Components/ui/Badge.vue';

defineOptions({ layout: OrgLayout });

const props = defineProps({
    members: Array
});

const formatRole = (role) => {
    return {
        owner: 'Owner',
        admin: 'Admin',
        staff: 'Staff',
        scanner: 'Scanner'
    }[role] || role;
};

const formatStatus = (status) => {
    const map = {
        active: { label: 'Aktif', variant: 'success' },
        invited: { label: 'Diundang', variant: 'warning' },
        suspended: { label: 'Ditangguhkan', variant: 'danger' },
    };
    return map[status] || { label: status, variant: 'neutral' };
};
</script>

<template>
    <Head title="Tim Saya (Org)" />

    <div class="p-6 max-w-6xl">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-lg font-semibold text-ink-950">Tim Organisasi</h1>
                <p class="text-sm text-ink-700">{{ members.length }} anggota tim</p>
            </div>
            <Button variant="primary"><Plus :size="15" /> Undang Anggota</Button>
        </div>

        <div class="flex gap-3 mb-5">
            <div class="relative flex-1 max-w-xs">
                <Search :size="14" class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400" />
                <input placeholder="Cari nama atau email..." class="w-full pl-9 pr-3 py-2 text-sm border border-border rounded-lg bg-white focus:outline-2 focus:outline-brand-700" />
            </div>
            <select class="text-sm border border-border rounded-lg px-3 py-2 bg-white text-ink-950 focus:outline-brand-700">
                <option>Semua Peran</option>
                <option>Owner</option>
                <option>Admin</option>
                <option>Staff</option>
                <option>Scanner</option>
            </select>
        </div>

        <Card>
            <table class="w-full text-sm text-left">
                <thead>
                    <tr class="border-b border-border">
                        <th class="px-5 py-3 text-xs font-medium text-gray-400 uppercase tracking-wide">Pengguna</th>
                        <th class="px-5 py-3 text-xs font-medium text-gray-400 uppercase tracking-wide">Peran</th>
                        <th class="px-5 py-3 text-xs font-medium text-gray-400 uppercase tracking-wide">Status</th>
                        <th class="px-5 py-3 text-xs font-medium text-gray-400 uppercase tracking-wide">Tgl Gabung</th>
                        <th class="px-5 py-3 text-xs font-medium text-gray-400 uppercase tracking-wide"></th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-if="members.length === 0">
                        <td colspan="5" class="px-5 py-8 text-center text-ink-700">Belum ada anggota tim.</td>
                    </tr>
                    <tr v-for="(m, i) in members" :key="m.id" class="hover:bg-canvas transition-colors" :class="{ 'border-b border-border': i < members.length - 1 }">
                        <td class="px-5 py-3">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-brand-100 text-brand-700 flex items-center justify-center font-semibold text-xs shrink-0">
                                    {{ m.name.charAt(0).toUpperCase() }}
                                </div>
                                <div class="flex flex-col">
                                    <span class="font-medium text-ink-950">{{ m.name }}</span>
                                    <span class="text-xs text-ink-700">{{ m.email }}</span>
                                </div>
                            </div>
                        </td>
                        <td class="px-5 py-3 text-ink-700">
                            {{ formatRole(m.role) }}
                        </td>
                        <td class="px-5 py-3">
                            <Badge :variant="formatStatus(m.status).variant">{{ formatStatus(m.status).label }}</Badge>
                        </td>
                        <td class="px-5 py-3 text-ink-700">
                            {{ m.joined_at ? new Date(m.joined_at).toLocaleDateString('id-ID') : '-' }}
                        </td>
                        <td class="px-5 py-3">
                            <button class="text-gray-400 hover:text-ink-950"><MoreHorizontal :size="15" /></button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </Card>
    </div>
</template>
