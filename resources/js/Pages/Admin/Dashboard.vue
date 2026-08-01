<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { AlertTriangle, CheckSquare, Calendar, RefreshCw, Activity, FileText, TrendingUp } from 'lucide-vue-next';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import Card from '@/Components/ui/Card.vue';

defineOptions({ layout: AdminLayout });

const props = defineProps<{
    stats: {
        total_users: number;
        total_events: number;
        total_orders: number;
        total_organizers: number;
    },
    pending_orgs: any[],
    pending_events: any[],
    pending_refunds: any[],
    audit_logs: any[],
}>();
</script>

<template>
    <Head title="Admin Dashboard" />

    <div class="p-6 w-full space-y-6">
        <div>
            <h1 class="text-lg font-semibold text-ink-950">Admin Overview</h1>
            <p class="text-sm text-ink-700">{{ new Date().toLocaleDateString('id-ID', { year: 'numeric', month: 'long', day: 'numeric' }) }}</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <Link v-for="k in [
                { label: 'Verifikasi Pending', value: pending_orgs.length, icon: CheckSquare, color: 'text-amber-600', link: '/admin/organizers' },
                { label: 'Event Menunggu Review', value: pending_events.length, icon: Calendar, color: 'text-blue-600', link: '/admin/events' },
                { label: 'Refund Diajukan', value: pending_refunds.length, icon: RefreshCw, color: 'text-amber-600', link: '/admin/refunds' },
                { label: 'Failed Jobs', value: '-', icon: Activity, color: 'text-teal-600', link: '/admin/health' },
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
            <Card class="p-4">
                <div class="flex items-center justify-between mb-3">
                    <div class="flex items-center gap-2">
                        <CheckSquare :size="15" class="text-amber-600" />
                        <span class="text-sm font-semibold text-ink-950">Verifikasi Organizer</span>
                    </div>
                    <span v-if="pending_orgs.length > 0" class="text-xs font-bold px-2 py-0.5 rounded-full bg-amber-100 text-amber-700">
                        {{ pending_orgs.length }}
                    </span>
                </div>
                <div class="space-y-1.5" v-if="pending_orgs.length > 0">
                    <p v-for="org in pending_orgs" :key="org.id" class="text-xs text-ink-700 py-1 border-b border-canvas last:border-0">
                        {{ org.name }} &mdash; diajukan {{ new Date(org.created_at).toLocaleDateString() }}
                    </p>
                </div>
                <div v-else class="text-xs text-gray-500 py-2">Tidak ada organizer yang menunggu verifikasi.</div>
                <Link href="/admin/organizers" class="text-xs text-brand-700 hover:underline mt-2 block">Lihat semua &rarr;</Link>
            </Card>
            
            <Card class="p-4">
                <div class="flex items-center justify-between mb-3">
                    <div class="flex items-center gap-2">
                        <Calendar :size="15" class="text-blue-600" />
                        <span class="text-sm font-semibold text-ink-950">Event Menunggu Review</span>
                    </div>
                    <span v-if="pending_events.length > 0" class="text-xs font-bold px-2 py-0.5 rounded-full bg-blue-100 text-blue-700">
                        {{ pending_events.length }}
                    </span>
                </div>
                <div class="space-y-1.5" v-if="pending_events.length > 0">
                    <p v-for="event in pending_events" :key="event.id" class="text-xs text-ink-700 py-1 border-b border-canvas last:border-0">
                        {{ event.title }} &mdash; {{ event.organization?.name }}
                    </p>
                </div>
                <div v-else class="text-xs text-gray-500 py-2">Tidak ada event yang menunggu review.</div>
                <Link href="/admin/events" class="text-xs text-brand-700 hover:underline mt-2 block">Lihat semua &rarr;</Link>
            </Card>

            <Card class="p-4">
                <div class="flex items-center justify-between mb-3">
                    <div class="flex items-center gap-2">
                        <RefreshCw :size="15" class="text-amber-600" />
                        <span class="text-sm font-semibold text-ink-950">Refund Diajukan</span>
                    </div>
                    <span v-if="pending_refunds.length > 0" class="text-xs font-bold px-2 py-0.5 rounded-full bg-amber-100 text-amber-700">
                        {{ pending_refunds.length }}
                    </span>
                </div>
                <div class="space-y-1.5" v-if="pending_refunds.length > 0">
                    <p v-for="refund in pending_refunds" :key="refund.id" class="text-xs text-ink-700 py-1 border-b border-canvas last:border-0">
                        {{ refund.order?.public_id }} &middot; Rp{{ refund.amount }} &mdash; {{ refund.order?.event?.title }}
                    </p>
                </div>
                <div v-else class="text-xs text-gray-500 py-2">Tidak ada refund yang diajukan.</div>
                <Link href="/admin/refunds" class="text-xs text-brand-700 hover:underline mt-2 block">Lihat semua &rarr;</Link>
            </Card>

            <Card class="p-4">
                <div class="flex items-center gap-2 mb-3">
                    <Activity :size="14" class="text-ink-700" />
                    <span class="text-sm font-semibold text-ink-950">Aktivitas Audit Terbaru</span>
                </div>
                <div class="space-y-2" v-if="audit_logs.length > 0">
                    <div v-for="(a, i) in audit_logs" :key="i" class="flex items-start justify-between gap-3 py-1.5 border-b border-canvas last:border-0">
                        <div>
                            <p class="text-xs font-mono text-brand-700">{{ a.action }}</p>
                            <p class="text-xs text-ink-700">{{ a.subject }}</p>
                            <p class="text-xs text-gray-400">{{ a.actor }}</p>
                        </div>
                        <span class="text-xs text-gray-400 whitespace-nowrap">{{ a.time }}</span>
                    </div>
                </div>
                <div v-else class="text-xs text-gray-500 py-2">Belum ada aktivitas.</div>
                <Link href="/admin/audit" class="text-xs text-brand-700 hover:underline mt-2 block">Lihat audit log &rarr;</Link>
            </Card>
        </div>
    </div>
</template>
