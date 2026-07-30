<script setup>
import { Link, usePage } from '@inertiajs/vue3';
import { Ticket, ShoppingBag, User, Calendar } from 'lucide-vue-next';

const page = usePage();

const links = [
    { href: '/events', label: 'Event', icon: Calendar },
    { href: '/wallet', label: 'Tiket Saya', icon: Ticket },
    { href: '/orders', label: 'Pesanan', icon: ShoppingBag },
    { href: '/profile', label: 'Profil', icon: User },
];

const isActive = (href) => {
    return page.url.startsWith(href);
};
</script>

<template>
    <header class="bg-white border-b border-border sticky top-0 z-40">
        <div class="max-w-5xl mx-auto px-4 h-14 flex items-center justify-between">
            <Link href="/" class="font-semibold text-brand-700 text-lg tracking-tight">Srawuna</Link>
            
            <nav class="hidden md:flex items-center gap-1">
                <Link v-for="link in links" :key="link.href" :href="link.href"
                    class="px-3 py-1.5 text-sm rounded-lg transition-colors"
                    :class="isActive(link.href) ? 'bg-canvas text-brand-700 font-medium' : 'text-ink-700 hover:bg-canvas'">
                    {{ link.label }}
                </Link>
            </nav>
            
            <!-- Mobile bottom nav -->
            <div class="md:hidden flex items-center gap-4">
                <Link v-for="link in links" :key="link.href" :href="link.href" 
                    class="flex flex-col items-center gap-0.5"
                    :class="isActive(link.href) ? 'text-brand-700' : 'text-ink-700'">
                    <component :is="link.icon" :size="18" />
                    <span class="text-[10px]">{{ link.label }}</span>
                </Link>
            </div>
        </div>
    </header>
</template>
