<script setup lang="ts">
import { computed, ref } from 'vue';
import { Head, useForm, usePage } from '@inertiajs/vue3';
import axios from 'axios';
import PublicLayout from '@/Layouts/PublicLayout.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import InputLabel from '@/Components/InputLabel.vue';
import InputError from '@/Components/InputError.vue';
import MoneyDisplay from '@/Components/MoneyDisplay.vue';
import type { Event, TicketType } from '@/types';

interface CartItem {
    ticket_type_id: number;
    quantity: number;
    ticket_type: TicketType;
}

const props = defineProps<{
    event: Event;
    cart: CartItem[];
}>();

const user = usePage().props.auth.user;

// Initialize form structure
const formTickets = props.cart.map(item => {
    const attendees = Array.from({ length: item.quantity }, (_, i) => {
        // Auto-fill the first attendee with the logged-in user's data
        if (i === 0 && props.cart.length === 1 || i === 0) {
             return { name: user?.name || '', email: user?.email || '' };
        }
        return { name: '', email: '' };
    });

    return {
        ticket_type_id: item.ticket_type_id,
        quantity: item.quantity,
        attendees,
        // Keep a reference to the ticket type for UI rendering
        _ticket_type: item.ticket_type
    };
});

const form = useForm({
    tickets: formTickets,
    promotion_code: '',
    error: ''
});

const promoCodeInput = ref('');
const appliedPromo = ref<{ code: string, discount_type: string, discount_value: number } | null>(null);
const promoError = ref('');
const applyingPromo = ref(false);

const subTotalAmount = computed(() => {
    return props.cart.reduce((sum, item) => sum + (item.quantity * item.ticket_type.price), 0);
});

const discountAmount = computed(() => {
    if (!appliedPromo.value) return 0;
    
    if (appliedPromo.value.discount_type === 'percentage') {
        return Math.round(subTotalAmount.value * (appliedPromo.value.discount_value / 100));
    }
    
    return appliedPromo.value.discount_value;
});

const totalAmount = computed(() => {
    return Math.max(0, subTotalAmount.value - discountAmount.value);
});

const totalTickets = computed(() => {
    return props.cart.reduce((sum, item) => sum + item.quantity, 0);
});

const submit = () => {
    // Clean up temporary UI properties before sending
    const payload = form.tickets.map(t => ({
        ticket_type_id: t.ticket_type_id,
        quantity: t.quantity,
        attendees: t.attendees
    }));
    
    // We transform the payload before sending
    form.transform((data) => ({
        ...data,
        tickets: payload,
        promotion_code: appliedPromo.value ? appliedPromo.value.code : null
    })).post(route('checkout.store', props.event.slug));
};

const applyPromo = async () => {
    if (!promoCodeInput.value) return;
    
    applyingPromo.value = true;
    promoError.value = '';
    
    try {
        const response = await axios.post(route('checkout.validate-promo', props.event.slug), {
            promotion_code: promoCodeInput.value
        });
        
        if (response.data.valid) {
            appliedPromo.value = response.data.promotion;
            promoCodeInput.value = '';
        }
    } catch (error: any) {
        if (error.response?.data?.message) {
            promoError.value = error.response.data.message;
        } else {
            promoError.value = 'Gagal memvalidasi kode promo.';
        }
        appliedPromo.value = null;
    } finally {
        applyingPromo.value = false;
    }
};

const removePromo = () => {
    appliedPromo.value = null;
    promoCodeInput.value = '';
    promoError.value = '';
};
</script>

