<script setup>
import { Link, usePage } from '@inertiajs/vue3';
import { LayoutDashboard, CalendarDays, Users, Settings, ChevronRight, Plus } from 'lucide-vue-next';
import { ref } from 'vue';

const page = usePage();
const eventsOpen = ref(true);

const isActive = (path) => {
    return page.url === path || page.url.startsWith(path + '/');
};
</script>

<template>
    <aside class="w-56 shrink-0 border-r border-border bg-white h-full flex flex-col">
        <div class="h-14 px-4 flex items-center border-b border-border">
            <Link href="/" class="font-semibold text-brand-700 text-base">Srawuna</Link>
            <span class="ml-2 text-[10px] bg-canvas text-ink-700 border border-border px-1.5 py-0.5 rounded font-medium">Organizer</span>
        </div>
        
        <div class="px-3 py-2 text-xs font-medium text-gray-400 uppercase tracking-wide border-b border-border">
            Yayasan Seni Nusantara
        </div>
        
        <nav class="flex-1 overflow-y-auto py-2 px-2 flex flex-col gap-0.5">
            <Link href="/organizer/dashboard" class="flex items-center gap-2.5 px-2.5 py-2 rounded-md text-sm transition-colors"
                :class="isActive('/organizer/dashboard') ? 'bg-canvas text-brand-700 font-medium' : 'text-ink-700 hover:bg-canvas'">
                <LayoutDashboard :size="15" />
                Dashboard
            </Link>

            <div>
                <button @click="eventsOpen = !eventsOpen" class="w-full flex items-center gap-2.5 px-2.5 py-2 rounded-md text-sm transition-colors"
                    :class="isActive('/organizer/events') ? 'text-brand-700 font-medium' : 'text-ink-700 hover:bg-canvas'">
                    <CalendarDays :size="15" />
                    <span class="flex-1 text-left">Event</span>
                    <ChevronRight :size="13" class="transition-transform" :class="{ 'rotate-90': eventsOpen }" />
                </button>
                <div v-if="eventsOpen" class="ml-6 mt-0.5 flex flex-col gap-0.5">
                    <Link href="/organizer/events" class="px-2.5 py-1.5 rounded-md text-sm transition-colors"
                        :class="page.url === '/organizer/events' ? 'bg-canvas text-brand-700 font-medium' : 'text-ink-700 hover:bg-canvas'">
                        Semua Event
                    </Link>
                    <Link href="/organizer/events/create" class="flex items-center gap-1.5 px-2.5 py-1.5 rounded-md text-sm transition-colors"
                        :class="isActive('/organizer/events/create') ? 'bg-canvas text-brand-700 font-medium' : 'text-ink-700 hover:bg-canvas'">
                        <Plus :size="12" />
                        Buat Event
                    </Link>
                </div>
            </div>

            <Link href="/organizer/team" class="flex items-center gap-2.5 px-2.5 py-2 rounded-md text-sm transition-colors"
                :class="isActive('/organizer/team') ? 'bg-canvas text-brand-700 font-medium' : 'text-ink-700 hover:bg-canvas'">
                <Users :size="15" />
                Tim
            </Link>
            
            <Link href="/organizer/settings" class="flex items-center gap-2.5 px-2.5 py-2 rounded-md text-sm transition-colors"
                :class="isActive('/organizer/settings') ? 'bg-canvas text-brand-700 font-medium' : 'text-ink-700 hover:bg-canvas'">
                <Settings :size="15" />
                Pengaturan
            </Link>
        </nav>
        
        <div class="p-3 border-t border-border">
            <Link href="/" class="text-xs text-ink-700 hover:text-brand-700">← Lihat sebagai Peserta</Link>
        </div>
    </aside>
</template>
