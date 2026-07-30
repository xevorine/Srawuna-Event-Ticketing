<script setup>
import { ref, computed } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { ChevronRight, Clock, AlertCircle } from 'lucide-vue-next';
import ParticipantLayout from '@/Layouts/ParticipantLayout.vue';
import MoneyDisplay from '@/Components/ui/MoneyDisplay.vue';
import Button from '@/Components/ui/Button.vue';
import Input from '@/Components/ui/Input.vue';
import Card from '@/Components/ui/Card.vue';

defineOptions({ layout: ParticipantLayout });

const props = defineProps({
    event: {
        type: Object,
        required: true,
        default: () => ({})
    },
    // tickets would ideally be an array of ticket types the user selected
    tickets: {
        type: Array,
        required: true,
        default: () => []
    },
    subtotal: {
        type: Number,
        default: 0
    },
    fee: {
        type: Number,
        default: 6000
    }
});

const agreed = ref(false);
const buyerName = ref('');
const buyerEmail = ref('');
const buyerPhone = ref('');

// For attendees, we would dynamically generate these based on `tickets` array
// But for now, we'll keep it simple to match the layout without dummy data
const attendees = ref(
    props.tickets.map(() => ({ name: '', email: '' }))
);

const total = computed(() => props.subtotal + props.fee);

// Validate all required fields
const isValid = computed(() => {
    if (!agreed.value || !buyerName.value || !buyerEmail.value) return false;
    for (const attendee of attendees.value) {
        if (!attendee.name) return false;
    }
    return true;
});

const processCheckout = () => {
    if (!isValid.value) return;
    // Call backend to process checkout
    router.post(`/events/${props.event.slug}/process-checkout`, {
        buyer: { name: buyerName.value, email: buyerEmail.value, phone: buyerPhone.value },
        attendees: attendees.value
    });
};
</script>

<template>
    <Head :title="`Checkout - ${event?.title}`" />

    <div class="max-w-3xl mx-auto px-4 py-8" v-if="event">
        <nav class="flex items-center gap-1.5 text-sm text-ink-700 mb-6">
            <Link href="/" class="hover:text-brand-700">Event</Link>
            <ChevronRight :size="13" />
            <Link :href="`/events/${event.slug}`" class="hover:text-brand-700 truncate max-w-32">{{ event.title }}</Link>
            <ChevronRight :size="13" />
            <span class="text-ink-950">Checkout</span>
        </nav>

        <!-- Countdown -->
        <div class="flex items-center gap-2 mb-6 p-3 bg-amber-50 border border-amber-200 rounded-lg">
            <Clock :size="15" class="text-amber-600 shrink-0" />
            <p class="text-sm text-amber-800">
                Kuota Anda direservasi selama <strong>14:52</strong>. Selesaikan pesanan sebelum waktu habis.
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-5 gap-8">
            <!-- Form -->
            <div class="lg:col-span-3 space-y-6">
                <Card class="p-5">
                    <h2 class="font-semibold text-ink-950 mb-4">Data Pemesan</h2>
                    <div class="space-y-4">
                        <Input id="buyer-name" label="Nama Lengkap" required v-model="buyerName" placeholder="Nama sesuai KTP" />
                        <Input id="buyer-email" label="Email" type="email" required v-model="buyerEmail" placeholder="email@contoh.com" />
                        <Input id="buyer-phone" label="Nomor Telepon" type="tel" v-model="buyerPhone" placeholder="08xxxxxxxxxx" />
                    </div>
                </Card>

                <Card class="p-5" v-for="(ticket, index) in tickets" :key="index">
                    <h2 class="font-semibold text-ink-950 mb-1">Pemegang Tiket {{ index + 1 }}</h2>
                    <p class="text-xs text-ink-700 mb-4">{{ ticket.name }} &mdash; <MoneyDisplay :amount="ticket.price" /></p>
                    <div class="space-y-4">
                        <Input :id="`att-${index}-name`" label="Nama Pemegang Tiket" required v-model="attendees[index].name" placeholder="Nama sesuai KTP" />
                        <Input :id="`att-${index}-email`" label="Email Pemegang Tiket" type="email" v-model="attendees[index].email" placeholder="email@contoh.com" hint="Tiket akan dikirimkan ke email ini" />
                    </div>
                </Card>

                <!-- Agreement -->
                <div class="flex items-start gap-3">
                    <input type="checkbox" id="agree" v-model="agreed" class="mt-0.5 rounded border-border text-brand-700 focus:ring-brand-700" />
                    <label for="agree" class="text-sm text-ink-700">
                        Saya menyetujui <span class="text-brand-700 cursor-pointer">syarat dan ketentuan</span> serta <span class="text-brand-700 cursor-pointer">kebijakan refund</span> event ini.
                    </label>
                </div>
            </div>

            <!-- Order Summary -->
            <div class="lg:col-span-2">
                <Card class="p-5 sticky top-20">
                    <h2 class="font-semibold text-ink-950 mb-4">Ringkasan Pesanan</h2>

                    <div class="flex gap-3 mb-4">
                        <img v-if="event.banner" :src="event.banner" alt="" class="w-16 h-10 rounded object-cover shrink-0" />
                        <div>
                            <p class="text-xs font-medium text-ink-950 leading-snug">{{ event.title }}</p>
                            <p class="text-xs text-ink-700">{{ event.date }}</p>
                        </div>
                    </div>

                    <hr class="border-border my-3" />

                    <div class="py-3 space-y-2 text-sm">
                        <!-- Group tickets by type for summary -->
                        <div class="flex justify-between text-ink-700" v-for="(ticket, i) in tickets" :key="'sum-'+i">
                            <span>{{ ticket.name }}</span>
                            <MoneyDisplay :amount="ticket.price" />
                        </div>
                        <div class="flex justify-between text-ink-700" v-if="tickets.length > 0">
                            <span>Biaya layanan peserta</span>
                            <MoneyDisplay :amount="fee" />
                        </div>
                    </div>

                    <hr class="border-border my-3" />

                    <div class="flex justify-between font-semibold text-ink-950 pt-3 mb-5">
                        <span>Total Pembayaran</span>
                        <MoneyDisplay :amount="total" class="text-brand-700" />
                    </div>

                    <Button
                        variant="primary"
                        size="lg"
                        class="w-full justify-center"
                        :disabled="!isValid"
                        @click="processCheckout"
                    >
                        Lanjutkan ke Pembayaran
                    </Button>

                    <div v-if="!isValid" class="flex items-start gap-2 mt-3 p-3 bg-canvas rounded-lg">
                        <AlertCircle :size="13" class="text-gray-400 mt-0.5 shrink-0" />
                        <p class="text-xs text-ink-700">Lengkapi semua data pemegang tiket dan setujui syarat untuk melanjutkan.</p>
                    </div>
                </Card>
            </div>
        </div>
    </div>
</template>
