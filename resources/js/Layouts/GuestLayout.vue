<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';

const T = 'https://timetjek.com';
const LOGO_WHITE = `${T}/wp-content/uploads/logga-vit.svg`;

const page = usePage();
const canRegister = (page.props as { canRegister?: boolean }).canRegister ?? true;
</script>

<template>
    <div class="flex min-h-screen flex-col bg-white">
        <!-- Header (same style as Welcome: blue, white logo, nav) -->
        <header class="sticky top-0 z-50 border-b border-[#1a75b5] bg-[#1a75b5]">
            <div class="mx-auto flex h-16 max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">
                <Link href="/" class="flex items-center">
                    <img :src="LOGO_WHITE" alt="Timetjek" class="h-8 w-auto object-contain" />
                </Link>
                <nav class="flex items-center gap-4" aria-label="Huvudmeny">
                    <Link
                        href="/"
                        class="rounded-lg px-3 py-2 text-sm font-medium text-white hover:bg-white/20"
                    >
                        Hem
                    </Link>
                    <Link
                        :href="route('login')"
                        class="rounded-lg px-3 py-2 text-sm font-medium text-white hover:bg-white/20"
                    >
                        Logga in
                    </Link>
                    <Link
                        v-if="canRegister"
                        :href="route('register')"
                        class="rounded-lg bg-white px-3 py-2 text-sm font-semibold text-[#1a75b5] hover:bg-slate-100"
                    >
                        Skapa konto gratis
                    </Link>
                </nav>
            </div>
        </header>

        <!-- Main content -->
        <main class="flex flex-1 flex-col items-center bg-slate-50 py-12 sm:px-6 sm:py-16">
            <div class="w-full max-w-md overflow-hidden rounded-lg bg-white px-6 py-8 shadow-md">
                <slot />
            </div>
        </main>

        <!-- Footer (same as Welcome) -->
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
