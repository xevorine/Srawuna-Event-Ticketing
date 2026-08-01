<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { AlertCircle, Info } from 'lucide-vue-next';
import OrgLayout from '@/Layouts/OrgLayout.vue';
import Card from '@/Components/ui/Card.vue';
import MoneyDisplay from '@/Components/ui/MoneyDisplay.vue';
import StatusBadge from '@/Components/ui/StatusBadge.vue';
import { salesData } from '@/data/mock';

defineOptions({ layout: OrgLayout });

const KpiCard = {
    props: ['label', 'value', 'sub', 'tooltip'],
    template: `
        <div class="flex-1 min-w-0 px-4 py-3 border-r border-border last:border-r-0">
            <div class="flex items-center gap-1 mb-0.5">
                <span class="text-xs text-ink-700">{{ label }}</span>
                <div class="group relative cursor-help">
                    <Info :size="11" class="text-gray-400" />
                    <div class="hidden group-hover:block absolute bottom-full left-1/2 -translate-x-1/2 mb-1 w-48 p-2 bg-ink-950 text-white text-xs rounded shadow-lg z-10">
                        {{ tooltip }}
                    </div>
                </div>
            </div>
            <p class="text-xl font-bold text-ink-950 tabular-nums">{{ value }}</p>
            <p v-if="sub" class="text-xs text-brand-700 mt-0.5">{{ sub }}</p>
        </div>
    `
};

const ticketsBreakdown = [
    { name: "VIP", sold: 180, capacity: 200, gross: 54000000, color: "bg-brand-700" },
    { name: "Regular", sold: 620, capacity: 800, gross: 93000000, color: "bg-brand-600" },
    { name: "Komunitas", sold: 42, capacity: 200, gross: 0, color: "bg-gray-400" },
];

const recentOrders = [
    { num: "ORD-20260812-ABC123", buyer: "Budi Santoso", tickets: "2 × Regular", total: 306000, status: "paid" },
    { num: "ORD-20260812-DEF456", buyer: "Sari Dewi", tickets: "1 × VIP", total: 300000, status: "paid" },
    { num: "ORD-20260811-GHI789", buyer: "Ahmad Fauzi", tickets: "3 × Regular", total: 459000, status: "pending_payment" },
    { num: "ORD-20260811-JKL012", buyer: "Rina Kusuma", tickets: "1 × VIP", total: 300000, status: "expired" },
];
</script>

