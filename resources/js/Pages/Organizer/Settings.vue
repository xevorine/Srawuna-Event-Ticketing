<script setup>
import { Head } from '@inertiajs/vue3';
import OrgLayout from '@/Layouts/OrgLayout.vue';
import Card from '@/Components/ui/Card.vue';

defineOptions({ layout: OrgLayout });
</script>

<template>
    <Head title="Pengaturan Organisasi" />

    <div class="p-6 max-w-6xl space-y-6">
        <h1 class="text-2xl font-bold text-ink-950">Pengaturan Organisasi</h1>
        
        <Card class="p-6 text-center">
            <h2 class="text-lg font-medium text-ink-900 mb-2">Segera Hadir</h2>
            <p class="text-ink-700">Fitur pengaturan organisasi saat ini sedang dalam pengembangan.</p>
        </Card>
    </div>
</template>
