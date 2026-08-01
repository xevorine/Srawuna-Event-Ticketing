<script setup>
import { computed, ref } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { Info, Save, History } from 'lucide-vue-next';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import Card from '@/Components/ui/Card.vue';
import Button from '@/Components/ui/Button.vue';

defineOptions({ layout: AdminLayout });

const props = defineProps({
    settings: Object
});

const form = useForm({
    default_commission_rate_bps: props.settings?.default_commission_rate_bps || 500,
    participant_fee_enabled: props.settings?.participant_fee_enabled || false,
    participant_fee_rate_bps: props.settings?.participant_fee_rate_bps || 0,
    reason: "",
});

const commission = computed({
    get: () => (form.default_commission_rate_bps / 100).toString(),
    set: (val) => form.default_commission_rate_bps = Math.round(parseFloat(val) * 100)
});

const fee = computed({
    get: () => (form.participant_fee_rate_bps / 100).toString(),
    set: (val) => form.participant_fee_rate_bps = Math.round(parseFloat(val) * 100)
});

const showConfirm = ref(false);

const example = 150000;
const exampleFee = computed(() => form.participant_fee_enabled ? Math.floor(example * form.participant_fee_rate_bps / 10000) : 0);
const exampleComm = computed(() => Math.floor(example * form.default_commission_rate_bps / 10000));
const exampleGrand = computed(() => example + exampleFee.value);

const submit = () => {
    form.put(route('admin.settings.update'), {
        preserveScroll: true,
        onSuccess: () => {
            showConfirm.value = false;
            form.reason = '';
        }
    });
};
</script>

