<script setup lang="ts">
import { computed } from 'vue';
import { Users, Ticket, Wallet } from 'lucide-vue-next';

const props = defineProps<{
    stats?: {
        total_revenue: number;
        tickets_sold: number;
        checkins_count: number;
    }
}>();

const formatCurrency = (amount: number) => {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0,
    }).format(amount);
};
</script>

<template>
    <div>
        <h3 class="text-lg font-medium text-gray-900 mb-6">Ringkasan Operasional</h3>
        
        <div v-if="stats" class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Revenue -->
            <div class="bg-white rounded-xl border border-gray-100 p-6 shadow-sm">
                <div class="flex items-center gap-4">
                    <div class="p-3 bg-emerald-50 text-emerald-600 rounded-lg">
                        <Wallet class="w-6 h-6" />
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500">Total Pendapatan</p>
                        <h4 class="text-2xl font-bold text-gray-900 mt-1">{{ formatCurrency(stats.total_revenue) }}</h4>
                    </div>
                </div>
            </div>

            <!-- Tickets Sold -->
            <div class="bg-white rounded-xl border border-gray-100 p-6 shadow-sm">
                <div class="flex items-center gap-4">
                    <div class="p-3 bg-blue-50 text-blue-600 rounded-lg">
                        <Ticket class="w-6 h-6" />
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500">Tiket Terjual</p>
                        <h4 class="text-2xl font-bold text-gray-900 mt-1">{{ stats.tickets_sold }} <span class="text-sm font-normal text-gray-500">pesanan</span></h4>
                    </div>
                </div>
            </div>

            <!-- Check-ins -->
            <div class="bg-white rounded-xl border border-gray-100 p-6 shadow-sm">
                <div class="flex items-center gap-4">
                    <div class="p-3 bg-indigo-50 text-indigo-600 rounded-lg">
                        <Users class="w-6 h-6" />
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500">Kehadiran (Check-in)</p>
                        <h4 class="text-2xl font-bold text-gray-900 mt-1">{{ stats.checkins_count }} <span class="text-sm font-normal text-gray-500">peserta</span></h4>
                    </div>
                </div>
            </div>
        </div>
        <div v-else class="text-gray-500 py-4 text-center">
            Memuat ringkasan...
        </div>
    </div>
</template>
