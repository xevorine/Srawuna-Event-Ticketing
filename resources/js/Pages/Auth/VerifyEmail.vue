<script setup lang="ts">
import { computed } from 'vue';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { CheckCircle2 } from '@lucide/vue';

const props = defineProps<{
    status?: string;
}>();

const form = useForm({});

const submit = () => {
    form.post(route('verification.send'));
};

const verificationLinkSent = computed(
    () => props.status === 'verification-link-sent',
);
</script>

<template>
    <GuestLayout>
        <Head title="Verifikasi Email" />

        <div class="mb-6 text-center">
            <h2 class="text-2xl font-bold text-ink-950">Verifikasi Email Anda</h2>
            <p class="mt-2 text-sm text-ink-700">
                Terima kasih telah mendaftar! Sebelum memulai, bisakah Anda memverifikasi alamat
                email Anda dengan mengeklik tautan yang baru saja kami kirimkan ke email Anda? Jika Anda
                tidak menerima email tersebut, kami akan dengan senang hati mengirimkan ulang.
            </p>
        </div>

        <div
            v-if="verificationLinkSent"
            class="mb-4 flex items-center gap-2 rounded-md bg-teal-50 p-3 text-sm font-medium text-teal-700"
        >
            <CheckCircle2 class="h-5 w-5 shrink-0" />
            Tautan verifikasi baru telah dikirimkan ke alamat email yang Anda berikan saat pendaftaran.
        </div>

        <form @submit.prevent="submit">
            <div class="mt-6 flex flex-col items-center justify-between space-y-4 sm:flex-row sm:space-y-0">
                <PrimaryButton
                    class="w-full sm:w-auto justify-center py-2.5"
                    :class="{ 'opacity-25': form.processing }"
                    :disabled="form.processing"
                >
                    Kirim Ulang Email Verifikasi
                </PrimaryButton>

                <Link
                    :href="route('logout')"
                    method="post"
                    as="button"
                    class="text-sm font-medium text-ink-700 hover:text-ink-950 focus:outline-none focus:ring-2 focus:ring-brand-700 focus:ring-offset-2 rounded-md transition-colors"
                >
                    Keluar
                </Link>
            </div>
        </form>
    </GuestLayout>
</template>
