<script setup lang="ts">
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import { Head } from '@inertiajs/vue3';
import axios from 'axios';
import { ref, computed, onMounted } from 'vue';
import type { TimeEntry } from '@/types';

const entries = ref<TimeEntry[]>([]);
const loading = ref(true);
const clockLoading = ref(false);
const error = ref<string | null>(null);
const editEntry = ref<TimeEntry | null>(null);
const editForm = ref({
    clock_in: '',
    clock_out: '',
});
const editSaving = ref(false);
const editError = ref<string | null>(null);
const locationMessage = ref<string | null>(null);

const activeEntry = computed(() =>
    entries.value.find((e) => e.clock_out === null) ?? null
);

const isClockedIn = computed(() => !!activeEntry.value);

function fetchEntries() {
    loading.value = true;
    error.value = null;
    axios
        .get('/api/time-entries')
        .then((res) => {
            entries.value = res.data;
        })
        .catch(() => {
            error.value = 'Failed to load time entries.';
        })
        .finally(() => {
            loading.value = false;
        });
}

function getLocation(): Promise<{ lat: number; lng: number } | null> {
    return new Promise((resolve) => {
        if (!navigator.geolocation) {
            resolve(null);
            return;
        }
        // Geolocation only works in secure contexts: https:// or http://localhost (or 127.0.0.1)
        const isSecure =
            window.isSecureContext ||
            window.location.hostname === 'localhost' ||
            window.location.hostname === '127.0.0.1';
        if (!isSecure) {
            resolve(null);
            return;
        }
        const options: PositionOptions = {
            enableHighAccuracy: false, // faster, use network/cache
            timeout: 15000,
            maximumAge: 60000, // accept cached position up to 1 min old
        };
        navigator.geolocation.getCurrentPosition(
            (pos) =>
                resolve({
                    lat: pos.coords.latitude,
                    lng: pos.coords.longitude,
                }),
            () => resolve(null),
            options
        );
    });
}

async function handleClockIn() {
    clockLoading.value = true;
    error.value = null;
    locationMessage.value = null;
    const coords = await getLocation();
    const payload = coords
        ? { gps_lat: coords.lat, gps_lng: coords.lng }
        : {};
    if (!coords) {
        const secure =
            window.location.hostname === 'localhost' ||
            window.location.hostname === '127.0.0.1' ||
            window.location.protocol === 'https:';
        locationMessage.value = secure
            ? 'Location not available (allow location in browser or check permissions). Saving without GPS.'
            : 'Location requires HTTPS or visiting via localhost. Saving without GPS.';
    }
    axios
        .post('/api/time-entries/clock-in', payload)
        .then(() => {
            fetchEntries();
            if (coords) locationMessage.value = 'Clocked in with location.';
        })
        .catch((err) => {
            error.value =
                err.response?.data?.message ?? 'Failed to clock in.';
        })
        .finally(() => {
            clockLoading.value = false;
            if (locationMessage.value) {
                setTimeout(() => (locationMessage.value = null), 5000);
            }
        });
}

async function handleClockOut() {
    if (!activeEntry.value) return;
    clockLoading.value = true;
    error.value = null;
    locationMessage.value = null;
    const coords = await getLocation();
    const payload = coords
        ? { gps_lat: coords.lat, gps_lng: coords.lng }
        : {};
    if (!coords) {
        const secure =
            window.location.hostname === 'localhost' ||
            window.location.hostname === '127.0.0.1' ||
            window.location.protocol === 'https:';
        locationMessage.value = secure
            ? 'Location not available (allow in browser). Saving without GPS.'
            : 'Location requires HTTPS or localhost. Saving without GPS.';
    }
    axios
        .post(
            `/api/time-entries/clock-out/${activeEntry.value.id}`,
            payload
        )
        .then(() => {
            fetchEntries();
            if (coords) locationMessage.value = 'Clocked out with location.';
        })
        .catch((err) => {
            error.value =
                err.response?.data?.message ?? 'Failed to clock out.';
        })
        .finally(() => {
            clockLoading.value = false;
            if (locationMessage.value) {
                setTimeout(() => (locationMessage.value = null), 5000);
            }
        });
}

