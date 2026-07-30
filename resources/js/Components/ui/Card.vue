<script setup>
defineProps({
    class: {
        type: String,
        default: ''
    }
});
</script>

<template>
    <div :class="['bg-white border border-border rounded-lg', $props.class]">
        <slot />
    </div>
</template>
