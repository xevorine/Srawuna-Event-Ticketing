<script setup>
import { ref, computed } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import { Search, Filter, MapPin, Calendar, Tag } from 'lucide-vue-next';
import ParticipantLayout from '@/Layouts/ParticipantLayout.vue';
import StatusBadge from '@/Components/ui/StatusBadge.vue';
import MoneyDisplay from '@/Components/ui/MoneyDisplay.vue';

defineOptions({ layout: ParticipantLayout });

const props = defineProps({
    events: {
        type: Array,
        default: () => []
    }
});

const categories = ["Semua", "Musik", "Workshop", "Seni & Budaya", "Konferensi", "Olahraga"];
const cities = ["Semua Kota", "Solo", "Jakarta", "Bandung", "Surabaya"];

const search = ref('');
const cat = ref('Semua');
const city = ref('Semua Kota');
const sort = ref('tanggal');

const filteredEvents = computed(() => {
    return props.events.filter(e => {
        if (search.value && !e.title.toLowerCase().includes(search.value.toLowerCase())) return false;
        if (cat.value !== "Semua" && e.category !== cat.value) return false;
        if (city.value !== "Semua Kota" && e.city !== city.value) return false;
        return true;
    });
});
</script>

<template>
    <Head title="Temukan Event" />

    <div class="mb-8">
        <h1 class="text-2xl font-semibold text-ink-950 mb-1">Temukan Event</h1>
        <p class="text-ink-700 text-sm">Konser, workshop, festival, dan lebih banyak lagi di kotamu.</p>
    </div>

    <!-- Search + Filters -->
    <div class="bg-white border border-border rounded-lg p-4 mb-6">
        <div class="flex gap-2 mb-4">
            <div class="flex-1 relative">
                <Search :size="15" class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400" />
                <input
                    type="text"
                    placeholder="Cari event..."
                    v-model="search"
                    class="w-full pl-9 pr-3 py-2 text-sm border border-border rounded-lg focus:outline-2 focus:outline-brand-700 bg-white"
                />
            </div>
            <select
                v-model="sort"
                class="px-3 py-2 text-sm border border-border rounded-lg bg-white text-ink-950 focus:outline-2 focus:outline-brand-700"
            >
                <option value="tanggal">Urutkan: Tanggal</option>
                <option value="terbaru">Terbaru</option>
                <option value="populer">Populer</option>
            </select>
        </div>

        <div class="flex flex-wrap gap-2 text-sm">
            <div class="flex items-center gap-1 text-gray-400">
                <Tag :size="12" />
                <span class="text-xs">Kategori:</span>
            </div>
            <button v-for="c in categories" :key="c" @click="cat = c"
                class="px-3 py-1 rounded-full text-xs border transition-colors"
                :class="cat === c ? 'bg-brand-700 text-white border-brand-700' : 'border-border text-ink-700 hover:border-brand-700'">
                {{ c }}
            </button>
            <div class="flex items-center gap-1 text-gray-400 ml-2">
                <MapPin :size="12" />
                <span class="text-xs">Kota:</span>
            </div>
            <button v-for="c in cities" :key="c" @click="city = c"
                class="px-3 py-1 rounded-full text-xs border transition-colors"
                :class="city === c ? 'bg-brand-700 text-white border-brand-700' : 'border-border text-ink-700 hover:border-brand-700'">
                {{ c }}
            </button>
        </div>
    </div>

    <!-- Results count -->
    <p class="text-sm text-ink-700 mb-4">{{ filteredEvents.length }} event ditemukan</p>

    <!-- Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
        <Link v-for="event in filteredEvents" :key="event.id" :href="`/events/${event.slug}`" 
            class="group bg-white border border-border rounded-lg overflow-hidden hover:shadow-sm transition-shadow">
            <div class="aspect-[16/7] bg-canvas overflow-hidden">
                <img
                    :src="event.banner"
                    :alt="event.title"
                    class="w-full h-full object-cover group-hover:scale-[1.02] transition-transform duration-300"
                />
            </div>
            <div class="p-4">
                <div class="flex items-center gap-2 mb-2">
                    <span class="text-xs bg-canvas text-ink-700 border border-border px-2 py-0.5 rounded">{{ event.category }}</span>
                    <StatusBadge :status="event.format" />
                </div>
                <h3 class="font-semibold text-ink-950 text-sm leading-snug mb-1 group-hover:text-brand-700 transition-colors">{{ event.title }}</h3>
                <div class="flex flex-col gap-1 text-xs text-ink-700">
                    <div class="flex items-center gap-1.5">
                        <Calendar :size="11" class="text-gray-400" />
                        {{ event.date }} &middot; {{ event.time }}
                    </div>
                    <div class="flex items-center gap-1.5">
                        <MapPin :size="11" class="text-gray-400" />
                        {{ event.city }}
                    </div>
                </div>
                <div class="mt-3 pt-3 border-t border-border flex items-center justify-between">
                    <span class="text-xs text-ink-700">{{ event.organizer }}</span>
                    <span class="text-sm font-semibold text-brand-700">
                        <MoneyDisplay :amount="event.startingPrice" />
                    </span>
                </div>
            </div>
        </Link>
    </div>

    <div v-if="filteredEvents.length === 0" class="flex flex-col items-center py-20 gap-3 text-center">
        <Filter :size="32" class="text-border" />
        <p class="font-medium text-ink-950">Tidak ada event yang cocok</p>
        <p class="text-sm text-ink-700">Coba ubah filter atau kata kunci pencarian.</p>
    </div>
</template>
