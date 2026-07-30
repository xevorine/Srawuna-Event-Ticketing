<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { ref } from 'vue';
import { ChevronLeft, Flashlight, Camera, Keyboard, CheckCircle2, XCircle, AlertTriangle, AlertCircle } from 'lucide-vue-next';
import Button from '@/Components/Button.vue';

// Mock event prop
const event = {
    public_id: 'EVT-123',
    name: 'Tech Conference 2026',
};

type ScanResultType = 'idle' | 'valid' | 'duplicate' | 'wrong_event' | 'void' | 'outside_window' | 'network_error';

const currentResult = ref<ScanResultType>('idle');
const showManualInput = ref(false);
const manualCode = ref('');
const flashOn = ref(false);

const mockScan = (type: ScanResultType) => {
    currentResult.value = type;
    setTimeout(() => {
        if (currentResult.value !== 'idle') {
            currentResult.value = 'idle';
        }
    }, 5000); // Reset after 5s
};

const handleManualSubmit = () => {
    if (manualCode.value) {
        mockScan('valid');
        manualCode.value = '';
        showManualInput.value = false;
    }
};
</script>

<template>
    <Head title="Scanner" />

    <div class="min-h-screen bg-ink-950 flex flex-col text-surface">
        <!-- Header -->
        <header class="flex items-center justify-between p-4 bg-ink-950 border-b border-ink-700">
            <Link :href="route('organizer.events.operations', event.public_id)" class="text-surface hover:text-brand-600 flex items-center space-x-1">
                <ChevronLeft class="h-6 w-6" />
                <span>Kembali</span>
            </Link>
            <div class="font-medium text-sm text-center flex-1 truncate px-4">
                {{ event.name }}
            </div>
            <div class="flex items-center space-x-2 text-xs">
                <span class="relative flex h-2 w-2">
                  <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                  <span class="relative inline-flex rounded-full h-2 w-2 bg-green-500"></span>
                </span>
                <span>Online</span>
            </div>
        </header>

        <!-- Main Camera Area -->
        <main class="flex-1 flex flex-col relative">
            <div class="flex-1 relative bg-black flex items-center justify-center">
                <!-- Viewport Placeholder -->
                <div class="relative w-full max-w-sm aspect-[3/4] border-2 border-dashed border-ink-700 mx-auto overflow-hidden">
                    <!-- Scanner Guide Line -->
                    <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
                        <div class="w-3/4 h-3/4 border-2 border-surface/50 rounded-lg relative">
                            <div class="absolute inset-x-0 top-1/2 h-0.5 bg-brand-600 shadow-[0_0_8px_rgba(217,72,95,0.8)] animate-pulse"></div>
                        </div>
                    </div>
                    <div class="absolute inset-0 flex items-center justify-center text-ink-700 text-sm">
                        Kamera Scanner (Placeholder)
                    </div>
                </div>

                <!-- Manual Input Overlay -->
                <div v-if="showManualInput" class="absolute inset-0 bg-ink-950/90 p-6 flex flex-col items-center justify-center z-10">
                    <h3 class="text-lg font-medium mb-4">Input Kode Tiket</h3>
                    <input 
                        v-model="manualCode"
                        type="text" 
                        placeholder="Contoh: TKT-ABC1-23XY"
                        class="w-full max-w-sm px-4 py-3 bg-surface text-ink-950 rounded-lg border-none focus:ring-2 focus:ring-brand-600 uppercase text-center text-lg font-medium tracking-wider mb-4"
                    />
                    <div class="flex space-x-3 w-full max-w-sm">
                        <Button variant="outline" class="flex-1 text-ink-950 bg-surface" @click="showManualInput = false">Batal</Button>
                        <Button class="flex-1" @click="handleManualSubmit">Cari</Button>
                    </div>
                </div>
            </div>

            <!-- Controls -->
            <div class="p-6 pb-2 bg-ink-950 flex justify-center space-x-8">
                <button @click="flashOn = !flashOn" class="flex flex-col items-center text-xs text-ink-700 hover:text-surface transition">
                    <div class="h-12 w-12 rounded-full border border-ink-700 flex items-center justify-center mb-1" :class="flashOn ? 'bg-surface text-ink-950' : ''">
                        <Flashlight class="h-6 w-6" />
                    </div>
                    Flash
                </button>
                <button class="flex flex-col items-center text-xs text-ink-700 hover:text-surface transition">
                    <div class="h-12 w-12 rounded-full border border-ink-700 flex items-center justify-center mb-1">
                        <Camera class="h-6 w-6" />
                    </div>
                    Switch
                </button>
                <button @click="showManualInput = true" class="flex flex-col items-center text-xs text-ink-700 hover:text-surface transition">
                    <div class="h-12 w-12 rounded-full border border-ink-700 flex items-center justify-center mb-1">
                        <Keyboard class="h-6 w-6" />
                    </div>
                    Input
                </button>
            </div>

            <!-- Test Controls (for Development/Review) -->
            <div class="p-4 bg-ink-950 flex justify-center flex-wrap gap-2 text-xs">
                <span class="text-ink-700 w-full text-center mb-1">Simulasi (Dev Only):</span>
                <button @click="mockScan('valid')" class="px-2 py-1 rounded bg-teal-600 text-surface">Valid</button>
                <button @click="mockScan('duplicate')" class="px-2 py-1 rounded bg-warning text-surface">Duplicate</button>
                <button @click="mockScan('wrong_event')" class="px-2 py-1 rounded bg-danger text-surface">Wrong Event</button>
                <button @click="mockScan('void')" class="px-2 py-1 rounded bg-danger text-surface">Void/Refund</button>
                <button @click="mockScan('outside_window')" class="px-2 py-1 rounded bg-yellow-600 text-surface">Outside</button>
            </div>

            <!-- Result Overlay Panel -->
            <div v-if="currentResult !== 'idle'" class="absolute bottom-0 inset-x-0 bg-surface rounded-t-2xl shadow-2xl z-20 overflow-hidden transform transition-transform duration-300 translate-y-0 text-ink-950">
                <div class="p-6">
                    <!-- Valid -->
                    <div v-if="currentResult === 'valid'" class="flex items-start space-x-4">
                        <CheckCircle2 class="h-10 w-10 text-teal-600 shrink-0" />
                        <div>
                            <h3 class="text-xl font-bold text-teal-600">Check-in Berhasil</h3>
                            <p class="text-lg font-medium text-ink-950 mt-1">Budi Santoso</p>
                            <div class="flex items-center space-x-2 mt-2">
                                <span class="px-2 py-1 bg-canvas rounded text-xs font-medium border border-border">VIP</span>
                                <span class="text-sm text-ink-700">TKT-ABC1-23XY</span>
                            </div>
                        </div>
                    </div>

                    <!-- Duplicate -->
                    <div v-if="currentResult === 'duplicate'" class="flex items-start space-x-4">
                        <AlertTriangle class="h-10 w-10 text-warning shrink-0" />
                        <div>
                            <h3 class="text-xl font-bold text-warning">Tiket Sudah Digunakan</h3>
                            <p class="text-sm text-ink-700 mt-2">
                                Tiket ini telah di-scan sebelumnya pada:<br>
                                <strong class="text-ink-950">Hari ini, 14.30 WIB</strong>
                            </p>
                        </div>
                    </div>

                    <!-- Wrong Event -->
                    <div v-if="currentResult === 'wrong_event'" class="flex items-start space-x-4">
                        <XCircle class="h-10 w-10 text-danger shrink-0" />
                        <div>
                            <h3 class="text-xl font-bold text-danger">Event Berbeda</h3>
                            <p class="text-sm text-ink-700 mt-2">
                                Tiket ini bukan untuk event <strong class="text-ink-950">{{ event.name }}</strong>.
                            </p>
                        </div>
                    </div>

                    <!-- Void / Refunded -->
                    <div v-if="currentResult === 'void'" class="flex items-start space-x-4">
                        <XCircle class="h-10 w-10 text-danger shrink-0" />
                        <div>
                            <h3 class="text-xl font-bold text-danger">Tiket Tidak Berlaku</h3>
                            <p class="text-sm text-ink-700 mt-2">
                                Status tiket saat ini: <strong class="text-ink-950">Refunded</strong>.
                            </p>
                        </div>
                    </div>

                    <!-- Outside Window -->
                    <div v-if="currentResult === 'outside_window'" class="flex items-start space-x-4">
                        <AlertCircle class="h-10 w-10 text-yellow-600 shrink-0" />
                        <div>
                            <h3 class="text-xl font-bold text-yellow-600">Check-in Belum Dibuka</h3>
                            <p class="text-sm text-ink-700 mt-2">
                                Check-in baru akan dibuka pada pukul <strong class="text-ink-950">18.00 WIB</strong>.
                            </p>
                            <Button class="mt-4 w-full" @click="currentResult = 'idle'">Scan Berikutnya</Button>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</template>
