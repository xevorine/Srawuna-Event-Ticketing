<script setup lang="ts">
import { computed, useSlots } from 'vue';

const props = withDefaults(defineProps<{
    variant?: 'primary' | 'secondary' | 'outline' | 'ghost' | 'danger';
    size?: 'sm' | 'md' | 'lg';
    isLoading?: boolean;
    type?: 'button' | 'submit' | 'reset';
}>(), {
    variant: 'primary',
    size: 'md',
    isLoading: false,
    type: 'button',
});

const slots = useSlots();

const baseStyles = 'inline-flex items-center justify-center font-medium transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-offset-1 disabled:opacity-50 disabled:pointer-events-none rounded-lg';

const variants = {
    primary: 'bg-brand-700 text-white hover:bg-brand-600 focus-visible:ring-brand-700',
    secondary: 'bg-ink-950 text-white hover:bg-ink-700 focus-visible:ring-ink-950',
    outline: 'border border-border bg-transparent hover:bg-gray-50 text-ink-950 focus-visible:ring-gray-300',
    ghost: 'bg-transparent hover:bg-gray-100 text-ink-700 hover:text-ink-950 focus-visible:ring-gray-300',
    danger: 'bg-danger text-white hover:bg-red-800 focus-visible:ring-danger'
};

const sizes = {
    sm: 'h-8 px-3 text-xs',
    md: 'h-10 px-4 text-sm',
    lg: 'h-12 px-6 text-base'
};

const buttonClass = computed(() => {
    return `${baseStyles} ${variants[props.variant]} ${sizes[props.size]}`;
});
</script>

<template>
    <button
        :type="type"
        :class="buttonClass"
        :disabled="isLoading"
    >
        <svg v-if="isLoading" class="animate-spin -ml-1 mr-2 h-4 w-4 text-current" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
        </svg>
        <span v-if="!isLoading && slots.leftIcon" class="mr-2">
            <slot name="leftIcon" />
        </span>
        <slot />
        <span v-if="!isLoading && slots.rightIcon" class="ml-2">
            <slot name="rightIcon" />
        </span>
    </button>
</template>
