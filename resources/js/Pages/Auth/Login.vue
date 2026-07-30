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
        <p class="text-sm text-ink-700 mb-8">Selamat datang kembali</p>
        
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
