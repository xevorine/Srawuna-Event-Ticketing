<script setup lang="ts">
import { ref, computed } from 'vue';
import { Head, router, Deferred } from '@inertiajs/vue3';
import OrgLayout from '@/Layouts/OrgLayout.vue';
import SummaryTab from './Partials/SummaryTab.vue';
import TicketsTab from './Partials/TicketsTab.vue';
import OrdersTab from './Partials/OrdersTab.vue';
import AttendeesTab from './Partials/AttendeesTab.vue';
import CheckinMonitorTab from './Partials/CheckinMonitorTab.vue';
import { ChevronLeft } from 'lucide-vue-next';

const props = defineProps<{
    event: any;
    currentTab: string;
    summary?: any;
    orders?: any;
    attendees?: any;
    ticketTypes?: any;
    recentCheckins?: any;
}>();

const tabs = [
    { id: 'summary', name: 'Ringkasan' },
    { id: 'tickets', name: 'Tiket' },
    { id: 'orders', name: 'Pesanan' },
    { id: 'attendees', name: 'Peserta' },
    { id: 'checkin_monitor', name: 'Monitor Check-in' },
    { id: 'reports', name: 'Laporan' },
];

const activeTab = ref(props.currentTab || 'summary');

const switchTab = (tabId: string) => {
    activeTab.value = tabId;
    router.get(
        route('organizer.events.operations', props.event.public_id),
        { tab: tabId },
        { preserveState: true, preserveScroll: true, replace: true }
    );
};
</script>

<template>
    <Head :title="`${event.title} - Operasi Event`" />

    <OrgLayout>
        <template #header>
            <div class="flex items-center gap-4">
                <button
                    @click="router.visit(route('organizer.events.index'))"
                    class="p-2 hover:bg-gray-100 rounded-full transition-colors"
                    aria-label="Kembali"
                >
                    <ChevronLeft class="w-5 h-5 text-gray-600" />
                </button>
                <div>
                    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                        Operasi Event: {{ event.title }}
                    </h2>
                    <p class="text-sm text-gray-500 mt-1">{{ event.organization.name }}</p>
                </div>
            </div>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <!-- Navigation Tabs -->
                <div class="mb-6 border-b border-gray-200">
                    <nav class="-mb-px flex space-x-8 overflow-x-auto" aria-label="Tabs">
                        <button
                            v-for="tab in tabs"
                            :key="tab.id"
                            @click="switchTab(tab.id)"
                            :class="[
                                activeTab === tab.id
                                    ? 'border-indigo-500 text-indigo-600'
                                    : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300',
                                'whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm transition-colors'
                            ]"
                        >
                            {{ tab.name }}
                        </button>
                    </nav>
                </div>

                <!-- Tab Contents -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-100">
                    <div class="p-6">
                        <!-- Summary Tab -->
                        <div v-if="activeTab === 'summary'">
                            <Deferred data="summary">
                                <template #fallback>
                                    <div class="animate-pulse flex space-x-4">
                                        <div class="flex-1 space-y-6 py-1">
                                            <div class="h-24 bg-gray-200 rounded"></div>
                                        </div>
                                    </div>
                                </template>
                                <SummaryTab :stats="summary" />
                            </Deferred>
                        </div>

                        <!-- Tickets Tab -->
                        <div v-else-if="activeTab === 'tickets'">
                            <Deferred data="ticketTypes">
                                <template #fallback>
                                    <div class="flex justify-center py-12"><div class="animate-spin rounded-full h-8 w-8 border-b-2 border-indigo-600"></div></div>
                                </template>
                                <TicketsTab :ticketTypes="ticketTypes" />
                            </Deferred>
                        </div>

                        <!-- Orders Tab -->
                        <div v-else-if="activeTab === 'orders'">
                            <Deferred data="orders">
                                <template #fallback>
                                    <div class="flex justify-center py-12"><div class="animate-spin rounded-full h-8 w-8 border-b-2 border-indigo-600"></div></div>
                                </template>
                                <OrdersTab :event="event" :orders="orders" />
                            </Deferred>
                        </div>

                        <!-- Attendees Tab -->
                        <div v-else-if="activeTab === 'attendees'">
                            <Deferred data="attendees">
                                <template #fallback>
                                    <div class="flex justify-center py-12"><div class="animate-spin rounded-full h-8 w-8 border-b-2 border-indigo-600"></div></div>
                                </template>
                                <AttendeesTab :attendees="attendees" />
                            </Deferred>
                        </div>

                        <!-- Check-in Monitor Tab -->
                        <div v-else-if="activeTab === 'checkin_monitor'">
                            <Deferred data="recentCheckins">
                                <template #fallback>
                                    <div class="flex justify-center py-12"><div class="animate-spin rounded-full h-8 w-8 border-b-2 border-indigo-600"></div></div>
                                </template>
                                <CheckinMonitorTab :checkins="recentCheckins" />
                            </Deferred>
                        </div>

                        <!-- Reports Tab (Stub) -->
                        <div v-else-if="activeTab === 'reports'">
                            <div class="text-center py-12">
                                <h3 class="text-lg font-medium text-gray-900 mb-2">Laporan & Ekspor</h3>
                                <p class="text-gray-500 mb-6">Fitur ekspor laporan sedang dalam pengembangan dan akan tersedia di update berikutnya.</p>
                                <button disabled class="inline-flex items-center px-4 py-2 bg-gray-300 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest cursor-not-allowed">
                                    Unduh Laporan Penjualan (Segera)
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </OrgLayout>
</template>
