<script setup lang="ts">
import { computed } from 'vue';

const props = withDefaults(defineProps<{
    variant?: 'success' | 'warning' | 'danger' | 'info' | 'neutral';
}>(), {
    variant: 'neutral',
});

const baseStyles = 'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium';

const variants = {
    success: 'bg-teal-600/10 text-teal-600',
    warning: 'bg-warning/10 text-warning',
    danger: 'bg-danger/10 text-danger',
    info: 'bg-blue-100 text-blue-800',
    neutral: 'bg-gray-100 text-gray-800'
};

const badgeClass = computed(() => {
    return `${baseStyles} ${variants[props.variant]}`;
});
</script>

<template>
    <span :class="badgeClass">
        <slot />
    </span>
</template>
