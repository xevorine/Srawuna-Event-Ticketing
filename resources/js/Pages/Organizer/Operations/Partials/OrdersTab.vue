<script setup lang="ts">
import { ref } from 'vue';
import { router } from '@inertiajs/vue3';
import { Search, ChevronLeft, ChevronRight, AlertCircle } from 'lucide-vue-next';
import RefundDialog from './RefundDialog.vue';

const props = defineProps<{
    event: any;
    orders?: any;
}>();

const refundDialogVisible = ref(false);
const selectedOrder = ref(null);

const openRefundDialog = (order: any) => {
    selectedOrder.value = order;
    refundDialogVisible.value = true;
};

const formatCurrency = (amount: number) => {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0,
    }).format(amount);
};

const formatDate = (dateString: string) => {
    return new Date(dateString).toLocaleDateString('id-ID', {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
};
</script>

<template>
    <div>
        <div class="flex flex-col sm:flex-row sm:items-center justify-between mb-6 gap-4">
            <h3 class="text-lg font-medium text-gray-900">Daftar Pesanan</h3>
            
            <!-- Simple Search Stub (No functional implementation for now as it relies on server side query) -->
            <div class="relative max-w-sm w-full">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <Search class="h-4 w-4 text-gray-400" />
                </div>
                <input
                    type="text"
                    placeholder="Cari ID Pesanan atau Email..."
                    class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-md leading-5 bg-white placeholder-gray-500 focus:outline-none focus:placeholder-gray-400 focus:ring-1 focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm transition duration-150 ease-in-out"
                />
            </div>
        </div>
        
        <div v-if="orders" class="overflow-x-auto border border-gray-200 sm:rounded-lg">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID / Waktu</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pemesan</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <tr v-for="order in orders.data" :key="order.id" class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-indigo-600">{{ order.public_id }}</div>
                            <div class="text-xs text-gray-500">{{ formatDate(order.created_at) }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900">{{ order.user?.name || 'Guest' }}</div>
                            <div class="text-xs text-gray-500">{{ order.user?.email || '-' }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 font-medium">
                            {{ formatCurrency(order.total_amount) }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span :class="{
                                'px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full': true,
                                'bg-green-100 text-green-800': order.status === 'Paid',
                                'bg-yellow-100 text-yellow-800': order.status === 'Pending',
                                'bg-red-100 text-red-800': order.status === 'Failed' || order.status === 'Expired',
                                'bg-gray-100 text-gray-800': order.status === 'Refunded',
                            }">
                                {{ order.status }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            <button
                                v-if="order.status === 'Paid'"
                                @click="openRefundDialog(order)"
                                class="text-red-600 hover:text-red-900 bg-red-50 hover:bg-red-100 px-3 py-1 rounded-md transition-colors"
                            >
                                Refund
                            </button>
                            <span v-else class="text-gray-400">-</span>
                        </td>
                    </tr>
                </tbody>
            </table>
            
            <!-- Pagination -->
            <div v-if="orders.data.length > 0" class="bg-white px-4 py-3 border-t border-gray-200 sm:px-6 flex items-center justify-between">
                <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
                    <div>
                        <p class="text-sm text-gray-700">
                            Menampilkan <span class="font-medium">{{ orders.from }}</span> sampai <span class="font-medium">{{ orders.to }}</span> dari <span class="font-medium">{{ orders.total }}</span> hasil
                        </p>
                    </div>
                    <div>
                        <nav class="relative z-0 inline-flex rounded-md shadow-sm -space-x-px" aria-label="Pagination">
                            <button
                                v-for="(link, index) in orders.links"
                                :key="index"
                                @click="link.url && router.visit(link.url, { preserveScroll: true })"
                                :disabled="!link.url"
                                :class="[
                                    link.active ? 'z-10 bg-indigo-50 border-indigo-500 text-indigo-600' : 'bg-white border-gray-300 text-gray-500 hover:bg-gray-50',
                                    'relative inline-flex items-center px-4 py-2 border text-sm font-medium disabled:opacity-50',
                                    index === 0 ? 'rounded-l-md' : '',
                                    index === orders.links.length - 1 ? 'rounded-r-md' : ''
                                ]"
                                v-html="link.label"
                            />
                        </nav>
                    </div>
                </div>
            </div>
            
            <div v-if="orders.data.length === 0" class="text-center py-12 text-gray-500 flex flex-col items-center">
                <AlertCircle class="w-12 h-12 text-gray-300 mb-3" />
                <p>Belum ada pesanan untuk event ini.</p>
            </div>
        </div>
        <div v-else class="text-gray-500 py-4 text-center">
            Memuat pesanan...
        </div>

        <RefundDialog
            :show="refundDialogVisible"
            :order="selectedOrder"
            :event-public-id="event.public_id"
            @close="refundDialogVisible = false"
        />
    </div>
</template>
