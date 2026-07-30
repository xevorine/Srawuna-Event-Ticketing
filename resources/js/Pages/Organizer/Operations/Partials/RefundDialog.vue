<script setup lang="ts">
import { ref } from 'vue';
import { useForm } from '@inertiajs/vue3';
import { X, AlertTriangle } from 'lucide-vue-next';

const props = defineProps<{
    show: boolean;
    order: any;
    eventPublicId: string;
}>();

const emit = defineEmits(['close']);

const form = useForm({
    reason: '',
});

const submit = () => {
    form.post(route('organizer.events.orders.refund', {
        event: props.eventPublicId,
        order: props.order.public_id
    }), {
        preserveScroll: true,
        onSuccess: () => {
            form.reset();
            emit('close');
        }
    });
};

const formatCurrency = (amount: number) => {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0,
    }).format(amount);
};
</script>

<template>
    <div v-if="show" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-gray-900/50 backdrop-blur-sm">
        <div class="bg-white rounded-xl shadow-xl max-w-md w-full max-h-[90vh] flex flex-col">
            <!-- Header -->
            <div class="flex items-center justify-between p-6 border-b border-gray-100">
                <h3 class="text-lg font-semibold text-gray-900">Ajukan Full Refund</h3>
                <button @click="$emit('close')" class="text-gray-400 hover:text-gray-600 transition-colors">
                    <X class="w-5 h-5" />
                </button>
            </div>

            <!-- Body -->
            <div class="p-6 overflow-y-auto">
                <div class="bg-amber-50 border border-amber-200 rounded-lg p-4 mb-6 flex gap-3">
                    <AlertTriangle class="w-5 h-5 text-amber-600 shrink-0" />
                    <div class="text-sm text-amber-800">
                        <p class="font-medium">Perhatian</p>
                        <p class="mt-1">Refund akan membatalkan seluruh tiket (Void) dalam pesanan ini secara permanen. Tindakan ini tidak dapat dibatalkan.</p>
                    </div>
                </div>

                <div v-if="order" class="space-y-4 mb-6">
                    <div>
                        <p class="text-sm text-gray-500">ID Pesanan</p>
                        <p class="font-medium text-gray-900">{{ order.public_id }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Total Refund</p>
                        <p class="font-bold text-lg text-gray-900">{{ formatCurrency(order.total_amount) }}</p>
                    </div>
                </div>

                <form @submit.prevent="submit">
                    <div class="space-y-4">
                        <div>
                            <label for="reason" class="block text-sm font-medium text-gray-700">Alasan Refund</label>
                            <textarea
                                id="reason"
                                v-model="form.reason"
                                rows="3"
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                                placeholder="Jelaskan alasan mengapa dana ini dikembalikan..."
                                required
                            ></textarea>
                            <p v-if="form.errors.reason" class="mt-1 text-sm text-red-600">{{ form.errors.reason }}</p>
                        </div>
                    </div>

                    <div class="mt-6 flex justify-end gap-3">
                        <button
                            type="button"
                            @click="$emit('close')"
                            class="px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                        >
                            Batal
                        </button>
                        <button
                            type="submit"
                            :disabled="form.processing"
                            class="inline-flex justify-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 disabled:opacity-50"
                        >
                            {{ form.processing ? 'Memproses...' : 'Ajukan Refund' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</template>
