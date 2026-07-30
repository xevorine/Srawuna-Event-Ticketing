<script setup lang="ts">
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';
import MoneyDisplay from '@/Components/MoneyDisplay.vue';
import Badge from '@/Components/Badge.vue';
import type { Event } from '@/types';

const props = defineProps<{
    event: Event;
}>();

const formattedDate = computed(() => {
    return new Intl.DateTimeFormat('id-ID', {
        weekday: 'short',
        day: 'numeric',
        month: 'short',
        year: 'numeric'
    }).format(new Date(props.event.starts_at));
});
</script>

<template>
    <Link 
        :href="route('catalog.show', event.slug)"
        class="group flex flex-col overflow-hidden rounded-lg border border-border bg-surface shadow-sm transition-all hover:shadow-md"
    >
        <div class="relative aspect-[16/9] w-full overflow-hidden bg-canvas">
            <img 
                v-if="event.banner_path" 
                :src="'/storage/' + event.banner_path" 
                :alt="event.title"
                class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-105"
            />
            <div v-else class="flex h-full w-full items-center justify-center text-ink-700">
                <svg class="h-10 w-10 opacity-20" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                </svg>
            </div>
            
            <div class="absolute left-3 top-3">
                <Badge :color="event.format === 'Online' ? 'teal' : (event.format === 'Hybrid' ? 'warning' : 'canvas')">
                    {{ event.format }}
                </Badge>
            </div>
        </div>
        
        <div class="flex flex-1 flex-col p-4">
            <h3 class="line-clamp-2 text-lg font-semibold text-ink-950 group-hover:text-brand-600 transition-colors">
                {{ event.title }}
            </h3>
            
            <div class="mt-2 text-sm text-ink-700 space-y-1">
                <div class="flex items-center gap-1.5">
                    <svg class="h-4 w-4 shrink-0 text-ink-700 opacity-70" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
                    </svg>
                    <span>{{ formattedDate }}</span>
                </div>
                
                <div class="flex items-center gap-1.5">
                    <svg class="h-4 w-4 shrink-0 text-ink-700 opacity-70" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                      <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                    </svg>
                    <span class="truncate">{{ event.format === 'Online' ? 'Online Event' : (event.city || 'Lokasi tidak ditentukan') }}</span>
                </div>
            </div>
            
            <div class="mt-4 flex items-center justify-between border-t border-border pt-4">
                <div class="flex flex-col">
                    <span class="text-xs text-ink-700">Mulai dari</span>
                    <div class="font-semibold text-ink-950">
                        <span v-if="!event.ticketTypes || event.ticketTypes.length === 0" class="text-sm text-ink-700 font-normal">Informasi tiket belum tersedia</span>
                        <template v-else>
                            <MoneyDisplay 
                                v-if="Math.min(...event.ticketTypes.map(t => t.price)) > 0"
                                :amount="Math.min(...event.ticketTypes.map(t => t.price))" 
                            />
                            <span v-else class="text-teal-600">Gratis</span>
                        </template>
                    </div>
                </div>
            </div>
        </div>
    </Link>
</template>
