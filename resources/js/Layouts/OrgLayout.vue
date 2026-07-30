<script setup>
import OrgSidebar from './OrgSidebar.vue';
</script>

<template>
    <div class="min-h-screen bg-canvas text-ink-950 flex h-screen overflow-hidden">
        <OrgSidebar />
        <main class="flex-1 overflow-y-auto p-6">
            <slot />
        </main>
    </div>
</template>
