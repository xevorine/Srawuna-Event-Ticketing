<script setup lang="ts">
import { ref } from 'vue';
import { Head, Link, usePage } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import StatusBadge from '@/Components/StatusBadge.vue';
import BasicInfo from './Partials/BasicInfo.vue';
import ScheduleVenue from './Partials/ScheduleVenue.vue';
import TicketTypes from './Partials/TicketTypes.vue';
import MediaDescription from './Partials/MediaDescription.vue';
import Policies from './Partials/Policies.vue';
import ReviewPublish from './Partials/ReviewPublish.vue';
import Promotions from './Partials/Promotions.vue';

const props = defineProps<{
    event: any;
    categories: Array<{ id: number; name: string }>;
}>();

const currentTab = ref('basic');

const tabs = [
    { id: 'basic', name: 'Informasi Dasar' },
    { id: 'schedule', name: 'Jadwal & Venue' },
    { id: 'tickets', name: 'Ticket Type' },
    { id: 'media', name: 'Media & Deskripsi' },
    { id: 'promotions', name: 'Promo & Diskon' },
    { id: 'policies', name: 'Kebijakan' },
    { id: 'review', name: 'Review & Publish' },
];

</script>

<template>
    <Head :title="'Edit Event: ' + event.title" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <Link :href="route('organizer.events.index')" class="text-ink-700 hover:text-ink-950">
                        &larr; Kembali
                    </Link>
                    <h2 class="text-xl font-semibold leading-tight text-ink-950 truncate max-w-md">
                        {{ event.title }}
                    </h2>
                    <StatusBadge :status="event.status" />
                </div>
            </div>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-5xl sm:px-6 lg:px-8">
                <!-- Validation Errors / Flash Messages could go here -->
                <div v-if="$page.props.flash?.success" class="mb-4 bg-teal-100 border border-teal-400 text-teal-700 px-4 py-3 rounded relative">
                    {{ $page.props.flash.success }}
                </div>

                <div class="bg-surface shadow sm:rounded-lg flex flex-col md:flex-row">
                    <!-- Sidebar Navigation -->
                    <div class="w-full md:w-1/4 border-b md:border-b-0 md:border-r border-border p-4">
                        <nav class="flex flex-col space-y-1">
                            <button
                                v-for="tab in tabs"
                                :key="tab.id"
                                @click="currentTab = tab.id"
                                :class="[
                                    currentTab === tab.id
                                        ? 'bg-brand-600 text-white'
                                        : 'text-ink-700 hover:bg-canvas',
                                    'px-3 py-2 rounded-md text-sm font-medium text-left transition-colors'
                                ]"
                            >
                                {{ tab.name }}
                            </button>
                        </nav>
                    </div>
                    
                    <!-- Main Content Area -->
                    <div class="w-full md:w-3/4 p-6">
                        <BasicInfo v-if="currentTab === 'basic'" :event="event" :categories="categories" />
                        <ScheduleVenue v-if="currentTab === 'schedule'" :event="event" />
                        <TicketTypes v-if="currentTab === 'tickets'" :event="event" />
                        <MediaDescription v-if="currentTab === 'media'" :event="event" />
                        <Promotions v-if="currentTab === 'promotions'" :event="event" />
                        <Policies v-if="currentTab === 'policies'" :event="event" />
                        <ReviewPublish v-if="currentTab === 'review'" :event="event" />
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
