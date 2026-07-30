<script setup>
import { ref, computed } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import { Check, AlertCircle, ChevronRight } from 'lucide-vue-next';
import OrgLayout from '@/Layouts/OrgLayout.vue';
import Card from '@/Components/ui/Card.vue';
import Button from '@/Components/ui/Button.vue';
import Input from '@/Components/ui/Input.vue';

defineOptions({ layout: OrgLayout });

const STEPS = [
    "Informasi Dasar",
    "Jadwal & Venue",
    "Jenis Tiket",
    "Media & Deskripsi",
    "Kebijakan",
    "Review",
];

const step = ref(0);
const format = ref("offline");
const title = ref("");
const category = ref("");

const checklist = ref([
    { label: "Organisasi sudah disetujui", done: true },
    { label: "Judul, kategori, banner, venue, dan zona waktu lengkap", done: true },
    { label: "Event hybrid memiliki URL dan petunjuk akses", done: false },
    { label: "Waktu selesai setelah waktu mulai", done: true },
    { label: "Minimal satu jenis tiket aktif", done: true },
    { label: "Periode penjualan valid", done: true },
    { label: "Deskripsi tersedia", done: true },
    { label: "Syarat dan kebijakan refund tersedia", done: false },
]);

const allDone = computed(() => checklist.value.every(c => c.done));
</script>

