<script setup lang="ts">
import { computed } from 'vue';
import { useForm } from '@inertiajs/vue3';
import PrimaryButton from '@/Components/PrimaryButton.vue';

const props = defineProps<{
    event: any;
}>();

const form = useForm({});

const submit = () => {
    form.post(route('organizer.events.submit', props.event.public_id));
};

const checks = computed(() => {
    return {
        basic: !!(props.event.title && props.event.category_id && props.event.format),
        schedule: !!(props.event.timezone && props.event.starts_at && props.event.ends_at),
        venue: props.event.format !== 'online' ? !!(props.event.venue_name && props.event.venue_address && props.event.city) : true,
        online: props.event.format !== 'offline' ? !!(props.event.online_access_url && props.event.online_access_instructions) : true,
        media: !!(props.event.summary && props.event.description), // Note: banner is not strictly checked here but good to have
        policies: !!(props.event.terms && props.event.refund_policy),
        tickets: props.event.ticket_types && props.event.ticket_types.length > 0,
    };
});

const isReady = computed(() => {
    return Object.values(checks.value).every(Boolean);
});
</script>

<template>
    <div>
        <h3 class="text-lg font-medium text-ink-950 border-b border-border pb-2 mb-4">Review & Publish</h3>
        
        <div v-if="event.status !== 'draft' && event.status !== 'rejected'" class="bg-blue-50 border border-blue-200 text-blue-800 rounded-md p-4 mb-6">
            <h4 class="font-medium mb-1">Event Tidak Berada dalam Status Draft</h4>
            <p class="text-sm">Status event saat ini adalah <strong>{{ event.status }}</strong>. Anda tidak dapat mengajukan ulang event yang sudah diajukan atau dipublikasikan.</p>
        </div>

        <div v-else>
            <p class="text-ink-700 mb-6">
                Sebelum event Anda dapat dilihat oleh publik dan tiket dapat dibeli, tim Admin Srawuna akan melakukan peninjauan. 
                Pastikan semua informasi di bawah ini sudah lengkap dan valid.
            </p>

            <ul class="space-y-3 mb-8">
                <li class="flex items-center">
                    <svg v-if="checks.basic" class="h-5 w-5 text-teal-600 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    <svg v-else class="h-5 w-5 text-danger mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    <span :class="checks.basic ? 'text-ink-950' : 'text-danger font-medium'">Informasi dasar lengkap (Nama, Kategori, Format)</span>
                </li>
                <li class="flex items-center">
                    <svg v-if="checks.schedule" class="h-5 w-5 text-teal-600 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    <svg v-else class="h-5 w-5 text-danger mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    <span :class="checks.schedule ? 'text-ink-950' : 'text-danger font-medium'">Jadwal lengkap (Waktu mulai, waktu selesai, zona waktu)</span>
                </li>
                <li v-if="event.format !== 'online'" class="flex items-center">
                    <svg v-if="checks.venue" class="h-5 w-5 text-teal-600 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    <svg v-else class="h-5 w-5 text-danger mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    <span :class="checks.venue ? 'text-ink-950' : 'text-danger font-medium'">Lokasi fisik (Offline/Hybrid) sudah diisi</span>
                </li>
                <li v-if="event.format !== 'offline'" class="flex items-center">
                    <svg v-if="checks.online" class="h-5 w-5 text-teal-600 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    <svg v-else class="h-5 w-5 text-danger mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    <span :class="checks.online ? 'text-ink-950' : 'text-danger font-medium'">Akses tautan (Online/Hybrid) sudah diisi</span>
                </li>
                <li class="flex items-center">
                    <svg v-if="checks.tickets" class="h-5 w-5 text-teal-600 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    <svg v-else class="h-5 w-5 text-danger mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    <span :class="checks.tickets ? 'text-ink-950' : 'text-danger font-medium'">Memiliki minimal 1 tipe tiket</span>
                </li>
                <li class="flex items-center">
                    <svg v-if="checks.media" class="h-5 w-5 text-teal-600 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    <svg v-else class="h-5 w-5 text-danger mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    <span :class="checks.media ? 'text-ink-950' : 'text-danger font-medium'">Ringkasan dan deskripsi lengkap</span>
                </li>
                <li class="flex items-center">
                    <svg v-if="checks.policies" class="h-5 w-5 text-teal-600 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    <svg v-else class="h-5 w-5 text-danger mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    <span :class="checks.policies ? 'text-ink-950' : 'text-danger font-medium'">Syarat, Ketentuan, dan Kebijakan Refund diisi</span>
                </li>
            </ul>

            <div v-if="form.errors && Object.keys(form.errors).length > 0" class="mb-6 p-4 bg-red-50 text-danger rounded border border-red-200">
                <p class="font-medium mb-1">Gagal mengajukan review:</p>
                <ul class="list-disc pl-5">
                    <li v-for="error in form.errors" :key="error">{{ error }}</li>
                </ul>
            </div>

            <form @submit.prevent="submit" class="border-t border-border pt-6 mt-6">
                <p class="text-sm text-ink-700 mb-4">
                    Dengan menekan tombol di bawah ini, Anda menyatakan bahwa semua informasi yang diisi adalah benar dan mematuhi aturan platform Srawuna. 
                    Anda tidak akan dapat mengubah detail jadwal dan jenis tiket selama masa peninjauan.
                </p>
                <PrimaryButton :class="{ 'opacity-25': !isReady || form.processing }" :disabled="!isReady || form.processing">
                    Ajukan Publikasi
                </PrimaryButton>
            </form>
        </div>
    </div>
</template>
