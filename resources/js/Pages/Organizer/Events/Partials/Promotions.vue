<script setup lang="ts">
import { ref } from 'vue';
import { useForm, router } from '@inertiajs/vue3';
import Modal from '@/Components/Modal.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import DangerButton from '@/Components/DangerButton.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import InputError from '@/Components/InputError.vue';
import MoneyDisplay from '@/Components/MoneyDisplay.vue';

const props = defineProps<{
    event: any;
}>();

const promotions = ref(props.event.promotions || []);

const isModalOpen = ref(false);
const editingPromo = ref<any>(null);

const form = useForm({
    code: '',
    discount_type: 'fixed',
    discount_value: 0,
    usage_limit: null as number | null,
    start_date: '',
    end_date: '',
    is_active: true,
});

const openCreateModal = () => {
    editingPromo.value = null;
    form.reset();
    form.clearErrors();
    isModalOpen.value = true;
};

const openEditModal = (promo: any) => {
    editingPromo.value = promo;
    form.code = promo.code;
    form.discount_type = promo.discount_type;
    form.discount_value = promo.discount_value;
    form.usage_limit = promo.usage_limit;
    form.start_date = promo.start_date ? promo.start_date.split(' ')[0] + 'T' + promo.start_date.split(' ')[1] : '';
    form.end_date = promo.end_date ? promo.end_date.split(' ')[0] + 'T' + promo.end_date.split(' ')[1] : '';
    form.is_active = !!promo.is_active;
    form.clearErrors();
    isModalOpen.value = true;
};

const closeModal = () => {
    isModalOpen.value = false;
    form.reset();
};

const savePromo = () => {
    if (editingPromo.value) {
        form.put(route('organizer.events.promotions.update', [props.event.public_id, editingPromo.value.id]), {
            onSuccess: () => {
                closeModal();
                router.reload({ only: ['event'] });
            }
        });
    } else {
        form.post(route('organizer.events.promotions.store', props.event.public_id), {
            onSuccess: () => {
                closeModal();
                router.reload({ only: ['event'] });
            }
        });
    }
};

const deletePromo = (promo: any) => {
    if (confirm(`Apakah Anda yakin ingin menghapus kode promo "${promo.code}"?`)) {
        router.delete(route('organizer.events.promotions.destroy', [props.event.public_id, promo.id]), {
            onSuccess: () => {
                router.reload({ only: ['event'] });
            }
        });
    }
};
</script>

