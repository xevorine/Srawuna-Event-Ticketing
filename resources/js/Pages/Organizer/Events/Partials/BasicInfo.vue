<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import InputError from '@/Components/InputError.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';

const props = defineProps<{
    event: any;
    categories: Array<{ id: number; name: string }>;
}>();

const form = useForm({
    title: props.event.title,
    category_id: props.event.category_id,
    format: props.event.format,
});

const submit = () => {
    form.put(route('organizer.events.update', props.event.public_id), {
        preserveScroll: true,
    });
};
</script>

<template>
    <div>
        <h3 class="text-lg font-medium text-ink-950 border-b border-border pb-2 mb-4">Informasi Dasar</h3>
        
        <form @submit.prevent="submit" class="space-y-6">
            <div>
                <InputLabel for="title" value="Nama Event" />
                <TextInput
                    id="title"
                    type="text"
                    class="mt-1 block w-full"
                    v-model="form.title"
                    required
                />
                <InputError class="mt-2" :message="form.errors.title" />
            </div>

            <div>
                <InputLabel for="category" value="Kategori" />
                <select
                    id="category"
                    class="mt-1 block w-full rounded-md border-border shadow-sm focus:border-brand-600 focus:ring-brand-600 sm:text-sm"
                    v-model="form.category_id"
                    required
                >
                    <option v-for="cat in categories" :key="cat.id" :value="cat.id">
                        {{ cat.name }}
                    </option>
                </select>
                <InputError class="mt-2" :message="form.errors.category_id" />
            </div>

            <div>
                <InputLabel for="format" value="Format Event" />
                <select
                    id="format"
                    class="mt-1 block w-full rounded-md border-border shadow-sm focus:border-brand-600 focus:ring-brand-600 sm:text-sm"
                    v-model="form.format"
                    required
                >
                    <option value="offline">Tatap Muka (Offline)</option>
                    <option value="online">Daring (Online)</option>
                    <option value="hybrid">Campuran (Hybrid)</option>
                </select>
                <InputError class="mt-2" :message="form.errors.format" />
                <p class="mt-1 text-xs text-ink-700">Perubahan format dapat memengaruhi input lokasi (venue) dan link akses online.</p>
            </div>

            <div class="flex items-center justify-end">
                <PrimaryButton :class="{ 'opacity-25': form.processing }" :disabled="form.processing">
                    Simpan Perubahan
                </PrimaryButton>
            </div>
        </form>
    </div>
</template>
