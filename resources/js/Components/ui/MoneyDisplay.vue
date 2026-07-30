<script setup lang="ts">
import { computed } from 'vue';

const props = withDefaults(defineProps<{
    amount: number;
    currency?: string;
}>(), {
    currency: 'Rp',
});

const formattedAmount = computed(() => {
    return props.amount.toLocaleString('id-ID');
});
</script>

<template>
    <span class="tabular-nums">
        {{ currency }}{{ formattedAmount }}
    </span>
</template>
