<script setup>
import { ref } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import { ArrowLeft, Wifi, WifiOff, Flashlight, RotateCcw, Keyboard, CheckCircle, XCircle, AlertTriangle, Clock, Camera } from 'lucide-vue-next';

const result = ref('idle');
const showInput = ref(false);
const code = ref('');
const online = ref(true);

const RESULT_SCENARIOS = [
    { key: "idle", label: "Siap scan" },
    { key: "valid", label: "Valid ✓" },
    { key: "duplicate", label: "Duplikat" },
    { key: "wrong_event", label: "Event salah" },
    { key: "not_found", label: "Tidak ditemukan" },
    { key: "void", label: "Void" },
    { key: "refunded", label: "Refunded" },
    { key: "outside_window_before", label: "Belum dibuka" },
    { key: "outside_window_after", label: "Sudah tutup" },
    { key: "network_error", label: "Network error" },
];

const handleScan = () => {
    result.value = 'valid';
    code.value = '';
    showInput.value = false;
};
</script>

<template>
    <Head title="Scanner" />

    <div class="max-w-sm mx-auto bg-white min-h-screen flex flex-col" style="max-width: 390px">
        <!-- Top bar -->
        <div class="flex items-center justify-between px-4 py-3 border-b border-border">
            <Link href="/org/dashboard" class="p-1.5 text-ink-700 hover:text-ink-950">
                <ArrowLeft :size="18" />
            </Link>
            <div class="text-center">
                <p class="text-sm font-semibold text-ink-950 leading-tight">Lokananta Festival 2026</p>
                <p class="text-xs text-ink-700">Pintu Utama</p>
            </div>
            <button @click="online = !online" class="flex items-center gap-1 text-xs px-2 py-1 rounded-full transition-colors" :class="online ? 'bg-teal-50 text-teal-700' : 'bg-stone-100 text-stone-500'">
                <Wifi v-if="online" :size="11" />
                <WifiOff v-else :size="11" />
                {{ online ? "Online" : "Offline" }}
            </button>
        </div>

        <!-- Camera viewport -->
        <div class="relative flex-1 bg-ink-950 flex items-center justify-center" style="min-height: 320px; max-height: 420px">
            <div class="w-64 h-64 relative">
                <!-- Corner markers -->
                <div class="absolute w-6 h-6 top-0 left-0 border-t-2 border-l-2 border-white rounded-sm"></div>
                <div class="absolute w-6 h-6 top-0 right-0 border-t-2 border-r-2 border-white rounded-sm"></div>
                <div class="absolute w-6 h-6 bottom-0 left-0 border-b-2 border-l-2 border-white rounded-sm"></div>
                <div class="absolute w-6 h-6 bottom-0 right-0 border-b-2 border-r-2 border-white rounded-sm"></div>
                
                <div class="absolute inset-0 flex items-center justify-center">
                    <Camera :size="40" class="text-white/30" />
                </div>
                
                <!-- Scan line animation -->
                <div class="absolute inset-x-0 h-0.5 bg-brand-700 opacity-80" style="top: 40%; animation: scan 2s ease-in-out infinite"></div>
            </div>
            <div class="absolute bottom-4 left-0 right-0 text-center">
                <p class="text-white/60 text-xs">Arahkan kamera ke QR tiket</p>
            </div>
        </div>

        <!-- Controls -->
        <div class="flex items-center justify-around px-6 py-4 border-t border-border">
            <button class="flex flex-col items-center gap-1 p-2 rounded-lg text-ink-700 hover:bg-canvas">
                <div class="w-9 h-9 bg-canvas rounded-full flex items-center justify-center">
                    <Flashlight :size="16" />
                </div>
                <span class="text-[10px]">Flash</span>
            </button>
            <button class="flex flex-col items-center gap-1 p-2 rounded-lg text-ink-700 hover:bg-canvas">
                <div class="w-9 h-9 bg-canvas rounded-full flex items-center justify-center">
                    <RotateCcw :size="16" />
                </div>
                <span class="text-[10px]">Kamera</span>
            </button>
            <button @click="showInput = !showInput" class="flex flex-col items-center gap-1 p-2 rounded-lg text-ink-700 hover:bg-canvas">
                <div class="w-9 h-9 bg-canvas rounded-full flex items-center justify-center">
                    <Keyboard :size="16" />
                </div>
                <span class="text-[10px]">Input Kode</span>
            </button>
        </div>

        <!-- Manual input -->
        <div v-if="showInput" class="px-4 pb-3 flex gap-2">
            <input
                v-model="code"
                @input="code = code.toUpperCase()"
                placeholder="TKT-XXXX-XXXX"
                class="flex-1 px-3 py-2 text-sm border border-border rounded-lg font-mono focus:outline-2 focus:outline-brand-700"
            />
            <button
                @click="handleScan"
                class="px-4 py-2 bg-brand-700 text-white text-sm rounded-lg font-medium hover:bg-brand-800"
            >
                Scan
            </button>
        </div>

        <!-- Result -->
        <div class="px-4 pb-4">
            <!-- Result Panels -->
            <div v-if="result === 'idle'" class="flex items-center justify-center py-4 text-sm text-gray-400">
                Arahkan kamera ke QR tiket
            </div>

            <div v-else-if="result === 'valid'" class="flex items-start gap-3 p-4 bg-teal-50 rounded-lg">
                <CheckCircle :size="20" class="text-teal-700 shrink-0 mt-0.5" />
                <div class="flex-1">
                    <p class="font-semibold text-teal-700">Check-in Valid</p>
                    <p class="text-sm text-teal-700">Budi Santoso</p>
                    <p class="text-xs text-teal-600 mt-0.5">Regular &middot; 16.05 WIB</p>
                </div>
            </div>

            <div v-else-if="result === 'duplicate'" class="flex items-start gap-3 p-4 bg-amber-50 rounded-lg border border-amber-200">
                <AlertTriangle :size="20" class="text-amber-600 shrink-0 mt-0.5" />
                <div>
                    <p class="font-semibold text-amber-800">Tiket Sudah Digunakan</p>
                    <p class="text-xs text-amber-700 mt-0.5">Check-in pertama: 16.02 WIB</p>
                </div>
            </div>

            <div v-else-if="result === 'wrong_event'" class="flex items-start gap-3 p-4 bg-red-50 rounded-lg border border-red-200">
                <XCircle :size="20" class="text-red-700 shrink-0 mt-0.5" />
                <div>
                    <p class="font-semibold text-red-700">Event Tidak Sesuai</p>
                    <p class="text-xs text-red-700 mt-0.5">Tiket ini bukan untuk event ini.</p>
                </div>
            </div>

            <div v-else-if="result === 'not_found'" class="flex items-start gap-3 p-4 bg-red-50 rounded-lg border border-red-200">
                <XCircle :size="20" class="text-red-700 shrink-0 mt-0.5" />
                <div>
                    <p class="font-semibold text-red-700">Tiket Tidak Ditemukan</p>
                    <p class="text-xs text-red-700 mt-0.5">QR tidak valid atau tidak terdaftar.</p>
                </div>
            </div>

            <div v-else-if="result === 'void'" class="flex items-start gap-3 p-4 bg-stone-100 rounded-lg border border-stone-200">
                <XCircle :size="20" class="text-stone-500 shrink-0 mt-0.5" />
                <div>
                    <p class="font-semibold text-stone-700">Tiket Tidak Valid (Void)</p>
                    <p class="text-xs text-stone-500 mt-0.5">Tiket ini telah dinonaktifkan.</p>
                </div>
            </div>

            <div v-else-if="result === 'refunded'" class="flex items-start gap-3 p-4 bg-stone-100 rounded-lg border border-stone-200">
                <XCircle :size="20" class="text-stone-500 shrink-0 mt-0.5" />
                <div>
                    <p class="font-semibold text-stone-700">Tiket Direfund</p>
                    <p class="text-xs text-stone-500 mt-0.5">Pesanan ini telah dikembalikan dananya.</p>
                </div>
            </div>

            <div v-else-if="result === 'outside_window_before'" class="flex items-start gap-3 p-4 bg-yellow-50 rounded-lg border border-yellow-200">
                <Clock :size="20" class="text-yellow-600 shrink-0 mt-0.5" />
                <div>
                    <p class="font-semibold text-yellow-800">Check-in Belum Dibuka</p>
                    <p class="text-xs text-yellow-700 mt-0.5">Check-in dibuka pukul <strong>14.00 WIB</strong></p>
                    <p class="text-xs text-yellow-600 mt-0.5">Saat ini baru 12.30 WIB</p>
                </div>
            </div>

            <div v-else-if="result === 'outside_window_after'" class="flex items-start gap-3 p-4 bg-yellow-50 rounded-lg border border-yellow-200">
                <Clock :size="20" class="text-yellow-600 shrink-0 mt-0.5" />
                <div>
                    <p class="font-semibold text-yellow-800">Check-in Sudah Ditutup</p>
                    <p class="text-xs text-yellow-700 mt-0.5">Check-in ditutup pukul <strong>03.00 WIB</strong></p>
                </div>
            </div>

            <div v-else-if="result === 'network_error'" class="flex items-start gap-3 p-4 bg-stone-100 rounded-lg border border-stone-300">
                <WifiOff :size="20" class="text-stone-600 shrink-0 mt-0.5" />
                <div>
                    <p class="font-semibold text-stone-700">Tidak ada Koneksi</p>
                    <p class="text-xs text-stone-500 mt-0.5">Hasil scan tidak dapat dikonfirmasi. Jangan tandai sebagai valid.</p>
                </div>
            </div>

            <button v-if="result !== 'idle'" @click="result = 'idle'" class="w-full mt-3 py-2.5 text-sm font-medium text-brand-700 border border-brand-700 rounded-lg hover:bg-brand-50">
                Scan Berikutnya
            </button>
        </div>

        <!-- Demo scenarios -->
        <div class="px-4 pb-6 border-t border-border pt-3">
            <p class="text-xs text-gray-400 mb-2">Demo: pilih skenario</p>
            <div class="flex flex-wrap gap-1.5">
                <button 
                    v-for="s in RESULT_SCENARIOS" 
                    :key="s.key" 
                    @click="result = s.key"
                    class="px-2 py-1 text-xs rounded border transition-colors"
                    :class="result === s.key ? 'bg-brand-700 text-white border-brand-700' : 'border-border text-ink-700 hover:border-brand-700'"
                >
                    {{ s.label }}
                </button>
            </div>
        </div>

        <component :is="'style'">
            @keyframes scan {
                0%, 100% { top: 20%; opacity: 0.8; }
                50% { top: 80%; opacity: 0.4; }
            }
        </component>
    </div>
</template>
