<script setup lang="ts">
import { computed } from 'vue';
import Badge from './Badge.vue';

type StatusType = 
    | 'pending' 
    | 'paid' 
    | 'failed' 
    | 'expired' 
    | 'late-payment' 
    | 'refunded' 
    | 'cancelled'
    | 'active'
    | 'inactive'
    | 'valid'
    | 'duplicate'
    | 'void';

const props = defineProps<{
    status: StatusType;
}>();

const statusConfig = computed(() => {
    switch (props.status) {
        // Payment/Order statuses
        case 'pending': return { label: 'Menunggu Pembayaran', variant: 'warning' as const };
        case 'paid': return { label: 'Lunas', variant: 'success' as const };
        case 'failed': return { label: 'Gagal', variant: 'danger' as const };
        case 'expired': return { label: 'Kedaluwarsa', variant: 'neutral' as const };
        case 'late-payment': return { label: 'Terlambat', variant: 'danger' as const };
        case 'refunded': return { label: 'Dikembalikan', variant: 'neutral' as const };
        case 'cancelled': return { label: 'Dibatalkan', variant: 'neutral' as const };
        // Ticket statuses
        case 'active': return { label: 'Aktif', variant: 'success' as const };
        case 'inactive': return { label: 'Tidak Aktif', variant: 'neutral' as const };
        // Scan statuses
        case 'valid': return { label: 'Valid', variant: 'success' as const };
        case 'duplicate': return { label: 'Duplikat', variant: 'warning' as const };
        case 'void': return { label: 'Tidak Berlaku', variant: 'danger' as const };
        default: return { label: props.status, variant: 'neutral' as const };
    }
});
</script>

<template>
    <Badge :variant="statusConfig.variant">
        {{ statusConfig.label }}
    </Badge>
</template>
