<script setup lang="ts">
import { ref, onMounted } from 'vue';
import { Eye, EyeOff } from '@lucide/vue'; 

const model = defineModel<string>({ required: true });

const input = ref<HTMLInputElement | null>(null);
const showPassword = ref(false);

const togglePassword = () => {
    showPassword.value = !showPassword.value;
};

onMounted(() => {
    if (input.value?.hasAttribute('autofocus')) {
        input.value?.focus();
    }
});

defineExpose({ focus: () => input.value?.focus() });
</script>

<template>
    <div class="relative">
        <input
            :type="showPassword ? 'text' : 'password'"
            class="rounded-md border-border bg-surface text-ink-950 shadow-sm focus:border-brand-600 focus:ring-brand-600 w-full"
            v-model="model"
            ref="input"
            v-bind="$attrs"
        />
        <button
            type="button"
            @click="togglePassword"
            class="absolute inset-y-0 right-0 flex items-center pr-3 text-ink-700 hover:text-ink-950 focus:outline-none"
            tabindex="-1"
        >
            <component :is="showPassword ? EyeOff : Eye" class="h-5 w-5" aria-hidden="true" />
        </button>
    </div>
</template>
