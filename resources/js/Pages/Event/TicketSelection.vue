<script setup>
import { ref, computed } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { ChevronRight, Minus, Plus, Check } from 'lucide-vue-next';
import ParticipantLayout from '@/Layouts/ParticipantLayout.vue';
import MoneyDisplay from '@/Components/ui/MoneyDisplay.vue';
import Button from '@/Components/ui/Button.vue';

defineOptions({ layout: ParticipantLayout });

const props = defineProps({
    event: {
        type: Object,
        required: true,
        default: () => ({})
    },
    ticketTypes: {
        type: Array,
        required: true,
        default: () => []
    }
});

const quantities = ref({});

const setQty = (id, v, max) => {
    quantities.value[id] = Math.max(0, Math.min(v, max));
};

const subtotal = computed(() => {
    return props.ticketTypes.reduce((s, t) => s + (quantities.value[t.id] ?? 0) * t.price, 0);
});

const totalTickets = computed(() => {
    return Object.values(quantities.value).reduce((s, v) => s + v, 0);
});

const checkout = () => {
    // Navigate to checkout passing the quantities
    router.post(`/events/${props.event.slug}/checkout`, {
        tickets: quantities.value
    });
};
</script>

<template>
    <Head :title="`Pilih Tiket - ${event?.title}`" />

    <div class="max-w-3xl mx-auto px-4 py-8" v-if="event">
        <nav class="flex items-center gap-1.5 text-sm text-ink-700 mb-6">
            <Link href="/" class="hover:text-brand-700">Event</Link>
            <ChevronRight :size="13" />
            <Link :href="`/events/${event.slug}`" class="hover:text-brand-700">{{ event.title }}</Link>
            <ChevronRight :size="13" />
            <span class="text-ink-950">Pilih Tiket</span>
        </nav>

        <h1 class="text-xl font-semibold text-ink-950 mb-1">{{ event.title }}</h1>
        <p class="text-sm text-ink-700 mb-6">{{ event.date }} &middot; {{ event.venue }}</p>

        <div class="space-y-3 mb-6">
            <div v-for="t in ticketTypes" :key="t.id" 
                class="bg-white border rounded-lg p-4"
                :class="[(t.capacity - t.sold - t.reserved) <= 0 ? 'border-border opacity-60' : 'border-border']">
                
                <div class="flex items-start justify-between gap-4">
                    <div class="flex-1">
                        <div class="flex items-center gap-2 mb-1">
                            <h3 class="font-semibold text-ink-950 text-sm">{{ t.name }}</h3>
                            <span v-if="(t.capacity - t.sold - t.reserved) <= 0" class="text-xs bg-stone-100 text-stone-500 border border-stone-200 px-2 py-0.5 rounded">Habis</span>
                        </div>
                        <p class="text-lg font-bold text-brand-700 mb-2"><MoneyDisplay :amount="t.price" /></p>
                        <ul class="space-y-1">
                            <li v-for="b in t.benefits" :key="b" class="flex items-start gap-1.5 text-xs text-ink-700">
                                <Check :size="11" class="text-teal-700 mt-0.5 shrink-0" />
                                {{ b }}
                            </li>
                        </ul>
                        <p class="text-xs text-gray-400 mt-2">Penjualan: {{ t.salesStart }} &ndash; {{ t.salesEnd }}</p>
                        <p v-if="(t.capacity - t.sold - t.reserved) > 0" class="text-xs text-ink-700 mt-0.5">{{ t.capacity - t.sold - t.reserved }} tiket tersisa</p>
                    </div>

                    <div class="flex items-center gap-2 shrink-0">
                        <button
                            @click="setQty(t.id, (quantities[t.id] || 0) - 1, t.maxPerOrder)"
                            :disabled="(quantities[t.id] || 0) === 0 || (t.capacity - t.sold - t.reserved) <= 0"
                            class="w-8 h-8 flex items-center justify-center border border-border rounded-lg text-ink-700 hover:bg-canvas disabled:opacity-40 disabled:cursor-not-allowed"
                        >
                            <Minus :size="13" />
                        </button>
                        <span class="w-8 text-center text-sm font-semibold tabular-nums">{{ quantities[t.id] || 0 }}</span>
                        <button
                            @click="setQty(t.id, (quantities[t.id] || 0) + 1, Math.min(t.maxPerOrder, t.capacity - t.sold - t.reserved))"
                            :disabled="(t.capacity - t.sold - t.reserved) <= 0 || (quantities[t.id] || 0) >= Math.min(t.maxPerOrder, t.capacity - t.sold - t.reserved)"
                            class="w-8 h-8 flex items-center justify-center border border-border rounded-lg text-ink-700 hover:bg-canvas disabled:opacity-40 disabled:cursor-not-allowed"
                        >
                            <Plus :size="13" />
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Summary -->
        <div v-if="totalTickets > 0" class="bg-white border border-border rounded-lg p-4 mb-4">
            <h3 class="font-semibold text-sm text-ink-950 mb-3">Ringkasan</h3>
            
            <template v-for="t in ticketTypes" :key="`summary-${t.id}`">
                <div v-if="(quantities[t.id] || 0) > 0" class="flex items-center justify-between text-sm text-ink-700 mb-1.5">
                    <span>{{ t.name }} &times; {{ quantities[t.id] }}</span>
                    <MoneyDisplay :amount="t.price * (quantities[t.id] || 0)" />
                </div>
            </template>
            
            <hr class="my-2 border-border" />
            <div class="flex items-center justify-between font-semibold text-ink-950 mt-2">
                <span>Subtotal</span>
                <MoneyDisplay :amount="subtotal" class="text-brand-700" />
            </div>
        </div>

        <div class="flex gap-3">
            <Link :href="`/events/${event.slug}`" class="flex-1 block">
                <Button variant="secondary" class="w-full justify-center">Kembali</Button>
            </Link>
            <Button
                variant="primary"
                class="flex-1 justify-center"
                :disabled="totalTickets === 0"
                @click="checkout"
            >
                Lanjut ke Checkout
            </Button>
        </div>
    </div>
</template>
