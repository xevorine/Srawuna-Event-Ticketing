<script setup lang="ts">
import { computed } from 'vue';

const props = withDefaults(defineProps<{
    modelValue: number;
    min?: number;
    max?: number;
    disabled?: boolean;
}>(), {
    min: 0,
    max: 99,
    disabled: false,
});

const emit = defineEmits<{
    'update:modelValue': [value: number]
}>();

const decrement = () => {
    if (props.disabled || props.modelValue <= props.min) return;
    emit('update:modelValue', props.modelValue - 1);
};

const increment = () => {
    if (props.disabled || props.modelValue >= props.max) return;
    emit('update:modelValue', props.modelValue + 1);
};

const updateValue = (e: Event) => {
    const target = e.target as HTMLInputElement;
    let val = parseInt(target.value);
    
    if (isNaN(val)) val = props.min;
    if (val < props.min) val = props.min;
    if (val > props.max) val = props.max;
    
    target.value = val.toString();
    emit('update:modelValue', val);
};
</script>

<template>
    <div class="flex items-center space-x-3">
        <button
            type="button"
            @click="decrement"
            :disabled="disabled || modelValue <= min"
            class="flex h-8 w-8 items-center justify-center rounded-full border border-border bg-surface text-ink-700 transition-colors hover:bg-canvas focus:outline-none focus:ring-2 focus:ring-brand-600 disabled:opacity-50 disabled:cursor-not-allowed"
            aria-label="Kurangi"
        >
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="5" y1="12" x2="19" y2="12"></line>
            </svg>
        </button>

        <input
            type="text"
            inputmode="numeric"
            pattern="[0-9]*"
            :value="modelValue"
            @change="updateValue"
            :disabled="disabled"
            class="w-12 text-center text-sm font-medium border-transparent bg-transparent p-0 focus:ring-0 text-ink-950 tabular-nums disabled:opacity-50"
        />

        <button
            type="button"
            @click="increment"
            :disabled="disabled || modelValue >= max"
            class="flex h-8 w-8 items-center justify-center rounded-full border border-border bg-surface text-ink-700 transition-colors hover:bg-canvas focus:outline-none focus:ring-2 focus:ring-brand-600 disabled:opacity-50 disabled:cursor-not-allowed"
            aria-label="Tambah"
        >
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="12" y1="5" x2="12" y2="19"></line>
                <line x1="5" y1="12" x2="19" y2="12"></line>
            </svg>
        </button>
    </div>
</template>
