<script setup lang="ts">
import { ref } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import Dropdown from '@/Components/Dropdown.vue';
import DropdownLink from '@/Components/DropdownLink.vue';
import ResponsiveNavLink from '@/Components/ResponsiveNavLink.vue';

const showingNavigationDropdown = ref(false);
const page = usePage();
const user = page.props.auth?.user;
</script>

<template>
    <div class="min-h-screen bg-canvas">
        <nav class="border-b border-border bg-surface sticky top-0 z-40">
            <!-- Primary Navigation Menu -->
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="flex h-16 justify-between">
                    <div class="flex">
                        <!-- Logo -->
                        <div class="flex shrink-0 items-center">
                            <Link :href="route('catalog.index')">
                                <ApplicationLogo class="block h-9 w-auto fill-current text-brand-700" />
                            </Link>
                        </div>
                    </div>

                    <div class="flex items-center">
                        <template v-if="user">
                            <div class="hidden sm:ms-6 sm:flex sm:items-center">
                                <!-- Settings Dropdown -->
                                <div class="relative ms-3">
                                    <Dropdown align="right" width="48">
                                        <template #trigger>
                                            <span class="inline-flex rounded-md">
                                                <button type="button" class="inline-flex items-center rounded-md border border-transparent bg-surface px-3 py-2 text-sm font-medium leading-4 text-ink-700 transition duration-150 ease-in-out hover:text-ink-950 focus:outline-none">
                                                    {{ user.name }}
                                                    <svg class="-me-0.5 ms-2 h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                                    </svg>
                                                </button>
                                            </span>
                                        </template>

                                        <template #content>
                                            <DropdownLink :href="route('dashboard')">Dashboard</DropdownLink>
                                            <DropdownLink :href="route('profile.edit')">Profil</DropdownLink>
                                            <DropdownLink :href="route('logout')" method="post" as="button">Keluar</DropdownLink>
                                        </template>
                                    </Dropdown>
                                </div>
                            </div>
                            <!-- Hamburger -->
                            <div class="-me-2 flex items-center sm:hidden">
                                <button @click="showingNavigationDropdown = !showingNavigationDropdown" class="inline-flex items-center justify-center rounded-md p-2 text-ink-700 transition duration-150 ease-in-out hover:bg-canvas hover:text-ink-950 focus:bg-canvas focus:text-ink-950 focus:outline-none">
                                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                                        <path :class="{ hidden: showingNavigationDropdown, 'inline-flex': !showingNavigationDropdown }" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                                        <path :class="{ hidden: !showingNavigationDropdown, 'inline-flex': showingNavigationDropdown }" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>
                            </div>
                        </template>
                        <template v-else>
                            <div class="flex items-center space-x-4">
                                <Link :href="route('login')" class="text-sm font-medium text-ink-700 hover:text-ink-950 transition-colors">Masuk</Link>
                                <Link :href="route('register')" class="rounded-md border border-transparent bg-brand-700 px-4 py-2 text-sm font-semibold text-white transition-colors hover:bg-brand-600 focus:outline-none focus:ring-2 focus:ring-brand-700 focus:ring-offset-2">Daftar</Link>
                            </div>
                        </template>
                    </div>
                </div>
            </div>

            <!-- Responsive Navigation Menu -->
            <div :class="{ block: showingNavigationDropdown, hidden: !showingNavigationDropdown }" class="sm:hidden" v-if="user">
                <!-- Responsive Settings Options -->
                <div class="border-t border-border pb-1 pt-4">
                    <div class="px-4">
                        <div class="text-base font-medium text-ink-950">{{ user.name }}</div>
                        <div class="text-sm font-medium text-ink-700">{{ user.email }}</div>
                    </div>

                    <div class="mt-3 space-y-1">
                        <ResponsiveNavLink :href="route('dashboard')">Dashboard</ResponsiveNavLink>
                        <ResponsiveNavLink :href="route('profile.edit')">Profil</ResponsiveNavLink>
                        <ResponsiveNavLink :href="route('logout')" method="post" as="button">Keluar</ResponsiveNavLink>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Page Content -->
        <main>
            <slot />
        </main>
    </div>
</template>
