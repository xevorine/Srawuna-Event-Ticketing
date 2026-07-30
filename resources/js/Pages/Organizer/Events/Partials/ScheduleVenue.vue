<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import InputError from '@/Components/InputError.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';

const props = defineProps<{
    event: any;
}>();

// Simple format date helper for input datetime-local
const formatDatetime = (dateString: string | null) => {
    if (!dateString) return '';
    // Laravel datetime string 'YYYY-MM-DD HH:mm:ss' or ISO
    const date = new Date(dateString);
    if (isNaN(date.getTime())) return '';
    return date.toISOString().slice(0, 16);
};

const form = useForm({
    timezone: props.event.timezone || 'Asia/Jakarta',
    starts_at: formatDatetime(props.event.starts_at),
    ends_at: formatDatetime(props.event.ends_at),
    venue_name: props.event.venue_name || '',
    venue_address: props.event.venue_address || '',
    city: props.event.city || '',
    online_access_url: props.event.online_access_url || '',
    online_access_instructions: props.event.online_access_instructions || '',
});

const submit = () => {
    form.put(route('organizer.events.update', props.event.public_id), {
        preserveScroll: true,
    });
};
</script>

<template>
    <div>
        <h3 class="text-lg font-medium text-ink-950 border-b border-border pb-2 mb-4">Jadwal & Venue</h3>
        
        <form @submit.prevent="submit" class="space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <InputLabel for="starts_at" value="Waktu Mulai" />
                    <TextInput
                        id="starts_at"
                        type="datetime-local"
                        class="mt-1 block w-full"
                        v-model="form.starts_at"
                        required
                    />
                    <InputError class="mt-2" :message="form.errors.starts_at" />
                </div>
                <div>
                    <InputLabel for="ends_at" value="Waktu Selesai" />
                    <TextInput
                        id="ends_at"
                        type="datetime-local"
                        class="mt-1 block w-full"
                        v-model="form.ends_at"
                        required
                    />
                    <InputError class="mt-2" :message="form.errors.ends_at" />
                </div>
            </div>

            <div>
                <InputLabel for="timezone" value="Zona Waktu" />
                <select
                    id="timezone"
                    class="mt-1 block w-full rounded-md border-border shadow-sm focus:border-brand-600 focus:ring-brand-600 sm:text-sm"
                    v-model="form.timezone"
                    required
                >
                    <option value="Asia/Jakarta">WIB (Asia/Jakarta)</option>
                    <option value="Asia/Makassar">WITA (Asia/Makassar)</option>
                    <option value="Asia/Jayapura">WIT (Asia/Jayapura)</option>
                </select>
                <InputError class="mt-2" :message="form.errors.timezone" />
            </div>

            <div v-if="['offline', 'hybrid'].includes(event.format)" class="mt-8">
                <h4 class="text-md font-medium text-ink-950 mb-3">Lokasi Fisik (Offline)</h4>
                <div class="space-y-4">
                    <div>
                        <InputLabel for="venue_name" value="Nama Tempat (Venue)" />
                        <TextInput
                            id="venue_name"
                            type="text"
                            class="mt-1 block w-full"
                            v-model="form.venue_name"
                            placeholder="Contoh: Gelora Bung Karno"
                        />
                        <InputError class="mt-2" :message="form.errors.venue_name" />
                    </div>
                    <div>
                        <InputLabel for="venue_address" value="Alamat Lengkap" />
                        <textarea
                            id="venue_address"
                            class="mt-1 block w-full rounded-md border-border shadow-sm focus:border-brand-600 focus:ring-brand-600 sm:text-sm"
                            rows="3"
                            v-model="form.venue_address"
                        ></textarea>
                        <InputError class="mt-2" :message="form.errors.venue_address" />
                    </div>
                    <div>
                        <InputLabel for="city" value="Kota" />
                        <TextInput
                            id="city"
                            type="text"
                            class="mt-1 block w-full"
                            v-model="form.city"
                        />
                        <InputError class="mt-2" :message="form.errors.city" />
                    </div>
                </div>
            </div>

            <div v-if="['online', 'hybrid'].includes(event.format)" class="mt-8">
                <h4 class="text-md font-medium text-ink-950 mb-3">Akses Daring (Online)</h4>
                <div class="space-y-4">
                    <div>
                        <InputLabel for="online_access_url" value="URL Akses (Zoom / GMeet / Streaming URL)" />
                        <TextInput
                            id="online_access_url"
                            type="url"
                            class="mt-1 block w-full"
                            v-model="form.online_access_url"
                            placeholder="https://..."
                        />
                        <InputError class="mt-2" :message="form.errors.online_access_url" />
                        <p class="mt-1 text-xs text-ink-700">Tautan ini hanya akan dibagikan ke peserta yang telah membayar tiket.</p>
                    </div>
                    <div>
                        <InputLabel for="online_access_instructions" value="Instruksi Akses (Misal: Passcode)" />
                        <textarea
                            id="online_access_instructions"
                            class="mt-1 block w-full rounded-md border-border shadow-sm focus:border-brand-600 focus:ring-brand-600 sm:text-sm"
                            rows="2"
                            v-model="form.online_access_instructions"
                        ></textarea>
                        <InputError class="mt-2" :message="form.errors.online_access_instructions" />
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-end">
                <PrimaryButton :class="{ 'opacity-25': form.processing }" :disabled="form.processing">
                    Simpan Perubahan
                </PrimaryButton>
            </div>
        </form>
    </div>
</template>
