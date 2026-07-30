<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import PublicLayout from '@/Layouts/PublicLayout.vue';
import TicketSelection from './Partials/TicketSelection.vue';
import Badge from '@/Components/Badge.vue';
import type { Event } from '@/types';
import { computed, ref } from 'vue';

const props = defineProps<{
    event: Event;
}>();

const formattedDate = computed(() => {
    return new Intl.DateTimeFormat('id-ID', {
        weekday: 'long',
        day: 'numeric',
        month: 'long',
        year: 'numeric'
    }).format(new Date(props.event.starts_at));
});

const formattedTime = computed(() => {
    const start = new Intl.DateTimeFormat('id-ID', {
        hour: '2-digit',
        minute: '2-digit'
    }).format(new Date(props.event.starts_at));
    
    const end = new Intl.DateTimeFormat('id-ID', {
        hour: '2-digit',
        minute: '2-digit'
    }).format(new Date(props.event.ends_at));
    
    return `${start} - ${end} ${props.event.timezone}`;
});

const showMobileTickets = ref(false);
</script>

<template>
    <Head :title="event.title" />

    <PublicLayout>
        <!-- Header Banner -->
        <header class="w-full bg-canvas border-b border-border">
            <div class="relative w-full max-w-7xl mx-auto lg:rounded-b-2xl overflow-hidden aspect-video sm:aspect-[21/9]">
                <img 
                    v-if="event.banner_path" 
                    :src="'/storage/' + event.banner_path" 
                    :alt="event.title"
                    class="w-full h-full object-cover"
                />
                <div v-else class="w-full h-full bg-surface flex items-center justify-center">
                    <svg class="h-20 w-20 text-ink-700 opacity-20" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                    </svg>
                </div>
                
                <!-- Overlay Gradient for Readability -->
                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/30 to-transparent flex flex-col justify-end p-6 sm:p-10">
                    <div class="flex gap-2 mb-3">
                        <Badge v-if="event.category" color="canvas" class="text-white bg-white/20 backdrop-blur-md border-transparent">
                            {{ event.category.name }}
                        </Badge>
                        <Badge :color="event.format === 'Online' ? 'teal' : 'warning'" class="border-transparent">
                            {{ event.format }}
                        </Badge>
                    </div>
                    <h1 class="text-3xl sm:text-4xl md:text-5xl font-bold text-white mb-2 leading-tight">
                        {{ event.title }}
                    </h1>
                    <p v-if="event.organization" class="text-white/90 text-lg font-medium flex items-center gap-2">
                        Oleh {{ event.organization.name }}
                    </p>
                </div>
            </div>
        </header>

        <!-- Main Content Layout -->
        <main class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-8 md:py-12 pb-32 lg:pb-12">
            <div class="lg:grid lg:grid-cols-3 lg:gap-8 relative">
                
                <!-- Left Column: Details -->
                <div class="lg:col-span-2 space-y-10">
                    <!-- Date and Location Cards -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="flex items-start p-4 rounded-xl border border-border bg-surface">
                            <div class="p-3 bg-brand-50 text-brand-600 rounded-lg mr-4 shrink-0">
                                <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
                                </svg>
                            </div>
                            <div>
                                <h4 class="font-medium text-ink-950 mb-1">Tanggal & Waktu</h4>
                                <p class="text-ink-700 text-sm">{{ formattedDate }}</p>
                                <p class="text-ink-700 text-sm">{{ formattedTime }}</p>
                            </div>
                        </div>
                        
                        <div class="flex items-start p-4 rounded-xl border border-border bg-surface">
                            <div class="p-3 bg-brand-50 text-brand-600 rounded-lg mr-4 shrink-0">
                                <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                                </svg>
                            </div>
                            <div>
                                <h4 class="font-medium text-ink-950 mb-1">Lokasi</h4>
                                <template v-if="event.format === 'Online'">
                                    <p class="text-ink-700 text-sm">Acara Online</p>
                                    <p class="text-ink-700 text-sm">Tautan akan diberikan setelah pembelian</p>
                                </template>
                                <template v-else>
                                    <p class="text-ink-700 text-sm font-medium">{{ event.venue_name || 'Menyusul' }}</p>
                                    <p class="text-ink-700 text-sm">{{ event.venue_address }}</p>
                                    <p class="text-ink-700 text-sm mt-1" v-if="event.city">{{ event.city }}</p>
                                </template>
                            </div>
                        </div>
                    </div>

                    <!-- Summary -->
                    <div v-if="event.summary" class="space-y-4">
                        <h3 class="text-xl font-bold text-ink-950 mb-4">Ringkasan</h3>
                        <p class="text-ink-900 text-lg leading-relaxed">{{ event.summary }}</p>
                    </div>

                    <!-- Description -->
                    <div v-if="event.description" class="space-y-4">
                        <h3 class="text-xl font-bold text-ink-950 mb-4">Deskripsi</h3>
                        <!-- Note: Since this is user generated, in production we should sanitize it. We assume it's sanitized via HTML Purifier on save. -->
                        <div class="whitespace-pre-line text-ink-700 leading-relaxed" v-html="event.description"></div>
                    </div>

                    <!-- Terms -->
                    <div v-if="event.terms || event.refund_policy" class="bg-canvas border border-border rounded-xl p-6 space-y-6">
                        <div v-if="event.terms">
                            <h3 class="text-lg font-bold text-ink-950 mb-2">Syarat & Ketentuan</h3>
                            <div class="text-sm text-ink-700 whitespace-pre-line" v-html="event.terms"></div>
                        </div>
                        <div v-if="event.refund_policy">
                            <h3 class="text-lg font-bold text-ink-950 mb-2">Kebijakan Pengembalian (Refund)</h3>
                            <div class="text-sm text-ink-700 whitespace-pre-line" v-html="event.refund_policy"></div>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Tickets (Desktop Sticky, Mobile Hidden) -->
                <div class="hidden lg:block lg:col-span-1">
                    <div class="sticky top-24 max-h-[calc(100vh-8rem)]">
                        <TicketSelection :event="event" />
                    </div>
                </div>
            </div>
        </main>
        
        <!-- Mobile Bottom Action Bar -->
        <div class="lg:hidden fixed bottom-0 left-0 right-0 p-4 bg-surface border-t border-border shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.05)] z-40">
            <button 
                @click="showMobileTickets = true"
                class="w-full flex justify-center items-center rounded-md border border-transparent bg-brand-700 px-4 py-3 text-base font-semibold text-white transition-colors hover:bg-brand-600 focus:outline-none focus:ring-2 focus:ring-brand-700 focus:ring-offset-2"
            >
                Pilih Tiket
            </button>
        </div>
        
        <!-- Mobile Ticket Drawer/Modal -->
        <div v-if="showMobileTickets" class="lg:hidden fixed inset-0 z-50 flex flex-col justify-end">
            <div class="absolute inset-0 bg-black/50 backdrop-blur-sm" @click="showMobileTickets = false"></div>
            <div class="relative w-full bg-surface rounded-t-2xl shadow-xl h-[85vh] flex flex-col animate-slide-up">
                <div class="flex justify-between items-center p-4 border-b border-border shrink-0 bg-surface rounded-t-2xl">
                    <h3 class="text-lg font-bold text-ink-950">Pilih Tiket</h3>
                    <button @click="showMobileTickets = false" class="p-2 text-ink-700 hover:text-ink-950 bg-canvas rounded-full">
                        <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
                <div class="flex-1 overflow-hidden relative pb-safe">
                    <TicketSelection :event="event" class="border-0 rounded-none shadow-none h-full" />
                </div>
            </div>
        </div>
    </PublicLayout>
</template>

<style scoped>
.animate-slide-up {
    animation: slideUp 0.3s cubic-bezier(0.16, 1, 0.3, 1);
}
@keyframes slideUp {
    from {
        transform: translateY(100%);
    }
    to {
        transform: translateY(0);
    }
}
.pb-safe {
    padding-bottom: env(safe-area-inset-bottom);
}
</style>
