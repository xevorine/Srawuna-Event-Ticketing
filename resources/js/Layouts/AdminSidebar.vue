<script setup>
import { Link, usePage } from '@inertiajs/vue3';
import {
  LayoutDashboard, CheckSquare, Calendar, Tag, CreditCard,
  RefreshCw, Users, Settings, FileText, Activity
} from 'lucide-vue-next';

const page = usePage();

const links = [
    { href: '/admin', label: 'Overview', icon: LayoutDashboard, exact: true },
    { href: '/admin/orgs', label: 'Verifikasi Organizer', icon: CheckSquare },
    { href: '/admin/moderation', label: 'Moderasi Event', icon: Calendar },
    { href: '/admin/categories', label: 'Kategori Event', icon: Tag },
    { href: '/admin/transactions', label: 'Transaksi', icon: CreditCard },
    { href: '/admin/refunds', label: 'Refund', icon: RefreshCw },
    { href: '/admin/users', label: 'Pengguna', icon: Users },
    { href: '/admin/platform', label: 'Pengaturan Platform', icon: Settings },
    { href: '/admin/audit', label: 'Audit Log', icon: FileText },
    { href: '/admin/health', label: 'System Health', icon: Activity },
];

const isActive = (href, exact) => {
    if (exact) {
        return page.url === href;
    }
    return page.url === href || page.url.startsWith(href + '/');
};
</script>

<template>
    <aside class="w-52 shrink-0 border-r border-border bg-white h-full flex flex-col">
        <div class="h-14 px-4 flex items-center border-b border-border">
            <Link href="/" class="font-semibold text-brand-700 text-base">Srawuna</Link>
            <span class="ml-2 text-[10px] bg-red-50 text-red-700 border border-red-200 px-1.5 py-0.5 rounded font-medium">Admin</span>
        </div>
        
        <nav class="flex-1 overflow-y-auto py-2 px-2 flex flex-col gap-0.5">
            <Link v-for="link in links" :key="link.href" :href="link.href" 
                class="flex items-center gap-2.5 px-2.5 py-1.5 rounded-md text-sm transition-colors"
                :class="isActive(link.href, link.exact) ? 'bg-canvas text-brand-700 font-medium' : 'text-ink-700 hover:bg-canvas'">
                <component :is="link.icon" :size="14" />
                {{ link.label }}
            </Link>
        </nav>
        
        <div class="p-3 border-t border-border">
            <Link href="/" class="text-xs text-ink-700 hover:text-brand-700">← Portal Peserta</Link>
        </div>
    </aside>
</template>
