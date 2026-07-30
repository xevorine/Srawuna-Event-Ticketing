<script setup lang="ts">
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { CheckCircle2 } from '@lucide/vue';

defineProps<{
    status?: string;
}>();

const form = useForm({
    email: '',
});

const submit = () => {
    form.post(route('password.email'));
};
</script>

<template>
    <GuestLayout>
        <Head title="Lupa Kata Sandi" />

        <div class="mb-6 text-center">
            <h2 class="text-2xl font-bold text-ink-950">Lupa Kata Sandi?</h2>
            <p class="mt-2 text-sm text-ink-700">
                Tidak masalah. Beritahu kami alamat email Anda dan kami akan mengirimkan
                tautan untuk mengatur ulang kata sandi.
            </p>
        </div>

        <div
            v-if="status"
            class="mb-4 flex items-center gap-2 rounded-md bg-teal-50 p-3 text-sm font-medium text-teal-700"
        >
            <CheckCircle2 class="h-5 w-5" />
            {{ status }}
        </div>

        <form @submit.prevent="submit">
            <div>
                <InputLabel for="email" value="Email" />

                <TextInput
                    id="email"
                    type="email"
                    class="mt-1 block w-full"
                    v-model="form.email"
                    required
                    autofocus
                    autocomplete="username"
                />

                <InputError class="mt-2" :message="form.errors.email" />
            </div>

            <div class="mt-6 flex flex-col space-y-4">
                <PrimaryButton
                    class="w-full justify-center py-2.5"
                    :class="{ 'opacity-25': form.processing }"
                    :disabled="form.processing"
                >
                    Kirim Tautan Reset
                </PrimaryButton>

                <p class="text-center text-sm text-ink-700">
                    Ingat kata sandi Anda?
                    <Link
                        :href="route('login')"
                        class="font-medium text-brand-700 hover:text-brand-600 focus:outline-none focus:ring-2 focus:ring-brand-700 focus:ring-offset-2 rounded-md"
                    >
                        Masuk kembali
                    </Link>
                </p>
            </div>
        </form>
    </GuestLayout>
</template>