function formatTime(iso: string | null): string {
    if (!iso) return '–';
    const d = new Date(iso);
    return d.toLocaleTimeString(undefined, {
        hour: '2-digit',
        minute: '2-digit',
    });
}

function formatDate(iso: string): string {
    return new Date(iso).toLocaleDateString(undefined, {
        weekday: 'short',
        month: 'short',
        day: 'numeric',
    });
}

function duration(entry: TimeEntry): string {
    if (!entry.clock_out) return '…';
    const a = new Date(entry.clock_in).getTime();
    const b = new Date(entry.clock_out).getTime();
    const min = Math.round((b - a) / 60000);
    const h = Math.floor(min / 60);
    const m = min % 60;
    return `${h}h ${m}m`;
}

function openEdit(e: TimeEntry) {
    editEntry.value = e;
    editForm.value = {
        clock_in: e.clock_in.slice(0, 16),
        clock_out: e.clock_out ? e.clock_out.slice(0, 16) : '',
    };
    editError.value = null;
}

function closeEdit() {
    editEntry.value = null;
    editError.value = null;
}

function saveEdit() {
    if (!editEntry.value) return;
    editSaving.value = true;
    editError.value = null;
    const payload: Record<string, string | null> = {
        clock_in: editForm.value.clock_in,
        clock_out: editForm.value.clock_out || null,
    };
    axios
        .put(`/api/time-entries/${editEntry.value.id}`, payload)
        .then(() => {
            fetchEntries();
            closeEdit();
        })
        .catch((err) => {
            editError.value =
                err.response?.data?.message ??
                err.response?.data?.errors?.clock_in?.[0] ??
                'Failed to update entry.';
        })
        .finally(() => {
            editSaving.value = false;
        });
}

onMounted(fetchEntries);
</script>

