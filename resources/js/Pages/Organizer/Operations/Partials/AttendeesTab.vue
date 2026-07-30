<script setup lang="ts">
import { router } from '@inertiajs/vue3';
import { Search, Mail, AlertCircle } from 'lucide-vue-next';

const props = defineProps<{
    attendees?: any;
}>();
</script>

<template>
    <div>
        <div class="flex flex-col sm:flex-row sm:items-center justify-between mb-6 gap-4">
            <h3 class="text-lg font-medium text-gray-900">Daftar Peserta (Pemegang Tiket)</h3>
            
            <div class="relative max-w-sm w-full">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <Search class="h-4 w-4 text-gray-400" />
                </div>
                <input
                    type="text"
                    placeholder="Cari Nama atau Email..."
                    class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-md leading-5 bg-white placeholder-gray-500 focus:outline-none focus:placeholder-gray-400 focus:ring-1 focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm transition duration-150 ease-in-out"
                />
            </div>
        </div>
        
        <div v-if="attendees" class="overflow-x-auto border border-gray-200 sm:rounded-lg">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Peserta</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tipe Tiket</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Order ID</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <tr v-for="attendee in attendees.data" :key="attendee.id" class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900">{{ attendee.name }}</div>
                            <div class="text-xs text-gray-500 flex items-center gap-1 mt-1">
                                <Mail class="w-3 h-3" /> {{ attendee.email }}
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                                {{ attendee.ticket_type?.name }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ attendee.order?.public_id }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span :class="{
                                'px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full': true,
                                'bg-gray-100 text-gray-800': attendee.status === 'Registered',
                                'bg-green-100 text-green-800': attendee.status === 'CheckedIn',
                            }">
                                {{ attendee.status === 'CheckedIn' ? 'Hadir' : 'Terdaftar' }}
                            </span>
                        </td>
                    </tr>
                </tbody>
            </table>
            
            <!-- Pagination -->
            <div v-if="attendees.data.length > 0" class="bg-white px-4 py-3 border-t border-gray-200 sm:px-6 flex items-center justify-between">
                <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
                    <div>
                        <p class="text-sm text-gray-700">
                            Menampilkan <span class="font-medium">{{ attendees.from }}</span> sampai <span class="font-medium">{{ attendees.to }}</span> dari <span class="font-medium">{{ attendees.total }}</span> hasil
                        </p>
                    </div>
                    <div>
                        <nav class="relative z-0 inline-flex rounded-md shadow-sm -space-x-px" aria-label="Pagination">
                            <button
                                v-for="(link, index) in attendees.links"
                                :key="index"
                                @click="link.url && router.visit(link.url, { preserveScroll: true })"
                                :disabled="!link.url"
                                :class="[
                                    link.active ? 'z-10 bg-indigo-50 border-indigo-500 text-indigo-600' : 'bg-white border-gray-300 text-gray-500 hover:bg-gray-50',
                                    'relative inline-flex items-center px-4 py-2 border text-sm font-medium disabled:opacity-50',
                                    index === 0 ? 'rounded-l-md' : '',
                                    index === attendees.links.length - 1 ? 'rounded-r-md' : ''
                                ]"
                                v-html="link.label"
                            />
                        </nav>
                    </div>
                </div>
            </div>

            <div v-if="attendees.data.length === 0" class="text-center py-12 text-gray-500 flex flex-col items-center">
                <AlertCircle class="w-12 h-12 text-gray-300 mb-3" />
                <p>Belum ada peserta untuk event ini.</p>
            </div>
        </div>
        <div v-else class="text-gray-500 py-4 text-center">
            Memuat peserta...
        </div>
    </div>
</template>
