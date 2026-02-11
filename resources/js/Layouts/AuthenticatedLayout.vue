<script setup lang="ts">
import { ref } from 'vue';
import Dropdown from '@/Components/Dropdown.vue';
import DropdownLink from '@/Components/DropdownLink.vue';
import { Link } from '@inertiajs/vue3';

const T = 'https://timetjek.com';
const LOGO_WHITE = `${T}/wp-content/uploads/logga-vit.svg`;

const showingNavigationDropdown = ref(false);
</script>

<template>
    <div class="flex min-h-screen flex-col bg-slate-50">
        <!-- Header (same Timetjek theme: blue, white logo, white nav) -->
        <header class="sticky top-0 z-50 border-b border-[#1a75b5] bg-[#1a75b5]">
            <div class="mx-auto flex h-16 max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">
                <Link href="/" class="flex items-center">
                    <img :src="LOGO_WHITE" alt="Timetjek" class="h-8 w-auto object-contain" />
                </Link>

                <div class="flex items-center gap-4">
                    <nav class="hidden items-center gap-1 sm:flex" aria-label="Huvudmeny">
                        <Link
                            href="/"
                            class="rounded-lg px-3 py-2 text-sm font-medium text-white hover:bg-white/20"
                            :class="{ 'bg-white/20': $page.url === '/' }"
                        >
                            Hem
                        </Link>
                        <Link
                            :href="route('dashboard')"
                            class="rounded-lg px-3 py-2 text-sm font-medium text-white hover:bg-white/20"
                            :class="{ 'bg-white/20': route().current('dashboard') }"
                        >
                            Dashboard
                        </Link>
                    </nav>

                    <!-- User dropdown (desktop) -->
                    <div class="relative hidden sm:block">
                        <Dropdown align="right" width="48" content-classes="py-1 bg-white rounded-lg shadow-lg ring-1 ring-black/5">
                            <template #trigger>
                                <button
                                    type="button"
                                    class="inline-flex items-center rounded-lg px-3 py-2 text-sm font-medium text-white hover:bg-white/20"
                                >
                                    {{ $page.props.auth.user.name }}
                                    <svg class="ml-2 h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                    </svg>
                                </button>
                            </template>
                            <template #content>
                                <DropdownLink :href="route('profile.edit')">Profil</DropdownLink>
                                <Link :href="route('logout')" method="post" as="button" class="block w-full px-4 py-2 text-left text-sm leading-5 text-gray-700 hover:bg-gray-100 focus:bg-gray-100 focus:outline-none">Logga ut</Link>
                            </template>
                        </Dropdown>
                    </div>

                    <!-- Mobile menu button -->
                    <button
                        type="button"
                        class="rounded-lg p-2 text-white hover:bg-white/20 sm:hidden"
                        @click="showingNavigationDropdown = !showingNavigationDropdown"
                    >
                        <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                            <path v-show="!showingNavigationDropdown" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                            <path v-show="showingNavigationDropdown" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Mobile menu -->
            <div v-show="showingNavigationDropdown" class="border-t border-white/20 sm:hidden">
                <div class="space-y-1 px-4 py-3">
                    <Link href="/" class="block rounded-lg px-3 py-2 text-sm font-medium text-white hover:bg-white/20">Hem</Link>
                    <Link :href="route('dashboard')" class="block rounded-lg px-3 py-2 text-sm font-medium text-white hover:bg-white/20">Dashboard</Link>
                    <Link :href="route('profile.edit')" class="block rounded-lg px-3 py-2 text-sm font-medium text-white hover:bg-white/20">Profil</Link>
                    <Link :href="route('logout')" method="post" as="button" class="block w-full rounded-lg px-3 py-2 text-left text-sm font-medium text-white hover:bg-white/20">Logga ut</Link>
                </div>
            </div>
        </header>

        <!-- Page heading -->
        <header v-if="$slots.header" class="border-b border-slate-200 bg-white shadow-sm">
            <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
                <slot name="header" />
            </div>
        </header>

        <!-- Main content -->
        <main class="flex-1">
            <slot />
        </main>

        <!-- Footer (same as Welcome / GuestLayout) -->
        <footer class="bg-[#1a75b5] text-white">
            <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 gap-8 md:grid-cols-4">
                    <div>
                        <Link href="/" class="inline-block">
                            <img :src="LOGO_WHITE" alt="Timetjek" class="h-8 w-auto" />
                        </Link>
                    </div>
                    <div />
                    <div>
                        <p class="space-y-2 text-sm">
                            <a :href="`${T}/fragor-svar/`" target="_blank" rel="noopener noreferrer" class="text-white/90 hover:text-white">Frågor & svar</a><br>
                            <a :href="`${T}/allmanna-villkor/`" target="_blank" rel="noopener noreferrer" class="text-white/90 hover:text-white">Allmänna villkor</a><br>
                            <a :href="`${T}/personuppgiftspolicy/`" target="_blank" rel="noopener noreferrer" class="text-white/90 hover:text-white">Personuppgiftspolicy</a><br>
                            <a :href="`${T}/pris/`" target="_blank" rel="noopener noreferrer" class="text-white/90 hover:text-white">Pris</a>
                        </p>
                    </div>
                    <div>
                        <ul class="space-y-2 text-sm">
                            <li><a :href="`${T}/blogg/`" target="_blank" rel="noopener noreferrer" class="text-white/90 hover:text-white">Blogg</a></li>
                            <li><a :href="`${T}/integrationer/`" target="_blank" rel="noopener noreferrer" class="text-white/90 hover:text-white">Integrationer</a></li>
                            <li><a :href="`${T}/jobba-hos-oss/`" target="_blank" rel="noopener noreferrer" class="text-white/90 hover:text-white">Jobba hos oss</a></li>
                            <li><a :href="`${T}/kontakt/`" target="_blank" rel="noopener noreferrer" class="text-white/90 hover:text-white">Kontakt</a></li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="border-t border-white/20">
                <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-4 px-4 py-6 sm:flex-row sm:px-6 lg:px-8">
                    <p class="text-sm text-white/80">© {{ new Date().getFullYear() }} Timetjek</p>
                    <div class="flex gap-4">
                        <a href="https://facebook.com/timetjek" target="_blank" rel="noopener noreferrer" class="text-white/80 hover:text-white" aria-label="Facebook">Facebook</a>
                        <a href="https://www.instagram.com/timetjek/" target="_blank" rel="noopener noreferrer" class="text-white/80 hover:text-white" aria-label="Instagram">Instagram</a>
                        <a href="https://www.linkedin.com/company/10789500" target="_blank" rel="noopener noreferrer" class="text-white/80 hover:text-white" aria-label="LinkedIn">LinkedIn</a>
                    </div>
                </div>
            </div>
        </footer>
    </div>
</template>
