<script setup lang="ts">
import { ScanFace, CheckCircle2, XCircle, Clock } from 'lucide-vue-next';

const props = defineProps<{
    checkins?: any[];
}>();

const formatDate = (dateString: string) => {
    return new Date(dateString).toLocaleTimeString('id-ID', {
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit'
    });
};
</script>

<template>
    <div>
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-medium text-gray-900 flex items-center gap-2">
                <ScanFace class="w-5 h-5 text-indigo-500" /> Monitor Check-in Langsung
            </h3>
            <div class="flex items-center gap-2 text-sm text-gray-500">
                <span class="relative flex h-3 w-3">
                  <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                  <span class="relative inline-flex rounded-full h-3 w-3 bg-green-500"></span>
                </span>
                Live Updates Active
            </div>
        </div>
        
        <div v-if="checkins" class="space-y-4">
            <div v-if="checkins.length === 0" class="text-center py-12 text-gray-500 border border-dashed border-gray-300 rounded-lg">
                Belum ada aktivitas scan tiket.
            </div>

            <div v-else class="grid gap-4">
                <div v-for="attempt in checkins" :key="attempt.id" 
                     class="bg-white border rounded-lg p-4 flex items-center justify-between shadow-sm transition-all"
                     :class="attempt.is_successful ? 'border-green-200' : 'border-red-200'"
                >
                    <div class="flex items-center gap-4">
                        <div class="shrink-0">
                            <CheckCircle2 v-if="attempt.is_successful" class="w-8 h-8 text-green-500" />
                            <XCircle v-else class="w-8 h-8 text-red-500" />
                        </div>
                        <div>
                            <p class="font-medium text-gray-900">
                                {{ attempt.attendee?.name || 'Tiket Tidak Dikenal' }}
                            </p>
                            <p class="text-sm text-gray-500 flex items-center gap-2">
                                <span>{{ attempt.ticket_code }}</span>
                                <span v-if="attempt.attendee" class="px-2 py-0.5 rounded-full text-xs bg-gray-100 text-gray-700">
                                    {{ attempt.attendee.ticket_type?.name }}
                                </span>
                            </p>
                            <p v-if="!attempt.is_successful" class="text-sm font-medium text-red-600 mt-1">
                                Ditolak: {{ attempt.failure_reason }}
                            </p>
                        </div>
                    </div>
                    
                    <div class="text-right flex flex-col items-end gap-1">
                        <span class="text-xs font-medium text-gray-500 flex items-center gap-1">
                            <Clock class="w-3 h-3" /> {{ formatDate(attempt.scanned_at) }}
                        </span>
                        <span class="text-xs text-gray-400">Scanner: {{ attempt.scanner_id }}</span>
                    </div>
                </div>
            </div>
        </div>
        <div v-else class="text-gray-500 py-4 text-center">
            Memuat data check-in...
        </div>
    </div>
</template>
