<script setup>
import { Head } from '@inertiajs/vue3';
import { CheckCircle, XCircle, AlertTriangle, Activity } from 'lucide-vue-next';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import Card from '@/Components/ui/Card.vue';

defineOptions({ layout: AdminLayout });

const processDurations = [
    { name: "Ticket Issuance", value: "8.2s", target: "60s", ok: true },
    { name: "Export PDF", value: "34.7s", target: "120s", ok: true },
    { name: "Validasi QR (p95)", value: "1.4s", target: "2s", ok: true },
    { name: "Webhook Receipt", value: "210ms", target: "1s", ok: true },
];

const queueStatus = [
    { queue: "payments", depth: 3, workers: 2 },
    { queue: "tickets", depth: 9, workers: 4 },
    { queue: "mail", depth: 0, workers: 2 },
    { queue: "exports", depth: 0, workers: 1 },
    { queue: "default", depth: 0, workers: 2 },
];

const webhookRecap = [
    { label: "Valid", count: 247, color: "bg-teal-600", pct: 94 },
    { label: "Duplikat", count: 12, color: "bg-amber-400", pct: 5 },
    { label: "Invalid Signature", count: 3, color: "bg-red-600", pct: 1 },
];

const scanRecap = [
    { label: "Valid", count: 618, color: "bg-teal-600", pct: 89 },
    { label: "Duplikat", count: 52, color: "bg-amber-400", pct: 7 },
    { label: "Outside Window", count: 18, color: "bg-stone-300", pct: 3 },
    { label: "Invalid", count: 8, color: "bg-red-600", pct: 1 },
];
</script>

<template>
    <Head title="System Health" />

    <div class="p-6 max-w-6xl">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-lg font-semibold text-ink-950">System Health</h1>
                <p class="text-xs text-gray-400">Diperbarui setiap 30 detik &middot; 30 Jul 2026, 09.15 WIB</p>
            </div>
            <div class="flex items-center gap-2 text-sm text-teal-700">
                <div class="w-2 h-2 bg-teal-600 rounded-full animate-pulse" />
                Sistem Normal
            </div>
        </div>

        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
            <Card class="p-4">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-xs text-ink-700">Payment Webhook</span>
                    <CheckCircle :size="14" class="text-teal-600" />
                </div>
                <p class="text-xl font-bold tabular-nums text-teal-600">99.8%</p>
                <p class="text-xs text-gray-400 mt-0.5">Valid dalam 24 jam</p>
            </Card>
            
            <Card class="p-4">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-xs text-ink-700">Failed Jobs</span>
                    <CheckCircle :size="14" class="text-teal-600" />
                </div>
                <p class="text-xl font-bold tabular-nums text-teal-600">0</p>
                <p class="text-xs text-gray-400 mt-0.5">Tidak ada antrian gagal</p>
            </Card>

            <Card class="p-4">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-xs text-ink-700">Queue Depth</span>
                    <CheckCircle :size="14" class="text-teal-600" />
                </div>
                <p class="text-xl font-bold tabular-nums text-teal-600">12</p>
                <p class="text-xs text-gray-400 mt-0.5">payments: 3, tickets: 9</p>
            </Card>

            <Card class="p-4">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-xs text-ink-700">Realtime Conn.</span>
                    <CheckCircle :size="14" class="text-teal-600" />
                </div>
                <p class="text-xl font-bold tabular-nums text-teal-600">Aktif</p>
                <p class="text-xs text-gray-400 mt-0.5">Reverb terhubung</p>
            </Card>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <Card class="p-5">
                <h2 class="text-sm font-semibold text-ink-950 mb-4">Durasi Proses (p95)</h2>
                <div class="space-y-3">
                    <div v-for="m in processDurations" :key="m.name" class="flex items-center justify-between py-2 border-b border-canvas last:border-0">
                        <span class="text-sm text-ink-700">{{ m.name }}</span>
                        <div class="flex items-center gap-2">
                            <span class="text-sm font-semibold tabular-nums" :class="m.ok ? 'text-teal-600' : 'text-red-600'">{{ m.value }}</span>
                            <span class="text-xs text-gray-400">/ {{ m.target }}</span>
                        </div>
                    </div>
                </div>
            </Card>

            <Card class="p-5">
                <h2 class="text-sm font-semibold text-ink-950 mb-4">Queue Status</h2>
                <div class="space-y-2.5">
                    <div v-for="q in queueStatus" :key="q.queue" class="flex items-center gap-3">
                        <span class="font-mono text-xs text-ink-700 w-20">{{ q.queue }}</span>
                        <div class="flex-1 h-2 bg-canvas rounded-full overflow-hidden">
                            <div
                                class="h-full rounded-full transition-all"
                                :class="q.depth > 20 ? 'bg-amber-500' : 'bg-teal-600'"
                                :style="`width: ${Math.min(100, (q.depth / 50) * 100)}%`"
                            />
                        </div>
                        <span class="text-xs tabular-nums text-ink-700 w-8 text-right">{{ q.depth }}</span>
                        <span class="text-xs text-gray-400">{{ q.workers }}w</span>
                    </div>
                </div>
            </Card>

            <Card class="p-5">
                <h2 class="text-sm font-semibold text-ink-950 mb-4">Webhook Recap (24 jam)</h2>
                <div class="space-y-2">
                    <div v-for="w in webhookRecap" :key="w.label" class="flex items-center gap-3">
                        <span class="text-xs text-ink-700 w-32">{{ w.label }}</span>
                        <div class="flex-1 h-2 bg-canvas rounded-full overflow-hidden">
                            <div class="h-full rounded-full transition-all" :class="w.color" :style="`width: ${w.pct}%`" />
                        </div>
                        <span class="text-xs tabular-nums text-ink-700 w-8 text-right">{{ w.count }}</span>
                    </div>
                </div>
            </Card>

            <Card class="p-5">
                <h2 class="text-sm font-semibold text-ink-950 mb-4">Scan Recap (24 jam)</h2>
                <div class="space-y-2">
                    <div v-for="w in scanRecap" :key="w.label" class="flex items-center gap-3">
                        <span class="text-xs text-ink-700 w-32">{{ w.label }}</span>
                        <div class="flex-1 h-2 bg-canvas rounded-full overflow-hidden">
                            <div class="h-full rounded-full transition-all" :class="w.color" :style="`width: ${w.pct}%`" />
                        </div>
                        <span class="text-xs tabular-nums text-ink-700 w-8 text-right">{{ w.count }}</span>
                    </div>
                </div>
            </Card>
        </div>
    </div>
</template>
