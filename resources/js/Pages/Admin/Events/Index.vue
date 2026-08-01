<script setup>
import { ref, computed } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { Check, X, Eye, MapPin, Calendar } from 'lucide-vue-next';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import Card from '@/Components/ui/Card.vue';
import Button from '@/Components/ui/Button.vue';
import StatusBadge from '@/Components/ui/StatusBadge.vue';

defineOptions({ layout: AdminLayout });

const props = defineProps({
    events: Array
});

const checklist = [
    "Organisasi sudah disetujui", 
    "Judul, deskripsi, kategori, banner, venue, dan zona waktu lengkap",
    "Waktu selesai setelah waktu mulai", 
    "Minimal satu jenis tiket aktif",
    "Periode penjualan valid", 
    "Syarat dan kebijakan refund tersedia",
];

const selected = ref(props.events.length > 0 ? props.events[0].id : null);
const dialog = ref(null);
const notes = ref("");

const event = computed(() => props.events.find(e => e.id === selected.value));
const pendingCount = computed(() => props.events.filter(e => e.status === 'pending_review').length);

const submitAction = () => {
    if (!event.value || !dialog.value) return;
    if (dialog.value === 'reject' && !notes.value) return;
    
    router.post(route('admin.events.moderate', event.value.public_id), {
        action: dialog.value,
        notes: notes.value
    }, {
        preserveScroll: true,
        onSuccess: () => {
            dialog.value = null;
            notes.value = "";
        }
    });
};
</script>

<template>
    <Head title="Moderasi Event" />

    <div class="p-6 w-full mx-auto">
        <h1 class="text-lg font-semibold text-ink-950 mb-6">Moderasi Event</h1>
        <div class="grid grid-cols-1 lg:grid-cols-5 gap-6">
            <div class="lg:col-span-2 space-y-2">
                <p class="text-xs text-gray-400 mb-2">{{ pendingCount }} event menunggu review</p>
                <button v-for="e in events" :key="e.id" @click="selected = e.id"
                    class="w-full text-left p-3 rounded-lg border transition-colors"
                    :class="selected === e.id ? 'border-brand-700 bg-red-50' : 'border-border bg-white hover:bg-canvas'">
                    <div class="flex items-start justify-between mb-1">
                        <span class="text-sm font-medium text-ink-950 leading-snug">{{ e.title }}</span>
                        <StatusBadge :status="e.status" />
                    </div>
                    <p class="text-xs text-ink-700">{{ e.organization?.name }}</p>
                    <div class="flex gap-3 mt-1 text-xs text-gray-400">
                        <span class="flex items-center gap-1"><Calendar :size="10" />{{ new Date(e.starts_at).toLocaleDateString() }}</span>
                        <span class="flex items-center gap-1"><MapPin :size="10" />{{ e.city || 'Online' }}</span>
                    </div>
                    <p class="text-xs text-gray-400 mt-0.5" v-if="e.submitted_at">Diajukan: {{ new Date(e.submitted_at).toLocaleDateString() }}</p>
                </button>
                <div v-if="events.length === 0" class="text-center py-4 text-sm text-gray-500">
                    Tidak ada event.
                </div>
            </div>

            <div v-if="event" class="lg:col-span-3 space-y-4">
                <Card class="p-5">
                    <div class="flex items-start justify-between mb-4">
                        <div>
                            <h2 class="font-semibold text-ink-950">{{ event.title }}</h2>
                            <p class="text-sm text-ink-700">{{ event.organization?.name }}</p>
                        </div>
                        <Link :href="route('catalog.show', event.slug)" target="_blank" class="flex items-center gap-1.5 text-xs text-brand-700 border border-brand-700 px-2.5 py-1 rounded-lg hover:bg-red-50">
                            <Eye :size="12" /> Preview
                        </Link>
                    </div>
                    <div class="grid grid-cols-3 gap-3 text-sm mb-4">
                        <div class="p-2.5 bg-canvas rounded"><p class="text-xs text-gray-400">Kategori</p><p class="font-medium text-ink-950">{{ event.category?.name || '-' }}</p></div>
                        <div class="p-2.5 bg-canvas rounded"><p class="text-xs text-gray-400">Tanggal</p><p class="font-medium text-ink-950">{{ new Date(event.starts_at).toLocaleDateString() }}</p></div>
                        <div class="p-2.5 bg-canvas rounded"><p class="text-xs text-gray-400">Lokasi</p><p class="font-medium text-ink-950">{{ event.format === 'online' ? 'Online' : (event.city || '-') }}</p></div>
                    </div>
                    
                    <template v-if="event.status === 'pending_review'">
                        <h3 class="text-xs font-semibold text-ink-700 uppercase tracking-wide mb-2">Publish Checklist</h3>
                        <div class="space-y-1.5 mb-4">
                            <div v-for="(item, i) in checklist" :key="i" class="flex items-center gap-2 text-xs text-teal-700 bg-teal-50 px-2.5 py-1.5 rounded">
                                <Check :size="11" class="text-teal-600 shrink-0" />
                                {{ item }}
                            </div>
                        </div>
                        <div class="flex gap-2">
                            <Button variant="primary" @click="dialog = 'approve'"><Check :size="14" /> Setujui &amp; Terbitkan</Button>
                            <Button variant="secondary" @click="dialog = 'reject'"><X :size="14" /> Tolak</Button>
                        </div>
                    </template>
                    <template v-else>
                        <div class="p-3 bg-canvas rounded-lg text-sm text-center">
                            Event ini memiliki status <strong>{{ event.status }}</strong> dan tidak dalam mode moderasi.
                        </div>
                    </template>
                </Card>
            </div>
        </div>

        <div v-if="dialog" class="fixed inset-0 bg-black/40 flex items-center justify-center z-50 p-4">
            <div class="bg-white rounded-lg p-6 max-w-sm w-full shadow-lg">
                <h3 class="font-semibold text-ink-950 mb-3">
                    {{ dialog === 'approve' ? 'Setujui & Terbitkan Event' : 'Tolak Event' }}
                </h3>
                <div class="flex flex-col gap-1 mb-5">
                    <label class="text-sm font-medium text-ink-950">{{ dialog === 'approve' ? 'Catatan (opsional)' : 'Alasan Penolakan *' }}</label>
                    <textarea rows="3" v-model="notes"
                        class="px-3 py-2 text-sm border border-border rounded-lg resize-none focus:outline-2 focus:outline-brand-700"
                        :placeholder="dialog === 'approve' ? 'Catatan untuk organizer...' : 'Tuliskan alasan penolakan...'" />
                </div>
                <div class="flex gap-3">
                    <Button variant="secondary" class="flex-1 justify-center" @click="dialog = null">Batal</Button>
                    <Button
                        :variant="dialog === 'approve' ? 'primary' : 'danger'"
                        class="flex-1 justify-center"
                        :disabled="dialog === 'reject' && !notes"
                        @click="submitAction"
                    >
                        {{ dialog === 'approve' ? 'Terbitkan' : 'Tolak' }}
                    </Button>
                </div>
            </div>
        </div>
    </div>
</template>
