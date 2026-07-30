<script setup lang="ts">
import { ref, computed } from 'vue';
import { router } from '@inertiajs/vue3';
import QuantityStepper from '@/Components/QuantityStepper.vue';
import MoneyDisplay from '@/Components/MoneyDisplay.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import Badge from '@/Components/Badge.vue';
import type { TicketType, Event } from '@/types';

const props = defineProps<{
    event: Event;
}>();

const cart = ref<Record<number, number>>({});

const ticketTypes = computed(() => {
    if (!props.event.ticketTypes) return [];
    
    return props.event.ticketTypes.map(ticket => {
        const available = ticket.capacity - ticket.reserved_quantity - ticket.sold_quantity;
        const now = new Date();
        const start = ticket.sales_start_at ? new Date(ticket.sales_start_at) : null;
        const end = ticket.sales_end_at ? new Date(ticket.sales_end_at) : null;
        
        let status = 'Available';
        if (available <= 0) {
            status = 'Sold Out';
        } else if (start && now < start) {
            status = 'Coming Soon';
        } else if (end && now > end) {
            status = 'Sale Ended';
        }

        return {
            ...ticket,
            available_quantity: available,
            status
        };
    });
});

const updateCart = (ticketId: number, quantity: number) => {
    if (quantity === 0) {
        delete cart.value[ticketId];
    } else {
        cart.value[ticketId] = quantity;
    }
};

const totalAmount = computed(() => {
    let total = 0;
    for (const [id, qty] of Object.entries(cart.value)) {
        const ticket = ticketTypes.value.find(t => t.id === Number(id));
        if (ticket) {
            total += ticket.price * qty;
        }
    }
    return total;
});

const totalTickets = computed(() => {
    return Object.values(cart.value).reduce((a, b) => a + b, 0);
});

const checkout = () => {
    // Navigate to checkout (UI-3)
    const ticketsQuery: Record<string, number> = {};
    for (const [id, qty] of Object.entries(cart.value)) {
        if (qty > 0) {
            ticketsQuery[`tickets[${id}]`] = qty;
        }
    }
    
    router.get(route('checkout.create', props.event.slug), ticketsQuery);
};
</script>

<template>
    <div class="rounded-xl border border-border bg-surface shadow-sm flex flex-col h-full">
        <div class="bg-canvas border-b border-border p-4 rounded-t-xl shrink-0">
            <h3 class="text-lg font-semibold text-ink-950">Pilih Tiket</h3>
        </div>
        
        <div class="flex-1 overflow-y-auto p-4 space-y-4">
            <div 
                v-for="ticket in ticketTypes" 
                :key="ticket.id"
                class="rounded-lg border border-border p-4 transition-colors"
                :class="{'bg-canvas opacity-75': ticket.status !== 'Available', 'hover:border-brand-600': ticket.status === 'Available'}"
            >
                <div class="flex justify-between items-start mb-2">
                    <div>
                        <h4 class="font-medium text-ink-950">{{ ticket.name }}</h4>
                        <div v-if="ticket.price > 0" class="text-brand-700 font-semibold mt-1">
                            <MoneyDisplay :amount="ticket.price" />
                        </div>
                        <div v-else class="text-teal-600 font-semibold mt-1">
                            Gratis
                        </div>
                    </div>
                    <div class="text-right">
                        <Badge 
                            v-if="ticket.status === 'Sold Out'" 
                            color="danger"
                        >
                            Habis Terjual
                        </Badge>
                        <Badge 
                            v-else-if="ticket.status === 'Coming Soon'" 
                            color="canvas"
                        >
                            Belum Dijual
                        </Badge>
                        <Badge 
                            v-else-if="ticket.status === 'Sale Ended'" 
                            color="canvas"
                        >
                            Berakhir
                        </Badge>
                    </div>
                </div>
                
                <p v-if="ticket.description" class="text-sm text-ink-700 mb-4">{{ ticket.description }}</p>
                
                <div class="mt-4 flex items-center justify-between border-t border-border pt-3">
                    <div class="text-xs text-ink-700">
                        <span v-if="ticket.status === 'Available'">
                            Tersedia: {{ ticket.available_quantity }}
                        </span>
                        <span v-else>&nbsp;</span>
                    </div>
                    
                    <QuantityStepper
                        v-if="ticket.status === 'Available'"
                        :modelValue="cart[ticket.id] || 0"
                        @update:modelValue="(val) => updateCart(ticket.id, val)"
                        :min="0"
                        :max="Math.min(ticket.max_per_order, ticket.available_quantity)"
                    />
                    <div v-else class="text-sm text-ink-700 font-medium">
                        Tidak tersedia
                    </div>
                </div>
            </div>
            
            <div v-if="ticketTypes.length === 0" class="text-center py-8 text-ink-700">
                Tiket belum tersedia untuk acara ini.
            </div>
        </div>
        
        <div class="bg-surface border-t border-border p-4 space-y-4 rounded-b-xl shrink-0">
            <div class="flex justify-between items-center text-sm">
                <span class="text-ink-700">Total ({{ totalTickets }} tiket)</span>
                <span class="font-semibold text-lg text-ink-950">
                    <MoneyDisplay v-if="totalAmount > 0" :amount="totalAmount" />
                    <span v-else-if="totalTickets > 0" class="text-teal-600">Gratis</span>
                    <span v-else>Rp0</span>
                </span>
            </div>
            <PrimaryButton 
                class="w-full justify-center" 
                :disabled="totalTickets === 0"
                @click="checkout"
            >
                Beli Tiket
            </PrimaryButton>
        </div>
    </div>
</template>