<template>
    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-slate-900">
                Tidrapportering
            </h2>
        </template>

        <div class="py-6">
            <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
                <div
                    v-if="error"
                    class="mb-4 rounded-md bg-red-50 p-4 text-sm text-red-700"
                >
                    {{ error }}
                </div>

                <div
                    v-if="locationMessage"
                    class="mb-4 rounded-md bg-amber-50 p-4 text-sm text-amber-800"
                >
                    {{ locationMessage }}
                </div>

                <!-- Status & Clock In/Out -->
                <div
                    class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm"
                >
                    <div class="p-6">
                        <div
                            class="mb-4 rounded-lg p-4"
                            :class="
                                isClockedIn
                                    ? 'bg-[#1a75b5]/10 text-[#1a75b5]'
                                    : 'bg-slate-100 text-slate-700'
                            "
                        >
                            <p class="font-medium">
                                {{
                                    isClockedIn
                                        ? 'Clocked in'
                                        : 'Clocked out'
                                }}
                            </p>
                            <p
                                v-if="activeEntry"
                                class="text-sm"
                            >
                                Since
                                {{
                                    formatTime(
                                        activeEntry.clock_in
                                    )
                                }}
                                <span
                                    v-if="
                                        activeEntry.gps_lat !=
                                            null &&
                                        activeEntry.gps_lng != null
                                    "
                                    class="ml-2 text-gray-500"
                                    title="Location recorded"
                                >
                                    (location saved)
                                </span>
                            </p>
                        </div>

                        <PrimaryButton
                            :disabled="clockLoading"
                            :class="{
                                'opacity-75': clockLoading,
                                'bg-[#1a75b5] hover:bg-[#1a75b5]/90': !isClockedIn,
                                'bg-red-600 hover:bg-red-700': isClockedIn,
                            }"
                            class="w-full py-3 text-base sm:w-auto"
                            @click="
                                isClockedIn
                                    ? handleClockOut()
                                    : handleClockIn()
                            "
                        >
                            {{
                                clockLoading
                                    ? 'Please wait…'
                                    : isClockedIn
                                      ? 'Clock out'
                                      : 'Clock in'
                            }}
                        </PrimaryButton>
                    </div>
                </div>

                <!-- Entries list -->
                <div class="mt-6 overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
                    <div class="px-4 py-4 sm:px-6">
                        <h3 class="text-lg font-medium text-slate-900">
                            Dina registreringar
                        </h3>
                    </div>
                    <div class="border-t border-slate-200">
                        <div
                            v-if="loading"
                            class="p-6 text-center text-slate-500"
                        >
                            Laddar…
                        </div>
                        <div
                            v-else-if="entries.length === 0"
                            class="p-6 text-center text-slate-500"
                        >
                            Inga tidregistreringar än.
                        </div>
                        <ul
                            v-else
                            class="divide-y divide-slate-200"
                        >
                            <li
                                v-for="entry in entries"
                                :key="entry.id"
                                class="flex flex-col gap-2 px-4 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6"
                            >
                                <div class="min-w-0 flex-1">
                                    <p class="font-medium text-slate-900">
                                        {{ formatDate(entry.clock_in) }}
                                    </p>
                                    <p class="text-sm text-slate-500">
                                        {{ formatTime(entry.clock_in) }}
                                        –
                                        {{
                                            formatTime(
                                                entry.clock_out
                                            )
                                        }}
                                        · {{ duration(entry) }}
                                        <span
                                            v-if="
                                                entry.gps_lat !=
                                                    null &&
                                                entry.gps_lng != null
                                            "
                                            class="ml-1"
                                            title="GPS saved"
                                        >
                                            📍
                                        </span>
                                    </p>
                                </div>
                                <div class="shrink-0">
                                    <SecondaryButton
                                        v-if="entry.clock_out !== null"
                                        class="text-sm"
                                        @click="openEdit(entry)"
                                    >
                                        Redigera
                                    </SecondaryButton>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Edit modal -->
        <div
            v-if="editEntry"
            class="fixed inset-0 z-50 overflow-y-auto"
            aria-labelledby="modal-title"
            role="dialog"
            aria-modal="true"
        >
            <div
                class="flex min-h-screen items-end justify-center px-4 pb-20 pt-4 text-center sm:block sm:p-0"
            >
                <div
                    class="fixed inset-0 bg-slate-500/75 transition-opacity"
                    aria-hidden="true"
                    @click="closeEdit"
                />
                <span
                    class="hidden sm:inline-block sm:h-screen sm:align-middle"
                    aria-hidden="true"
                    >&#8203;</span
                >
                <div
                    class="inline-block transform overflow-hidden rounded-lg bg-white text-left align-bottom shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg sm:align-middle"
                >
                    <div class="bg-white px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
                        <h3
                            id="modal-title"
                            class="text-lg font-medium leading-6 text-slate-900"
                        >
                            Redigera tidregistrering
                        </h3>
                        <div class="mt-4 space-y-4">
                            <div
                                v-if="editError"
                                class="rounded-lg bg-red-50 p-3 text-sm text-red-700"
                            >
                                {{ editError }}
                            </div>
                            <div>
                                <label
                                    for="edit-clock-in"
                                    class="block text-sm font-medium text-slate-700"
                                >
                                    Stämpla in
                                </label>
                                <input
                                    id="edit-clock-in"
                                    v-model="editForm.clock_in"
                                    type="datetime-local"
                                    class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-[#1a75b5] focus:ring-[#1a75b5] sm:text-sm"
                                />
                            </div>
                            <div>
                                <label
                                    for="edit-clock-out"
                                    class="block text-sm font-medium text-slate-700"
                                >
                                    Stämpla ut
                                </label>
                                <input
                                    id="edit-clock-out"
                                    v-model="editForm.clock_out"
                                    type="datetime-local"
                                    class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-[#1a75b5] focus:ring-[#1a75b5] sm:text-sm"
                                />
                            </div>
                        </div>
                    </div>
                    <div
                        class="bg-slate-50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6"
                    >
                        <PrimaryButton
                            class="w-full sm:ml-3 sm:w-auto"
                            :disabled="editSaving"
                            @click="saveEdit"
                        >
                            {{ editSaving ? 'Sparar…' : 'Spara' }}
                        </PrimaryButton>
                        <SecondaryButton
                            class="mt-3 w-full sm:mt-0 sm:w-auto"
                            @click="closeEdit"
                        >
                            Avbryt
                        </SecondaryButton>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
