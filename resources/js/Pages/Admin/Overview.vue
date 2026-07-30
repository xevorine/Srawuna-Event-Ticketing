<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { AlertTriangle, CheckSquare, Calendar, RefreshCw, Activity, FileText, TrendingUp } from 'lucide-vue-next';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import Card from '@/Components/ui/Card.vue';

defineOptions({ layout: AdminLayout });

const alertCards = [
    {
        title: "Verifikasi Organizer",
        count: 2,
        link: "/admin/orgs",
        icon: CheckSquare,
        colorClass: "text-amber-600",
        items: [
            "Yayasan Seni Nusantara — diajukan 28 Jul 2026",
            "Solo Tech Community — diajukan 27 Jul 2026",
        ]
    },
    {
        title: "Event Menunggu Review",
        count: 3,
        link: "/admin/moderation",
        icon: Calendar,
        colorClass: "text-blue-600",
        items: [
            "Konser Akustik Bulan Purnama — Yayasan Seni Nusantara",
            "Jakarta Sound Fest 2026 — IndieSound Production",
            "Digital Art Exhibition — Komunitas Seni Digital",
        ]
    },
    {
        title: "Refund Diajukan",
        count: 2,
        link: "/admin/refunds",
        icon: RefreshCw,
        colorClass: "text-amber-600",
        items: [
            "ORD-20260730-MNO345 · Rp300.000 — Yayasan Seni Nusantara",
            "ORD-20260728-PQR678 · Rp150.000 — Solo Tech Community",
        ]
    }
];

const auditLogs = [
    { action: "event.published", subject: "Tech Summit Indonesia 2026", actor: "admin@srawuna.id", time: "09.10 WIB" },
    { action: "commission.updated", subject: "Komisi default → 5%", actor: "admin@srawuna.id", time: "08.45 WIB" },
    { action: "org.approved", subject: "Indonesia Tech Association", actor: "admin@srawuna.id", time: "08.30 WIB" },
];
</script>

<template>
    <Head title="Admin Overview" />

    <div class="p-6 max-w-6xl space-y-6">
        <div>
            <h1 class="text-lg font-semibold text-ink-950">Admin Overview</h1>
            <p class="text-sm text-ink-700">30 Juli 2026, 09.15 WIB</p>
        </div>

        <!-- Alert banner -->
        <div class="flex items-start gap-3 p-4 bg-red-50 border border-red-200 rounded-lg">
            <AlertTriangle :size="15" class="text-red-600 shrink-0 mt-0.5" />
            <div>
                <p class="text-sm font-medium text-red-800">2 payment anomali terdeteksi</p>
                <p class="text-sm text-red-700">Terdapat 2 settlement setelah expiry yang memerlukan perhatian. Refund otomatis sedang diproses.</p>
                <Link href="/admin/transactions" class="text-xs text-red-700 hover:underline">Lihat transaksi &rarr;</Link>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <Link v-for="k in [
                { label: 'Verifikasi Pending', value: '2', icon: CheckSquare, color: 'text-amber-600', link: '/admin/orgs' },
                { label: 'Event Menunggu Review', value: '3', icon: Calendar, color: 'text-blue-600', link: '/admin/moderation' },
                { label: 'Refund Diajukan', value: '2', icon: RefreshCw, color: 'text-amber-600', link: '/admin/refunds' },
                { label: 'Failed Jobs', value: '0', icon: Activity, color: 'text-teal-600', link: '/admin/health' },
            ]" :key="k.label" :href="k.link">
                <Card class="p-4 hover:bg-canvas transition-colors">
                    <div class="flex items-center gap-2 mb-1">
                        <component :is="k.icon" :size="14" :class="k.color" />
                        <span class="text-xs text-ink-700">{{ k.label }}</span>
                    </div>
                    <p class="text-2xl font-bold text-ink-950 tabular-nums">{{ k.value }}</p>
                </Card>
            </Link>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <Card v-for="card in alertCards" :key="card.title" class="p-4">
                <div class="flex items-center justify-between mb-3">
                    <div class="flex items-center gap-2">
                        <component :is="card.icon" :size="15" :class="card.colorClass" />
                        <span class="text-sm font-semibold text-ink-950">{{ card.title }}</span>
                    </div>
                    <span v-if="card.count > 0" class="text-xs font-bold px-2 py-0.5 rounded-full" :class="card.colorClass.includes('amber') ? 'bg-amber-100 text-amber-700' : 'bg-red-100 text-red-700'">
                        {{ card.count }}
                    </span>
                </div>
                <div class="space-y-1.5">
                    <p v-for="(item, i) in card.items" :key="i" class="text-xs text-ink-700 py-1 border-b border-canvas last:border-0">{{ item }}</p>
                </div>
                <Link v-if="card.link" :href="card.link" class="text-xs text-brand-700 hover:underline mt-2 block">Lihat semua &rarr;</Link>
            </Card>

            <Card class="p-4">
                <div class="flex items-center gap-2 mb-3">
                    <Activity :size="14" class="text-ink-700" />
                    <span class="text-sm font-semibold text-ink-950">Aktivitas Audit Terbaru</span>
                </div>
                <div class="space-y-2">
                    <div v-for="(a, i) in auditLogs" :key="i" class="flex items-start justify-between gap-3 py-1.5 border-b border-canvas last:border-0">
                        <div>
                            <p class="text-xs font-mono text-brand-700">{{ a.action }}</p>
                            <p class="text-xs text-ink-700">{{ a.subject }}</p>
                            <p class="text-xs text-gray-400">{{ a.actor }}</p>
                        </div>
                        <span class="text-xs text-gray-400 whitespace-nowrap">{{ a.time }}</span>
                    </div>
                </div>
                <Link href="/admin/audit" class="text-xs text-brand-700 hover:underline mt-2 block">Lihat audit log &rarr;</Link>
            </Card>
        </div>
    </div>
</template>