<template>
    <Head title="Dashboard Organizer" />

    <div class="p-6 max-w-6xl space-y-6">
        <!-- Alert -->
        <div class="flex items-start gap-3 p-4 bg-amber-50 border border-amber-200 rounded-lg">
            <AlertCircle :size="15" class="text-amber-600 shrink-0 mt-0.5" />
            <div>
                <p class="text-sm font-medium text-amber-800">Event akan segera dimulai</p>
                <p class="text-sm text-amber-700">Lokananta Music Festival 2026 dimulai dalam 16 jam. Check-in dibuka pukul 14.00 WIB.</p>
            </div>
        </div>

        <!-- Filters -->
        <div class="flex items-center gap-3">
            <select class="text-sm border border-border rounded-lg px-3 py-1.5 bg-white text-ink-950 focus:outline-brand-700">
                <option>Lokananta Music Festival 2026</option>
                <option>Semua Event</option>
            </select>
            <select class="text-sm border border-border rounded-lg px-3 py-1.5 bg-white text-ink-950 focus:outline-brand-700">
                <option>Juli &ndash; Agustus 2026</option>
                <option>30 hari terakhir</option>
            </select>
        </div>

        <!-- KPI Row -->
        <Card>
            <div class="flex divide-x divide-border overflow-x-auto">
                <div class="flex-1 min-w-0 px-4 py-3">
                    <div class="flex items-center gap-1 mb-0.5">
                        <span class="text-xs text-ink-700">Gross Sales</span>
                    </div>
                    <p class="text-xl font-bold text-ink-950 tabular-nums">Rp125.000.000</p>
                    <p class="text-xs text-brand-700 mt-0.5">&uarr; 12% vs periode lalu</p>
                </div>
                <div class="flex-1 min-w-0 px-4 py-3">
                    <div class="flex items-center gap-1 mb-0.5">
                        <span class="text-xs text-ink-700">Platform Commission</span>
                    </div>
                    <p class="text-xl font-bold text-ink-950 tabular-nums">Rp6.250.000</p>
                </div>
                <div class="flex-1 min-w-0 px-4 py-3">
                    <div class="flex items-center gap-1 mb-0.5">
                        <span class="text-xs text-ink-700">Organizer Net</span>
                    </div>
                    <p class="text-xl font-bold text-ink-950 tabular-nums">Rp118.750.000</p>
                </div>
                <div class="flex-1 min-w-0 px-4 py-3">
                    <div class="flex items-center gap-1 mb-0.5">
                        <span class="text-xs text-ink-700">Tiket Terjual</span>
                    </div>
                    <p class="text-xl font-bold text-ink-950 tabular-nums">842</p>
                    <p class="text-xs text-brand-700 mt-0.5">dari 1.200 kuota</p>
                </div>
                <div class="flex-1 min-w-0 px-4 py-3">
                    <div class="flex items-center gap-1 mb-0.5">
                        <span class="text-xs text-ink-700">Check-in</span>
                    </div>
                    <p class="text-xl font-bold text-ink-950 tabular-nums">618</p>
                    <p class="text-xs text-brand-700 mt-0.5">73% dari terjual</p>
                </div>
            </div>
        </Card>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Sales chart -->
            <Card class="lg:col-span-2 p-5">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="font-semibold text-sm text-ink-950">Penjualan Tiket</h2>
                    <div class="flex items-center gap-3 text-xs text-ink-700">
                        <span class="flex items-center gap-1"><span class="w-2.5 h-0.5 bg-brand-700 inline-block rounded" /> Gross</span>
                        <span class="flex items-center gap-1"><span class="w-2.5 h-0.5 bg-teal-700 inline-block rounded" /> Net</span>
                    </div>
                </div>
                <!-- Placeholder for Chart since we cannot use Recharts in Vue directly -->
                <div class="h-48 w-full bg-canvas border border-border rounded flex flex-col items-center justify-center text-ink-700 text-sm">
                    <p>Grafik Penjualan</p>
                    <p class="text-xs mt-1">(Memerlukan library chart seperti Chart.js atau ECharts di Vue)</p>
                </div>
            </Card>

            <!-- Ticket breakdown -->
            <Card class="p-5">
                <h2 class="font-semibold text-sm text-ink-950 mb-4">Breakdown Tiket</h2>
                <div class="space-y-3">
                    <div v-for="t in ticketsBreakdown" :key="t.name">
                        <div class="flex justify-between text-xs mb-1">
                            <span class="text-ink-950 font-medium">{{ t.name }}</span>
                            <span class="text-ink-700 tabular-nums">{{ t.sold }} / {{ t.capacity }}</span>
                        </div>
                        <div class="h-1.5 bg-canvas rounded-full overflow-hidden mb-1">
                            <div class="h-full rounded-full" :class="t.color" :style="{ width: `${(t.sold / t.capacity) * 100}%` }" />
                        </div>
                        <p class="text-xs text-gray-400 tabular-nums"><MoneyDisplay :amount="t.gross" /></p>
                    </div>
                </div>
            </Card>
        </div>

        <!-- Recent orders -->
        <Card>
            <div class="px-5 py-3 border-b border-border flex items-center justify-between">
                <h2 class="font-semibold text-sm text-ink-950">Pesanan Terbaru</h2>
                <Link href="/org/events/evt-001/orders" class="text-xs text-brand-700 hover:underline">Lihat semua</Link>
            </div>
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-border">
                        <th class="text-left px-5 py-2.5 text-xs font-medium text-gray-400 uppercase tracking-wide">No. Pesanan</th>
                        <th class="text-left px-5 py-2.5 text-xs font-medium text-gray-400 uppercase tracking-wide">Pembeli</th>
                        <th class="text-left px-5 py-2.5 text-xs font-medium text-gray-400 uppercase tracking-wide">Tiket</th>
                        <th class="text-right px-5 py-2.5 text-xs font-medium text-gray-400 uppercase tracking-wide">Total</th>
                        <th class="text-left px-5 py-2.5 text-xs font-medium text-gray-400 uppercase tracking-wide">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="(o, i) in recentOrders" :key="o.num" class="hover:bg-canvas transition-colors" :class="{ 'border-b border-border': i < recentOrders.length - 1 }">
                        <td class="px-5 py-3 font-mono text-xs text-ink-700">{{ o.num }}</td>
                        <td class="px-5 py-3 text-ink-950">{{ o.buyer }}</td>
                        <td class="px-5 py-3 text-ink-700">{{ o.tickets }}</td>
                        <td class="px-5 py-3 text-right tabular-nums font-medium text-ink-950"><MoneyDisplay :amount="o.total" /></td>
                        <td class="px-5 py-3"><StatusBadge :status="o.status" /></td>
                    </tr>
                </tbody>
            </table>
        </Card>
    </div>
</template>
