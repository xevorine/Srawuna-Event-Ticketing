<script setup>
import { Head, router } from '@inertiajs/vue3';
import { AlertCircle } from 'lucide-vue-next';
import OrgLayout from '@/Layouts/OrgLayout.vue';
import Card from '@/Components/ui/Card.vue';
import MoneyDisplay from '@/Components/ui/MoneyDisplay.vue';
import StatusBadge from '@/Components/ui/StatusBadge.vue';

defineOptions({ layout: OrgLayout });

const props = defineProps({
  metrics: Object,
  recentOrders: Array,
  salesChart: Array,
  upcomingEvents: Array,
  filters: Object,
  eventsList: Array,
});

const formatNumber = (num) => new Intl.NumberFormat('id-ID').format(num);

const onFilterChange = (key, event) => {
    router.get('/organizer/dashboard', { ...props.filters, [key]: event.target.value }, { preserveState: true });
};
</script>

<template>
    <Head title="Dashboard Organizer" />

    <div class="p-6 max-w-6xl space-y-6">
        <!-- Alert -->
        <div v-if="upcomingEvents.length > 0" class="flex items-start gap-3 p-4 bg-amber-50 border border-amber-200 rounded-lg">
            <AlertCircle :size="15" class="text-amber-600 shrink-0 mt-0.5" />
            <div>
                <p class="text-sm font-medium text-amber-800">Event akan segera dimulai</p>
                <p class="text-sm text-amber-700">{{ upcomingEvents[0].title }} dimulai pada {{ new Date(upcomingEvents[0].starts_at).toLocaleDateString('id-ID') }}.</p>
            </div>
        </div>

        <!-- Filters -->
        <div class="flex items-center gap-3">
            <select :value="filters.event_id" @change="e => onFilterChange('event_id', e)" class="text-sm border border-border rounded-lg px-3 py-1.5 bg-white text-ink-950 focus:outline-brand-700">
                <option value="all">Semua Event</option>
                <option v-for="event in eventsList" :key="event.id" :value="event.id">{{ event.title }}</option>
            </select>
            <select :value="filters.time_range" @change="e => onFilterChange('time_range', e)" class="text-sm border border-border rounded-lg px-3 py-1.5 bg-white text-ink-950 focus:outline-brand-700">
                <option value="today">Hari ini</option>
                <option value="7days">7 Hari Terakhir</option>
                <option value="30days">30 Hari Terakhir</option>
                <option value="90days">90 Hari Terakhir</option>
            </select>
        </div>

        <!-- KPI Row -->
        <Card>
            <div class="flex divide-x divide-border overflow-x-auto">
                <div class="flex-1 min-w-0 px-4 py-3">
                    <div class="flex items-center gap-1 mb-0.5">
                        <span class="text-xs text-ink-700">Gross Sales</span>
                    </div>
                    <p class="text-xl font-bold text-ink-950 tabular-nums"><MoneyDisplay :amount="metrics.grossSales" /></p>
                </div>
                <div class="flex-1 min-w-0 px-4 py-3">
                    <div class="flex items-center gap-1 mb-0.5">
                        <span class="text-xs text-ink-700">Platform Commission</span>
                    </div>
                    <p class="text-xl font-bold text-ink-950 tabular-nums"><MoneyDisplay :amount="metrics.platformCommission" /></p>
                </div>
                <div class="flex-1 min-w-0 px-4 py-3">
                    <div class="flex items-center gap-1 mb-0.5">
                        <span class="text-xs text-ink-700">Organizer Net</span>
                    </div>
                    <p class="text-xl font-bold text-ink-950 tabular-nums"><MoneyDisplay :amount="metrics.organizerNet" /></p>
                </div>
                <div class="flex-1 min-w-0 px-4 py-3">
                    <div class="flex items-center gap-1 mb-0.5">
                        <span class="text-xs text-ink-700">Tiket Terjual</span>
                    </div>
                    <p class="text-xl font-bold text-ink-950 tabular-nums">{{ formatNumber(metrics.ticketsSold) }}</p>
                    <p class="text-xs text-brand-700 mt-0.5">dari {{ formatNumber(metrics.ticketsSold + metrics.ticketsAvailable) }} kuota</p>
                </div>
                <div class="flex-1 min-w-0 px-4 py-3">
                    <div class="flex items-center gap-1 mb-0.5">
                        <span class="text-xs text-ink-700">Check-in</span>
                    </div>
                    <p class="text-xl font-bold text-ink-950 tabular-nums">{{ formatNumber(metrics.ticketsAttended) }}</p>
                </div>
            </div>
        </Card>

        <!-- Recent orders -->
        <Card>
            <div class="px-5 py-3 border-b border-border flex items-center justify-between">
                <h2 class="font-semibold text-sm text-ink-950">Pesanan Terbaru</h2>
            </div>
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-border">
                        <th class="text-left px-5 py-2.5 text-xs font-medium text-gray-400 uppercase tracking-wide">No. Pesanan</th>
                        <th class="text-left px-5 py-2.5 text-xs font-medium text-gray-400 uppercase tracking-wide">Event</th>
                        <th class="text-right px-5 py-2.5 text-xs font-medium text-gray-400 uppercase tracking-wide">Total</th>
                        <th class="text-left px-5 py-2.5 text-xs font-medium text-gray-400 uppercase tracking-wide">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-if="recentOrders.length === 0">
                        <td colspan="4" class="px-5 py-8 text-center text-ink-700">Belum ada pesanan.</td>
                    </tr>
                    <tr v-for="(o, i) in recentOrders" :key="o.id" class="hover:bg-canvas transition-colors" :class="{ 'border-b border-border': i < recentOrders.length - 1 }">
                        <td class="px-5 py-3 font-mono text-xs text-ink-700">{{ o.public_id }}</td>
                        <td class="px-5 py-3 text-ink-950">{{ o.event.title }}</td>
                        <td class="px-5 py-3 text-right tabular-nums font-medium text-ink-950"><MoneyDisplay :amount="o.total_amount" /></td>
                        <td class="px-5 py-3"><StatusBadge :status="o.status" /></td>
                    </tr>
                </tbody>
            </table>
        </Card>
    </div>
</template>
