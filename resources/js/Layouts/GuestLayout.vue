<script setup lang="ts">
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import { Link } from '@inertiajs/vue3';
</script>

<template>
    <div class="flex min-h-screen bg-canvas">
        <!-- Left Panel (Decorative) -->
        <div class="hidden lg:flex lg:w-1/2 flex-col justify-center items-center bg-gradient-to-br from-brand-700 to-brand-600 p-12 text-white">
            <div class="w-full max-w-md">
                <Link href="/">
                    <ApplicationLogo class="h-24 w-auto fill-current text-white mb-8" />
                </Link>
                <h1 class="text-4xl font-bold mb-4">Srawuna Event Ticketing</h1>
                <p class="text-lg opacity-90">
                    Platform manajemen event dan penjualan tiket yang mudah, cepat, dan aman.
                </p>
            </div>
        </div>

        <!-- Right Panel (Auth Form) -->
        <div class="flex w-full lg:w-1/2 flex-col justify-center items-center p-6 sm:p-12">
            <div class="w-full max-w-md">
                <div class="lg:hidden mb-8 flex justify-center">
                    <Link href="/">
                        <ApplicationLogo class="h-16 w-auto fill-current text-brand-700" />
                    </Link>
                </div>

                <div class="overflow-hidden bg-surface border border-border px-6 py-8 shadow-sm sm:rounded-lg">
                    <slot />
                </div>
            </div>
        </div>
    </div>
</template>
