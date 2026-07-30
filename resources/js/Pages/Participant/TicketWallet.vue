<script setup>
import { ref, computed } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import { QrCode, Download, MapPin, Calendar, ChevronDown, Lock, Copy, Clock } from 'lucide-vue-next';
import ParticipantLayout from '@/Layouts/ParticipantLayout.vue';
import StatusBadge from '@/Components/ui/StatusBadge.vue';
import Card from '@/Components/ui/Card.vue';
import Button from '@/Components/ui/Button.vue';

defineOptions({ layout: ParticipantLayout });

const tickets = [
  {
    id: "tkt-001", code: "TKT-ABC1-23XY", event: "Lokananta Music Festival 2026", type: "VIP",
    holder: "Budi Santoso", date: "15 Agustus 2026", time: "16.00 WIB", venue: "Kompleks Lokananta, Solo",
    status: "active", isHybrid: false, pdfReady: true, filter: "upcoming",
  },
  {
    id: "tkt-002", code: "TKT-DEF2-45UV", event: "Lokananta Music Festival 2026", type: "Regular",
    holder: "Sari Dewi", date: "15 Agustus 2026", time: "16.00 WIB", venue: "Kompleks Lokananta, Solo",
    status: "active", isHybrid: false, pdfReady: true, filter: "upcoming",
  },
  {
    id: "tkt-003", code: "TKT-GHI3-67WX", event: "Workshop Creative Coding Solo", type: "Umum",
    holder: "Budi Santoso", date: "22 Agustus 2026", time: "09.00 WIB", venue: "Teknopark Solo",
    status: "active", isHybrid: true, pdfReady: true, filter: "upcoming",
  },
  {
    id: "tkt-004", code: "TKT-JKL4-89YZ", event: "Festival Batik Nusantara 2025", type: "Regular",
    holder: "Budi Santoso", date: "5 Oktober 2025", time: "10.00 WIB", venue: "Benteng Vastenburg, Solo",
    status: "checked_in", isHybrid: false, pdfReady: true, filter: "past",
  }
];

const filter = ref('upcoming');
const expanded = ref(null);
const showAccess = ref({}); // Track access visibility per ticket

const filters = [
    { key: "upcoming", label: "Akan Datang" },
    { key: "past", label: "Selesai" },
    { key: "inactive", label: "Tidak Aktif" },
];

const filteredTickets = computed(() => {
    return tickets.filter(t => t.filter === filter.value);
});

const toggleExpand = (id) => {
    expanded.value = expanded.value === id ? null : id;
};

const toggleAccess = (id) => {
    showAccess.value[id] = true;
};
</script>

