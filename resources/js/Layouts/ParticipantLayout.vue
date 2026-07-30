<script setup>
import ParticipantNav from './ParticipantNav.vue';
</script>

<template>
    <div class="min-h-screen bg-canvas text-ink-950 flex flex-col">
        <ParticipantNav />
        <main class="flex-1 w-full max-w-5xl mx-auto px-4 py-6">
            <slot />
        </main>
    </div>
</template>
