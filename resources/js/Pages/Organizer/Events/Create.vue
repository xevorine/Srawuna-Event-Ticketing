<script setup lang="ts">
import { Head, useForm, Link } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import InputError from '@/Components/InputError.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';

defineProps<{
    categories: Array<{ id: number; name: string }>;
}>();

const form = useForm({
    title: '',
    category_id: '',
    format: 'offline',
});

const submit = () => {
    form.post(route('organizer.events.store'));
};
</script>

<template>
    <Head title="Buat Event Baru" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center space-x-4">
                <Link :href="route('organizer.events.index')" class="text-ink-700 hover:text-ink-950">
                    &larr; Kembali
                </Link>
                <h2 class="text-xl font-semibold leading-tight text-ink-950">
                    Buat Event Baru
                </h2>
            </div>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-3xl sm:px-6 lg:px-8">
                <div class="bg-surface shadow sm:rounded-lg">
                    <form @submit.prevent="submit" class="p-6 space-y-6">
                        
                        <div>
                            <InputLabel for="title" value="Nama Event" />
                            <TextInput
                                id="title"
                                type="text"
                                class="mt-1 block w-full"
                                v-model="form.title"
                                required
                                autofocus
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
                                <option value="" disabled>Pilih Kategori</option>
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
                        </div>

                        <div class="flex items-center justify-end">
                            <PrimaryButton :class="{ 'opacity-25': form.processing }" :disabled="form.processing">
                                Lanjutkan
                            </PrimaryButton>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
