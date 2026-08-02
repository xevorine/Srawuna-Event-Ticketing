<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import { CheckCircle, CreditCard, AlertTriangle } from 'lucide-vue-next';
import MoneyDisplay from '@/Components/ui/MoneyDisplay.vue';

const props = defineProps({
    transactionId: String,
    order: Object,
    amount: Number,
});

const confirm = () => {
    router.post(route('mock-payment.confirm', props.transactionId));
};
</script>

<template>
    <Head title="Simulasi Pembayaran" />

    <div class="min-h-screen bg-canvas flex items-center justify-center p-4">
        <div class="w-full max-w-md">
            <!-- Dev Warning -->
            <div class="bg-amber-50 border border-amber-200 rounded-lg p-3 mb-6 flex items-start gap-2">
                <AlertTriangle :size="16" class="text-amber-600 mt-0.5 shrink-0" />
                <p class="text-xs text-amber-700">
                    <strong>Mode Pengembangan</strong> — Ini adalah simulasi pembayaran. Tidak ada transaksi nyata yang terjadi.
                </p>
            </div>

            <!-- Card -->
            <div class="bg-white border border-border rounded-2xl shadow-sm overflow-hidden">
                <div class="bg-brand-700 p-6 text-white text-center">
                    <CreditCard :size="40" class="mx-auto mb-3 opacity-80" />
                    <h1 class="text-xl font-bold">Simulasi Pembayaran</h1>
                    <p class="text-brand-200 text-sm mt-1">Mock Payment Gateway</p>
                </div>

                <div class="p-6">
                    <div class="text-center mb-6">
                        <p class="text-sm text-ink-500 mb-1">Total yang harus dibayar</p>
                        <p class="text-4xl font-bold text-ink-950">
                            <MoneyDisplay :amount="amount" />
                        </p>
                    </div>

                    <div class="bg-canvas rounded-lg p-4 mb-6 space-y-2 text-sm">
                        <div class="flex justify-between">
                            <span class="text-ink-500">Order ID</span>
                            <span class="font-mono text-ink-950 text-xs">{{ order?.public_id }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-ink-500">Transaction ID</span>
                            <span class="font-mono text-ink-950 text-xs truncate ml-4">{{ transactionId?.slice(-12) }}</span>
                        </div>
                    </div>

                    <button
                        @click="confirm"
                        class="w-full bg-brand-700 hover:bg-brand-800 text-white font-semibold py-3 rounded-lg transition-colors flex items-center justify-center gap-2"
                    >
                        <CheckCircle :size="20" />
                        Konfirmasi Pembayaran
                    </button>

                    <p class="text-xs text-center text-ink-400 mt-4">
                        Klik tombol di atas untuk mensimulasikan pembayaran berhasil
                    </p>
                </div>
            </div>
        </div>
    </div>
</template>
