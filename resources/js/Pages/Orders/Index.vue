<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { ShoppingBag, ChevronRight } from 'lucide-vue-next';

interface Order {
    public_id: string;
    status: string;
    total_amount: number;
    created_at: string;
    event: {
        title: string;
    } | null;
}

const props = defineProps<{
    orders: Order[];
}>();

const formatDate = (dateString: string) => {
    if (!dateString) return '';
    return new Date(dateString).toLocaleDateString('id-ID', {
        day: 'numeric',
        month: 'long',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    }) + ' WIB';
};

const formatCurrency = (amount: number) => {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0
    }).format(amount);
};
</script>

<template>
    <Head title="Riwayat Pesanan" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Riwayat Pesanan</h2>
        </template>

        <div class="py-12">
            <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
                
                <!-- Empty State -->
                <div v-if="orders.length === 0" class="text-center py-12 bg-white rounded-lg border border-gray-200">
                    <ShoppingBag class="mx-auto h-12 w-12 text-gray-400 mb-3" />
                    <h3 class="text-lg font-medium text-gray-900">Belum ada pesanan</h3>
                    <p class="mt-1 text-sm text-gray-500">Anda belum membuat pesanan apapun.</p>
                    <Link :href="route('catalog.index')" class="mt-4 inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-primary-600 hover:bg-primary-700">
                        Cari Event
                    </Link>
                </div>

                <!-- Orders List -->
                <div v-else class="space-y-4">
                    <Link 
                        v-for="order in orders" 
                        :key="order.public_id"
                        :href="route('orders.show', order.public_id)"
                        class="block bg-white border border-gray-200 rounded-xl overflow-hidden hover:shadow-md transition-shadow"
                    >
                        <div class="p-6 flex flex-col md:flex-row md:items-center justify-between gap-4">
                            <div class="space-y-2 flex-1">
                                <div class="flex items-center gap-3 mb-1">
                                    <span class="text-xs font-mono text-gray-500 bg-gray-100 px-2 py-1 rounded">#{{ order.public_id }}</span>
                                    <span v-if="order.status === 'paid'" class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-green-100 text-green-800">
                                        Berhasil
                                    </span>
                                    <span v-else-if="order.status === 'pending'" class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-yellow-100 text-yellow-800">
                                        Menunggu Pembayaran
                                    </span>
                                    <span v-else-if="order.status === 'expired' || order.status === 'failed' || order.status === 'cancelled'" class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-red-100 text-red-800">
                                        Dibatalkan / Kadaluarsa
                                    </span>
                                    <span v-else-if="order.status === 'refunded' || order.status === 'partially_refunded'" class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-purple-100 text-purple-800">
                                        Dikembalikan
                                    </span>
                                    <span v-else class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-gray-100 text-gray-800">
                                        {{ order.status }}
                                    </span>
                                </div>
                                <h3 class="text-lg font-bold text-gray-900 line-clamp-1">
                                    {{ order.event?.title || 'Unknown Event' }}
                                </h3>
                                <p class="text-sm text-gray-500">
                                    {{ formatDate(order.created_at) }}
                                </p>
                            </div>
                            
                            <div class="flex items-center justify-between md:justify-end gap-6 border-t md:border-t-0 pt-4 md:pt-0 shrink-0">
                                <div class="text-left md:text-right">
                                    <p class="text-sm text-gray-500">Total Harga</p>
                                    <p class="text-lg font-bold text-gray-900">{{ formatCurrency(order.total_amount) }}</p>
                                </div>
                                <ChevronRight class="w-5 h-5 text-gray-400" />
                            </div>
                        </div>
                    </Link>
                </div>
                
            </div>
        </div>
    </AuthenticatedLayout>
</template>
