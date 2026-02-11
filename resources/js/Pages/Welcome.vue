<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { ref, onMounted, onUnmounted } from 'vue';

defineProps<{
    canLogin?: boolean;
    canRegister?: boolean;
}>();

const headerScrolled = ref(false);
const T = 'https://timetjek.com';
const LOGO = `${T}/wp-content/uploads/logga.svg`;
const LOGO_WHITE = `${T}/wp-content/uploads/logga-vit.svg`;

function onScroll() {
    headerScrolled.value = window.scrollY > 40;
}

onMounted(() => {
    headerScrolled.value = window.scrollY > 40;
    window.addEventListener('scroll', onScroll, { passive: true });
});
onUnmounted(() => {
    window.removeEventListener('scroll', onScroll);
});
</script>

<template>
    <Head title="Personalsystem inom tid, schema och lön | Timetjek">
        <link rel="icon" type="image/svg+xml" href="https://timetjek.com/wp-content/uploads/logga.svg" />
    </Head>

    <div class="min-h-screen bg-white text-timetjek-dark">
        <!-- Nav: transparent over hero with white logo, solid with colored logo when scrolled (like Timetjek) -->
        <!-- Top of page: header #1a75b5 (white logo). Scrolled: header white (coloured logo). -->
        <header
            class="sticky top-0 z-50 transition-all duration-200"
            :class="
                headerScrolled
                    ? 'border-b border-slate-200 bg-white'
                    : 'border-b border-[#1a75b5] bg-[#1a75b5]'
            "
        >
            <div class="mx-auto flex h-16 max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">
                <Link href="/" class="flex items-center">
                    <img
                        v-show="headerScrolled"
                        :src="LOGO"
                        alt="Timetjek"
                        class="h-8 w-auto object-contain"
                    />
                    <img
                        v-show="!headerScrolled"
                        :src="LOGO_WHITE"
                        alt="Timetjek"
                        class="h-8 w-auto object-contain"
                    />
                </Link>
                <nav class="flex items-center gap-4" aria-label="Huvudmeny">
                    <Link
                        v-if="$page.props.auth?.user"
                        :href="route('dashboard')"
                        class="rounded-lg px-3 py-2 text-sm font-medium transition-colors"
                        :class="
                            headerScrolled
                                ? 'text-[#1a75b5] hover:bg-[#1a75b5]/10'
                                : 'text-white hover:bg-white/20'
                        "
                    >
                        Dashboard
                    </Link>
                    <template v-else>
                        <Link
                            :href="route('login')"
                            class="rounded-lg px-3 py-2 text-sm font-medium transition-colors"
                            :class="
                                headerScrolled
                                    ? 'text-[#1a75b5] hover:bg-[#1a75b5]/10'
                                    : 'text-white hover:bg-white/20'
                            "
                        >
                            Logga in
                        </Link>
                        <Link
                            v-if="canRegister"
                            :href="route('register')"
                            class="rounded-lg px-3 py-2 text-sm font-semibold transition-colors"
                            :class="
                                headerScrolled
                                    ? 'bg-[#1a75b5] text-white hover:bg-[#1a75b5]/90'
                                    : 'bg-white text-[#1a75b5] hover:bg-slate-100'
                            "
                        >
                            Skapa konto gratis
                        </Link>
                    </template>
                </nav>
            </div>
        </header>

        <!-- Hero: extends under blue header -->
        <section class="relative -mt-16 overflow-hidden bg-gradient-to-b from-[#1a75b5] via-slate-100 to-white px-4 pb-20 pt-28 sm:px-6 sm:pt-36 lg:px-8 lg:pt-44">
            <div class="mx-auto max-w-4xl text-center">
                <h1 class="text-4xl font-extrabold tracking-tight text-slate-900 sm:text-5xl lg:text-6xl">
                    Schemaläggning, tid och lön, smidigt och effektivt
                </h1>
                <p class="mx-auto mt-6 max-w-2xl text-lg text-slate-600">
                    Spara tid och pengar med smarta funktioner för din personalhantering.
                </p>
                <div class="mt-10 flex flex-col items-center justify-center gap-4 sm:flex-row">
                    <Link
                        v-if="canRegister"
                        :href="route('register')"
                        class="btn-timetjek-primary w-full sm:w-auto"
                    >
                        Prova gratis
                    </Link>
                    <Link
                        :href="route('login')"
                        class="btn-timetjek-outline w-full sm:w-auto"
                    >
                        Logga in
                    </Link>
                </div>
                <ul class="mt-8 flex flex-wrap items-center justify-center gap-x-6 gap-y-2 text-sm text-slate-500">
                    <li class="flex items-center gap-1.5">Inget kreditkort krävs</li>
                    <li class="flex items-center gap-1.5">Avbryt när du vill</li>
                </ul>
            </div>
            <div class="mx-auto mt-16 max-w-5xl">
                <img
                    :src="`${T}/wp-content/uploads/Hero_Timetjek_Webb_2.png`"
                    alt="Timetjek – Schemaläggning, tid och lön"
                    class="w-full overflow-hidden rounded-xl shadow-2xl ring-1 ring-slate-900/10"
                />
            </div>
        </section>

        <!-- Ett enkelt val -->
        <section class="border-t border-slate-200 bg-white py-20">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <h2 class="text-center text-3xl font-bold text-slate-900">Ett enkelt val</h2>
                <div class="mt-16 grid gap-10 sm:grid-cols-2 lg:grid-cols-3">
                    <div class="rounded-2xl border border-slate-200 bg-white p-8 shadow-sm transition hover:shadow-md">
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-timetjek-primary/10 text-timetjek-primary">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1 1 0 011-1h7c1 1 0 011 1m9 9c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9" />
                            </svg>
                        </div>
                        <h3 class="mt-4 text-xl font-semibold text-slate-900">Webbaserat</h3>
                        <p class="mt-2 text-slate-600">
                            Du når alltid Timetjek via en webbläsare; snabbt, smidigt och enkelt oavsett vart du befinner dig.
                        </p>
                    </div>
                    <div class="rounded-2xl border border-slate-200 bg-white p-8 shadow-sm transition hover:shadow-md">
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-timetjek-primary/10 text-timetjek-primary">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                            </svg>
                        </div>
                        <h3 class="mt-4 text-xl font-semibold text-slate-900">Följer Skatteverket</h3>
                        <p class="mt-2 text-slate-600">
                            Timetjek följer Skatteverkets samtliga riktlinjer och krav för korrekt elektronisk personalliggare.
                        </p>
                    </div>
                    <div class="rounded-2xl border border-slate-200 bg-white p-8 shadow-sm transition hover:shadow-md sm:col-span-2 lg:col-span-1">
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-timetjek-primary/10 text-timetjek-primary">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <h3 class="mt-4 text-xl font-semibold text-slate-900">Ingen bindningstid</h3>
                        <p class="mt-2 text-slate-600">
                            Uppgradera eller avsluta din prenumeration när du vill, utan krånglig bindningstid eller uppsägningstid.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Tidrapportering -->
        <section class="border-t border-slate-200 bg-slate-50 py-20">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="grid items-center gap-12 lg:grid-cols-2">
                    <div>
                        <span class="text-sm font-semibold uppercase tracking-wider text-timetjek-primary">Tidrapportering</span>
                        <h2 class="mt-2 text-3xl font-bold text-slate-900">Gratis tidrapportering</h2>
                        <p class="mt-4 text-lg text-slate-600">
                            Låt personalen stämpla in- och ut helt gratis med Timetjeks elektroniska stämpelklocka.
                        </p>
                        <p class="mt-2 text-slate-600">
                            Uppfyll Skatteverkets alla krav för elektronisk personalliggare och undvik böter.
                        </p>
                        <a
                            :href="`${T}/tidrapportering/`"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="mt-6 inline-flex font-semibold text-[#1a75b5] hover:text-[#1a75b5]"
                        >
                            Läs mer →
                        </a>
                    </div>
                    <div class="overflow-hidden rounded-2xl bg-white shadow-xl ring-1 ring-slate-200">
                        <img
                            :src="`${T}/wp-content/uploads/stampelklocka_timetjek_2023.png`"
                            alt="Digital personalliggare Timetjek – stämpelklocka"
                            class="w-full object-cover"
                        />
                    </div>
                </div>
            </div>
        </section>

        <!-- Schemaläggning -->
        <section class="border-t border-slate-200 bg-white py-20">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="grid items-center gap-12 lg:grid-cols-2">
                    <div class="order-2 lg:order-1 overflow-hidden rounded-2xl bg-white shadow-xl ring-1 ring-slate-200">
                        <img
                            :src="`${T}/wp-content/uploads/schema_personal_timetjek_2023.png`"
                            alt="Schema personal Timetjek"
                            class="w-full object-cover"
                        />
                    </div>
                    <div class="order-1 lg:order-2">
                        <span class="text-sm font-semibold uppercase tracking-wider text-timetjek-primary">Schemaläggning</span>
                        <h2 class="mt-2 text-3xl font-bold text-slate-900">Effektiv schemaläggning</h2>
                        <p class="mt-4 text-lg text-slate-600">
                            Få en klar överblick av personalens schema och uppskattad personalkostnad.
                        </p>
                        <p class="mt-2 text-slate-600">
                            Uppdatera förändringar löpande samtidigt som personal kan ge önskade arbetstider eller byta arbetspass med varandra.
                        </p>
                        <a
                            :href="`${T}/schemalaggning/`"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="mt-6 inline-flex font-semibold text-[#1a75b5] hover:text-[#1a75b5]"
                        >
                            Läs mer →
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- Personalsida / CTA -->
        <section class="border-t border-slate-200 bg-[#1a75b5] py-20">
            <div class="mx-auto max-w-4xl px-4 text-center sm:px-6 lg:px-8">
                <img
                    :src="`${T}/wp-content/uploads/timetjek_app_personalsida.png`"
                    alt="Timetjek app – personalsida"
                    class="mx-auto max-h-48 w-auto object-contain"
                />
                <h2 class="mt-6 text-3xl font-bold text-white">En app för personalen</h2>
                <p class="mt-4 text-lg text-white/90">
                    Allt samlat på en plats. Se registrerade arbetstimmar, stämpla in och ut, och hantera din tid.
                </p>
                <div class="mt-10">
                    <a
                        :href="`${T}/registrera`"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex rounded-lg bg-white px-6 py-3 font-semibold text-[#1a75b5] shadow-lg hover:bg-slate-100"
                    >
                        Kom igång idag, helt gratis
                    </a>
                </div>
            </div>
        </section>

        <!-- Testimonials -->
        <section class="border-t border-slate-200 bg-slate-50 py-20">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <h2 class="text-center text-3xl font-bold text-slate-900">Våra kunders ord</h2>
                <div class="mt-12 grid gap-8 sm:grid-cols-2 lg:grid-cols-3">
                    <blockquote class="rounded-2xl border border-slate-200 bg-white p-8 shadow-sm">
                        <p class="text-slate-600">
                            En bättre och mer jordnära partner får man leta efter. Otroligt fin support och genomgående bra funktioner som skapar nytta och sparar oss massa tid i månaden.
                        </p>
                        <footer class="mt-4 font-semibold text-slate-900">Luftkastellet</footer>
                    </blockquote>
                    <blockquote class="rounded-2xl border border-slate-200 bg-white p-8 shadow-sm">
                        <p class="text-slate-600">
                            Timetjek fungerar mycket bra, är enkel att använda och löser hela kedjan från schema till stämpling till lönekörning.
                        </p>
                        <footer class="mt-4 font-semibold text-slate-900">Protein.se</footer>
                    </blockquote>
                    <blockquote class="rounded-2xl border border-slate-200 bg-white p-8 shadow-sm">
                        <p class="text-slate-600">
                            Timetjek har underlättat mitt administrativa arbete med ca 80%. Bra schemaläggning och superbra lönehantering.
                        </p>
                        <footer class="mt-4 font-semibold text-slate-900">Köket Lu & Rau</footer>
                    </blockquote>
                </div>
            </div>
        </section>

        <!-- Footer CTA (matches timetjek.com) -->
        <section class="border-t border-[#1a75b5] bg-[#1a75b5] py-16 text-center text-white">
            <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
                <h2 class="text-3xl font-bold">Redo? Kom igång idag!</h2>
                <p class="mt-4 text-lg text-white/90">
                    Prova alla våra funktioner gratis i 14 dagar, välj sedan prispaket eller fortsätt tidrapportera gratis för alltid.
                </p>
                <Link
                    v-if="canRegister"
                    :href="route('register')"
                    class="mt-8 inline-flex rounded-lg bg-white px-6 py-3 font-semibold text-[#1a75b5] shadow-lg hover:bg-slate-100"
                >
                    Kom igång idag, helt gratis!
                </Link>
                <Link
                    v-else
                    :href="route('login')"
                    class="mt-8 inline-flex rounded-lg bg-white px-6 py-3 font-semibold text-[#1a75b5] shadow-lg hover:bg-slate-100"
                >
                    Logga in
                </Link>
            </div>
        </section>

        <!-- Footer (matches timetjek.com structure) -->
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
