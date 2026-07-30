<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import { Eye, EyeOff } from 'lucide-vue-next';
import { ref } from 'vue';
import AuthLayout from '@/Layouts/AuthLayout.vue';
import Input from '@/Components/ui/Input.vue';
import Button from '@/Components/ui/Button.vue';

const form = useForm({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
});

const showPass = ref(false);

const submit = () => {
    form.post(route('register'), {
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
};
</script>

<template>
    <AuthLayout>
        <Head title="Daftar" />

        <h1 class="text-2xl font-semibold text-ink-950 mb-1">Daftar</h1>
        <p class="text-sm text-ink-700 mb-8">Buat akun Srawuna gratis</p>
        
        <form class="space-y-4" @submit.prevent="submit">
            <Input 
                id="name" 
                label="Nama Lengkap" 
                required 
                v-model="form.name" 
                placeholder="Nama sesuai KTP"
                :error="form.errors.name"
                autofocus
            />

            <Input 
                id="email" 
                label="Email" 
                type="email" 
                required 
                v-model="form.email" 
                placeholder="email@contoh.com"
                :error="form.errors.email"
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
                        placeholder="Minimal 8 karakter" 
                        required 
                    />
                    <button type="button" @click="showPass = !showPass" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                        <EyeOff v-if="showPass" :size="15" />
                        <Eye v-else :size="15" />
                    </button>
                </div>
                <p v-if="form.errors.password" class="text-xs text-red-600">{{ form.errors.password }}</p>
            </div>

            <!-- Need password confirmation for Laravel Breeze -->
            <div class="flex flex-col gap-1">
                <label for="password_confirmation" class="text-sm font-medium text-ink-950">
                    Konfirmasi Kata Sandi <span class="text-red-600">*</span>
                </label>
                <div class="relative">
                    <input 
                        id="password_confirmation" 
                        :type="showPass ? 'text' : 'password'" 
                        v-model="form.password_confirmation"
                        class="w-full pl-3 pr-10 py-2 text-sm border rounded-lg bg-white focus:outline-2 focus:outline-brand-700 border-border"
                        placeholder="Ulangi kata sandi" 
                        required 
                    />
                </div>
                <p v-if="form.errors.password_confirmation" class="text-xs text-red-600">{{ form.errors.password_confirmation }}</p>
            </div>
            
            <Button type="submit" variant="primary" size="lg" class="w-full justify-center" :disabled="form.processing">
                Buat Akun
            </Button>
        </form>
        
        <p class="text-sm text-center text-ink-700 mt-6">
            Sudah punya akun?
            <Link :href="route('login')" class="text-brand-700 hover:underline">Masuk</Link>
        </p>
    </AuthLayout>
</template>
