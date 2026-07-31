<script setup lang="ts">
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Head } from '@inertiajs/vue3';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';

defineProps<{
    settings: any[];
}>();
</script>

<template>
    <Head title="Pengaturan Platform" />

    <AdminLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-ink-950">
                Pengaturan Platform
            </h2>
        </template>

        <div class="overflow-hidden bg-surface shadow-sm sm:rounded-lg">
            <div class="p-6 text-ink-950">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div>
                        <h3 class="text-lg font-medium text-ink-900 mb-4">Konfigurasi Biaya</h3>
                        <form @submit.prevent="" class="space-y-4">
                            <div>
                                <InputLabel for="commission" value="Komisi Platform (%)" />
                                <TextInput id="commission" type="number" class="mt-1 block w-full" modelValue="5" />
                                <p class="mt-1 text-sm text-ink-500">Persentase potongan dari harga tiket untuk platform.</p>
                            </div>
                            <div>
                                <InputLabel for="participant_fee" value="Biaya Layanan Pembeli (Rp)" />
                                <TextInput id="participant_fee" type="number" class="mt-1 block w-full" modelValue="2500" />
                                <p class="mt-1 text-sm text-ink-500">Biaya tetap yang dibebankan kepada pembeli saat checkout.</p>
                            </div>
                            
                            <div class="pt-4">
                                <PrimaryButton>Simpan Pengaturan</PrimaryButton>
                            </div>
                        </form>
                    </div>
                    
                    <div class="bg-canvas p-6 rounded-lg border border-border">
                        <h3 class="text-lg font-medium text-ink-900 mb-4">Simulasi Perhitungan</h3>
                        <div class="space-y-3">
                            <div>
                                <InputLabel value="Harga Tiket (Rp)" />
                                <TextInput type="number" class="mt-1 block w-full bg-surface" modelValue="100000" />
                            </div>
                            <div class="border-t border-border pt-3 mt-3">
                                <div class="flex justify-between text-sm">
                                    <span class="text-ink-600">Dibayar oleh Pembeli:</span>
                                    <span class="font-medium text-ink-950">Rp 102.500</span>
                                </div>
                                <div class="flex justify-between text-sm mt-1">
                                    <span class="text-ink-600">Diterima oleh Organizer:</span>
                                    <span class="font-medium text-brand-600">Rp 95.000</span>
                                </div>
                                <div class="flex justify-between text-sm mt-1">
                                    <span class="text-ink-600">Pendapatan Platform:</span>
                                    <span class="font-medium text-ink-950">Rp 7.500</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
