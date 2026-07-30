<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import AuthLayout from '@/Layouts/AuthLayout.vue';
import Input from '@/Components/ui/Input.vue';
import Button from '@/Components/ui/Button.vue';

defineProps({
    status: {
        type: String,
    },
});

const form = useForm({
    email: '',
});

const submit = () => {
    form.post(route('password.email'));
};
</script>

<template>
    <AuthLayout>
        <Head title="Lupa Kata Sandi" />

        <div v-if="status" class="mb-4 text-sm font-medium text-green-600">
            {{ status }}
        </div>

        <h1 class="text-2xl font-semibold text-ink-950 mb-1">Lupa Kata Sandi</h1>
        <p class="text-sm text-ink-700 mb-8">Masukkan email Anda untuk menerima tautan reset.</p>
        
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
            
            <Button type="submit" variant="primary" size="lg" class="w-full justify-center" :disabled="form.processing">
                Kirim Tautan Reset
            </Button>
        </form>
        
        <p class="text-sm text-center text-ink-700 mt-6">
            <Link :href="route('login')" class="text-brand-700 hover:underline">&larr; Kembali ke Masuk</Link>
        </p>
    </AuthLayout>
</template>
