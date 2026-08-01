<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import OrgLayout from '@/Layouts/OrgLayout.vue';
import Card from '@/Components/ui/Card.vue';
import Input from '@/Components/ui/Input.vue';
import Button from '@/Components/ui/Button.vue';
import Label from '@/Components/ui/Label.vue';
import InputError from '@/Components/ui/InputError.vue';

defineOptions({ layout: OrgLayout });

const props = defineProps({
    organization: Object,
});

const form = useForm({
    name: props.organization.name || '',
    slug: props.organization.slug || '',
    legal_name: props.organization.legal_name || '',
    email: props.organization.email || '',
    phone: props.organization.phone || '',
});

const submit = () => {
    form.put(route('organizer.settings.update'));
};
</script>

<template>
    <Head title="Pengaturan Organisasi" />

    <div class="p-6 max-w-4xl space-y-6">
        <div>
            <h1 class="text-2xl font-bold text-ink-950">Pengaturan Organisasi</h1>
            <p class="text-ink-600 mt-1">Kelola detail informasi dan profil organisasi Anda di sini.</p>
        </div>
        
        <Card class="p-6">
            <form @submit.prevent="submit" class="space-y-5">
                <!-- Name -->
                <div>
                    <Label for="name" required>Nama Organisasi</Label>
                    <Input id="name" type="text" v-model="form.name" class="mt-1 block w-full" required />
                    <InputError class="mt-2" :message="form.errors.name" />
                </div>

                <!-- Slug -->
                <div>
                    <Label for="slug" required>Slug URL</Label>
                    <Input id="slug" type="text" v-model="form.slug" class="mt-1 block w-full" required />
                    <p class="mt-1 text-sm text-ink-500">Slug digunakan untuk tautan halaman organisasi Anda.</p>
                    <InputError class="mt-2" :message="form.errors.slug" />
                </div>

                <!-- Legal Name -->
                <div>
                    <Label for="legal_name">Nama Legal / Perusahaan</Label>
                    <Input id="legal_name" type="text" v-model="form.legal_name" class="mt-1 block w-full" />
                    <InputError class="mt-2" :message="form.errors.legal_name" />
                </div>

                <!-- Email -->
                <div>
                    <Label for="email" required>Alamat Email</Label>
                    <Input id="email" type="email" v-model="form.email" class="mt-1 block w-full" required />
                    <InputError class="mt-2" :message="form.errors.email" />
                </div>

                <!-- Phone -->
                <div>
                    <Label for="phone">Nomor Telepon</Label>
                    <Input id="phone" type="text" v-model="form.phone" class="mt-1 block w-full" />
                    <InputError class="mt-2" :message="form.errors.phone" />
                </div>

                <div class="pt-4 border-t border-border flex justify-end">
                    <Button type="submit" :disabled="form.processing">
                        Simpan Perubahan
                    </Button>
                </div>
            </form>
        </Card>
    </div>
</template>
