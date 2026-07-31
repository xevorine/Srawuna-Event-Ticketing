<script setup lang="ts">
import { onMounted, ref } from 'vue';

const model = defineModel<string | number | null>({ required: true });

const input = ref<HTMLInputElement | null>(null);

onMounted(() => {
    if (input.value?.hasAttribute('autofocus')) {
        input.value?.focus();
    }
});

defineExpose({ focus: () => input.value?.focus() });
</script>

<template>
    <input
        class="rounded-md border-border shadow-sm focus:border-brand-600 focus:ring-brand-600"
        v-model="model"
        ref="input"
    />
</template>