<template>
    <div class="space-y-6">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-lg font-medium text-ink-950">Promo & Diskon</h3>
                <p class="mt-1 text-sm text-ink-500">
                    Kelola kode promo dan diskon untuk event ini.
                </p>
            </div>
            <PrimaryButton type="button" @click="openCreateModal">
                Tambah Promo
            </PrimaryButton>
        </div>

        <div class="bg-surface shadow-sm ring-1 ring-ink-900/5 sm:rounded-lg overflow-hidden">
            <table class="min-w-full divide-y divide-ink-200">
                <thead class="bg-canvas">
                    <tr>
                        <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-ink-950 sm:pl-6">Kode</th>
                        <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-ink-950">Diskon</th>
                        <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-ink-950">Penggunaan</th>
                        <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-ink-950">Status</th>
                        <th scope="col" class="relative py-3.5 pl-3 pr-4 sm:pr-6">
                            <span class="sr-only">Aksi</span>
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-ink-200">
                    <tr v-for="promo in event.promotions" :key="promo.id">
                        <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-ink-950 sm:pl-6">
                            {{ promo.code }}
                        </td>
                        <td class="whitespace-nowrap px-3 py-4 text-sm text-ink-700">
                            <span v-if="promo.discount_type === 'percentage'">{{ promo.discount_value }}%</span>
                            <span v-else><MoneyDisplay :amount="promo.discount_value" /></span>
                        </td>
                        <td class="whitespace-nowrap px-3 py-4 text-sm text-ink-700">
                            {{ promo.times_used }} / {{ promo.usage_limit || 'Tak Terbatas' }}
                        </td>
                        <td class="whitespace-nowrap px-3 py-4 text-sm text-ink-700">
                            <span :class="promo.is_active ? 'text-teal-600 bg-teal-50 px-2 py-1 rounded-full text-xs font-semibold' : 'text-red-600 bg-red-50 px-2 py-1 rounded-full text-xs font-semibold'">
                                {{ promo.is_active ? 'Aktif' : 'Tidak Aktif' }}
                            </span>
                        </td>
                        <td class="relative whitespace-nowrap py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-6 space-x-3">
                            <button type="button" @click="openEditModal(promo)" class="text-brand-600 hover:text-brand-900">Edit</button>
                            <button type="button" @click="deletePromo(promo)" class="text-red-600 hover:text-red-900">Hapus</button>
                        </td>
                    </tr>
                    <tr v-if="!event.promotions || event.promotions.length === 0">
                        <td colspan="5" class="py-8 text-center text-sm text-ink-500">
                            Belum ada promo yang ditambahkan.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <Modal :show="isModalOpen" @close="closeModal" maxWidth="md">
            <div class="p-6">
                <h2 class="text-lg font-medium text-ink-950 mb-4">
                    {{ editingPromo ? 'Edit Promo' : 'Tambah Promo' }}
                </h2>
                
                <form @submit.prevent="savePromo" class="space-y-4">
                    <div>
                        <InputLabel for="code" value="Kode Promo (Mis: DISKON50)" />
                        <TextInput
                            id="code"
                            v-model="form.code"
                            type="text"
                            class="mt-1 block w-full uppercase"
                            required
                        />
                        <InputError :message="form.errors.code" class="mt-2" />
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <InputLabel for="discount_type" value="Tipe Diskon" />
                            <select
                                id="discount_type"
                                v-model="form.discount_type"
                                class="mt-1 block w-full border-border focus:border-brand-500 focus:ring-brand-500 rounded-md shadow-sm"
                                required
                            >
                                <option value="fixed">Nominal (Rp)</option>
                                <option value="percentage">Persentase (%)</option>
                            </select>
                            <InputError :message="form.errors.discount_type" class="mt-2" />
                        </div>
                        
                        <div>
                            <InputLabel for="discount_value" value="Nilai Diskon" />
                            <TextInput
                                id="discount_value"
                                v-model="form.discount_value"
                                type="number"
                                class="mt-1 block w-full"
                                required
                                min="1"
                            />
                            <InputError :message="form.errors.discount_value" class="mt-2" />
                        </div>
                    </div>

                    <div>
                        <InputLabel for="usage_limit" value="Batas Penggunaan (Kosongkan jika tak terbatas)" />
                        <TextInput
                            id="usage_limit"
                            v-model="form.usage_limit"
                            type="number"
                            class="mt-1 block w-full"
                            min="1"
                        />
                        <InputError :message="form.errors.usage_limit" class="mt-2" />
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <InputLabel for="start_date" value="Tanggal Mulai (Opsional)" />
                            <TextInput
                                id="start_date"
                                v-model="form.start_date"
                                type="datetime-local"
                                class="mt-1 block w-full"
                            />
                            <InputError :message="form.errors.start_date" class="mt-2" />
                        </div>
                        
                        <div>
                            <InputLabel for="end_date" value="Tanggal Selesai (Opsional)" />
                            <TextInput
                                id="end_date"
                                v-model="form.end_date"
                                type="datetime-local"
                                class="mt-1 block w-full"
                            />
                            <InputError :message="form.errors.end_date" class="mt-2" />
                        </div>
                    </div>

                    <div class="flex items-center mt-4">
                        <input
                            id="is_active"
                            v-model="form.is_active"
                            type="checkbox"
                            class="rounded border-border text-brand-600 shadow-sm focus:ring-brand-500"
                        />
                        <InputLabel for="is_active" class="ml-2" value="Promo Aktif" />
                    </div>

                    <div class="mt-6 flex justify-end gap-3">
                        <SecondaryButton type="button" @click="closeModal">Batal</SecondaryButton>
                        <PrimaryButton :class="{ 'opacity-25': form.processing }" :disabled="form.processing">
                            Simpan
                        </PrimaryButton>
                    </div>
                </form>
            </div>
        </Modal>
    </div>
</template>
