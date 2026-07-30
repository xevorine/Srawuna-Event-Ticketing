<script setup lang="ts">
import { computed } from 'vue';
import Badge from './Badge.vue';

const props = defineProps<{
    status: string;
}>();

// Map backend enum status to Badge color
const color = computed(() => {
    const s = props.status?.toLowerCase();
    switch (s) {
        // Success states
        case 'paid':
        case 'valid':
        case 'approved':
        case 'completed':
        case 'active':
        case 'verified':
            return 'teal';
        
        // Warning/Pending states
        case 'pending':
        case 'requested':
        case 'processing':
        case 'outside_window':
            return 'warning';
        
        // Danger/Failed states
        case 'failed':
        case 'expired':
        case 'late_payment':
        case 'refunded':
        case 'cancelled':
        case 'rejected':
        case 'void':
        case 'wrong_event':
        case 'duplicate':
        case 'inactive':
        case 'unverified':
            return 'danger';
            
        // Default/Neutral
        default:
            return 'ink';
    }
});

// Map backend enum status to Bahasa Indonesia UI Label
const label = computed(() => {
    const s = props.status?.toLowerCase();
    switch (s) {
        case 'paid': return 'Dibayar';
        case 'valid': return 'Valid';
        case 'approved': return 'Disetujui';
        case 'completed': return 'Selesai';
        case 'active': return 'Aktif';
        case 'verified': return 'Terverifikasi';
        
        case 'pending': return 'Menunggu';
        case 'requested': return 'Diminta';
        case 'processing': return 'Diproses';
        case 'outside_window': return 'Di Luar Jadwal';
        
        case 'failed': return 'Gagal';
        case 'expired': return 'Kedaluwarsa';
        case 'late_payment': return 'Terlambat Bayar';
        case 'refunded': return 'Dikembalikan';
        case 'cancelled': return 'Dibatalkan';
        case 'rejected': return 'Ditolak';
        case 'void': return 'Tidak Berlaku';
        case 'wrong_event': return 'Event Salah';
        case 'duplicate': return 'Duplikat';
        case 'inactive': return 'Nonaktif';
        case 'unverified': return 'Belum Verifikasi';
        
        default:
            // Fallback: capitalize first letter
            return s ? s.charAt(0).toUpperCase() + s.slice(1).replace('_', ' ') : '-';
    }
});
</script>

<template>
    <Badge :color="color">
        {{ label }}
    </Badge>
</template>
