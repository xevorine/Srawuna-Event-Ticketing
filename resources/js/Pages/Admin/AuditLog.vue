<script setup>
import { Head, router, Link } from '@inertiajs/vue3';
import { Search } from 'lucide-vue-next';
import { ref, watch } from 'vue';
import { debounce } from 'lodash';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import Card from '@/Components/ui/Card.vue';

defineOptions({ layout: AdminLayout });

const props = defineProps({
    logs: Object,
    filters: Object
});

const search = ref(props.filters.search || '');

watch(search, debounce((value) => {
    router.get('/admin/audit', { search: value }, {
        preserveState: true,
        preserveScroll: true,
        replace: true
    });
}, 300));
</script>

<template>
    <Head title="Audit Log (Admin)" />

    <div class="p-6 w-full">
        <h1 class="text-lg font-semibold text-ink-950 mb-6">Audit Log</h1>

        <div class="flex gap-3 mb-5">
            <div class="relative flex-1 max-w-sm">
                <Search :size="14" class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400" />
                <input v-model="search" placeholder="Cari action, subjek, aktor..." class="w-full pl-9 pr-3 py-2 text-sm border border-border rounded-lg bg-white focus:outline-2 focus:outline-brand-700" />
            </div>
        </div>

        <Card>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-border">
                            <th v-for="h in ['Action', 'Subjek', 'Aktor', 'Waktu', 'Alasan', 'Data Berubah']" :key="h" class="text-left px-4 py-3 text-xs font-medium text-gray-400 uppercase tracking-wide">
                                {{ h }}
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="(log, i) in logs.data" :key="log.id" class="hover:bg-canvas transition-colors" :class="{ 'border-b border-border': i < logs.data.length - 1 }">
                            <td class="px-4 py-3 font-mono text-xs text-brand-700">{{ log.action }}</td>
                            <td class="px-4 py-3 text-ink-950 max-w-xs truncate">{{ log.subject_type }} #{{ log.subject_id }}</td>
                            <td class="px-4 py-3 text-ink-700">
                                <div>{{ log.actor }}</div>
                                <div class="text-xs text-gray-500">{{ log.actor_email }}</div>
                            </td>
                            <td class="px-4 py-3 text-ink-700 whitespace-nowrap text-xs">{{ log.created_at }}</td>
                            <td class="px-4 py-3 text-ink-700 max-w-xs truncate text-xs">{{ log.reason }}</td>
                            <td class="px-4 py-3">
                                <div class="flex flex-col gap-1 text-xs">
                                    <div v-if="log.old_values && Object.keys(log.old_values).length > 0" class="flex gap-1">
                                        <span class="text-gray-400">Old:</span>
                                        <span class="px-1.5 py-0.5 bg-red-50 text-red-700 rounded font-mono truncate max-w-[150px]">{{ JSON.stringify(log.old_values) }}</span>
                                    </div>
                                    <div v-if="log.new_values && Object.keys(log.new_values).length > 0" class="flex gap-1">
                                        <span class="text-gray-400">New:</span>
                                        <span class="px-1.5 py-0.5 bg-teal-50 text-teal-700 rounded font-mono truncate max-w-[150px]">{{ JSON.stringify(log.new_values) }}</span>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr v-if="logs.data.length === 0">
                            <td colspan="6" class="px-4 py-8 text-center text-gray-500">Tidak ada log yang ditemukan.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            
            <div class="px-4 py-3 border-t border-border flex items-center justify-between" v-if="logs.links">
                <div class="flex-1 flex justify-between sm:hidden">
                    <component :is="logs.prev_page_url ? 'Link' : 'span'" :href="logs.prev_page_url || '#'" class="relative inline-flex items-center px-4 py-2 border border-border text-sm font-medium rounded-md text-ink-700 bg-white hover:bg-canvas" :class="{'opacity-50 cursor-not-allowed': !logs.prev_page_url}">
                        Previous
                    </component>
                    <component :is="logs.next_page_url ? 'Link' : 'span'" :href="logs.next_page_url || '#'" class="ml-3 relative inline-flex items-center px-4 py-2 border border-border text-sm font-medium rounded-md text-ink-700 bg-white hover:bg-canvas" :class="{'opacity-50 cursor-not-allowed': !logs.next_page_url}">
                        Next
                    </component>
                </div>
                <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
                    <div>
                        <p class="text-sm text-ink-700">
                            Menampilkan <span class="font-medium">{{ logs.from }}</span> sampai <span class="font-medium">{{ logs.to }}</span> dari <span class="font-medium">{{ logs.total }}</span> hasil
                        </p>
                    </div>
                    <div>
                        <nav class="relative z-0 inline-flex rounded-md shadow-sm -space-x-px" aria-label="Pagination">
                            <template v-for="(link, i) in logs.links" :key="i">
                                <component :is="link.url ? 'Link' : 'span'"
                                    :href="link.url || '#'"
                                    class="relative inline-flex items-center px-4 py-2 border text-sm font-medium"
                                    :class="[
                                        link.active ? 'z-10 bg-brand-50 border-brand-500 text-brand-600' : 'bg-white border-border text-ink-500 hover:bg-canvas',
                                        !link.url ? 'opacity-50 cursor-not-allowed' : '',
                                        i === 0 ? 'rounded-l-md' : '',
                                        i === logs.links.length - 1 ? 'rounded-r-md' : ''
                                    ]"
                                    v-html="link.label">
                                </component>
                            </template>
                        </nav>
                    </div>
                </div>
            </div>
        </Card>
    </div>
</template>
