<script setup>
import { computed } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import { Calendar, MapPin, Users, ChevronRight, Info, Shield } from 'lucide-vue-next';
import ParticipantLayout from '@/Layouts/ParticipantLayout.vue';
import StatusBadge from '@/Components/ui/StatusBadge.vue';
import MoneyDisplay from '@/Components/ui/MoneyDisplay.vue';
import Button from '@/Components/ui/Button.vue';

defineOptions({ layout: ParticipantLayout });

const props = defineProps({
    event: Object,
});

const ticketsSold = computed(() => {
    // In real app, calculate from orders. For now, mock it as 25% sold.
    return Math.floor(ticketsCapacity.value * 0.25);
});

const ticketsCapacity = computed(() => {
    if (!props.event?.ticket_types) return 0;
    return props.event.ticket_types.reduce((acc, t) => acc + t.capacity, 0);
});

const startingPrice = computed(() => {
    if (!props.event?.ticket_types || props.event.ticket_types.length === 0) return 0;
    return Math.min(...props.event.ticket_types.map(t => t.price));
});

const formatDate = (dateString) => {
    if (!dateString) return '';
    return new Date(dateString).toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' });
};

const formatTime = (dateString) => {
    if (!dateString) return '';
    return new Date(dateString).toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' }) + ' WIB';
};

const getImageUrl = (path) => {
    if (!path) return 'https://placehold.co/1200x600/f3f4f6/9ca3af?text=No+Image';
    return path.startsWith('http') ? path : `/storage/${path}`;
};
</script>

<template>
    <Head :title="event?.title || 'Detail Event'" />

    <div class="max-w-5xl mx-auto px-4 py-8" v-if="event">
        <!-- Breadcrumb -->
        <nav class="flex items-center gap-1.5 text-sm text-ink-700 mb-6">
            <Link href="/" class="hover:text-brand-700">Event</Link>
            <ChevronRight :size="13" />
            <span class="text-ink-950">{{ event.title }}</span>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Main -->
            <div class="lg:col-span-2">
                <div class="aspect-[16/7] bg-canvas rounded-lg overflow-hidden mb-6">
                    <img :src="getImageUrl(event.banner_path)" :alt="event.title" class="w-full h-full object-cover" />
                </div>

                <div class="flex flex-wrap items-center gap-2 mb-3">
                    <span class="text-xs bg-canvas text-ink-700 border border-border px-2 py-0.5 rounded">{{ event.category?.name }}</span>
                    <StatusBadge :status="event.format" />
                </div>

                <h1 class="text-2xl font-semibold text-ink-950 mb-4">{{ event.title }}</h1>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-6">
                    <div class="flex items-start gap-3 p-3 bg-canvas rounded-lg">
                        <Calendar :size="16" class="text-brand-700 mt-0.5 shrink-0" />
                        <div>
                            <p class="text-xs text-ink-700 mb-0.5">Tanggal & Waktu</p>
                            <p class="text-sm font-medium text-ink-950">{{ formatDate(event.starts_at) }}</p>
                            <p class="text-sm text-ink-700">{{ formatTime(event.starts_at) }} &ndash; {{ formatTime(event.ends_at) }}</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3 p-3 bg-canvas rounded-lg">
                        <MapPin :size="16" class="text-brand-700 mt-0.5 shrink-0" />
                        <div>
                            <p class="text-xs text-ink-700 mb-0.5">Lokasi</p>
                            <p class="text-sm font-medium text-ink-950">{{ event.venue_name }}</p>
                            <p class="text-sm text-ink-700">{{ event.city }}</p>
                        </div>
                    </div>
                </div>

                <!-- Organizer -->
                <div class="flex items-center gap-3 mb-6 p-3 border border-border rounded-lg">
                    <div class="w-8 h-8 bg-brand-700 rounded-full flex items-center justify-center text-white text-xs font-bold">
                        {{ event.organization?.name ? event.organization.name[0] : 'O' }}
                    </div>
                    <div>
                        <p class="text-xs text-ink-700">Diselenggarakan oleh</p>
                        <p class="text-sm font-medium text-ink-950">{{ event.organization?.name }}</p>
                    </div>
                </div>

                <!-- About -->
                <section class="mb-6">
                    <h2 class="text-base font-semibold text-ink-950 mb-2">Tentang Event</h2>
                    <p class="text-sm text-ink-700 leading-relaxed">{{ event.description }}</p>
                </section>

                <div v-if="event.format === 'hybrid'" class="mb-6 p-4 bg-purple-50 border border-purple-200 rounded-lg flex gap-3">
                    <Info :size="15" class="text-purple-600 shrink-0 mt-0.5" />
                    <p class="text-sm text-purple-800">Event ini tersedia secara online. Link akses online tersedia di Ticket Wallet setelah pembelian berhasil.</p>
                </div>

                <!-- Terms -->
                <section class="mb-6">
                    <h2 class="text-base font-semibold text-ink-950 mb-2 flex items-center gap-2">
                        <Shield :size="15" class="text-ink-700" />
                        Syarat & Ketentuan
                    </h2>
                    <p class="text-sm text-ink-700 leading-relaxed">{{ event.terms }}</p>
                </section>

                <section>
                    <h2 class="text-base font-semibold text-ink-950 mb-2">Kebijakan Refund</h2>
                    <p class="text-sm text-ink-700 leading-relaxed">{{ event.refund_policy }}</p>
                </section>
            </div>

            <!-- Sidebar -->
            <div class="lg:col-span-1">
                <div class="sticky top-20 bg-white border border-border rounded-lg p-5">
                    <div class="mb-4">
                        <p class="text-xs text-ink-700 mb-0.5">Harga mulai</p>
                        <p class="text-2xl font-bold text-brand-700"><MoneyDisplay :amount="startingPrice" /></p>
                    </div>

                    <div class="mb-4">
                        <div class="flex items-center justify-between text-xs text-ink-700 mb-1.5">
                            <span class="flex items-center gap-1"><Users :size="11" /> {{ ticketsSold }} tiket terjual</span>
                            <span>{{ ticketsCapacity - ticketsSold }} tersisa</span>
                        </div>
                        <div class="h-1.5 bg-canvas rounded-full overflow-hidden">
                            <div class="h-full bg-brand-700 rounded-full transition-all" :style="{ width: `${Math.round((ticketsSold / ticketsCapacity) * 100) || 0}%` }" />
                        </div>
                        <p class="text-xs text-ink-700 mt-1">{{ Math.round((ticketsSold / ticketsCapacity) * 100) || 0 }}% terjual dari {{ ticketsCapacity }} kuota</p>
                    </div>

                    <Link :href="route('events.detail', event.slug) + '/tickets'" class="block">
                        <Button variant="primary" size="lg" class="w-full justify-center">
                            Pilih Tiket
                        </Button>
                    </Link>

                    <p class="text-xs text-center text-ink-700 mt-3">Pemesanan aman & terverifikasi</p>
                </div>
            </div>
        </div>

        <!-- Mobile sticky CTA -->
        <div class="fixed bottom-0 left-0 right-0 p-4 bg-white border-t border-border lg:hidden z-30">
            <div class="flex items-center justify-between mb-2">
                <span class="text-xs text-ink-700">Harga mulai</span>
                <span class="font-bold text-brand-700"><MoneyDisplay :amount="startingPrice" /></span>
            </div>
            <Link :href="route('events.detail', event.slug) + '/tickets'" class="block">
                <Button variant="primary" size="lg" class="w-full justify-center">Pilih Tiket</Button>
            </Link>
        </div>
    </div>
</template>
