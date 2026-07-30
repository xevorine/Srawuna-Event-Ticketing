<script setup lang="ts">
import { ref, watch } from 'vue';
import { Head, router, Link } from '@inertiajs/vue3';
import PublicLayout from '@/Layouts/PublicLayout.vue';
import EventCard from '@/Components/EventCard.vue';
import TextInput from '@/Components/TextInput.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import type { Event, Category } from '@/types';
import debounce from 'lodash/debounce';

const props = defineProps<{
    events: {
        data: Event[];
        links: any[];
        current_page: number;
        last_page: number;
    };
    categories: Category[];
    filters: {
        search?: string;
        category?: string;
        city?: string;
        format?: string;
        sort?: string;
    };
}>();

const search = ref(props.filters.search || '');
const category = ref(props.filters.category || '');
const city = ref(props.filters.city || '');
const format = ref(props.filters.format || '');
const sort = ref(props.filters.sort || 'newest');

const applyFilters = debounce(() => {
    router.get(
        route('catalog.index'),
        {
            search: search.value,
            category: category.value,
            city: city.value,
            format: format.value,
            sort: sort.value,
        },
        { preserveState: true, preserveScroll: true, replace: true }
    );
}, 300);

watch([search, category, city, format, sort], () => {
    applyFilters();
});

const resetFilters = () => {
    search.value = '';
    category.value = '';
    city.value = '';
    format.value = '';
    sort.value = 'newest';
};
</script>

<template>
    <Head title="Jelajahi Acara" />

    <PublicLayout>
        <!-- Hero Section -->
        <div class="bg-surface border-b border-border py-12 sm:py-16">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 text-center">
                <h1 class="text-3xl sm:text-5xl font-bold text-ink-950 mb-4">Temukan Acara Menarik</h1>
                <p class="text-lg text-ink-700 max-w-2xl mx-auto">
                    Jelajahi berbagai acara konser, seminar, dan komunitas terbaik di seluruh Indonesia.
                </p>
                <div class="mt-8 max-w-xl mx-auto">
                    <TextInput
                        v-model="search"
                        type="search"
                        placeholder="Cari nama acara..."
                        class="w-full h-12 text-lg shadow-sm"
                    />
                </div>
            </div>
        </div>

        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-10">
            <div class="flex flex-col lg:flex-row gap-8">
                <!-- Filters Sidebar -->
                <aside class="w-full lg:w-64 shrink-0 space-y-6">
                    <div class="bg-surface border border-border rounded-lg p-5">
                        <div class="flex items-center justify-between mb-4">
                            <h2 class="font-semibold text-ink-950">Filter</h2>
                            <button 
                                v-if="search || category || city || format || sort !== 'newest'"
                                @click="resetFilters"
                                class="text-sm text-brand-600 hover:text-brand-700 transition-colors"
                            >
                                Reset
                            </button>
                        </div>
                        
                        <div class="space-y-5">
                            <div>
                                <label class="block text-sm font-medium text-ink-950 mb-1.5">Kategori</label>
                                <select v-model="category" class="w-full rounded-md border-border bg-canvas text-ink-950 focus:border-brand-600 focus:ring-brand-600 sm:text-sm">
                                    <option value="">Semua Kategori</option>
                                    <option v-for="cat in categories" :key="cat.id" :value="cat.id">
                                        {{ cat.name }}
                                    </option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-ink-950 mb-1.5">Format</label>
                                <select v-model="format" class="w-full rounded-md border-border bg-canvas text-ink-950 focus:border-brand-600 focus:ring-brand-600 sm:text-sm">
                                    <option value="">Semua Format</option>
                                    <option value="Offline">Offline</option>
                                    <option value="Online">Online</option>
                                    <option value="Hybrid">Hybrid</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-ink-950 mb-1.5">Urutkan</label>
                                <select v-model="sort" class="w-full rounded-md border-border bg-canvas text-ink-950 focus:border-brand-600 focus:ring-brand-600 sm:text-sm">
                                    <option value="newest">Terbaru Ditambahkan</option>
                                    <option value="closest">Tanggal Terdekat</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </aside>

                <!-- Events Grid -->
                <div class="flex-1">
                    <div v-if="events.data.length === 0" class="flex flex-col items-center justify-center bg-surface border border-border rounded-lg p-12 text-center">
                        <svg class="h-16 w-16 text-ink-700 opacity-50 mb-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 15.75l-2.489-2.489m0 0a3.375 3.375 0 10-4.773-4.773 3.375 3.375 0 004.774 4.774zM21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <h3 class="text-lg font-medium text-ink-950 mb-2">Tidak ada acara yang cocok</h3>
                        <p class="text-ink-700 mb-6">Coba sesuaikan filter atau kata kunci pencarian Anda.</p>
                        <SecondaryButton @click="resetFilters">Reset Filter</SecondaryButton>
                    </div>
                    
                    <div v-else>
                        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-6">
                            <EventCard 
                                v-for="event in events.data" 
                                :key="event.id" 
                                :event="event" 
                            />
                        </div>

                        <!-- Pagination -->
                        <div v-if="events.last_page > 1" class="mt-10 flex justify-center space-x-2">
                            <component
                                :is="link.url ? Link : 'span'"
                                v-for="(link, key) in events.links"
                                :key="key"
                                :href="link.url"
                                v-html="link.label"
                                class="px-4 py-2 rounded-md border text-sm font-medium transition-colors"
                                :class="[
                                    link.active 
                                        ? 'bg-brand-700 text-white border-brand-700' 
                                        : (link.url ? 'bg-surface border-border text-ink-700 hover:bg-canvas' : 'bg-canvas border-transparent text-ink-700 opacity-50 cursor-not-allowed')
                                ]"
                            />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </PublicLayout>
</template>
