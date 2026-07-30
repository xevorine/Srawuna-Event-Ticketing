<script setup>
import { Head } from '@inertiajs/vue3';
import { Search } from 'lucide-vue-next';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import Card from '@/Components/ui/Card.vue';

defineOptions({ layout: AdminLayout });

const logs = [
    { action: "refund.processed", subject: "Refund ref-003", org: "Indonesia Tech Association", actor: "admin@srawuna.id", time: "30 Jul 2026 08:45", reason: "Permintaan admin", before: "requested", after: "succeeded" },
    { action: "commission.updated", subject: "Platform default commission", org: "—", actor: "admin@srawuna.id", time: "29 Jul 2026 16:22", reason: "Penyesuaian rate Q3 2026", before: "4%", after: "5%" },
    { action: "org.approved", subject: "Indonesia Tech Association", org: "Indonesia Tech Association", actor: "admin@srawuna.id", time: "28 Jul 2026 11:05", reason: "Dokumen lengkap dan valid", before: "pending", after: "approved" },
    { action: "event.published", subject: "Tech Summit Indonesia 2026", org: "Indonesia Tech Association", actor: "admin@srawuna.id", time: "28 Jul 2026 10:50", reason: "Semua checklist terpenuhi", before: "pending_review", after: "published" },
    { action: "qr.rotated", subject: "TKT-ABC1-23XY", org: "Yayasan Seni Nusantara", actor: "admin@srawuna.id", time: "25 Jul 2026 14:30", reason: "Permintaan pengguna", before: "version 1", after: "version 2" },
];
</script>

<template>
    <Head title="Audit Log (Admin)" />

    <div class="p-6 max-w-6xl">
        <h1 class="text-lg font-semibold text-ink-950 mb-6">Audit Log</h1>

        <div class="flex gap-3 mb-5">
            <div class="relative flex-1 max-w-sm">
                <Search :size="14" class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400" />
                <input placeholder="Cari action, subjek, aktor..." class="w-full pl-9 pr-3 py-2 text-sm border border-border rounded-lg bg-white focus:outline-2 focus:outline-brand-700" />
            </div>
            <select class="text-sm border border-border rounded-lg px-3 py-2 bg-white focus:outline-brand-700">
                <option>Semua Action</option>
                <option>refund.*</option>
                <option>commission.*</option>
                <option>org.*</option>
                <option>event.*</option>
                <option>qr.*</option>
            </select>
            <select class="text-sm border border-border rounded-lg px-3 py-2 bg-white focus:outline-brand-700">
                <option>30 hari terakhir</option>
                <option>7 hari terakhir</option>
                <option>Hari ini</option>
            </select>
        </div>

        <Card>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-border">
                            <th v-for="h in ['Action', 'Subjek', 'Organisasi', 'Aktor', 'Waktu', 'Alasan', 'Perubahan']" :key="h" class="text-left px-4 py-3 text-xs font-medium text-gray-400 uppercase tracking-wide">
                                {{ h }}
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="(log, i) in logs" :key="i" class="hover:bg-canvas transition-colors" :class="{ 'border-b border-border': i < logs.length - 1 }">
                            <td class="px-4 py-3 font-mono text-xs text-brand-700">{{ log.action }}</td>
                            <td class="px-4 py-3 text-ink-950 max-w-xs truncate">{{ log.subject }}</td>
                            <td class="px-4 py-3 text-ink-700 max-w-xs truncate">{{ log.org }}</td>
                            <td class="px-4 py-3 text-ink-700">{{ log.actor }}</td>
                            <td class="px-4 py-3 text-ink-700 whitespace-nowrap text-xs">{{ log.time }}</td>
                            <td class="px-4 py-3 text-ink-700 max-w-xs truncate text-xs">{{ log.reason }}</td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-1.5 text-xs">
                                    <span class="px-1.5 py-0.5 bg-red-50 text-red-700 rounded font-mono">{{ log.before }}</span>
                                    <span class="text-gray-400">&rarr;</span>
                                    <span class="px-1.5 py-0.5 bg-teal-50 text-teal-700 rounded font-mono">{{ log.after }}</span>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </Card>
    </div>
</template>
