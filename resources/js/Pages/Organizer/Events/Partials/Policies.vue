<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import InputLabel from '@/Components/InputLabel.vue';
import InputError from '@/Components/InputError.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';

const props = defineProps<{
    event: any;
}>();

const form = useForm({
    terms: props.event.terms || '',
    refund_policy: props.event.refund_policy || '',
});

const submit = () => {
    form.put(route('organizer.events.update', props.event.public_id), {
        preserveScroll: true,
    });
};
</script>

<template>
    <div>
        <h3 class="text-lg font-medium text-ink-950 border-b border-border pb-2 mb-4">Kebijakan & Syarat Ketentuan</h3>
        
        <form @submit.prevent="submit" class="space-y-6">
            
            <div>
                <InputLabel for="terms" value="Syarat dan Ketentuan Event" />
                <textarea
                    id="terms"
                    class="mt-1 block w-full rounded-md border-border shadow-sm focus:border-brand-600 focus:ring-brand-600 sm:text-sm"
                    rows="6"
                    v-model="form.terms"
                    placeholder="1. Peserta wajib membawa kartu identitas asli...&#10;2. Dilarang membawa makanan dari luar..."
                ></textarea>
                <InputError class="mt-2" :message="form.errors.terms" />
                <p class="mt-1 text-xs text-ink-700">Gunakan daftar bernomor untuk memudahkan peserta membaca.</p>
            </div>

            <div>
                <InputLabel for="refund_policy" value="Kebijakan Pengembalian Dana (Refund Policy)" />
                <textarea
                    id="refund_policy"
                    class="mt-1 block w-full rounded-md border-border shadow-sm focus:border-brand-600 focus:ring-brand-600 sm:text-sm"
                    rows="4"
                    v-model="form.refund_policy"
                    placeholder="Tiket yang sudah dibeli tidak dapat dikembalikan kecuali acara dibatalkan oleh pihak penyelenggara."
                ></textarea>
                <InputError class="mt-2" :message="form.errors.refund_policy" />
            </div>

            <div class="flex items-center justify-end">
                <PrimaryButton :class="{ 'opacity-25': form.processing }" :disabled="form.processing">
                    Simpan Perubahan
                </PrimaryButton>
            </div>
        </form>
    </div>
</template>
