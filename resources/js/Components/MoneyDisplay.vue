<script setup lang="ts">
import { computed } from 'vue';

const props = defineProps<{
    amount: number;
    showCurrency?: boolean;
}>();

const formattedAmount = computed(() => {
    return new Intl.NumberFormat('id-ID', {
        style: props.showCurrency !== false ? 'currency' : 'decimal',
        currency: 'IDR',
        minimumFractionDigits: 0,
        maximumFractionDigits: 0,
    }).format(props.amount);
});
</script>

<template>
    <span class="tabular-nums font-medium whitespace-nowrap">
        {{ formattedAmount }}
    </span>
</template>
