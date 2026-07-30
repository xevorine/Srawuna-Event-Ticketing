<script setup>
import { ref, computed } from 'vue';
import { Head } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import Card from '@/Components/ui/Card.vue';
import Button from '@/Components/ui/Button.vue';
import StatusBadge from '@/Components/ui/StatusBadge.vue';
import { adminOrgs } from '@/data/mock';

defineOptions({ layout: AdminLayout });

const selected = ref(adminOrgs[0].id);
const dialog = ref(null);
const reason = ref("");

const org = computed(() => adminOrgs.find(o => o.id === selected.value));

const pendingCount = computed(() => adminOrgs.filter(o => o.status === "pending").length);
</script>

<template>
    <Head title="Verifikasi Organizer" />

    <div class="p-6 max-w-6xl">
        <h1 class="text-lg font-semibold text-ink-950 mb-6">Verifikasi Organizer</h1>

        <div class="grid grid-cols-1 lg:grid-cols-5 gap-6">
            <!-- List -->
            <div class="lg:col-span-2">
                <div class="mb-3 px-3 py-1.5 bg-amber-50 border border-amber-200 rounded text-xs text-amber-700">
                    {{ pendingCount }} organisasi menunggu verifikasi
                </div>
                <div class="space-y-2">
                    <button v-for="o in adminOrgs" :key="o.id" @click="selected = o.id"
                        class="w-full text-left p-3 rounded-lg border transition-colors"
                        :class="selected === o.id ? 'border-brand-700 bg-red-50' : 'border-border bg-white hover:bg-canvas'">
                        <div class="flex items-center justify-between mb-1">
                            <span class="text-sm font-medium text-ink-950">{{ o.name }}</span>
                            <StatusBadge :status="o.status" />
                        </div>
                        <p class="text-xs text-ink-700">{{ o.email }}</p>
                        <p class="text-xs text-gray-400">Diajukan: {{ o.submittedAt }}</p>
                    </button>
                </div>
            </div>

            <!-- Detail -->
            <div v-if="org" class="lg:col-span-3">
                <Card class="p-5">
                    <div class="flex items-start justify-between mb-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-brand-700 rounded-lg flex items-center justify-center text-white font-bold uppercase">
                                {{ org.name[0] }}
                            </div>
                            <div>
                                <h2 class="font-semibold text-ink-950">{{ org.name }}</h2>
                                <p class="text-sm text-ink-700">{{ org.email }}</p>
                            </div>
                        </div>
                        <StatusBadge :status="org.status" />
                    </div>

                    <div class="grid grid-cols-2 gap-3 mb-5 text-sm">
                        <div class="p-3 bg-canvas rounded-lg">
                            <p class="text-xs text-ink-700 mb-0.5">Event</p>
                            <p class="font-semibold text-ink-950">{{ org.events }}</p>
                        </div>
                        <div class="p-3 bg-canvas rounded-lg">
                            <p class="text-xs text-ink-700 mb-0.5">Status Komisi</p>
                            <p class="font-semibold text-ink-950">Default (5%)</p>
                        </div>
                    </div>

                    <!-- Commission override section -->
                    <div class="border border-border rounded-lg p-4 mb-5">
                        <h3 class="text-sm font-semibold text-ink-950 mb-3">Override Komisi</h3>
                        <div class="flex items-center gap-3">
                            <span class="text-sm text-ink-700">Mode:</span>
                            <select class="text-sm border border-border rounded px-2 py-1 bg-white focus:outline-brand-700">
                                <option>Gunakan default platform (5%)</option>
                                <option>Override organisasi</option>
                            </select>
                        </div>
                        <p class="text-xs text-gray-400 mt-2">Perubahan hanya berlaku untuk order baru.</p>
                    </div>

                    <div v-if="org.status === 'pending'" class="flex gap-2">
                        <Button variant="primary" @click="dialog = 'approve'">Setujui</Button>
                        <Button variant="secondary" @click="dialog = 'reject'">Tolak</Button>
                    </div>
                    <div v-if="org.status === 'approved'" class="flex gap-2">
                        <Button variant="secondary" size="sm" @click="dialog = 'suspend'">Suspend</Button>
                    </div>
                </Card>
            </div>
        </div>

        <!-- Dialog -->
        <div v-if="dialog" class="fixed inset-0 bg-black/40 flex items-center justify-center z-50 p-4">
            <div class="bg-white rounded-lg p-6 max-w-sm w-full shadow-lg">
                <h3 class="font-semibold text-ink-950 mb-1 capitalize">
                    {{ dialog === 'approve' ? 'Setujui' : dialog === 'reject' ? 'Tolak' : 'Suspend' }} Organisasi
                </h3>
                <p class="text-sm text-ink-700 mb-4">
                    {{ org?.name }}
                </p>
                <div class="flex flex-col gap-1 mb-5">
                    <label class="text-sm font-medium text-ink-950">Catatan / Alasan <span class="text-red-600">*</span></label>
                    <textarea rows="3" v-model="reason"
                        class="px-3 py-2 text-sm border border-border rounded-lg resize-none focus:outline-2 focus:outline-brand-700"
                        placeholder="Tuliskan alasan keputusan..." />
                </div>
                <div class="flex gap-3">
                    <Button variant="secondary" class="flex-1 justify-center" @click="dialog = null">Batal</Button>
                    <Button
                        :variant="dialog === 'approve' ? 'primary' : 'danger'"
                        class="flex-1 justify-center"
                        :disabled="!reason"
                        @click="dialog = null"
                    >
                        {{ dialog === 'approve' ? 'Setujui' : dialog === 'reject' ? 'Tolak' : 'Suspend' }}
                    </Button>
                </div>
            </div>
        </div>
    </div>
</template>
