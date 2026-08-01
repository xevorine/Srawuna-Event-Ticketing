<script setup>
import { Link, usePage } from '@inertiajs/vue3';
import {
  LayoutDashboard, CheckSquare, Calendar, Tag, CreditCard,
  RefreshCw, Users, Settings, FileText, Activity
} from 'lucide-vue-next';
import { computed } from 'vue';

const page = usePage();

const links = [
  { to: "/admin", label: "Overview", icon: LayoutDashboard, exact: true },
  { to: "/admin/organizers", label: "Verifikasi Organizer", icon: CheckSquare },
  { to: "/admin/events", label: "Moderasi Event", icon: Calendar },
  { to: "/admin/categories", label: "Kategori Event", icon: Tag },
  { to: "/admin/transactions", label: "Transaksi", icon: CreditCard },
  { to: "/admin/refunds", label: "Refund", icon: RefreshCw },
  { to: "/admin/users", label: "Pengguna", icon: Users },
  { to: "/admin/settings", label: "Pengaturan Platform", icon: Settings },
  { to: "/admin/audit", label: "Audit Log", icon: FileText },
  { to: "/admin/health", label: "System Health", icon: Activity },
];

const isActive = (to, exact) => {
  if (exact) return page.url === to;
  return page.url === to || page.url.startsWith(to + '/');
};
</script>

<template>
  <aside class="w-52 shrink-0 border-r border-border bg-white h-full flex flex-col">
    <div class="h-14 px-4 flex items-center border-b border-border">
      <Link href="/" class="font-semibold text-brand-700 text-base">Srawuna</Link>
      <span class="ml-2 text-[10px] bg-red-50 text-red-700 border border-red-200 px-1.5 py-0.5 rounded font-medium">Admin</span>
    </div>
    <nav class="flex-1 overflow-y-auto py-2 px-2 flex flex-col gap-0.5">
      <Link 
        v-for="{ to, label, icon: Icon, exact } in links" 
        :key="to" 
        :href="to" 
        class="flex items-center gap-2.5 px-2.5 py-1.5 rounded-md text-sm transition-colors"
        :class="isActive(to, exact) ? 'bg-canvas text-brand-700 font-medium' : 'text-ink-700 hover:bg-canvas'"
      >
        <component :is="Icon" :size="14" />
        {{ label }}
      </Link>
    </nav>
    <div class="p-3 border-t border-border">
      <Link href="/" class="text-xs text-ink-700 hover:text-brand-700">&larr; Portal Peserta</Link>
    </div>
  </aside>
</template>
