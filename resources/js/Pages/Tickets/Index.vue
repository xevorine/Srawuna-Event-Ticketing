<script setup lang="ts">
import { ref, computed } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { MapPin, Calendar, Clock, Ticket as TicketIcon } from 'lucide-vue-next';

interface Ticket {
    public_id: string;
    ticket_code: string;
    status: string;
    attendee_name: string;
    attendee_email: string;
    issued_at: string;
    ticket_type: {
        name: string;
    } | null;
    event: {
        title: string;
        starts_at: string;
        venue_name: string;
        city: string;
    } | null;
}

const props = defineProps<{
    tickets: Ticket[];
}>();

const activeTab = ref('upcoming');

const now = new Date();

const upcomingTickets = computed(() => {
    return props.tickets.filter(t => {
        if (!t.event?.starts_at) return false;
        return new Date(t.event.starts_at) >= now && t.status !== 'void';
    });
});

const pastTickets = computed(() => {
    return props.tickets.filter(t => {
        if (!t.event?.starts_at) return true;
        return new Date(t.event.starts_at) < now || t.status === 'void';
    });
});

const displayedTickets = computed(() => activeTab.value === 'upcoming' ? upcomingTickets.value : pastTickets.value);

const formatDate = (dateString: string) => {
    if (!dateString) return '';
    return new Date(dateString).toLocaleDateString('id-ID', {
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
</script>

<template>
    <Head title="Tiket Saya" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Tiket Saya</h2>
        </template>

        <div class="py-12">
            <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
                
                <!-- Tabs -->
                <div class="flex space-x-4 border-b border-gray-200 mb-6">
                    <button 
                        @click="activeTab = 'upcoming'"
                        :class="['pb-2 px-1 text-sm font-medium border-b-2', activeTab === 'upcoming' ? 'border-primary-600 text-primary-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300']"
                    >
                        Mendatang ({{ upcomingTickets.length }})
                    </button>
                    <button 
                        @click="activeTab = 'past'"
                        :class="['pb-2 px-1 text-sm font-medium border-b-2', activeTab === 'past' ? 'border-primary-600 text-primary-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300']"
                    >
                        Riwayat ({{ pastTickets.length }})
                    </button>
                </div>

                <!-- Tickets List -->
                <div v-if="displayedTickets.length === 0" class="text-center py-12 bg-white rounded-lg border border-gray-200">
                    <TicketIcon class="mx-auto h-12 w-12 text-gray-400 mb-3" />
                    <h3 class="text-lg font-medium text-gray-900">Belum ada tiket</h3>
                    <p class="mt-1 text-sm text-gray-500">Anda belum memiliki tiket di kategori ini.</p>
                    <Link :href="route('catalog.index')" class="mt-4 inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-primary-600 hover:bg-primary-700">
                        Cari Event
                    </Link>
                </div>

                <div v-else class="space-y-4">
                    <Link 
                        v-for="ticket in displayedTickets" 
                        :key="ticket.public_id"
                        :href="route('tickets.show', ticket.public_id)"
                        class="block bg-white border border-gray-200 rounded-xl overflow-hidden hover:shadow-md transition-shadow"
                    >
                        <div class="p-6 flex flex-col md:flex-row md:items-center justify-between gap-4">
                            <div class="space-y-3 flex-1">
                                <div>
                                    <h3 class="text-lg font-bold text-gray-900 line-clamp-1">
                                        {{ ticket.event?.title || 'Unknown Event' }}
                                    </h3>
                                    <p class="text-sm text-primary-600 font-medium">
                                        {{ ticket.ticket_type?.name }}
                                    </p>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-2 text-sm text-gray-600">
                                    <div class="flex items-center gap-2" v-if="ticket.event?.starts_at">
                                        <Calendar class="w-4 h-4 text-gray-400" />
                                        <span>{{ formatDate(ticket.event.starts_at) }}</span>
                                    </div>
                                    <div class="flex items-center gap-2" v-if="ticket.event?.starts_at">
                                        <Clock class="w-4 h-4 text-gray-400" />
                                        <span>{{ formatTime(ticket.event.starts_at) }}</span>
                                    </div>
                                    <div class="flex items-center gap-2" v-if="ticket.event?.venue_name">
                                        <MapPin class="w-4 h-4 text-gray-400" />
                                        <span class="line-clamp-1">{{ ticket.event.venue_name }} <template v-if="ticket.event.city">- {{ ticket.event.city }}</template></span>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="flex md:flex-col items-center md:items-end justify-between md:justify-center gap-3 border-t md:border-t-0 md:border-l border-gray-100 pt-4 md:pt-0 md:pl-6 shrink-0">
                                <div class="text-sm">
                                    <span v-if="ticket.status === 'valid'" class="inline-flex items-center px-2.5 py-0.5 rounded-full font-medium bg-green-100 text-green-800">
                                        Valid
                                    </span>
                                    <span v-else-if="ticket.status === 'used'" class="inline-flex items-center px-2.5 py-0.5 rounded-full font-medium bg-gray-100 text-gray-800">
                                        Sudah Dipakai
                                    </span>
                                    <span v-else-if="ticket.status === 'void'" class="inline-flex items-center px-2.5 py-0.5 rounded-full font-medium bg-red-100 text-red-800">
                                        Void
                                    </span>
                                    <span v-else class="inline-flex items-center px-2.5 py-0.5 rounded-full font-medium bg-gray-100 text-gray-800">
                                        {{ ticket.status }}
                                    </span>
                                </div>
                                <div class="text-sm font-medium text-primary-600 hover:text-primary-700">
                                    Lihat Tiket &rarr;
                                </div>
                            </div>
                        </div>
                    </Link>
                </div>
                
            </div>
        </div>
    </AuthenticatedLayout>
</template>
