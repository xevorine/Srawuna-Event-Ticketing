<script setup lang="ts">
import { ScanFace, CheckCircle2, XCircle, Clock, Smartphone, Activity } from 'lucide-vue-next';

import { Link } from '@inertiajs/vue3';

const props = defineProps<{
    checkins?: any[];
    event?: any;
}>();

const formatDate = (dateString: string) => {
    return new Date(dateString).toLocaleTimeString('id-ID', {
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit'
    });
};

// Dummy check-in stats for mock
const stats = {
    checked_in: 380,
    total_active: 500,
    percentage: 76,
};

const ticketBreakdown = [
    { name: 'Early Bird', checked_in: 95, total: 100, color: 'bg-teal-500' },
    { name: 'Regular', checked_in: 250, total: 350, color: 'bg-brand-500' },
    { name: 'VIP', checked_in: 35, total: 50, color: 'bg-amber-500' },
];
</script>

<template>
    <div class="space-y-6">
        <!-- Header & Scanner Action -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-surface p-4 rounded-lg border border-border shadow-sm">
            <div>
                <h3 class="text-lg font-medium text-ink-950 flex items-center gap-2">
                    <ScanFace class="w-5 h-5 text-brand-600" /> Monitor Check-in Langsung
                </h3>
                <div class="flex items-center gap-2 text-sm text-ink-700 mt-1">
                    <span class="relative flex h-3 w-3">
                      <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                      <span class="relative inline-flex rounded-full h-3 w-3 bg-green-500"></span>
                    </span>
                    Live Updates Active &middot; Reconnecting...
                </div>
            </div>
            
            <Link :href="route('organizer.events.scanner', event?.public_id || 'EVT-123')" class="inline-flex items-center justify-center rounded-md border border-transparent bg-brand-700 px-4 py-2 text-sm font-semibold text-white transition duration-150 ease-in-out hover:bg-brand-600 focus:bg-brand-600 focus:outline-none focus:ring-2 focus:ring-brand-700 focus:ring-offset-2 active:bg-brand-700 gap-2">
                <Smartphone class="w-4 h-4" /> Buka Scanner
            </Link>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Left Column: Counters -->
            <div class="lg:col-span-1 space-y-6">
                <!-- Big Counter -->
                <div class="bg-surface rounded-lg border border-border p-6 shadow-sm text-center">
                    <h4 class="text-sm font-medium text-ink-700 uppercase tracking-wider mb-2">Total Hadir</h4>
                    <div class="text-4xl font-bold text-ink-950 tabular-nums">
                        {{ stats.checked_in }} <span class="text-xl text-ink-500 font-medium">/ {{ stats.total_active }}</span>
                    </div>
                    <div class="mt-4 h-2 w-full bg-canvas rounded-full overflow-hidden">
                        <div class="bg-teal-500 h-full transition-all" :style="{ width: `${stats.percentage}%` }"></div>
                    </div>
                    <p class="text-xs text-ink-700 mt-2">{{ stats.percentage }}% dari tiket aktif</p>
                </div>

                <!-- Breakdown -->
                <div class="bg-surface rounded-lg border border-border p-6 shadow-sm">
                    <h4 class="text-sm font-medium text-ink-950 mb-4 flex items-center gap-2">
                        <Activity class="w-4 h-4" /> Breakdown Kehadiran
                    </h4>
                    <div class="space-y-5">
                        <div v-for="type in ticketBreakdown" :key="type.name">
                            <div class="flex justify-between text-sm mb-1">
                                <span class="font-medium text-ink-950">{{ type.name }}</span>
                                <span class="text-ink-700">{{ type.checked_in }} / {{ type.total }}</span>
                            </div>
                            <div class="h-1.5 w-full bg-canvas rounded-full overflow-hidden">
                                <div :class="[type.color, 'h-full transition-all']" :style="{ width: `${(type.checked_in / type.total) * 100}%` }"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Live Feed -->
            <div class="lg:col-span-2">
                <div class="bg-surface rounded-lg border border-border shadow-sm flex flex-col h-[500px]">
                    <div class="p-4 border-b border-border font-medium text-ink-950">
                        Feed Pemindaian Terbaru
                    </div>
                    
                    <div class="flex-1 overflow-y-auto p-4 space-y-3 bg-canvas/30">
                        <div v-if="!checkins || checkins.length === 0" class="text-center py-12 text-ink-500 border border-dashed border-border rounded-lg bg-surface">
                            Belum ada aktivitas scan tiket.
                        </div>

                        <div v-else v-for="attempt in checkins" :key="attempt.id" 
                             class="bg-surface border rounded-lg p-3 flex flex-col sm:flex-row sm:items-center justify-between shadow-sm transition-all"
                             :class="attempt.is_successful ? 'border-teal-200 bg-teal-50/10' : 'border-danger/30 bg-danger/5'"
                        >
                            <div class="flex items-start gap-3">
                                <div class="shrink-0 mt-0.5">
                                    <CheckCircle2 v-if="attempt.is_successful" class="w-6 h-6 text-teal-600" />
                                    <XCircle v-else class="w-6 h-6 text-danger" />
                                </div>
                                <div>
                                    <p class="font-medium text-ink-950 text-sm">
                                        {{ attempt.attendee?.name || 'Tiket Tidak Dikenal' }}
                                    </p>
                                    <p class="text-xs text-ink-700 flex flex-wrap items-center gap-2 mt-0.5">
                                        <span class="font-mono">{{ attempt.ticket_code }}</span>
                                        <span v-if="attempt.attendee" class="px-1.5 py-0.5 rounded text-[10px] uppercase font-bold bg-ink-200 text-ink-700">
                                            {{ attempt.attendee.ticket_type?.name }}
                                        </span>
                                    </p>
                                    <p v-if="!attempt.is_successful" class="text-xs font-medium text-danger mt-1">
                                        Ditolak: {{ attempt.failure_reason }}
                                    </p>
                                </div>
                            </div>
                            
                            <div class="mt-2 sm:mt-0 sm:text-right flex flex-row sm:flex-col items-center sm:items-end justify-between sm:justify-center gap-1 border-t sm:border-0 border-border pt-2 sm:pt-0">
                                <span class="text-xs font-medium text-ink-500 flex items-center gap-1">
                                    <Clock class="w-3 h-3" /> {{ formatDate(attempt.scanned_at) }}
                                </span>
                                <span class="text-[10px] text-ink-400">Scanner: {{ attempt.scanner_id }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
