<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ChevronRight } from 'lucide-vue-next';
import OrgLayout from '@/Layouts/OrgLayout.vue';
import Card from '@/Components/ui/Card.vue';
import Button from '@/Components/ui/Button.vue';
import Input from '@/Components/ui/Input.vue';

defineOptions({ layout: OrgLayout });

const props = defineProps({
    categories: Array
});

const form = useForm({
    title: '',
    category_id: '',
    format: 'offline'
});

const submit = () => {
    form.post(route('organizer.events.store'));
};
</script>

<template>
    <Head title="Buat Event Baru (Org)" />

    <div class="p-6 max-w-4xl">
        <div class="flex items-center gap-2 text-sm text-ink-700 mb-6">
            <Link href="/organizer/events" class="hover:text-brand-700">Event</Link>
            <ChevronRight :size="13" />
            <span class="text-ink-950">Buat Event Baru</span>
        </div>

        <h1 class="text-lg font-semibold text-ink-950 mb-6">Buat Event Baru</h1>

        <!-- Step content -->
        <Card class="p-6">
            <h2 class="font-semibold text-ink-950 mb-5">Informasi Dasar</h2>
            <form @submit.prevent="submit" class="space-y-4">
                <Input id="title" label="Judul Event" required v-model="form.title" placeholder="Nama event yang menarik" :error="form.errors.title" />
                
                <div class="grid grid-cols-2 gap-4">
                    <div class="flex flex-col gap-1">
                        <label class="text-sm font-medium text-ink-950">Kategori <span class="text-red-600">*</span></label>
                        <select v-model="form.category_id" class="px-3 py-2 text-sm border border-border rounded-lg bg-white focus:outline-2 focus:outline-brand-700">
                            <option value="">Pilih kategori</option>
                            <option v-for="c in categories" :key="c.id" :value="c.id">{{ c.name }}</option>
                        </select>
                        <span v-if="form.errors.category_id" class="text-xs text-red-600">{{ form.errors.category_id }}</span>
                    </div>
                    <div class="flex flex-col gap-1">
                        <label class="text-sm font-medium text-ink-950">Format <span class="text-red-600">*</span></label>
                        <div class="flex gap-2">
                            <button type="button" v-for="f in ['offline', 'online', 'hybrid']" :key="f" @click="form.format = f"
                                class="flex-1 py-2 text-sm rounded-lg border transition-colors capitalize"
                                :class="form.format === f ? 'border-brand-700 bg-brand-50 text-brand-700 font-medium' : 'border-border text-ink-700 hover:border-brand-700'">
                                {{ f }}
                            </button>
                        </div>
                        <span v-if="form.errors.format" class="text-xs text-red-600">{{ form.errors.format }}</span>
                    </div>
                </div>
                <div v-if="form.format === 'hybrid' || form.format === 'online'" class="p-3 bg-purple-50 border border-purple-200 rounded-lg text-xs text-purple-700">
                    Event {{ form.format }} memerlukan URL meeting dan petunjuk akses yang dapat Anda isi di langkah selanjutnya.
                </div>

                <div class="flex justify-end mt-6">
                    <Button type="submit" variant="primary" :disabled="form.processing">
                        Buat Event
                    </Button>
                </div>
            </form>
        </Card>
    </div>
</template>
