<script setup lang="ts">
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import { Link } from '@inertiajs/vue3';
</script>

<template>
    <div class="flex min-h-screen bg-canvas">
        <!-- Left Panel (Decorative) -->
        <div class="hidden lg:flex lg:w-1/2 flex-col justify-center items-center relative overflow-hidden bg-gradient-to-br from-brand-900 via-brand-700 to-brand-500 p-12 text-white">
            <!-- Decorative blur blobs -->
            <div class="absolute top-[-10%] left-[-10%] w-96 h-96 bg-brand-400 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob"></div>
            <div class="absolute bottom-[-10%] right-[-10%] w-96 h-96 bg-brand-900 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob" style="animation-delay: 2s;"></div>
            
            <div class="w-full max-w-md relative z-10 flex flex-col items-center text-center">
                <Link href="/" class="mb-10 hover:scale-105 transition-transform duration-300">
                    <ApplicationLogo class="h-32 w-auto text-white drop-shadow-md" />
                </Link>
                <h1 class="text-5xl font-extrabold mb-6 tracking-tight drop-shadow-sm">Srawuna Event</h1>
                <p class="text-xl text-brand-50 font-medium leading-relaxed drop-shadow-sm">
                    Platform manajemen event dan penjualan tiket yang modern, cepat, dan aman.
                </p>
            </div>
        </div>

        <!-- Right Panel (Auth Form) -->
        <div class="flex w-full lg:w-1/2 flex-col justify-center items-center p-6 sm:p-12 relative">
            <div class="absolute inset-0 bg-gradient-to-br from-white to-canvas -z-10"></div>
            
            <div class="w-full max-w-md">
                <div class="lg:hidden mb-10 flex justify-center">
                    <Link href="/">
                        <ApplicationLogo class="h-20 w-auto text-brand-600 drop-shadow-sm" />
                    </Link>
                </div>

                <div class="overflow-hidden bg-white px-8 py-10 shadow-[0_8px_30px_rgb(0,0,0,0.04)] ring-1 ring-ink-900/5 sm:rounded-2xl transition-all duration-300 hover:shadow-[0_8px_30px_rgb(0,0,0,0.08)]">
                    <slot />
                </div>
            </div>
        </div>
    </div>
</template>
