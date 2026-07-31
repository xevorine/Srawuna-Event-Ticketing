<script setup lang="ts">
import { useForm, usePage } from '@inertiajs/vue3';
import InputLabel from '@/Components/InputLabel.vue';
import InputError from '@/Components/InputError.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';

const props = defineProps<{
    event: any;
}>();

const form = useForm({
    _method: 'PUT',
    summary: props.event.summary || '',
    description: props.event.description || '',
    banner_path: null as File | null,
});

const handleFileUpload = (event: Event) => {
    const target = event.target as HTMLInputElement;
    if (target && target.files) {
        form.banner_path = target.files[0];
    }
};

const submit = () => {
    form.post(route('organizer.events.update', props.event.public_id), {
        preserveScroll: true,
    });
};
</script>

<template>
    <div>
        <h3 class="text-lg font-medium text-ink-950 border-b border-border pb-2 mb-4">Media & Deskripsi</h3>
        
        <form @submit.prevent="submit" class="space-y-6" enctype="multipart/form-data">
            
            <div v-if="event.banner_path" class="mb-4">
                <p class="text-sm text-ink-700 mb-2">Banner Saat Ini:</p>
                <img :src="event.banner_path.startsWith('http') ? event.banner_path : '/storage/' + event.banner_path" alt="Banner Event" class="h-48 object-cover rounded-lg shadow-sm border border-border">
            </div>

            <div>
                <InputLabel for="banner" value="Upload Banner Baru (Gambar)" />
                <input
                    id="banner"
                    type="file"
                    class="mt-1 block w-full text-sm text-ink-700
                    file:mr-4 file:py-2 file:px-4
                    file:rounded-full file:border-0
                    file:text-sm file:font-semibold
                    file:bg-brand-50 file:text-brand-700
                    hover:file:bg-brand-100"
                    accept="image/*"
                    @change="handleFileUpload"
                />
                <InputError class="mt-2" :message="form.errors.banner_path" />
                <p class="mt-1 text-xs text-ink-700">Rasio disarankan 16:9 atau minimal lebar 1200px.</p>
            </div>

            <div>
                <InputLabel for="summary" value="Ringkasan Singkat (Maks 1000 karakter)" />
                <textarea
                    id="summary"
                    class="mt-1 block w-full rounded-md border-border shadow-sm focus:border-brand-600 focus:ring-brand-600 sm:text-sm"
                    rows="3"
                    v-model="form.summary"
                ></textarea>
                <InputError class="mt-2" :message="form.errors.summary" />
            </div>

            <div>
                <InputLabel for="description" value="Deskripsi Lengkap" />
                <textarea
                    id="description"
                    class="mt-1 block w-full rounded-md border-border shadow-sm focus:border-brand-600 focus:ring-brand-600 sm:text-sm"
                    rows="8"
                    v-model="form.description"
                ></textarea>
                <InputError class="mt-2" :message="form.errors.description" />
            </div>

            <div class="flex items-center justify-end">
                <PrimaryButton :class="{ 'opacity-25': form.processing }" :disabled="form.processing">
                    Simpan Perubahan
                </PrimaryButton>
            </div>
        </form>
    </div>
</template>
