<script setup lang="ts">
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import { Link } from '@inertiajs/vue3';
</script>

<template>
    <div
        class="flex min-h-screen flex-col items-center bg-canvas pt-6 sm:justify-center sm:pt-0"
    >
        <div>
            <Link href="/">
                <ApplicationLogo class="h-20 w-20 fill-current text-brand-700" />
            </Link>
        </div>

        <div
            class="mt-6 w-full overflow-hidden bg-surface border border-border px-6 py-4 shadow-sm sm:max-w-md sm:rounded-lg"
        >
            <slot />
        </div>
    </div>
</template>
