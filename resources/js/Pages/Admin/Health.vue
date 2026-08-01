<script setup>
import { Head } from '@inertiajs/vue3';
import { CheckCircle, XCircle, AlertTriangle, Activity } from 'lucide-vue-next';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import Card from '@/Components/ui/Card.vue';
import { onMounted, onUnmounted } from 'vue';
import { router } from '@inertiajs/vue3';

defineOptions({ layout: AdminLayout });

const props = defineProps({
    metrics: Object,
    webhook_recap: Array,
    scan_recap: Array
});

// Auto-refresh every 30 seconds
let interval;
onMounted(() => {
    interval = setInterval(() => {
        router.reload({ only: ['metrics', 'webhook_recap', 'scan_recap'] });
    }, 30000);
});
onUnmounted(() => {
    clearInterval(interval);
});
</script>

<template>
    <Head title="System Health" />

    <div class="p-6 w-full">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-lg font-semibold text-ink-950">System Health</h1>
                <p class="text-xs text-gray-400">Diperbarui setiap 30 detik &middot; {{ new Date().toLocaleString() }}</p>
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
                <p class="text-xl font-bold tabular-nums text-teal-600">{{ metrics.webhook_valid_pct }}%</p>
                <p class="text-xs text-gray-400 mt-0.5">Valid dalam 24 jam</p>
            </Card>
            
            <Card class="p-4">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-xs text-ink-700">Failed Jobs</span>
                    <component :is="metrics.failed_jobs > 0 ? AlertTriangle : CheckCircle" :size="14" :class="metrics.failed_jobs > 0 ? 'text-amber-500' : 'text-teal-600'" />
                </div>
                <p class="text-xl font-bold tabular-nums" :class="metrics.failed_jobs > 0 ? 'text-amber-500' : 'text-teal-600'">{{ metrics.failed_jobs }}</p>
                <p class="text-xs text-gray-400 mt-0.5">{{ metrics.failed_jobs > 0 ? 'Terdapat antrian gagal' : 'Tidak ada antrian gagal' }}</p>
            </Card>

            <Card class="p-4">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-xs text-ink-700">Queue Depth</span>
                    <component :is="metrics.queue_depth > 50 ? AlertTriangle : CheckCircle" :size="14" :class="metrics.queue_depth > 50 ? 'text-amber-500' : 'text-teal-600'" />
                </div>
                <p class="text-xl font-bold tabular-nums" :class="metrics.queue_depth > 50 ? 'text-amber-500' : 'text-teal-600'">{{ metrics.queue_depth }}</p>
                <p class="text-xs text-gray-400 mt-0.5">Jobs antrian database</p>
            </Card>

            <Card class="p-4">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-xs text-ink-700">Realtime Conn.</span>
                    <CheckCircle :size="14" class="text-teal-600" />
                </div>
                <p class="text-xl font-bold tabular-nums text-teal-600">{{ metrics.reverb_status }}</p>
                <p class="text-xs text-gray-400 mt-0.5">Reverb terhubung</p>
            </Card>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <Card class="p-5">
                <h2 class="text-sm font-semibold text-ink-950 mb-4">Webhook Recap (24 jam)</h2>
                <div class="space-y-2">
                    <div v-for="w in webhook_recap" :key="w.label" class="flex items-center gap-3">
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
                    <div v-for="w in scan_recap" :key="w.label" class="flex items-center gap-3">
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