<template>
    <Head title="Pengaturan Platform" />

    <div class="p-6 max-w-3xl">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-lg font-semibold text-ink-950">Pengaturan Platform</h1>
                <p class="text-xs text-ink-700 mt-0.5">
                    Terakhir diubah: {{ settings?.updated_at ? new Date(settings.updated_at).toLocaleString() : 'Belum pernah diubah' }}
                </p>
            </div>
            <Link href="/admin/audit" class="flex items-center gap-1.5 text-xs text-brand-700 hover:underline">
                <History :size="13" /> Riwayat Perubahan
            </Link>
        </div>

        <Card class="p-5 mb-5">
            <h2 class="font-semibold text-sm text-ink-950 mb-5">Komisi Platform</h2>

            <div class="flex flex-col gap-1 mb-5">
                <label for="comm" class="text-sm font-medium text-ink-950">
                    Komisi Default <span class="text-red-600">*</span>
                    <span class="ml-1.5 text-xs font-normal text-gray-400">(0% &ndash; 100%)</span>
                </label>
                <div class="flex items-center gap-2">
                    <div class="relative">
                        <input
                            id="comm"
                            type="number"
                            min="0" max="100" step="0.1"
                            v-model="commission"
                            class="w-24 pl-3 pr-8 py-2 text-sm border border-border rounded-lg bg-white focus:outline-2 focus:outline-brand-700 tabular-nums"
                        />
                        <span class="absolute right-3 top-1/2 -translate-y-1/2 text-sm text-ink-700">%</span>
                    </div>
                    <span class="text-sm text-gray-400">= {{ form.default_commission_rate_bps }} basis points</span>
                </div>
                <p class="text-xs text-gray-400">Override per organisasi tersedia di halaman detail organisasi.</p>
                <div v-if="form.errors.default_commission_rate_bps" class="text-xs text-red-600 mt-1">{{ form.errors.default_commission_rate_bps }}</div>
            </div>

            <div class="flex flex-col gap-1 mb-5">
                <div class="flex items-center justify-between">
                    <label class="text-sm font-medium text-ink-950">Biaya Layanan Peserta (Participant Fee)</label>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" v-model="form.participant_fee_enabled" class="sr-only" />
                        <div class="w-10 h-5 rounded-full transition-colors" :class="form.participant_fee_enabled ? 'bg-brand-700' : 'bg-border'">
                            <div class="absolute top-0.5 left-0.5 w-4 h-4 bg-white rounded-full shadow transition-transform" :class="form.participant_fee_enabled ? 'translate-x-5' : ''" />
                        </div>
                    </label>
                </div>
                <p class="text-xs text-gray-400">Jika aktif, biaya layanan ditambahkan ke total yang dibayar peserta.</p>
            </div>

            <div v-if="form.participant_fee_enabled" class="flex flex-col gap-1 mb-5">
                <label for="fee" class="text-sm font-medium text-ink-950">Rate Biaya Layanan</label>
                <div class="flex items-center gap-2">
                    <div class="relative">
                        <input
                            id="fee"
                            type="number"
                            min="0" max="100" step="0.1"
                            v-model="fee"
                            class="w-24 pl-3 pr-8 py-2 text-sm border border-border rounded-lg bg-white focus:outline-2 focus:outline-brand-700"
                        />
                        <span class="absolute right-3 top-1/2 -translate-y-1/2 text-sm text-ink-700">%</span>
                    </div>
                    <span class="text-sm text-gray-400">= {{ form.participant_fee_rate_bps }} basis points</span>
                </div>
                <div v-if="form.errors.participant_fee_rate_bps" class="text-xs text-red-600 mt-1">{{ form.errors.participant_fee_rate_bps }}</div>
            </div>

            <!-- Formula preview -->
            <div class="bg-canvas border border-border rounded-lg p-4">
                <div class="flex items-center gap-1.5 mb-3">
                    <Info :size="13" class="text-gray-400" />
                    <span class="text-xs font-medium text-ink-700">Pratinjau Formula (Contoh: tiket Rp150.000)</span>
                </div>
                <div class="font-mono text-xs text-ink-950 space-y-1">
                    <div>subtotal = Rp{{ example.toLocaleString('id-ID') }}</div>
                    <div>fee_base = subtotal = Rp{{ example.toLocaleString('id-ID') }}</div>
                    <div v-if="form.participant_fee_enabled" class="text-brand-700">
                        participant_fee = floor(Rp{{ example.toLocaleString('id-ID') }} &times; {{ fee }}% / 100) = Rp{{ exampleFee.toLocaleString('id-ID') }}
                    </div>
                    <div class="text-gray-400">
                        platform_commission = floor(Rp{{ example.toLocaleString('id-ID') }} &times; {{ commission }}% / 100) = Rp{{ exampleComm.toLocaleString('id-ID') }}
                    </div>
                    <div class="border-t border-border pt-1 font-semibold">
                        grand_total = Rp{{ example.toLocaleString('id-ID') }} + Rp{{ exampleFee.toLocaleString('id-ID') }} = Rp{{ exampleGrand.toLocaleString('id-ID') }}
                    </div>
                </div>
                <p class="text-xs text-gray-400 mt-2">Komisi platform dipotong dari pendapatan organizer, bukan dari pembeli.</p>
            </div>
        </Card>

        <Button variant="primary" @click="showConfirm = true">
            <Save :size="14" /> Simpan Pengaturan
        </Button>

        <!-- Confirm dialog -->
        <div v-if="showConfirm" class="fixed inset-0 bg-black/40 flex items-center justify-center z-50 p-4">
            <div class="bg-white rounded-lg p-6 max-w-sm w-full shadow-lg">
                <h3 class="font-semibold text-ink-950 mb-1">Konfirmasi Perubahan</h3>
                <p class="text-sm text-ink-700 mb-4">
                    Komisi default akan diubah ke <strong>{{ commission }}%</strong>. Perubahan hanya berlaku untuk order baru.
                </p>
                <div class="flex flex-col gap-1 mb-5">
                    <label class="text-sm font-medium text-ink-950">Alasan Perubahan <span class="text-red-600">*</span></label>
                    <textarea rows="2" v-model="form.reason"
                        class="px-3 py-2 text-sm border border-border rounded-lg resize-none focus:outline-2 focus:outline-brand-700"
                        placeholder="Contoh: Penyesuaian rate Q3 2026" />
                    <div v-if="form.errors.reason" class="text-xs text-red-600 mt-1">{{ form.errors.reason }}</div>
                </div>
                <div class="flex gap-3">
                    <Button variant="secondary" class="flex-1 justify-center" @click="showConfirm = false">Batal</Button>
                    <Button variant="primary" class="flex-1 justify-center" :disabled="!form.reason || form.processing" @click="submit">
                        Simpan
                    </Button>
                </div>
            </div>
        </div>
    </div>
</template>
