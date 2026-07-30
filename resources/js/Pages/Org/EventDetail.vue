<script setup>
import { ref } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import { ChevronRight, Wifi, Users, Radio, Download, Send } from 'lucide-vue-next';
import OrgLayout from '@/Layouts/OrgLayout.vue';
import Card from '@/Components/ui/Card.vue';
import Button from '@/Components/ui/Button.vue';
import StatusBadge from '@/Components/ui/StatusBadge.vue';
import MoneyDisplay from '@/Components/ui/MoneyDisplay.vue';
import { checkIns, salesData } from '@/data/mock';

defineOptions({ layout: OrgLayout });

const TABS = ["Ringkasan", "Tiket", "Pesanan", "Peserta", "Check-in", "Laporan"];

const tab = ref("Check-in");
const showRefund = ref(false);

const recentOrders = [
    { num: "ORD-20260812-ABC123", buyer: "Budi Santoso", tickets: "2 × Regular", total: 306000, status: "paid" },
    { num: "ORD-20260812-DEF456", buyer: "Sari Dewi", tickets: "1 × VIP", total: 300000, status: "paid" },
    { num: "ORD-20260811-GHI789", buyer: "Ahmad Fauzi", tickets: "3 × Regular", total: 459000, status: "pending_payment" },
];
</script>

