<script setup>
</script>

<template>
    <div class="min-h-screen bg-canvas flex">
        <!-- Left brand panel -->
        <div class="hidden lg:flex w-96 bg-brand-700 flex-col justify-between p-10 shrink-0">
            <div>
                <p class="text-white font-bold text-2xl">Srawuna</p>
                <p class="text-brand-200 text-sm mt-1">Platform tiket & check-in event</p>
            </div>
            <div class="space-y-4">
                <div class="flex items-center gap-3">
                    <div class="w-1.5 h-1.5 bg-brand-300 rounded-full shrink-0" />
                    <p class="text-brand-100 text-sm">Buat dan kelola event dengan mudah</p>
                </div>
                <div class="flex items-center gap-3">
                    <div class="w-1.5 h-1.5 bg-brand-300 rounded-full shrink-0" />
                    <p class="text-brand-100 text-sm">Tiket QR aman dengan pencegahan duplikasi</p>
                </div>
                <div class="flex items-center gap-3">
                    <div class="w-1.5 h-1.5 bg-brand-300 rounded-full shrink-0" />
                    <p class="text-brand-100 text-sm">Check-in realtime tanpa antrian</p>
                </div>
                <div class="flex items-center gap-3">
                    <div class="w-1.5 h-1.5 bg-brand-300 rounded-full shrink-0" />
                    <p class="text-brand-100 text-sm">Laporan keuangan transparan</p>
                </div>
            </div>
            <p class="text-brand-200 text-xs">&copy; 2026 Srawuna. Semua hak dilindungi.</p>
        </div>

        <!-- Right form -->
        <div class="flex-1 flex items-center justify-center p-8">
            <div class="w-full max-w-sm">
                <div class="mb-2 lg:hidden">
                    <p class="text-brand-700 font-bold text-xl">Srawuna</p>
                </div>
                <slot />
            </div>
        </div>
    </div>
</template>