<template>
    <Head title="Checkout" />

    <PublicLayout>
        <div class="py-12">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                
                <div class="mb-8">
                    <h1 class="text-3xl font-bold text-ink-950">Selesaikan Pemesanan</h1>
                    <p class="mt-2 text-ink-700">Lengkapi data peserta untuk tiket Anda.</p>
                </div>

                <div class="lg:grid lg:grid-cols-12 lg:gap-8 items-start">
                    
                    <!-- Left Column: Form -->
                    <div class="lg:col-span-7 xl:col-span-8 space-y-8">
                        
                        <form @submit.prevent="submit" id="checkout-form" class="space-y-8">
                            
                            <!-- Iterate over each ticket type in the cart -->
                            <div v-for="(ticketGroup, groupIndex) in form.tickets" :key="ticketGroup.ticket_type_id" class="bg-surface border border-border rounded-xl shadow-sm overflow-hidden">
                                <div class="bg-canvas px-6 py-4 border-b border-border">
                                    <h2 class="text-lg font-semibold text-ink-950">
                                        {{ ticketGroup.quantity }}x {{ ticketGroup._ticket_type.name }}
                                    </h2>
                                </div>
                                
                                <div class="p-6 space-y-8">
                                    <!-- Iterate over the quantity of this ticket type -->
                                    <div v-for="(attendee, attendeeIndex) in ticketGroup.attendees" :key="attendeeIndex" class="space-y-4">
                                        <div class="flex items-center gap-2">
                                            <div class="w-6 h-6 rounded-full bg-brand-100 text-brand-700 flex items-center justify-center text-xs font-bold">
                                                {{ attendeeIndex + 1 }}
                                            </div>
                                            <h3 class="font-medium text-ink-950">Data Peserta {{ attendeeIndex + 1 }}</h3>
                                        </div>
                                        
                                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pl-8">
                                            <div>
                                                <InputLabel :for="`name_${groupIndex}_${attendeeIndex}`" value="Nama Lengkap" />
                                                <TextInput
                                                    :id="`name_${groupIndex}_${attendeeIndex}`"
                                                    type="text"
                                                    class="mt-1 block w-full"
                                                    v-model="attendee.name"
                                                    required
                                                />
                                                <InputError class="mt-2" :message="form.errors[`tickets.${groupIndex}.attendees.${attendeeIndex}.name`]" />
                                            </div>
                                            
                                            <div>
                                                <InputLabel :for="`email_${groupIndex}_${attendeeIndex}`" value="Alamat Email" />
                                                <TextInput
                                                    :id="`email_${groupIndex}_${attendeeIndex}`"
                                                    type="email"
                                                    class="mt-1 block w-full"
                                                    v-model="attendee.email"
                                                    required
                                                />
                                                <InputError class="mt-2" :message="form.errors[`tickets.${groupIndex}.attendees.${attendeeIndex}.email`]" />
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </form>
                    </div>

                    <!-- Right Column: Order Summary -->
                    <div class="mt-8 lg:mt-0 lg:col-span-5 xl:col-span-4 lg:sticky lg:top-24">
                        <div class="bg-surface border border-border rounded-xl shadow-sm overflow-hidden">
                            <div class="p-6">
                                <h3 class="text-lg font-bold text-ink-950 mb-4">Ringkasan Pesanan</h3>
                                
                                <div class="flex gap-4 mb-6 pb-6 border-b border-border">
                                    <img 
                                        v-if="event.banner_path" 
                                        :src="`/storage/${event.banner_path}`" 
                                        :alt="event.title"
                                        class="w-24 h-16 object-cover rounded-md"
                                    />
                                    <div v-else class="w-24 h-16 bg-canvas rounded-md flex items-center justify-center">
                                        <span class="text-xs text-ink-500">No Cover</span>
                                    </div>
                                    <div>
                                        <h4 class="font-semibold text-ink-950 line-clamp-2">{{ event.title }}</h4>
                                        <p class="text-sm text-ink-500 mt-1">{{ new Date(event.starts_at).toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' }) }}</p>
                                    </div>
                                </div>

                                <div class="space-y-3 mb-6 pb-6 border-b border-border">
                                    <div v-for="item in cart" :key="item.ticket_type_id" class="flex justify-between text-sm">
                                        <span class="text-ink-700">{{ item.quantity }}x {{ item.ticket_type.name }}</span>
                                        <span class="font-medium text-ink-950">
                                            <MoneyDisplay :amount="item.ticket_type.price * item.quantity" />
                                        </span>
                                    </div>
                                </div>

                                <!-- Promo Code Section -->
                                <div class="mb-6 pb-6 border-b border-border">
                                    <div v-if="appliedPromo" class="bg-teal-50 border border-teal-200 rounded-lg p-3 flex justify-between items-center">
                                        <div>
                                            <p class="text-sm font-medium text-teal-800">Kode Promo Diterapkan</p>
                                            <p class="text-xs text-teal-600 font-bold mt-0.5">{{ appliedPromo.code }}</p>
                                        </div>
                                        <button type="button" @click="removePromo" class="text-teal-600 hover:text-teal-800 text-sm font-medium">
                                            Hapus
                                        </button>
                                    </div>
                                    <div v-else class="flex gap-2">
                                        <div class="flex-1">
                                            <TextInput
                                                v-model="promoCodeInput"
                                                type="text"
                                                class="w-full text-sm py-2"
                                                placeholder="Masukkan kode promo"
                                                @keyup.enter="applyPromo"
                                            />
                                        </div>
                                        <button 
                                            type="button"
                                            @click="applyPromo"
                                            :disabled="applyingPromo || !promoCodeInput"
                                            class="px-4 py-2 bg-ink-100 hover:bg-ink-200 text-ink-700 text-sm font-medium rounded-md transition-colors disabled:opacity-50"
                                        >
                                            Gunakan
                                        </button>
                                    </div>
                                    <p v-if="promoError" class="mt-2 text-sm text-red-600">{{ promoError }}</p>
                                </div>

                                <div class="space-y-2 mb-6">
                                    <div class="flex justify-between text-sm">
                                        <span class="text-ink-600">Subtotal</span>
                                        <span class="font-medium text-ink-950">
                                            <MoneyDisplay :amount="subTotalAmount" />
                                        </span>
                                    </div>
                                    <div v-if="appliedPromo" class="flex justify-between text-sm text-teal-600">
                                        <span>Diskon ({{ appliedPromo.code }})</span>
                                        <span class="font-medium">
                                            -<MoneyDisplay :amount="discountAmount" />
                                        </span>
                                    </div>
                                </div>

                                <div class="flex justify-between items-end mb-6">
                                    <span class="text-base font-medium text-ink-950">Total Pembayaran</span>
                                    <span class="text-2xl font-bold text-brand-600">
                                        <MoneyDisplay :amount="totalAmount" />
                                    </span>
                                </div>

                                <PrimaryButton 
                                    class="w-full justify-center py-3 text-lg" 
                                    :class="{ 'opacity-25': form.processing }" 
                                    :disabled="form.processing"
                                    @click="submit"
                                >
                                    Bayar Sekarang
                                </PrimaryButton>
                                <InputError class="mt-2 text-center" :message="form.errors.tickets || form.errors.error" />
                                <p class="text-xs text-center text-ink-500 mt-4">
                                    Dengan menekan tombol di atas, Anda menyetujui Syarat dan Ketentuan yang berlaku.
                                </p>
                            </div>
                        </div>
                    </div>
                    
                </div>
            </div>
        </div>
    </PublicLayout>
</template>
