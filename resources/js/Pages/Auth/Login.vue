<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import { Eye, EyeOff } from 'lucide-vue-next';
import { ref } from 'vue';
import AuthLayout from '@/Layouts/AuthLayout.vue';
import Input from '@/Components/ui/Input.vue';
import Button from '@/Components/ui/Button.vue';

defineProps({
    canResetPassword: {
        type: Boolean,
    },
    status: {
        type: String,
    },
});

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const showPass = ref(false);

const submit = () => {
    form.post(route('login'), {
        onFinish: () => form.reset('password'),
    });
};
</script>

<template>
    <AuthLayout>
        <Head title="Masuk" />

        <div v-if="status" class="mb-4 text-sm font-medium text-green-600">
            {{ status }}
        </div>

        <h1 class="text-2xl font-semibold text-ink-950 mb-1">Masuk</h1>
        <p class="text-sm text-ink-700 mb-6">Selamat datang kembali</p>
        
        <a :href="route('google.redirect')" class="flex w-full items-center justify-center gap-3 rounded-lg bg-white px-3 py-2.5 text-sm font-medium text-ink-950 border border-border shadow-sm hover:bg-gray-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-700 transition-colors">
            <svg class="h-5 w-5" viewBox="0 0 24 24" aria-hidden="true">
                <path d="M12.0003 4.75C13.7703 4.75 15.3553 5.36002 16.6053 6.54998L20.0303 3.125C17.9502 1.19 15.2353 0 12.0003 0C7.31028 0 3.25527 2.69 1.28027 6.60998L5.27028 9.70498C6.21525 6.86002 8.87028 4.75 12.0003 4.75Z" fill="#EA4335" />
                <path d="M23.49 12.275C23.49 11.49 23.415 10.73 23.3 10H12V14.51H18.47C18.18 15.99 17.34 17.25 16.08 18.1L19.945 21.1C22.2 19.01 23.49 15.92 23.49 12.275Z" fill="#4285F4" />
                <path d="M5.26498 14.2949C5.02498 13.5699 4.88501 12.7999 4.88501 11.9999C4.88501 11.1999 5.01998 10.4299 5.26498 9.7049L1.275 6.60986C0.46 8.22986 0 10.0599 0 11.9999C0 13.9399 0.46 15.7699 1.28 17.3899L5.26498 14.2949Z" fill="#FBBC05" />
                <path d="M12.0004 24.0001C15.2404 24.0001 17.9654 22.935 19.9454 21.095L16.0804 18.095C15.0054 18.82 13.6204 19.245 12.0004 19.245C8.8704 19.245 6.21537 17.135 5.26538 14.29L1.27539 17.385C3.25539 21.31 7.3104 24.0001 12.0004 24.0001Z" fill="#34A853" />
            </svg>
            Masuk dengan Google
        </a>
        
        <div class="relative my-6">
            <div class="absolute inset-0 flex items-center" aria-hidden="true">
                <div class="w-full border-t border-border"></div>
            </div>
            <div class="relative flex justify-center text-sm font-medium leading-6">
                <span class="bg-canvas px-4 text-ink-700">Atau gunakan email</span>
            </div>
        </div>
        
        <form class="space-y-4" @submit.prevent="submit">
            <Input 
                id="email" 
                label="Email" 
                type="email" 
                required 
                v-model="form.email" 
                placeholder="email@contoh.com"
                :error="form.errors.email"
                autofocus
            />
            
            <div class="flex flex-col gap-1">
                <label for="password" class="text-sm font-medium text-ink-950">
                    Kata Sandi <span class="text-red-600">*</span>
                </label>
                <div class="relative">
                    <input 
                        id="password" 
                        :type="showPass ? 'text' : 'password'" 
                        v-model="form.password"
                        class="w-full pl-3 pr-10 py-2 text-sm border rounded-lg bg-white focus:outline-2 focus:outline-brand-700"
                        :class="form.errors.password ? 'border-red-600' : 'border-border'"
                        placeholder="Kata sandi Anda" 
                        required 
                    />
                    <button type="button" @click="showPass = !showPass" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                        <EyeOff v-if="showPass" :size="15" />
                        <Eye v-else :size="15" />
                    </button>
                </div>
                <p v-if="form.errors.password" class="text-xs text-red-600">{{ form.errors.password }}</p>
            </div>
            
            <div class="flex justify-end">
                <Link v-if="canResetPassword" :href="route('password.request')" class="text-xs text-brand-700 hover:underline">
                    Lupa kata sandi?
                </Link>
            </div>
            
            <Button type="submit" variant="primary" size="lg" class="w-full justify-center" :disabled="form.processing">
                Masuk
            </Button>
        </form>
        
        <p class="text-sm text-center text-ink-700 mt-6">
            Belum punya akun?
            <Link :href="route('register')" class="text-brand-700 hover:underline">Daftar</Link>
        </p>

        <!-- Demo shortcuts just like in Figma -->
        <div class="mt-6 p-3 bg-canvas border border-border rounded-lg">
            <p class="text-xs font-medium text-ink-700 mb-2">Demo cepat:</p>
            <div class="flex flex-wrap gap-1.5">
                <Link href="/events"><button class="text-xs px-2.5 py-1 border border-border rounded hover:border-brand-700 text-ink-700 bg-white">Peserta</button></Link>
                <Link href="/org/dashboard"><button class="text-xs px-2.5 py-1 border border-border rounded hover:border-brand-700 text-ink-700 bg-white">Organizer</button></Link>
                <Link href="/admin"><button class="text-xs px-2.5 py-1 border border-border rounded hover:border-brand-700 text-ink-700 bg-white">Admin</button></Link>
                <Link href="/scanner"><button class="text-xs px-2.5 py-1 border border-border rounded hover:border-brand-700 text-ink-700 bg-white">Scanner</button></Link>
            </div>
        </div>
    </AuthLayout>
</template>
