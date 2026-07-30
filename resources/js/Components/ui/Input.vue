<script setup lang="ts">
import { onMounted, ref, useSlots, computed } from 'vue';

const model = defineModel<string>({ required: true });

const props = defineProps<{
    error?: string;
    type?: string;
    placeholder?: string;
}>();

const input = ref<HTMLInputElement | null>(null);
const slots = useSlots();

onMounted(() => {
    if (input.value?.hasAttribute('autofocus')) {
        input.value?.focus();
    }
});

defineExpose({ focus: () => input.value?.focus() });

const inputClass = computed(() => {
    return `flex h-10 w-full rounded-md border bg-white px-3 py-2 text-sm
            file:border-0 file:bg-transparent file:text-sm file:font-medium
            placeholder:text-gray-400
            focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-offset-2
            disabled:cursor-not-allowed disabled:opacity-50
            ${props.error ? 'border-red-500 focus-visible:ring-red-500' : 'border-gray-300 focus-visible:ring-brand-600'}
            ${slots.leftIcon ? 'pl-10' : ''}`;
});
</script>

<template>
    <div class="w-full">
        <div class="relative">
            <div v-if="slots.leftIcon" class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-500">
                <slot name="leftIcon" />
            </div>
            <input
                :type="type || 'text'"
                :placeholder="placeholder"
                :class="inputClass"
                v-model="model"
                ref="input"
            />
        </div>
        <p v-if="error" class="mt-1.5 text-sm text-red-500">
            {{ error }}
        </p>
    </div>
</template>
