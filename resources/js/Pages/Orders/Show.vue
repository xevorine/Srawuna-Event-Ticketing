<script setup>
import { onMounted } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import ParticipantLayout from '@/Layouts/ParticipantLayout.vue';
import { ArrowLeft, Ticket as TicketIcon, Calendar, MapPin, ReceiptText, CreditCard } from 'lucide-vue-next';

defineOptions({ layout: ParticipantLayout });

const props = defineProps({
    order: Object,
    snapToken: String,
});

const payWithSnap = () => {
    if (!props.snapToken || typeof window.snap === 'undefined') return;

    window.snap.pay(props.snapToken, {
        onSuccess: () => router.reload({ only: ['order'] }),
        onPending: () => router.reload({ only: ['order'] }),
        onError: () => router.reload({ only: ['order'] }),
        onClose: () => console.log('Snap popup closed'),
    });
};

onMounted(() => {
    if (props.order.status === 'pending' && props.snapToken) {
        payWithSnap();
    }
});

const formatDate = (dateString) => {
    if (!dateString) return '';
    return new Date(dateString).toLocaleDateString('id-ID', {
        day: 'numeric',
        month: 'long',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    }) + ' WIB';
};

const formatCurrency = (amount) => {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0
    }).format(amount);
};
</script>

<template>
    <Head :title="`Pesanan #${order.public_id}`" />

        <div class="py-2">
            <div class="max-w-3xl mx-auto">
                
                <div class="mb-6 flex items-center">
                    <Link :href="route('orders.index')" class="flex items-center text-sm text-gray-500 hover:text-gray-700">
                        <ArrowLeft class="w-4 h-4 mr-1" />
                        Kembali ke Riwayat Pesanan
                    </Link>
                </div>

                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                    
                    <!-- Header -->
                    <div class="p-6 md:p-8 border-b border-gray-200 flex flex-col md:flex-row md:items-center justify-between gap-4">
                        <div>
                            <h1 class="text-2xl font-bold text-gray-900 mb-1">Pesanan #{{ order.public_id }}</h1>
                            <p class="text-sm text-gray-500">Dibuat pada {{ formatDate(order.created_at) }}</p>
                        </div>
                        <div class="text-left md:text-right">
                            <span v-if="order.status === 'paid'" class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                                Berhasil
                            </span>
                            <span v-else-if="order.status === 'pending'" class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-yellow-100 text-yellow-800">
                                Menunggu Pembayaran
                            </span>
                            <span v-else-if="order.status === 'expired' || order.status === 'failed' || order.status === 'cancelled'" class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-red-100 text-red-800">
                                Dibatalkan / Kadaluarsa
                            </span>
                            <span v-else-if="order.status === 'refunded' || order.status === 'partially_refunded'" class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-purple-100 text-purple-800">
                                Dikembalikan
                            </span>
                            <span v-else class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-gray-100 text-gray-800">
                                {{ order.status }}
                            </span>
                        </div>
                    </div>

                    <!-- Event Info -->
                    <div class="p-6 md:p-8 border-b border-gray-200 bg-gray-50">
                        <h3 class="text-sm font-medium text-gray-500 uppercase tracking-wider mb-4">Informasi Event</h3>
                        <div class="bg-white p-4 rounded-xl border border-gray-200">
                            <h4 class="font-bold text-lg text-gray-900 mb-2">{{ order.event?.title }}</h4>
                            <div class="flex flex-col sm:flex-row sm:items-center gap-4 text-sm text-gray-600">
                                <div class="flex items-center gap-2" v-if="order.event?.starts_at">
                                    <Calendar class="w-4 h-4 text-gray-400" />
                                    <span>{{ formatDate(order.event.starts_at) }}</span>
                                </div>
                                <div class="flex items-center gap-2" v-if="order.event?.venue_name">
                                    <MapPin class="w-4 h-4 text-gray-400" />
                                    <span>{{ order.event.venue_name }} <template v-if="order.event.city">- {{ order.event.city }}</template></span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Order Items -->
                    <div class="p-6 md:p-8 border-b border-gray-200">
                        <h3 class="text-sm font-medium text-gray-500 uppercase tracking-wider mb-4 flex items-center gap-2">
                            <ReceiptText class="w-4 h-4" />
                            Rincian Pembayaran
                        </h3>
                        
                        <div class="space-y-4">
                            <div v-for="item in order.items" :key="item.id" class="flex justify-between items-center text-sm">
                                <div>
                                    <span class="font-medium text-gray-900">{{ item.ticket_type.name }}</span>
                                    <span class="text-gray-500 ml-2">x {{ item.quantity }}</span>
                                </div>
                                <span class="text-gray-900">{{ formatCurrency(item.total_price) }}</span>
                            </div>
                            
                            <div v-if="order.participant_fee > 0" class="flex justify-between items-center text-sm border-t border-dashed border-gray-200 pt-4">
                                <span class="text-gray-600">Biaya Platform</span>
                                <span class="text-gray-900">{{ formatCurrency(order.participant_fee) }}</span>
                            </div>
                            
                            <div class="flex justify-between items-center pt-4 border-t border-gray-200">
                                <span class="font-bold text-gray-900">Total Pembayaran</span>
                                <span class="text-xl font-bold text-primary-600">{{ formatCurrency(order.total_amount) }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Action -->
                    <div class="p-6 md:p-8 bg-gray-50 flex justify-center" v-if="order.status === 'pending' && snapToken">
                        <button 
                            @click="payWithSnap"
                            class="inline-flex justify-center items-center px-6 py-3 border border-transparent shadow-sm text-base font-medium rounded-md text-white bg-brand-700 hover:bg-brand-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-500"
                        >
                            <CreditCard class="w-5 h-5 mr-2" />
                            Bayar Sekarang (Midtrans)
                        </button>
                    </div>

                    <div class="p-6 md:p-8 bg-gray-50 flex justify-center" v-else-if="order.status === 'paid'">
                        <Link 
                            :href="route('tickets.index')" 
                            class="inline-flex justify-center items-center px-6 py-3 border border-transparent shadow-sm text-base font-medium rounded-md text-white bg-brand-700 hover:bg-brand-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-500"
                        >
                            <TicketIcon class="w-5 h-5 mr-2" />
                            Lihat Tiket Saya
                        </Link>
                    </div>

                </div>
            </div>
        </div>
</template>
