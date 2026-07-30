<script setup lang="ts">
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { Activity, Ticket, Undo2, Users } from 'lucide-vue-next';
import DataTable from '@/Components/DataTable.vue';
import Badge from '@/Components/Badge.vue';
import MoneyDisplay from '@/Components/MoneyDisplay.vue';

// Dummy data for mockup
const kpis = [
    { label: 'Gross Sales', value: 12500000, icon: Activity, type: 'money' },
    { label: 'Tiket Terjual', value: '450 / 500', icon: Ticket, type: 'text' },
    { label: 'Refund', value: 500000, icon: Undo2, type: 'money' },
    { label: 'Check-in', value: '380', icon: Users, type: 'text' },
];

const ticketTypes = [
    { name: 'Early Bird', sold: 100, capacity: 100, color: 'bg-teal-500' },
    { name: 'Regular', sold: 300, capacity: 350, color: 'bg-brand-500' },
    { name: 'VIP', sold: 50, capacity: 50, color: 'bg-amber-500' },
];

const recentOrdersColumns = [
    { key: 'order_number', label: 'Order ID' },
    { key: 'event_name', label: 'Event' },
    { key: 'buyer', label: 'Pembeli' },
    { key: 'total', label: 'Total', align: 'right' },
    { key: 'status', label: 'Status' },
];

const recentOrders = [
    {
        order_number: 'ORD-20260812-A1',
        event_name: 'Tech Conference 2026',
        buyer: 'Budi Santoso',
        total: 150000,
        status: 'paid',
    },
    {
        order_number: 'ORD-20260812-A2',
        event_name: 'Tech Conference 2026',
        buyer: 'Siti Aminah',
        total: 300000,
        status: 'paid',
    },
    {
        order_number: 'ORD-20260812-A3',
        event_name: 'Music Fest 2026',
        buyer: 'Joko Widodo',
        total: 450000,
        status: 'pending',
    },
];

const alertEvent = {
    name: 'Tech Conference 2026',
    days_left: 2,
};
</script>

<template>
    <Head title="Organizer Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-ink-950">
                Dashboard
            </h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <!-- Alert -->
                <div v-if="alertEvent" class="mb-8 rounded-lg bg-warning/10 p-4 border border-warning/20 flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-warning/20">
                            <Activity class="h-5 w-5 text-warning" />
                        </div>
                        <div>
                            <h3 class="font-medium text-ink-950">Event Segera Dimulai</h3>
                            <p class="text-sm text-ink-700">
                                <strong>{{ alertEvent.name }}</strong> akan dimulai dalam {{ alertEvent.days_left }} hari.
                            </p>
                        </div>
                    </div>
                    <Link :href="route('organizer.events.index')" class="text-sm font-medium text-brand-700 hover:text-brand-600">
                        Lihat Event
                    </Link>
                </div>

                <!-- KPI Row -->
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4 mb-8">
                    <div v-for="kpi in kpis" :key="kpi.label" class="rounded-lg border border-border bg-surface p-6 shadow-sm">
                        <div class="flex items-center justify-between">
                            <h3 class="text-sm font-medium text-ink-700">{{ kpi.label }}</h3>
                            <component :is="kpi.icon" class="h-5 w-5 text-ink-700" />
                        </div>
                        <div class="mt-4">
                            <MoneyDisplay v-if="kpi.type === 'money'" :amount="Number(kpi.value)" class="text-3xl font-bold text-ink-950 tabular-nums" />
                            <span v-else class="text-3xl font-bold text-ink-950 tabular-nums">{{ kpi.value }}</span>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-8 lg:grid-cols-3">
                    <!-- Chart & Breakdown -->
                    <div class="lg:col-span-2 space-y-8">
                        <div class="rounded-lg border border-border bg-surface p-6 shadow-sm">
                            <h3 class="text-lg font-medium text-ink-950 mb-6">Grafik Penjualan</h3>
                            <div class="h-64 w-full flex items-center justify-center bg-canvas rounded border border-dashed border-border">
                                <span class="text-ink-700 text-sm">[Placeholder Grafik Bar/Line]</span>
                            </div>
                        </div>

                        <div class="rounded-lg border border-border bg-surface p-6 shadow-sm">
                            <h3 class="text-lg font-medium text-ink-950 mb-6">Pesanan Terbaru</h3>
                            <DataTable
                                :columns="recentOrdersColumns"
                                :rows="recentOrders"
                            >
                                <template #cell-total="{ row }">
                                    <MoneyDisplay :amount="row.total" />
                                </template>
                                <template #cell-status="{ row }">
                                    <Badge :variant="row.status === 'paid' ? 'success' : 'warning'">
                                        {{ row.status }}
                                    </Badge>
                                </template>
                            </DataTable>
                        </div>
                    </div>

                    <!-- Side Panel -->
                    <div class="space-y-8">
                        <div class="rounded-lg border border-border bg-surface p-6 shadow-sm">
                            <h3 class="text-lg font-medium text-ink-950 mb-6">Breakdown Tiket (Tech Conf 2026)</h3>
                            <div class="space-y-6">
                                <div v-for="type in ticketTypes" :key="type.name">
                                    <div class="flex justify-between text-sm mb-2">
                                        <span class="font-medium text-ink-950">{{ type.name }}</span>
                                        <span class="text-ink-700">{{ type.sold }} / {{ type.capacity }}</span>
                                    </div>
                                    <div class="h-2 w-full bg-canvas rounded-full overflow-hidden">
                                        <div :class="[type.color, 'h-full']" :style="{ width: `${(type.sold / type.capacity) * 100}%` }"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
