<script setup>
import { ref, computed } from 'vue';
import { Head } from '@inertiajs/vue3';
import { Search } from 'lucide-vue-next';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import Card from '@/Components/ui/Card.vue';
import Button from '@/Components/ui/Button.vue';
import StatusBadge from '@/Components/ui/StatusBadge.vue';
import MoneyDisplay from '@/Components/ui/MoneyDisplay.vue';
import { adminRefunds } from '@/data/mock';

defineOptions({ layout: AdminLayout });

const TABS = ["Request Organizer", "Semua Refund"];

const tab = ref("Request Organizer");
const selected = ref(adminRefunds[0]?.id || null);
const dialog = ref(null);
const reason = ref("");

const refunds = computed(() => {
    return tab.value === "Request Organizer"
        ? adminRefunds.filter(r => r.source === "organizer" && r.status === "requested")
        : adminRefunds;
});

const refund = computed(() => adminRefunds.find(r => r.id === selected.value));
</script>

<template>
    <Head title="Manajemen Refund" />

    <div class="p-6 max-w-6xl">
        <h1 class="text-lg font-semibold text-ink-950 mb-6">Manajemen Refund</h1>

        <!-- Tabs -->
        <div class="flex border-b border-border mb-6">
            <button v-for="t in TABS" :key="t" @click="tab = t"
                class="px-4 py-2.5 text-sm transition-colors border-b-2 -mb-px flex items-center"
                :class="tab === t ? 'border-brand-700 text-brand-700 font-medium' : 'border-transparent text-ink-700 hover:text-ink-950'">
                {{ t }}
                <span v-if="t === 'Request Organizer'" class="ml-1.5 text-xs bg-amber-100 text-amber-700 px-1.5 py-0.5 rounded-full">2</span>
            </button>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-5 gap-6">
            <!-- Left: list -->
            <div class="lg:col-span-2">
                <div class="flex gap-2 mb-3">
                    <div class="relative flex-1">
                        <Search :size="13" class="absolute left-2.5 top-1/2 -translate-y-1/2 text-gray-400" />
                        <input placeholder="Cari pesanan..." class="w-full pl-8 pr-3 py-1.5 text-sm border border-border rounded-lg bg-white focus:outline-2 focus:outline-brand-700" />
                    </div>
                    <select class="text-sm border border-border rounded-lg px-2 py-1.5 bg-white focus:outline-brand-700">
                        <option>Semua Status</option>
                        <option>Diajukan</option>
                        <option>Diproses</option>
                        <option>Berhasil</option>
                    </select>
                </div>

                <div class="space-y-2">
                    <button v-for="r in refunds" :key="r.id" @click="selected = r.id"
                        class="w-full text-left p-3 rounded-lg border transition-colors"
                        :class="selected === r.id ? 'border-brand-700 bg-red-50' : 'border-border bg-white hover:bg-canvas'">
                        <div class="flex items-start justify-between mb-1">
                            <span class="font-mono text-xs text-ink-700">{{ r.orderNumber }}</span>
                            <StatusBadge :status="r.status" />
                        </div>
                        <p class="text-sm text-ink-950 truncate">{{ r.organizer }}</p>
                        <div class="flex items-center justify-between mt-1">
                            <span class="text-xs text-ink-700">{{ r.submittedAt }}</span>
                            <MoneyDisplay :amount="r.amount" class="text-xs font-semibold text-ink-950" />
                        </div>
                    </button>
                </div>
            </div>

            <!-- Right: detail -->
            <div v-if="refund" class="lg:col-span-3">
                <Card class="p-5">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="font-semibold text-ink-950">Detail Refund</h2>
                        <StatusBadge :status="refund.status" />
                    </div>

                    <div class="space-y-2 text-sm mb-5">
                        <div class="flex justify-between">
                            <span class="text-ink-700">Nomor Pesanan</span>
                            <span class="font-mono text-xs font-medium text-ink-950">{{ refund.orderNumber }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-ink-700">Organizer</span>
                            <span class="text-ink-950">{{ refund.organizer }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-ink-700">Sumber</span>
                            <span class="text-ink-950">{{ refund.source === 'organizer' ? 'Organizer' : 'Admin Platform' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-ink-700">Diajukan</span>
                            <span class="text-ink-950">{{ refund.submittedAt }}</span>
                        </div>
                    </div>

                    <div class="p-3 bg-canvas rounded-lg mb-5">
                        <p class="text-xs font-medium text-ink-700 mb-1">Alasan Pengajuan</p>
                        <p class="text-sm text-ink-950">{{ refund.reason }}</p>
                    </div>

                    <!-- Tickets -->
                    <div class="border border-border rounded-lg p-3 mb-5">
                        <h3 class="text-xs font-semibold text-ink-700 uppercase tracking-wide mb-2">Tiket yang Terpengaruh</h3>
                        <div class="space-y-1.5">
                            <div v-for="t in [
                                { code: 'TKT-ABC1-23XY', holder: 'Budi Santoso', type: 'Regular', checkin: false },
                                { code: 'TKT-DEF2-45UV', holder: 'Sari Dewi', type: 'Regular', checkin: false },
                            ]" :key="t.code" class="flex items-center justify-between text-xs">
                                <span class="font-mono text-gray-400">{{ t.code }}</span>
                                <span class="text-ink-950">{{ t.holder }}</span>
                                <span class="text-ink-700">{{ t.type }}</span>
                                <span :class="t.checkin ? 'text-amber-600' : 'text-gray-400'">
                                    {{ t.checkin ? 'Sudah check-in' : 'Belum check-in' }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Financial -->
                    <div class="space-y-1.5 text-sm mb-5">
                        <div class="flex justify-between text-ink-700">
                            <span>Nilai Tiket</span>
                            <MoneyDisplay :amount="refund.amount" />
                        </div>
                        <div class="flex justify-between text-ink-700">
                            <span>Commission Reversal</span>
                            <MoneyDisplay :amount="Math.round(refund.amount * 0.05)" />
                        </div>
                        <div class="flex justify-between font-semibold text-ink-950 border-t border-border pt-2">
                            <span>Total Refund</span>
                            <MoneyDisplay :amount="refund.amount" class="text-brand-700" />
                        </div>
                    </div>

                    <div v-if="refund.status === 'requested'" class="flex gap-2">
                        <Button variant="primary" @click="dialog = 'approve'">Setujui</Button>
                        <Button variant="secondary" @click="dialog = 'reject'">Tolak</Button>
                    </div>
                </Card>
            </div>
        </div>

        <!-- Dialog -->
        <div v-if="dialog" class="fixed inset-0 bg-black/40 flex items-center justify-center z-50 p-4">
            <div class="bg-white rounded-lg p-6 max-w-sm w-full shadow-lg">
                <h3 class="font-semibold text-ink-950 mb-1">
                    {{ dialog === 'approve' ? 'Setujui' : 'Tolak' }} Refund Request
                </h3>
                <p class="text-sm text-ink-700 mb-4">{{ refund?.orderNumber }}</p>
                
                <div v-if="dialog === 'reject'" class="flex flex-col gap-1 mb-5">
                    <label class="text-sm font-medium text-ink-950">Alasan Penolakan <span class="text-red-600">*</span></label>
                    <textarea rows="3" v-model="reason"
                        class="px-3 py-2 text-sm border border-border rounded-lg resize-none focus:outline-2 focus:outline-brand-700"
                        placeholder="Tuliskan alasan penolakan..." />
                </div>
                
                <p v-if="dialog === 'approve'" class="text-sm text-ink-700 mb-5">
                    Refund akan diproses ke payment provider. Total <MoneyDisplay :amount="refund?.amount ?? 0" /> akan dikembalikan.
                </p>
                
                <div class="flex gap-3">
                    <Button variant="secondary" class="flex-1 justify-center" @click="dialog = null">Batal</Button>
                    <Button
                        :variant="dialog === 'approve' ? 'primary' : 'danger'"
                        class="flex-1 justify-center"
                        :disabled="dialog === 'reject' && !reason"
                        @click="dialog = null"
                    >
                        {{ dialog === 'approve' ? 'Setujui & Proses' : 'Tolak' }}
                    </Button>
                </div>
            </div>
        </div>
    </div>
</template>
