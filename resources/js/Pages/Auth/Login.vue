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

        <div class="mt-6">
            <a
                :href="route('google.redirect')"
                class="flex w-full items-center justify-center gap-3 rounded-md bg-surface px-3 py-2.5 text-sm font-semibold text-ink-950 shadow-sm ring-1 ring-inset ring-border hover:bg-canvas focus-visible:ring-transparent transition-colors"
            >
                <svg class="h-5 w-5" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M12.0003 4.75C13.7703 4.75 15.3553 5.36002 16.6053 6.54998L20.0303 3.125C17.9502 1.19 15.2353 0 12.0003 0C7.31028 0 3.25527 2.69 1.28027 6.60998L5.27028 9.70498C6.21525 6.86002 8.87028 4.75 12.0003 4.75Z" fill="#EA4335" />
                    <path d="M23.49 12.275C23.49 11.49 23.415 10.73 23.3 10H12V14.51H18.47C18.18 15.99 17.34 17.25 16.08 18.1L19.945 21.1C22.2 19.01 23.49 15.92 23.49 12.275Z" fill="#4285F4" />
                    <path d="M5.26498 14.2949C5.02498 13.5699 4.88501 12.7999 4.88501 11.9999C4.88501 11.1999 5.01998 10.4299 5.26498 9.7049L1.275 6.60986C0.46 8.22986 0 10.0599 0 11.9999C0 13.9399 0.46 15.7699 1.28 17.3899L5.26498 14.2949Z" fill="#FBBC05" />
                    <path d="M12.0004 24.0001C15.2404 24.0001 17.9654 22.935 19.9454 21.095L16.0804 18.095C15.0054 18.82 13.6204 19.245 12.0004 19.245C8.8704 19.245 6.21537 17.135 5.26538 14.29L1.27539 17.385C3.25539 21.31 7.3104 24.0001 12.0004 24.0001Z" fill="#34A853" />
                </svg>
                Masuk dengan Google
            </a>
        </div>

        <div class="relative mt-6 mb-6">
            <div class="absolute inset-0 flex items-center" aria-hidden="true">
                <div class="w-full border-t border-border"></div>
            </div>
            <div class="relative flex justify-center text-sm font-medium leading-6">
                <span class="bg-surface px-6 text-ink-700">Atau masuk dengan email</span>
            </div>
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
