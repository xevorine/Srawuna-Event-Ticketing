<script setup lang="ts">
import { ref } from 'vue';
import { useForm } from '@inertiajs/vue3';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import InputError from '@/Components/InputError.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import DangerButton from '@/Components/DangerButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import Modal from '@/Components/Modal.vue';
import MoneyDisplay from '@/Components/MoneyDisplay.vue';
import DataTable from '@/Components/DataTable.vue';

const props = defineProps<{
    event: any;
}>();

const showAddModal = ref(false);
const showEditModal = ref(false);
const editingTicket = ref<any>(null);

const form = useForm({
    name: '',
    description: '',
    price: 0,
    quota: 1,
});

const openAddModal = () => {
    form.reset();
    form.clearErrors();
    showAddModal.value = true;
};

const closeAddModal = () => {
    showAddModal.value = false;
    form.reset();
};

const submitAdd = () => {
    form.post(route('organizer.events.ticket-types.store', props.event.public_id), {
        preserveScroll: true,
        onSuccess: () => closeAddModal(),
    });
};

const openEditModal = (ticket: any) => {
    editingTicket.value = ticket;
    form.name = ticket.name;
    form.description = ticket.description || '';
    form.price = ticket.price;
    form.quota = ticket.capacity;
    form.clearErrors();
    showEditModal.value = true;
};

const closeEditModal = () => {
    showEditModal.value = false;
    editingTicket.value = null;
    form.reset();
};

const submitEdit = () => {
    form.put(route('organizer.events.ticket-types.update', [props.event.public_id, editingTicket.value.id]), {
        preserveScroll: true,
        onSuccess: () => closeEditModal(),
    });
};

const deleteForm = useForm({});
const deleteTicketType = (id: number) => {
    if (confirm('Yakin ingin menghapus tipe tiket ini?')) {
        deleteForm.delete(route('organizer.events.ticket-types.destroy', [props.event.public_id, id]), {
            preserveScroll: true,
        });
    }
};

</script>

<template>
    <div>
        <div class="flex items-center justify-between border-b border-border pb-2 mb-4">
            <h3 class="text-lg font-medium text-ink-950">Tipe Tiket</h3>
            <PrimaryButton type="button" @click="openAddModal">Tambah Tiket</PrimaryButton>
        </div>

        <div v-if="event.ticket_types && event.ticket_types.length > 0">
            <DataTable>
                <template #header>
                    <tr>
                        <th>Nama</th>
                        <th>Harga</th>
                        <th>Kuota</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </template>
                <tr v-for="ticket in event.ticket_types" :key="ticket.id">
                    <td>
                        <div class="font-medium">{{ ticket.name }}</div>
                        <div class="text-xs text-ink-700 mt-1">{{ ticket.description }}</div>
                    </td>
                    <td>
                        <MoneyDisplay :amount="ticket.price" />
                    </td>
                    <td>
                        {{ ticket.capacity }}
                        <span class="text-xs text-ink-700 ml-1">(Terjual: {{ ticket.sold_quantity }})</span>
                    </td>
                    <td class="text-right space-x-2">
                        <button type="button" @click="openEditModal(ticket)" class="text-brand-600 hover:text-brand-700 font-medium text-sm">
                            Edit
                        </button>
                        <button type="button" @click="deleteTicketType(ticket.id)" class="text-danger hover:text-red-800 font-medium text-sm ml-3">
                            Hapus
                        </button>
                    </td>
                </tr>
            </DataTable>
        </div>
        <div v-else class="text-center py-8 text-ink-700 bg-canvas rounded-lg border border-border border-dashed">
            Belum ada tipe tiket. Klik "Tambah Tiket" untuk membuat.
        </div>

        <!-- Add Modal -->
        <Modal :show="showAddModal" @close="closeAddModal">
            <div class="p-6">
                <h2 class="text-lg font-medium text-ink-950 mb-4">Tambah Tipe Tiket</h2>
                <form @submit.prevent="submitAdd" class="space-y-4">
                    <div>
                        <InputLabel for="name" value="Nama Tiket" />
                        <TextInput id="name" type="text" class="mt-1 block w-full" v-model="form.name" required />
                        <InputError class="mt-2" :message="form.errors.name" />
                    </div>
                    <div>
                        <InputLabel for="desc" value="Deskripsi / Benefit" />
                        <textarea id="desc" class="mt-1 block w-full rounded-md border-border shadow-sm focus:border-brand-600 focus:ring-brand-600 sm:text-sm" rows="2" v-model="form.description"></textarea>
                        <InputError class="mt-2" :message="form.errors.description" />
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <InputLabel for="price" value="Harga (Rp)" />
                            <TextInput id="price" type="number" min="0" step="1" class="mt-1 block w-full" v-model="form.price" required />
                            <InputError class="mt-2" :message="form.errors.price" />
                        </div>
                        <div>
                            <InputLabel for="quota" value="Kuota" />
                            <TextInput id="quota" type="number" min="1" step="1" class="mt-1 block w-full" v-model="form.quota" required />
                            <InputError class="mt-2" :message="form.errors.quota" />
                        </div>
                    </div>
                    <div class="mt-6 flex justify-end space-x-3">
                        <SecondaryButton @click="closeAddModal">Batal</SecondaryButton>
                        <PrimaryButton :class="{ 'opacity-25': form.processing }" :disabled="form.processing">Simpan</PrimaryButton>
                    </div>
                </form>
            </div>
        </Modal>

        <!-- Edit Modal -->
        <Modal :show="showEditModal" @close="closeEditModal">
            <div class="p-6">
                <h2 class="text-lg font-medium text-ink-950 mb-4">Edit Tipe Tiket</h2>
                <form @submit.prevent="submitEdit" class="space-y-4">
                    <div>
                        <InputLabel for="edit_name" value="Nama Tiket" />
                        <TextInput id="edit_name" type="text" class="mt-1 block w-full" v-model="form.name" required />
                        <InputError class="mt-2" :message="form.errors.name" />
                    </div>
                    <div>
                        <InputLabel for="edit_desc" value="Deskripsi / Benefit" />
                        <textarea id="edit_desc" class="mt-1 block w-full rounded-md border-border shadow-sm focus:border-brand-600 focus:ring-brand-600 sm:text-sm" rows="2" v-model="form.description"></textarea>
                        <InputError class="mt-2" :message="form.errors.description" />
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <InputLabel for="edit_price" value="Harga (Rp)" />
                            <TextInput id="edit_price" type="number" min="0" step="1" class="mt-1 block w-full" v-model="form.price" required />
                            <InputError class="mt-2" :message="form.errors.price" />
                        </div>
                        <div>
                            <InputLabel for="edit_quota" value="Kuota" />
                            <TextInput id="edit_quota" type="number" min="1" step="1" class="mt-1 block w-full" v-model="form.quota" required />
                            <InputError class="mt-2" :message="form.errors.quota" />
                        </div>
                    </div>
                    <div class="mt-6 flex justify-end space-x-3">
                        <SecondaryButton @click="closeEditModal">Batal</SecondaryButton>
                        <PrimaryButton :class="{ 'opacity-25': form.processing }" :disabled="form.processing">Simpan Perubahan</PrimaryButton>
                    </div>
                </form>
            </div>
        </Modal>
    </div>
</template>