<template>
    <Head title="Tiket Saya" />

    <div class="max-w-2xl mx-auto px-4 py-8">
        <h1 class="text-xl font-semibold text-ink-950 mb-1">Tiket Saya</h1>
        <p class="text-sm text-ink-700 mb-6">{{ tickets.filter(t => t.filter === 'upcoming').length }} tiket aktif</p>

        <!-- Filter tabs -->
        <div class="flex gap-0.5 bg-canvas border border-border rounded-lg p-1 mb-6">
            <button v-for="f in filters" :key="f.key" @click="filter = f.key"
                class="flex-1 py-1.5 text-sm rounded-md transition-colors"
                :class="filter === f.key ? 'bg-white text-ink-950 font-medium shadow-sm' : 'text-ink-700 hover:bg-white/50'">
                {{ f.label }}
            </button>
        </div>

        <div class="space-y-3">
            <Card v-for="t in filteredTickets" :key="t.id" class="overflow-hidden">
                <!-- Header -->
                <button
                    class="w-full text-left p-4 flex items-start justify-between gap-4"
                    @click="toggleExpand(t.id)"
                >
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-2 mb-1 flex-wrap">
                            <span class="text-xs bg-canvas border border-border text-ink-700 px-2 py-0.5 rounded font-mono">{{ t.code }}</span>
                            <StatusBadge :status="t.status" />
                        </div>
                        <p class="font-medium text-ink-950 text-sm leading-snug">{{ t.event }}</p>
                        <p class="text-xs text-ink-700 mt-0.5">{{ t.type }} &middot; {{ t.holder }}</p>
                    </div>
                    <ChevronDown :size="16" class="text-gray-400 shrink-0 transition-transform" :class="{ 'rotate-180': expanded === t.id }" />
                </button>

                <!-- Expanded -->
                <div v-if="expanded === t.id" class="border-t border-border">
                    <div class="p-4 grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <!-- QR -->
                        <div class="flex flex-col items-center gap-3">
                            <div class="w-40 h-40 bg-canvas border border-border rounded-lg flex items-center justify-center">
                                <QrCode :size="80" class="text-ink-950" />
                            </div>
                            <p class="font-mono text-xs text-ink-700">{{ t.code }}</p>
                            <p v-if="t.status === 'active'" class="text-xs text-gray-400 text-center">Tunjukkan QR ini kepada petugas saat masuk</p>
                        </div>

                        <!-- Details -->
                        <div class="space-y-3">
                            <div class="flex items-start gap-2">
                                <Calendar :size="13" class="text-gray-400 mt-0.5 shrink-0" />
                                <div>
                                    <p class="text-xs text-ink-700">Tanggal & Waktu</p>
                                    <p class="text-sm font-medium text-ink-950">{{ t.date }}</p>
                                    <p class="text-sm text-ink-700">{{ t.time }}</p>
                                </div>
                            </div>
                            <div class="flex items-start gap-2">
                                <MapPin :size="13" class="text-gray-400 mt-0.5 shrink-0" />
                                <div>
                                    <p class="text-xs text-ink-700">Lokasi</p>
                                    <p class="text-sm text-ink-950">{{ t.venue }}</p>
                                </div>
                            </div>

                            <div class="flex gap-2 pt-2">
                                <template v-if="t.pdfReady">
                                    <a :href="`/tickets/${t.id}/pdf`" target="_blank" class="block">
                                        <Button variant="secondary" size="sm">
                                            <Download :size="13" /> Unduh PDF
                                        </Button>
                                    </a>
                                </template>
                                <template v-else>
                                    <div class="flex items-center gap-1.5 text-xs text-gray-400">
                                        <Clock :size="11" /> PDF sedang diproses
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>

                    <!-- Hybrid access -->
                    <div v-if="t.isHybrid && t.status === 'active'" class="border-t border-border p-4">
                        <div class="flex items-center gap-2 mb-3">
                            <Lock :size="13" class="text-brand-700" />
                            <span class="text-sm font-semibold text-ink-950">Akses Event Online</span>
                        </div>
                        <template v-if="!showAccess[t.id]">
                            <Button variant="secondary" size="sm" @click="toggleAccess(t.id)">
                                Tampilkan Link Akses
                            </Button>
                        </template>
                        <template v-else>
                            <div class="space-y-3">
                                <div class="p-3 bg-canvas rounded-lg">
                                    <p class="text-xs text-ink-700 mb-1">Link Meeting</p>
                                    <div class="flex items-center justify-between gap-2">
                                        <p class="text-sm font-medium text-ink-950 truncate">{{ t.meetingLink || '-' }}</p>
                                        <button class="shrink-0 text-ink-700 hover:text-brand-700" title="Salin Link"><Copy :size="13" /></button>
                                    </div>
                                </div>
                                <div class="p-3 bg-canvas rounded-lg">
                                    <p class="text-xs text-ink-700 mb-1">Petunjuk Akses</p>
                                    <p class="text-sm text-ink-950">Masuk menggunakan email yang Anda daftarkan. Ruangan dibuka 15 menit sebelum acara dimulai.</p>
                                </div>
                                <div class="flex items-start gap-2 text-xs text-gray-400">
                                    <Lock :size="11" class="mt-0.5 shrink-0" />
                                    <p>Link ini bersifat pribadi. Jangan bagikan ke orang lain. Email dan PDF tiket tidak memuat link ini.</p>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </Card>

            <div v-if="filteredTickets.length === 0" class="py-16 text-center">
                <QrCode :size="32" class="text-border mx-auto mb-3" />
                <p class="font-medium text-ink-950">Tidak ada tiket</p>
                <p v-if="filter === 'upcoming'" class="text-sm text-ink-700 mt-1">
                    Belum ada tiket aktif. <Link href="/" class="text-brand-700">Temukan event</Link>
                </p>
            </div>
        </div>
    </div>
</template>
