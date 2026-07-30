<script setup lang="ts">
import { ref, onMounted, computed } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { MapPin, Calendar, Clock, Download, ArrowLeft, Maximize2, ExternalLink, QrCode } from 'lucide-vue-next';
import QrcodeVue from 'qrcode.vue';
import axios from 'axios';

interface Ticket {
    public_id: string;
    ticket_code: string;
    status: string;
    attendee_name: string;
    attendee_email: string;
    issued_at: string;
    pdf_available: boolean;
    can_access_online: boolean;
    qr_version: number;
    ticket_type: {
        name: string;
        price: number;
    } | null;
    event: {
        title: string;
        starts_at: string;
        venue_name: string;
        city: string;
        format: string;
    } | null;
    order: {
        public_id: string;
        status: string;
    } | null;
}

const props = defineProps<{
    ticket: Ticket;
}>();

const qrData = ref<any>(null);
const onlineAccess = ref<any>(null);
const isLoadingQr = ref(false);
const isLoadingOnlineAccess = ref(false);

const loadQrCode = async () => {
    if (props.ticket.status !== 'valid') return;
    
    isLoadingQr.value = true;
    try {
        const response = await axios.get(`/api/tickets/${props.ticket.public_id}/qr`);
        qrData.value = response.data.data;
    } catch (error) {
        console.error('Failed to load QR code:', error);
    } finally {
        isLoadingQr.value = false;
    }
};

const loadOnlineAccess = async () => {
    if (!props.ticket.can_access_online) return;
    
    isLoadingOnlineAccess.value = true;
    try {
        const response = await axios.get(`/api/tickets/${props.ticket.public_id}/online-access`);
        onlineAccess.value = response.data.data;
    } catch (error) {
        console.error('Failed to load online access info:', error);
    } finally {
        isLoadingOnlineAccess.value = false;
    }
};

onMounted(() => {
    loadQrCode();
    if (props.ticket.can_access_online) {
        loadOnlineAccess();
    }
});

const formatDate = (dateString: string) => {
    if (!dateString) return '';
    return new Date(dateString).toLocaleDateString('id-ID', {
        weekday: 'long',
        day: 'numeric',
        month: 'long',
        year: 'numeric'
    });
};

const formatTime = (dateString: string) => {
    if (!dateString) return '';
    return new Date(dateString).toLocaleTimeString('id-ID', {
        hour: '2-digit',
        minute: '2-digit'
    }) + ' WIB';
};

const qrString = computed(() => {
    if (!qrData.value) return '';
    return JSON.stringify(qrData.value);
});

// Format QR payload for MVP (this is what the scanner will read)
const getQrPayload = () => {
    if (!qrData.value) return '';
    // Typically it's a JSON with ticket_code, public_id, and secret
    return JSON.stringify({
        ticket_code: qrData.value.ticket_code,
        public_id: qrData.value.public_id,
        secret: qrData.value.secret,
        version: qrData.value.version
    });
};

</script>

