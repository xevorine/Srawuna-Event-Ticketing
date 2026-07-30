<script setup lang="ts">
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import DeleteUserForm from './Partials/DeleteUserForm.vue';
import UpdatePasswordForm from './Partials/UpdatePasswordForm.vue';
import UpdateProfileInformationForm from './Partials/UpdateProfileInformationForm.vue';
import { Head, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

defineProps<{
    mustVerifyEmail?: boolean;
    status?: string;
}>();

const user = usePage().props.auth.user;
const userInitials = computed(() => {
    return user.name
        .split(' ')
        .map((n: string) => n[0])
        .join('')
        .substring(0, 2)
        .toUpperCase();
});
</script>

<template>
    <Head title="Profil" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-ink-950">
                Pengaturan Profil
            </h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-3xl space-y-8 sm:px-6 lg:px-8">
                <!-- Profil Header -->
                <div class="flex items-center gap-6 bg-surface border border-border p-6 shadow-sm sm:rounded-lg">
                    <div class="flex h-20 w-20 shrink-0 items-center justify-center rounded-full bg-brand-600 text-2xl font-bold text-white">
                        {{ userInitials }}
                    </div>
                    <div>
                        <h3 class="text-2xl font-bold text-ink-950">{{ user.name }}</h3>
                        <p class="text-ink-700">{{ user.email }}</p>
                    </div>
                </div>

                <div class="bg-surface border border-border p-6 shadow-sm sm:rounded-lg sm:p-8">
                    <UpdateProfileInformationForm
                        :must-verify-email="mustVerifyEmail"
                        :status="status"
                        class="max-w-xl"
                    />
                </div>

                <div class="bg-surface border border-border p-6 shadow-sm sm:rounded-lg sm:p-8">
                    <UpdatePasswordForm class="max-w-xl" />
                </div>

                <div class="bg-surface border border-border p-6 shadow-sm sm:rounded-lg sm:p-8">
                    <DeleteUserForm class="max-w-xl" />
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