<template>
    <Head title="Buat Event Baru (Org)" />

    <div class="p-6 max-w-4xl">
        <div class="flex items-center gap-2 text-sm text-ink-700 mb-6">
            <Link href="/org/events" class="hover:text-brand-700">Event</Link>
            <ChevronRight :size="13" />
            <span class="text-ink-950">Buat Event Baru</span>
        </div>

        <h1 class="text-lg font-semibold text-ink-950 mb-6">Buat Event Baru</h1>

        <!-- Step indicator -->
        <div class="flex items-center gap-0 mb-8 overflow-x-auto">
            <div v-for="(s, i) in STEPS" :key="i" class="flex items-center">
                <button
                    @click="step = i"
                    class="flex items-center gap-2 px-3 py-1.5 rounded-md text-sm transition-colors whitespace-nowrap"
                    :class="step === i ? 'bg-brand-700 text-white font-medium' : i < step ? 'text-teal-700' : 'text-gray-400'"
                >
                    <Check v-if="i < step" :size="13" />
                    <span v-else class="w-4 h-4 rounded-full border flex items-center justify-center text-xs">{{ i + 1 }}</span>
                    {{ s }}
                </button>
                <ChevronRight v-if="i < STEPS.length - 1" :size="14" class="text-border mx-0.5 shrink-0" />
            </div>
        </div>

        <!-- Step content -->
        <Card v-if="step === 0" class="p-6">
            <h2 class="font-semibold text-ink-950 mb-5">Informasi Dasar</h2>
            <div class="space-y-4">
                <Input id="title" label="Judul Event" required v-model="title" placeholder="Nama event yang menarik" />
                
                <div class="grid grid-cols-2 gap-4">
                    <div class="flex flex-col gap-1">
                        <label class="text-sm font-medium text-ink-950">Kategori <span class="text-red-600">*</span></label>
                        <select v-model="category" class="px-3 py-2 text-sm border border-border rounded-lg bg-white focus:outline-2 focus:outline-brand-700">
                            <option value="">Pilih kategori</option>
                            <option>Musik</option>
                            <option>Workshop</option>
                            <option>Seni & Budaya</option>
                            <option>Konferensi</option>
                            <option>Olahraga</option>
                        </select>
                    </div>
                    <div class="flex flex-col gap-1">
                        <label class="text-sm font-medium text-ink-950">Format <span class="text-red-600">*</span></label>
                        <div class="flex gap-2">
                            <button v-for="f in ['offline', 'hybrid']" :key="f" @click="format = f"
                                class="flex-1 py-2 text-sm rounded-lg border transition-colors"
                                :class="format === f ? 'border-brand-700 bg-brand-50 text-brand-700 font-medium' : 'border-border text-ink-700 hover:border-brand-700'">
                                {{ f === 'offline' ? 'Offline' : 'Hybrid' }}
                            </button>
                        </div>
                    </div>
                </div>
                <div v-if="format === 'hybrid'" class="p-3 bg-purple-50 border border-purple-200 rounded-lg text-xs text-purple-700">
                    Event hybrid memerlukan URL meeting dan petunjuk akses. Informasi ini hanya tersedia di Ticket Wallet peserta.
                </div>
            </div>
        </Card>

        <Card v-if="step === 1" class="p-6">
            <h2 class="font-semibold text-ink-950 mb-5">Jadwal & Venue</h2>
            <div class="space-y-4">
                <div class="grid grid-cols-2 gap-4">
                    <Input id="start" label="Tanggal & Waktu Mulai" type="datetime-local" required />
                    <Input id="end" label="Tanggal & Waktu Selesai" type="datetime-local" required />
                </div>
                <div class="flex flex-col gap-1">
                    <label class="text-sm font-medium text-ink-950">Zona Waktu <span class="text-red-600">*</span></label>
                    <select class="px-3 py-2 text-sm border border-border rounded-lg bg-white focus:outline-2 focus:outline-brand-700">
                        <option>Asia/Jakarta (WIB)</option>
                        <option>Asia/Makassar (WITA)</option>
                        <option>Asia/Jayapura (WIT)</option>
                    </select>
                </div>
                <Input id="venue" label="Nama Venue" required placeholder="Contoh: Kompleks Lokananta" />
                <Input id="address" label="Alamat" required placeholder="Jalan, nomor, kelurahan, kecamatan" />
                <Input id="city" label="Kota" required placeholder="Solo" />
            </div>
        </Card>

        <Card v-if="step === 2" class="p-6">
            <div class="flex items-center justify-between mb-5">
                <h2 class="font-semibold text-ink-950">Jenis Tiket</h2>
                <Button variant="secondary" size="sm">+ Tambah Jenis Tiket</Button>
            </div>
            <div class="space-y-4">
                <div v-for="t in [{ name: 'Regular', price: '150000' }, { name: 'VIP', price: '300000' }]" :key="t.name" class="border border-border rounded-lg p-4">
                    <div class="grid grid-cols-3 gap-3">
                        <Input :id="`name-${t.name}`" label="Nama Tiket" :modelValue="t.name" />
                        <Input :id="`price-${t.name}`" label="Harga (IDR)" type="number" :modelValue="t.price" />
                        <Input :id="`cap-${t.name}`" label="Kuota" type="number" placeholder="100" />
                    </div>
                </div>
            </div>
        </Card>

        <Card v-if="step === 3" class="p-6">
            <h2 class="font-semibold text-ink-950 mb-5">Media & Deskripsi</h2>
            <div class="space-y-4">
                <div class="flex flex-col gap-1">
                    <label class="text-sm font-medium text-ink-950">Banner Event <span class="text-red-600">*</span></label>
                    <div class="border-2 border-dashed border-border rounded-lg p-8 text-center hover:border-brand-700 transition-colors cursor-pointer">
                        <p class="text-sm text-ink-700">Klik atau seret file gambar ke sini</p>
                        <p class="text-xs text-gray-400 mt-1">PNG, JPG &mdash; maksimal 5MB, rasio 16:7 disarankan</p>
                    </div>
                </div>
                <div class="flex flex-col gap-1">
                    <label class="text-sm font-medium text-ink-950">Deskripsi Event <span class="text-red-600">*</span></label>
                    <textarea rows="5" class="w-full px-3 py-2 text-sm border border-border rounded-lg focus:outline-2 focus:outline-brand-700 bg-white resize-none" placeholder="Ceritakan detail event Anda..."></textarea>
                </div>
                <div class="flex flex-col gap-1">
                    <label class="text-sm font-medium text-ink-950">Ringkasan</label>
                    <input class="px-3 py-2 text-sm border border-border rounded-lg focus:outline-2 focus:outline-brand-700" placeholder="Ringkasan singkat (maks. 500 karakter)" />
                </div>
            </div>
        </Card>

        <Card v-if="step === 4" class="p-6">
            <h2 class="font-semibold text-ink-950 mb-5">Kebijakan</h2>
            <div class="space-y-4">
                <div class="flex flex-col gap-1">
                    <label class="text-sm font-medium text-ink-950">Syarat & Ketentuan <span class="text-red-600">*</span></label>
                    <textarea rows="4" class="w-full px-3 py-2 text-sm border border-border rounded-lg focus:outline-2 focus:outline-brand-700 bg-white resize-none" placeholder="Syarat peserta, dress code, ketentuan khusus..."></textarea>
                </div>
                <div class="flex flex-col gap-1">
                    <label class="text-sm font-medium text-ink-950">Kebijakan Refund <span class="text-red-600">*</span></label>
                    <textarea rows="4" class="w-full px-3 py-2 text-sm border border-border rounded-lg focus:outline-2 focus:outline-brand-700 bg-white resize-none" placeholder="Jelaskan kondisi pengembalian dana..."></textarea>
                </div>
            </div>
        </Card>

        <div v-if="step === 5" class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <Card class="p-5">
                <h2 class="font-semibold text-ink-950 mb-4">Publish Checklist</h2>
                <div class="space-y-2.5">
                    <div v-for="(item, i) in checklist" :key="i" class="flex items-start gap-2.5 p-2.5 rounded-lg" :class="item.done ? 'bg-teal-50' : 'bg-red-50'">
                        <Check v-if="item.done" :size="14" class="text-teal-600 mt-0.5 shrink-0" />
                        <AlertCircle v-else :size="14" class="text-red-600 mt-0.5 shrink-0" />
                        <span class="text-sm" :class="item.done ? 'text-teal-700' : 'text-red-700'">{{ item.label }}</span>
                    </div>
                </div>
                <p v-if="!allDone" class="text-xs text-ink-700 mt-3">Perbaiki semua item untuk dapat mengirim event ke review.</p>
            </Card>
            <Card class="p-5">
                <h2 class="font-semibold text-ink-950 mb-3">Pratinjau</h2>
                <div class="aspect-video bg-canvas rounded-lg mb-3 flex items-center justify-center text-gray-400 text-sm">
                    Banner event
                </div>
                <p class="font-semibold text-ink-950">{{ title || "Judul Event" }}</p>
                <p class="text-xs text-ink-700 mt-1">Belum ada jadwal ditentukan</p>
                <div class="mt-4 space-y-2">
                    <Button variant="secondary" class="w-full justify-center" :disabled="!allDone">
                        Simpan sebagai Draf
                    </Button>
                    <Button variant="primary" class="w-full justify-center" :disabled="!allDone">
                        Kirim untuk Review
                    </Button>
                </div>
            </Card>
        </div>

        <!-- Navigation -->
        <div class="flex justify-between mt-6">
            <Button variant="secondary" @click="step = Math.max(0, step - 1)" :disabled="step === 0">
                Sebelumnya
            </Button>
            <Button v-if="step < STEPS.length - 1" variant="primary" @click="step = step + 1">
                Selanjutnya
            </Button>
        </div>
    </div>
</template>
