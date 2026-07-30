<script setup lang="ts">
// DataTable is a wrapper component providing consistent styling for tables.
// It uses slots so developers can customize headers and rows using standard HTML tags
// (thead, tr, th, tbody, td).
</script>

<template>
    <div class="overflow-x-auto rounded-lg border border-border bg-surface">
        <table class="min-w-full divide-y divide-border text-sm text-left">
            <thead class="bg-canvas text-ink-700 uppercase tracking-wider text-xs">
                <slot name="header" />
            </thead>
            <tbody class="divide-y divide-border bg-surface text-ink-950">
                <slot />
            </tbody>
        </table>
    </div>
</template>

<style scoped>
/* Scoped styles to ensure consistent cell padding without requiring class names on every th/td */
:deep(th) {
    @apply px-4 py-3 font-semibold;
}
:deep(td) {
    @apply px-4 py-4 align-middle;
}
</style>
