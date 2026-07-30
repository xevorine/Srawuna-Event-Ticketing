<script setup lang="ts">
import { computed } from 'vue';

const props = defineProps<{
    color?: 'brand' | 'teal' | 'warning' | 'danger' | 'ink' | 'canvas' | 'surface';
}>();

const colorClasses = computed(() => {
    switch (props.color) {
        case 'brand':
            return 'bg-brand-700 text-white';
        case 'teal':
            return 'bg-teal-600 text-white';
        case 'warning':
            return 'bg-warning text-white';
        case 'danger':
            return 'bg-danger text-white';
        case 'ink':
            return 'bg-ink-700 text-white';
        case 'canvas':
            return 'bg-canvas text-ink-950 border border-border';
        case 'surface':
            return 'bg-surface text-ink-950 border border-border';
        default:
            return 'bg-ink-700 text-white';
    }
});
</script>

<template>
    <span
        :class="[
            'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium',
            colorClasses
        ]"
    >
        <slot />
    </span>
</template>