<template>
    <Head :title="`Tiket - ${ticket.event?.title}`" />

    <AuthenticatedLayout>
        <div class="py-8 bg-gray-50 min-h-screen">
            <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
                
                <div class="mb-6 flex items-center">
                    <Link :href="route('tickets.index')" class="flex items-center text-sm text-gray-500 hover:text-gray-700">
                        <ArrowLeft class="w-4 h-4 mr-1" />
                        Kembali ke Daftar Tiket
                    </Link>
                </div>

                <!-- Ticket Card -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                    
                    <!-- Event Info Header -->
                    <div class="bg-primary-900 text-white p-6 md:p-8">
                        <div class="flex flex-col md:flex-row md:justify-between md:items-start gap-4">
                            <div>
                                <div class="inline-block px-3 py-1 bg-white/20 rounded-full text-xs font-medium backdrop-blur-sm mb-3">
                                    {{ ticket.ticket_type?.name }}
                                </div>
                                <h1 class="text-2xl md:text-3xl font-bold mb-2">{{ ticket.event?.title }}</h1>
                                
                                <div class="mt-4 space-y-2 text-primary-100">
                                    <div class="flex items-center gap-2" v-if="ticket.event?.starts_at">
                                        <Calendar class="w-4 h-4" />
                                        <span>{{ formatDate(ticket.event.starts_at) }}</span>
                                    </div>
                                    <div class="flex items-center gap-2" v-if="ticket.event?.starts_at">
                                        <Clock class="w-4 h-4" />
                                        <span>{{ formatTime(ticket.event.starts_at) }}</span>
                                    </div>
                                    <div class="flex items-center gap-2" v-if="ticket.event?.venue_name">
                                        <MapPin class="w-4 h-4" />
                                        <span>{{ ticket.event.venue_name }} <template v-if="ticket.event.city">- {{ ticket.event.city }}</template></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Ticket Details and QR -->
                    <div class="p-6 md:p-8 grid grid-cols-1 md:grid-cols-2 gap-8 divide-y md:divide-y-0 md:divide-x divide-gray-200 border-b border-dashed border-gray-300">
                        
                        <!-- Attendee Info -->
                        <div class="space-y-6">
                            <div>
                                <h3 class="text-sm font-medium text-gray-500 uppercase tracking-wider">Nama Peserta</h3>
                                <p class="mt-1 text-lg font-semibold text-gray-900">{{ ticket.attendee_name }}</p>
                            </div>
                            <div>
                                <h3 class="text-sm font-medium text-gray-500 uppercase tracking-wider">Email</h3>
                                <p class="mt-1 text-base text-gray-900">{{ ticket.attendee_email }}</p>
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <h3 class="text-sm font-medium text-gray-500 uppercase tracking-wider">Kode Tiket</h3>
                                    <p class="mt-1 font-mono text-base text-gray-900">{{ ticket.ticket_code }}</p>
                                </div>
                                <div>
                                    <h3 class="text-sm font-medium text-gray-500 uppercase tracking-wider">Order ID</h3>
                                    <p class="mt-1 text-base text-gray-900 line-clamp-1">
                                        <Link v-if="ticket.order" :href="route('orders.show', ticket.order.public_id)" class="text-primary-600 hover:underline">
                                            {{ ticket.order.public_id }}
                                        </Link>
                                    </p>
                                </div>
                            </div>
                            <div>
                                <h3 class="text-sm font-medium text-gray-500 uppercase tracking-wider">Status</h3>
                                <div class="mt-2">
                                    <span v-if="ticket.status === 'valid'" class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                                        Valid
                                    </span>
                                    <span v-else-if="ticket.status === 'used'" class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-gray-100 text-gray-800">
                                        Sudah Dipakai
                                    </span>
                                    <span v-else-if="ticket.status === 'void'" class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-red-100 text-red-800">
                                        Dibatalkan (Void)
                                    </span>
                                    <span v-else class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-gray-100 text-gray-800">
                                        {{ ticket.status }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- QR Code Section -->
                        <div class="pt-6 md:pt-0 md:pl-8 flex flex-col items-center justify-center">
                            <div v-if="ticket.status === 'valid'" class="bg-white p-4 rounded-xl shadow-sm border border-gray-100">
                                <div v-if="isLoadingQr" class="w-48 h-48 flex items-center justify-center bg-gray-50 rounded-lg">
                                    <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-primary-600"></div>
                                </div>
                                <div v-else-if="qrData" class="flex flex-col items-center">
                                    <QrcodeVue :value="getQrPayload()" :size="200" level="M" />
                                    <p class="mt-3 text-xs text-center text-gray-500">Tunjukkan QR code ini saat check-in</p>
                                </div>
                                <div v-else class="w-48 h-48 flex flex-col items-center justify-center bg-gray-50 rounded-lg text-gray-400">
                                    <QrCode class="w-8 h-8 mb-2" />
                                    <span class="text-xs">Gagal memuat QR</span>
                                    <button @click="loadQrCode" class="mt-2 text-primary-600 hover:underline text-xs">Coba lagi</button>
                                </div>
                            </div>
                            <div v-else class="bg-gray-50 p-6 rounded-xl border border-gray-200 text-center w-full h-full flex flex-col items-center justify-center min-h-[250px]">
                                <div class="w-16 h-16 bg-gray-200 rounded-full flex items-center justify-center mb-3">
                                    <TicketIcon class="w-8 h-8 text-gray-400" />
                                </div>
                                <p class="text-sm font-medium text-gray-900">QR Code Tidak Tersedia</p>
                                <p class="text-xs text-gray-500 mt-1">Status tiket: {{ ticket.status }}</p>
                            </div>
                        </div>
                        
                    </div>

                    <!-- Actions -->
                    <div class="p-6 md:p-8 bg-gray-50 flex flex-col sm:flex-row gap-4 items-center justify-center border-t border-gray-200">
                        <a 
                            v-if="ticket.pdf_available"
                            :href="route('tickets.pdf', ticket.public_id)" 
                            target="_blank"
                            class="w-full sm:w-auto inline-flex justify-center items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500"
                        >
                            <Download class="w-4 h-4 mr-2" />
                            Unduh PDF
                        </a>
                        
                        <div v-if="ticket.can_access_online" class="w-full sm:w-auto">
                            <div v-if="isLoadingOnlineAccess" class="inline-flex justify-center items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-primary-400 cursor-not-allowed">
                                Memuat akses...
                            </div>
                            <a 
                                v-else-if="onlineAccess?.online_access_url"
                                :href="onlineAccess.online_access_url"
                                target="_blank"
                                class="w-full inline-flex justify-center items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-primary-600 hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500"
                            >
                                <ExternalLink class="w-4 h-4 mr-2" />
                                Akses Event Online
                            </a>
                        </div>
                    </div>

                </div>
                
                <!-- Online Access Instructions -->
                <div v-if="onlineAccess?.online_access_instructions" class="mt-6 bg-blue-50 border border-blue-200 rounded-xl p-6">
                    <h3 class="text-lg font-medium text-blue-900 mb-2">Petunjuk Akses Online</h3>
                    <div class="prose prose-sm prose-blue text-blue-800 whitespace-pre-wrap">{{ onlineAccess.online_access_instructions }}</div>
                </div>

            </div>
        </div>
    </AuthenticatedLayout>
</template>
