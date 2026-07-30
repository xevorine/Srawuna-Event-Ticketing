<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { ChevronRight } from 'lucide-vue-next';
import ParticipantLayout from '@/Layouts/ParticipantLayout.vue';
import StatusBadge from '@/Components/ui/StatusBadge.vue';
import MoneyDisplay from '@/Components/ui/MoneyDisplay.vue';
import Card from '@/Components/ui/Card.vue';

defineOptions({ layout: ParticipantLayout });

const props = defineProps({
    orders: {
        type: Array,
        required: true,
        default: () => []
    }
});
</script>

<template>
    <Head title="Riwayat Pesanan" />

    <div class="max-w-3xl mx-auto px-4 py-8">
        <h1 class="text-xl font-semibold text-ink-950 mb-6">Riwayat Pesanan</h1>

        <!-- Desktop table -->
        <div class="hidden md:block">
            <Card>
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-border">
                            <th class="text-left px-4 py-3 text-xs font-medium text-ink-700 uppercase tracking-wide">Pesanan</th>
                            <th class="text-left px-4 py-3 text-xs font-medium text-ink-700 uppercase tracking-wide">Event</th>
                            <th class="text-left px-4 py-3 text-xs font-medium text-ink-700 uppercase tracking-wide">Tanggal</th>
                            <th class="text-right px-4 py-3 text-xs font-medium text-ink-700 uppercase tracking-wide">Total</th>
                            <th class="text-left px-4 py-3 text-xs font-medium text-ink-700 uppercase tracking-wide">Status</th>
                            <th class="px-4 py-3"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="(order, i) in orders" :key="order.id" 
                            class="hover:bg-canvas transition-colors"
                            :class="{ 'border-b border-border': i < orders.length - 1 }">
                            
                            <td class="px-4 py-3">
                                <span class="font-mono text-xs text-ink-700">{{ order.orderNumber }}</span>
                            </td>
                            <td class="px-4 py-3">
                                <span class="text-ink-950">{{ order.event }}</span>
                            </td>
                            <td class="px-4 py-3 text-ink-700 whitespace-nowrap">{{ order.date }}</td>
                            <td class="px-4 py-3 text-right">
                                <MoneyDisplay :amount="order.total" class="font-medium text-ink-950" />
                            </td>
                            <td class="px-4 py-3">
                                <StatusBadge :status="order.orderStatus" />
                            </td>
                            <td class="px-4 py-3">
                                <Link :href="`/payment/${order.id}`" class="text-brand-700 text-xs hover:underline flex items-center gap-0.5">
                                    Detail <ChevronRight :size="11" />
                                </Link>
                            </td>
                        </tr>
                        <tr v-if="orders.length === 0">
                            <td colspan="6" class="px-4 py-8 text-center text-ink-700">Belum ada riwayat pesanan.</td>
                        </tr>
                    </tbody>
                </table>
            </Card>
        </div>

        <!-- Mobile list -->
        <div class="md:hidden space-y-3">
            <template v-for="order in orders" :key="`mob-${order.id}`">
                <Link :href="`/payment/${order.id}`" class="block">
                    <Card class="p-4 hover:bg-canvas transition-colors">
                        <div class="flex items-start justify-between gap-3 mb-2">
                            <span class="font-mono text-xs text-ink-700">{{ order.orderNumber }}</span>
                            <StatusBadge :status="order.orderStatus" />
                        </div>
                        <p class="font-medium text-sm text-ink-950 mb-1">{{ order.event }}</p>
                        <div class="flex items-center justify-between mt-2">
                            <span class="text-xs text-ink-700">{{ order.date }}</span>
                            <MoneyDisplay :amount="order.total" class="font-semibold text-brand-700 text-sm" />
                        </div>
                    </Card>
                </Link>
            </template>
            <div v-if="orders.length === 0" class="py-8 text-center text-ink-700 text-sm">
                Belum ada riwayat pesanan.
            </div>
        </div>
    </div>
</template>
