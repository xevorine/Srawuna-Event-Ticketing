<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import { Plus, MoreHorizontal, Search, Trash2 } from 'lucide-vue-next';
import OrgLayout from '@/Layouts/OrgLayout.vue';
import StatusBadge from '@/Components/ui/StatusBadge.vue';
import MoneyDisplay from '@/Components/ui/MoneyDisplay.vue';
import Button from '@/Components/ui/Button.vue';
import Card from '@/Components/ui/Card.vue';

defineOptions({ layout: OrgLayout });

const props = defineProps({
    events: Array
});

const getCapacity = (e) => e.ticket_types_sum_capacity || 0;
const getSold = (e) => e.ticket_types_sum_sold_quantity || 0;

const deleteEvent = (publicId) => {
    if (confirm('Apakah Anda yakin ingin menghapus event ini?')) {
        router.delete(`/organizer/events/${publicId}`);
    }
};
</script>

<template>
    <Head title="Semua Event (Org)" />

    <div class="p-6 max-w-6xl">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-lg font-semibold text-ink-950">Semua Event</h1>
                <p class="text-sm text-ink-700">{{ events.length }} event</p>
            </div>
            <Link href="/organizer/events/create">
                <Button variant="primary"><Plus :size="15" /> Buat Event</Button>
            </Link>
        </div>

        <div class="flex gap-3 mb-5">
            <div class="relative flex-1 max-w-xs">
                <Search :size="14" class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400" />
                <input placeholder="Cari event..." class="w-full pl-9 pr-3 py-2 text-sm border border-border rounded-lg bg-white focus:outline-2 focus:outline-brand-700" />
            </div>
            <select class="text-sm border border-border rounded-lg px-3 py-2 bg-white text-ink-950 focus:outline-brand-700">
                <option>Semua Status</option>
                <option>Terbit</option>
                <option>Draf</option>
                <option>Menunggu Review</option>
            </select>
        </div>

        <!-- Desktop table -->
        <Card class="hidden md:block">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-border">
                        <th v-for="h in ['Nama Event', 'Jadwal', 'Status', 'Penjualan / Kuota', 'Gross Sales', '']" :key="h" class="text-left px-5 py-3 text-xs font-medium text-gray-400 uppercase tracking-wide">
                            {{ h }}
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-if="events.length === 0">
                        <td colspan="6" class="px-5 py-8 text-center text-ink-700">Belum ada event.</td>
                    </tr>
                    <tr v-for="(e, i) in events" :key="e.public_id" class="hover:bg-canvas transition-colors" :class="{ 'border-b border-border': i < events.length - 1 }">
                        <td class="px-5 py-3">
                            <Link :href="`/organizer/events/${e.public_id}/edit`" class="font-medium text-ink-950 hover:text-brand-700">{{ e.title }}</Link>
                        </td>
                        <td class="px-5 py-3 text-ink-700 whitespace-nowrap">{{ e.starts_at ? new Date(e.starts_at).toLocaleDateString('id-ID') : '-' }}</td>
                        <td class="px-5 py-3"><StatusBadge :status="e.status" /></td>
                        <td class="px-5 py-3">
                            <div class="flex flex-col gap-1">
                                <div class="flex items-center gap-2 text-xs text-ink-700 tabular-nums">
                                    <span>{{ getSold(e) }} / {{ getCapacity(e) }}</span>
                                    <span class="text-gray-400">{{ getCapacity(e) > 0 ? Math.round((getSold(e) / getCapacity(e)) * 100) : 0 }}%</span>
                                </div>
                                <div v-if="getCapacity(e) > 0" class="h-1 w-24 bg-canvas rounded-full overflow-hidden">
                                    <div class="h-full bg-brand-600 rounded-full" :style="{ width: `${Math.round((getSold(e) / getCapacity(e)) * 100)}%` }" />
                                </div>
                            </div>
                        </td>
                        <td class="px-5 py-3 tabular-nums text-ink-950"><MoneyDisplay :amount="0" /></td>
                        <td class="px-5 py-3">
                            <div class="flex items-center gap-2">
                                <Link :href="`/organizer/events/${e.public_id}/edit`" class="text-xs text-brand-700 hover:underline">Detail</Link>
                                <button @click="deleteEvent(e.public_id)" class="text-gray-400 hover:text-danger" title="Hapus Event"><Trash2 :size="15" /></button>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </Card>

        <!-- Mobile list -->
        <div class="md:hidden space-y-3">
            <Link v-for="e in events" :key="e.public_id" :href="`/organizer/events/${e.public_id}/edit`" class="block bg-white border border-border rounded-lg p-4">
                <div class="flex items-start justify-between gap-3 mb-2">
                    <p class="font-medium text-sm text-ink-950">{{ e.title }}</p>
                    <StatusBadge :status="e.status" />
                </div>
                <div class="flex items-center justify-between text-xs text-ink-700">
                    <span>{{ e.starts_at ? new Date(e.starts_at).toLocaleDateString('id-ID') : '-' }}</span>
                    <span class="tabular-nums font-medium text-ink-950"><MoneyDisplay :amount="0" /></span>
                </div>
                <div v-if="getCapacity(e) > 0" class="mt-2">
                    <div class="h-1 bg-canvas rounded-full overflow-hidden">
                        <div class="h-full bg-brand-600 rounded-full" :style="{ width: `${Math.round((getSold(e) / getCapacity(e)) * 100)}%` }" />
                    </div>
                    <p class="text-xs text-gray-400 mt-0.5">{{ getSold(e) }} / {{ getCapacity(e) }} tiket</p>
                </div>
            </Link>
        </div>
    </div>
</template>
