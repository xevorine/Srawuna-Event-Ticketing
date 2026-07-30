<script setup lang="ts">
import Checkbox from '@/Components/Checkbox.vue';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import PasswordToggleInput from '@/Components/Auth/PasswordToggleInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { CheckCircle2 } from '@lucide/vue';

defineProps<{
    canResetPassword?: boolean;
    status?: string;
}>();

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const submit = () => {
    form.post(route('login'), {
        onFinish: () => {
            form.reset('password');
        },
    });
};
</script>

<template>
    <GuestLayout>
        <Head title="Masuk" />

        <div class="mb-6 text-center">
            <h2 class="text-2xl font-bold text-ink-950">Selamat Datang Kembali</h2>
            <p class="mt-2 text-sm text-ink-700">Masuk ke akun Anda untuk melanjutkan</p>
        </div>

        <div v-if="status" class="mb-4 flex items-center gap-2 rounded-md bg-teal-50 p-3 text-sm font-medium text-teal-700">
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

            <div class="mt-4">
                <div class="flex items-center justify-between">
                    <InputLabel for="password" value="Kata Sandi" />
                    
                    <Link
                        v-if="canResetPassword"
                        :href="route('password.request')"
                        class="text-sm font-medium text-brand-700 hover:text-brand-600 focus:outline-none focus:ring-2 focus:ring-brand-700 focus:ring-offset-2 rounded-md"
                    >
                        Lupa kata sandi?
                    </Link>
                </div>

                <PasswordToggleInput
                    id="password"
                    class="mt-1 block w-full"
                    v-model="form.password"
                    required
                    autocomplete="current-password"
                />

                <InputError class="mt-2" :message="form.errors.password" />
            </div>

            <div class="mt-4 block">
                <label class="flex items-center">
                    <Checkbox name="remember" v-model:checked="form.remember" />
                    <span class="ms-2 text-sm text-ink-700">Ingat saya</span>
                </label>
            </div>

            <div class="mt-6 flex flex-col space-y-4">
                <PrimaryButton
                    class="w-full justify-center py-2.5"
                    :class="{ 'opacity-25': form.processing }"
                    :disabled="form.processing"
                >
                    Masuk
                </PrimaryButton>

                <p class="text-center text-sm text-ink-700">
                    Belum punya akun?
                    <Link
                        :href="route('register')"
                        class="font-medium text-brand-700 hover:text-brand-600 focus:outline-none focus:ring-2 focus:ring-brand-700 focus:ring-offset-2 rounded-md"
                    >
                        Daftar
                    </Link>
                </p>
            </div>
        </form>
    </GuestLayout>
</template>