<template>
    <Head title="Event Detail (Org)" />

    <div class="max-w-6xl">
        <!-- Header -->
        <div class="px-6 pt-6 pb-0 border-b border-border">
            <div class="flex items-center gap-1.5 text-sm text-ink-700 mb-3">
                <Link href="/org/events" class="hover:text-brand-700">Event</Link>
                <ChevronRight :size="13" />
                <span class="text-ink-950">Lokananta Music Festival 2026</span>
            </div>
            <div class="flex items-start justify-between gap-4 mb-4">
                <div>
                    <div class="flex items-center gap-2 mb-1">
                        <h1 class="text-lg font-semibold text-ink-950">Lokananta Music Festival 2026</h1>
                        <StatusBadge status="published" />
                    </div>
                    <p class="text-sm text-ink-700">15 Agustus 2026 &middot; Kompleks Lokananta, Solo</p>
                </div>
                <div class="flex gap-2 shrink-0">
                    <Button variant="secondary" size="sm">Edit Event</Button>
                </div>
            </div>
            <div class="flex gap-0 overflow-x-auto">
                <button v-for="t in TABS" :key="t" @click="tab = t"
                    class="px-4 py-2.5 text-sm transition-colors border-b-2 -mb-px whitespace-nowrap"
                    :class="tab === t ? 'border-brand-700 text-brand-700 font-medium' : 'border-transparent text-ink-700 hover:text-ink-950'">
                    {{ t }}
                </button>
            </div>
        </div>

        <div class="p-6">
            <!-- RINGKASAN TAB -->
            <div v-if="tab === 'Ringkasan'" class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                <Card v-for="k in [
                    { label: 'Gross Sales', value: 'Rp125.000.000' },
                    { label: 'Organizer Net', value: 'Rp118.750.000' },
                    { label: 'Tiket Terjual', value: '842 / 1.200' },
                    { label: 'Check-in', value: '618 / 842' },
                ]" :key="k.label" class="p-4">
                    <p class="text-xs text-ink-700 mb-1">{{ k.label }}</p>
                    <p class="text-xl font-bold tabular-nums text-ink-950">{{ k.value }}</p>
                </Card>
            </div>

            <!-- PESANAN TAB -->
            <div v-if="tab === 'Pesanan'">
                <div class="flex gap-3 mb-5">
                    <input placeholder="Cari nomor pesanan, nama, email..." class="flex-1 px-3 py-2 text-sm border border-border rounded-lg bg-white focus:outline-2 focus:outline-brand-700" />
                    <select class="text-sm border border-border rounded-lg px-3 py-2 bg-white focus:outline-brand-700">
                        <option>Semua Status</option>
                        <option>Lunas</option>
                        <option>Menunggu</option>
                    </select>
                </div>
                <Card>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="border-b border-border">
                                    <th v-for="h in ['No. Pesanan', 'Pembeli', 'Tiket', 'Total', 'Status', '']" :key="h" class="text-left px-5 py-3 text-xs font-medium text-gray-400 uppercase tracking-wide">
                                        {{ h }}
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="(o, i) in recentOrders" :key="o.num" class="hover:bg-canvas transition-colors" :class="{ 'border-b border-border': i < recentOrders.length - 1 }">
                                    <td class="px-5 py-3 font-mono text-xs text-ink-700">{{ o.num }}</td>
                                    <td class="px-5 py-3 text-ink-950">{{ o.buyer }}</td>
                                    <td class="px-5 py-3 text-ink-700">{{ o.tickets }}</td>
                                    <td class="px-5 py-3 tabular-nums text-ink-950 font-medium"><MoneyDisplay :amount="o.total" /></td>
                                    <td class="px-5 py-3"><StatusBadge :status="o.status" /></td>
                                    <td class="px-5 py-3 text-right">
                                        <button v-if="o.status === 'paid'" @click="showRefund = true" class="text-xs text-ink-700 border border-border px-2 py-1 rounded hover:border-brand-700 hover:text-brand-700 transition-colors">
                                            Ajukan Refund
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </Card>
            </div>

            <!-- CHECK-IN TAB -->
            <div v-if="tab === 'Check-in'" class="space-y-5">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <div class="w-2 h-2 bg-teal-700 rounded-full animate-pulse"></div>
                        <span class="text-sm font-medium text-teal-700">Realtime aktif</span>
                    </div>
                    <Link href="/scanner">
                        <Button variant="primary"><Radio :size="14" /> Buka Scanner</Button>
                    </Link>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <Card class="p-4">
                        <p class="text-xs text-ink-700 mb-1">Hadir</p>
                        <p class="text-3xl font-bold text-teal-700 tabular-nums">618</p>
                        <p class="text-xs text-ink-700 mt-1">dari 842 tiket aktif</p>
                        <div class="h-1.5 bg-canvas rounded-full overflow-hidden mt-2">
                            <div class="h-full bg-teal-700 rounded-full" style="width: 73%;"></div>
                        </div>
                    </Card>
                    <Card class="p-4">
                        <p class="text-xs text-ink-700 mb-1">Belum Hadir</p>
                        <p class="text-3xl font-bold text-ink-700 tabular-nums">224</p>
                        <p class="text-xs text-ink-700 mt-1">27% belum check-in</p>
                    </Card>
                    <Card class="p-4">
                        <p class="text-xs text-ink-700 mb-1">Scan Terakhir</p>
                        <p class="text-sm font-semibold text-ink-950">Sari Dewi</p>
                        <p class="text-xs text-ink-700">Regular &middot; 16:09 WIB</p>
                    </Card>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
                    <!-- Feed -->
                    <Card class="p-4">
                        <div class="flex items-center justify-between mb-3">
                            <h3 class="text-sm font-semibold text-ink-950">Check-in Terbaru</h3>
                            <Wifi :size="13" class="text-teal-700" />
                        </div>
                        <div class="space-y-2">
                            <div v-for="ci in checkIns" :key="ci.id" class="flex items-center justify-between py-2 border-b border-canvas last:border-0">
                                <div>
                                    <p class="text-sm font-medium text-ink-950">{{ ci.name }}</p>
                                    <p class="text-xs text-ink-700">{{ ci.ticketType }} &middot; {{ ci.gate }}</p>
                                </div>
                                <span class="text-xs text-gray-400 tabular-nums">{{ ci.time }}</span>
                            </div>
                        </div>
                    </Card>

                    <!-- By type -->
                    <Card class="p-4">
                        <h3 class="text-sm font-semibold text-ink-950 mb-3">Check-in per Jenis Tiket</h3>
                        <div class="space-y-3">
                            <div v-for="t in [
                                { name: 'VIP', checkin: 162, total: 180 },
                                { name: 'Regular', checkin: 443, total: 620 },
                                { name: 'Komunitas', checkin: 13, total: 42 },
                            ]" :key="t.name">
                                <div class="flex justify-between text-xs text-ink-700 mb-1">
                                    <span>{{ t.name }}</span>
                                    <span class="tabular-nums">{{ t.checkin }} / {{ t.total }} ({{ Math.round(t.checkin / t.total * 100) }}%)</span>
                                </div>
                                <div class="h-2 bg-canvas rounded-full overflow-hidden">
                                    <div class="h-full bg-teal-700 rounded-full" :style="{ width: `${(t.checkin / t.total) * 100}%` }"></div>
                                </div>
                            </div>
                        </div>
                    </Card>
                </div>
            </div>

            <!-- LAPORAN TAB -->
            <div v-if="tab === 'Laporan'" class="space-y-5">
                <div class="flex items-center justify-between">
                    <div class="flex gap-2">
                        <select class="text-sm border border-border rounded-lg px-3 py-1.5 bg-white focus:outline-brand-700">
                            <option>Juli &ndash; Agustus 2026</option>
                        </select>
                    </div>
                    <div class="flex gap-2">
                        <Button variant="secondary" size="sm"><Download :size="13" /> CSV</Button>
                        <Button variant="secondary" size="sm"><Download :size="13" /> XLSX</Button>
                        <Button variant="secondary" size="sm"><Download :size="13" /> PDF</Button>
                    </div>
                </div>

                <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                    <Card v-for="k in [
                        { label: 'Gross Sales', value: 'Rp125.000.000' },
                        { label: 'Diskon', value: 'Rp0' },
                        { label: 'Platform Commission Net', value: 'Rp6.250.000' },
                        { label: 'Organizer Net', value: 'Rp118.750.000' },
                    ]" :key="k.label" class="p-4">
                        <p class="text-xs text-ink-700 mb-1">{{ k.label }}</p>
                        <p class="text-base font-bold tabular-nums text-ink-950">{{ k.value }}</p>
                    </Card>
                </div>

                <Card class="p-5">
                    <h3 class="text-sm font-semibold mb-3">Penjualan per Waktu</h3>
                    <!-- Placeholder for Chart -->
                    <div class="h-48 w-full bg-canvas border border-border rounded flex flex-col items-center justify-center text-ink-700 text-sm">
                        <p>Grafik Penjualan</p>
                        <p class="text-xs mt-1">(Memerlukan library chart seperti Chart.js atau ECharts di Vue)</p>
                    </div>
                </Card>
            </div>

            <!-- Other tabs -->
            <div v-if="['Tiket', 'Peserta'].includes(tab)" class="py-12 text-center text-ink-700 text-sm">
                Konten tab <strong>{{ tab }}</strong> &mdash; data peserta dan jenis tiket
            </div>
        </div>

        <!-- Refund dialog -->
        <div v-if="showRefund" class="fixed inset-0 bg-black/40 flex items-center justify-center z-50 p-4">
            <div class="bg-white rounded-lg p-6 max-w-md w-full shadow-lg">
                <h3 class="font-semibold text-ink-950 mb-1">Ajukan Full Refund</h3>
                <p class="text-sm text-ink-700 mb-4">Pesanan ORD-20260812-ABC123 &middot; Budi Santoso</p>
                <div class="bg-amber-50 border border-amber-200 rounded-lg p-3 mb-4 text-xs text-amber-800">
                    Hanya <strong>full refund</strong> yang tersedia. Seluruh tiket akan dibatalkan.
                </div>
                <div class="space-y-2 text-sm mb-4">
                    <div class="flex justify-between"><span class="text-ink-700">Regular &times; 2</span><MoneyDisplay :amount="306000" /></div>
                    <div class="flex justify-between font-semibold border-t border-border pt-2 text-ink-950"><span>Total Refund</span><MoneyDisplay :amount="306000" /></div>
                </div>
                <div class="flex flex-col gap-1 mb-5">
                    <label class="text-sm font-medium text-ink-950">Alasan <span class="text-red-600">*</span></label>
                    <textarea rows="3" class="px-3 py-2 text-sm border border-border rounded-lg resize-none focus:outline-2 focus:outline-brand-700" placeholder="Tuliskan alasan pengajuan refund..."></textarea>
                </div>
                <div class="flex gap-3">
                    <Button variant="secondary" class="flex-1 justify-center" @click="showRefund = false">Batal</Button>
                    <Button variant="danger" class="flex-1 justify-center">Ajukan Refund</Button>
                </div>
            </div>
        </div>
    </div>
</template>
