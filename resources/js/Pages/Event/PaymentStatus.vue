<script setup>
import { ref } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import { CheckCircle, Clock, XCircle, AlertTriangle, RefreshCw, Ticket, X } from 'lucide-vue-next';
import ParticipantLayout from '@/Layouts/ParticipantLayout.vue';
import Button from '@/Components/ui/Button.vue';
import Card from '@/Components/ui/Card.vue';
import MoneyDisplay from '@/Components/ui/MoneyDisplay.vue';

defineOptions({ layout: ParticipantLayout });

const props = defineProps({
    order: {
        type: Object,
        required: true,
        default: () => ({})
    }
});

const showCancel = ref(false);

const statusConfig = {
    pending: { icon: Clock, color: "text-amber-600", bg: "bg-amber-50", title: "Menunggu Pembayaran", description: "Selesaikan pembayaran sebelum waktu habis." },
    paid: { icon: CheckCircle, color: "text-teal-600", bg: "bg-teal-50", title: "Pembayaran Berhasil", description: "Tiket Anda telah diterbitkan dan tersedia di Ticket Wallet." },
    failed: { icon: XCircle, color: "text-red-600", bg: "bg-red-50", title: "Pembayaran Gagal", description: "Pembayaran tidak berhasil diproses. Silakan coba lagi." },
    expired: { icon: XCircle, color: "text-stone-500", bg: "bg-stone-50", title: "Pesanan Kedaluwarsa", description: "Waktu pembayaran telah habis dan kuota telah dilepaskan." },
    late_payment: { icon: AlertTriangle, color: "text-amber-600", bg: "bg-amber-50", title: "Pembayaran Terlambat", description: "Pembayaran diterima setelah batas waktu. Tiket tidak diterbitkan dan pengembalian dana penuh sedang diproses." },
    refunded: { icon: RefreshCw, color: "text-blue-600", bg: "bg-blue-50", title: "Dana Dikembalikan", description: "Dana telah dikembalikan ke metode pembayaran asal Anda." },
    cancelled: { icon: X, color: "text-stone-500", bg: "bg-stone-50", title: "Pesanan Dibatalkan", description: "Pesanan Anda telah dibatalkan. Tidak ada tiket yang diterbitkan." },
};

</script>

<template>
    <Head :title="`Status Pembayaran - ${order?.orderNumber || ''}`" />

    <div class="max-w-xl mx-auto px-4 py-12" v-if="order">
        <Card class="p-6">
            <!-- Status header -->
            <div class="flex flex-col items-center text-center p-6 rounded-lg mb-6" :class="statusConfig[order.status]?.bg || 'bg-canvas'">
                <component :is="statusConfig[order.status]?.icon || Clock" :size="40" class="mb-3" :class="statusConfig[order.status]?.color || 'text-ink-700'" />
                <h1 class="text-lg font-semibold text-ink-950 mb-1">{{ statusConfig[order.status]?.title || 'Status Tidak Diketahui' }}</h1>
                <p class="text-sm text-ink-700">{{ statusConfig[order.status]?.description || '' }}</p>
            </div>

            <!-- Order info -->
            <div class="space-y-2 text-sm mb-6">
                <div class="flex justify-between">
                    <span class="text-ink-700">Nomor Pesanan</span>
                    <span class="font-medium text-ink-950 font-mono">{{ order.orderNumber }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-ink-700">Event</span>
                    <span class="text-ink-950">{{ order.event?.title }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-ink-700">Total</span>
                    <span class="font-semibold text-ink-950"><MoneyDisplay :amount="order.total || 0" /></span>
                </div>
            </div>

            <hr class="border-border my-6" />
            
            <div class="mt-6 space-y-3">
                <template v-if="order.status === 'pending'">
                    <div class="p-4 bg-canvas rounded-lg">
                        <p class="text-sm font-medium text-ink-950 mb-2">Instruksi Pembayaran</p>
                        <p class="text-xs text-ink-700">Transfer ke Virtual Account: <strong class="font-mono">{{ order.paymentData?.vaNumber || '-' }}</strong></p>
                        <p class="text-xs text-ink-700 mt-1">Batas waktu: <strong>{{ order.paymentData?.expiryTime || '-' }}</strong></p>
                    </div>
                    <div class="flex gap-2">
                        <Button variant="secondary" class="flex-1 justify-center" size="sm" @click="$inertia.reload()">
                            <RefreshCw :size="13" /> Cek status pembayaran
                        </Button>
                        <Button variant="ghost" class="text-ink-700" size="sm" @click="showCancel = true">
                            Batalkan pesanan
                        </Button>
                    </div>
                </template>

                <template v-if="order.status === 'paid'">
                    <Link href="/wallet" class="block w-full">
                        <Button variant="primary" class="w-full justify-center">
                            <Ticket :size="15" /> Lihat Tiket
                        </Button>
                    </Link>
                </template>

                <template v-if="order.status === 'failed'">
                    <Button variant="primary" class="w-full justify-center">Coba Pembayaran Lagi</Button>
                </template>

                <Link href="/orders" class="block w-full">
                    <Button variant="ghost" class="w-full justify-center text-ink-700">Lihat Riwayat Pesanan</Button>
                </Link>
            </div>
        </Card>

        <!-- Cancel confirm dialog -->
        <div v-if="showCancel" class="fixed inset-0 bg-black/40 flex items-center justify-center z-50 p-4">
            <div class="bg-white rounded-lg p-6 max-w-sm w-full shadow-lg">
                <h3 class="font-semibold text-ink-950 mb-2">Batalkan Pesanan?</h3>
                <p class="text-sm text-ink-700 mb-5">Pesanan ini akan dibatalkan dan kuota yang direservasi akan dilepaskan. Tindakan ini tidak dapat dibatalkan.</p>
                <div class="flex gap-3">
                    <Button variant="secondary" class="flex-1 justify-center" @click="showCancel = false">Tidak</Button>
                    <Link :href="`/payment/${order.id}/cancel`" method="post" as="button" class="flex-1">
                        <Button variant="danger" class="w-full justify-center" @click="showCancel = false">Ya, Batalkan</Button>
                    </Link>
                </div>
            </div>
        </div>
    </div>
</template>
