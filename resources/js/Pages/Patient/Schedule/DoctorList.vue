<script setup lang="ts">
import AuthLayout from '@/Layouts/AuthLayout.vue';
import { Doctor } from '@/types';
import { Head, Link, usePage } from '@inertiajs/vue3';
import Button from 'primevue/button';
import Card from 'primevue/card';
import Dialog from 'primevue/dialog';

import { computed, ref } from 'vue';

const props = defineProps<{
    doctors: Doctor[];
}>();

const doctors = props.doctors;

const {
    props: { auth },
} = usePage();

/* -----------------------
   Search & Filter
----------------------- */
const search = ref('');
const selectedSpecialty = ref('all');

const specialties = computed<string[]>(() => {
    const set = new Set(doctors.map((d) => d.specialty));
    return ['all', ...set];
});

const filteredDoctors = computed<Doctor[]>(() => {
    return doctors.filter((d) => {
        const matchesName = d.name
            .toLowerCase()
            .includes(search.value.toLowerCase());

        const matchesSpecialty =
            selectedSpecialty.value === 'all' ||
            d.specialty === selectedSpecialty.value;

        return matchesName && matchesSpecialty;
    });
});

/* -----------------------
   Stats
----------------------- */
const totalDoctors = computed(() => doctors.length);

/* -----------------------
   Modal
----------------------- */
const showModal = ref(false);
const selectedDoctor = ref<Doctor | null>(null);

function openBooking(doctor: Doctor) {
    selectedDoctor.value = doctor;
    showModal.value = true;
}

function setSpecialty(spec: string) {
    selectedSpecialty.value = spec;
}
</script>

<template>
    <Head title="Doctors List" />

    <AuthLayout header-title="">
        <section
            class="flex min-h-screen w-full flex-col items-center bg-gray-50 font-sans"
        >
            <div
                class="mx-auto w-full max-w-5xl space-y-8 px-4 py-8 sm:px-6 lg:px-8"
            >
                <div class="flex flex-col gap-2 border-b border-gray-200 pb-6">
                    <h1
                        class="text-4xl font-extrabold tracking-tight text-gray-900"
                    >
                        Doctors List
                    </h1>
                    <p class="text-base font-medium text-gray-500">
                        Browse specialists and book appointments instantly
                    </p>
                </div>

                <div
                    class="grid grid-cols-1 gap-5 sm:grid-cols-2 md:grid-cols-3"
                >
                    <div
                        class="flex flex-col justify-center rounded-3xl border border-gray-100 bg-white p-6 shadow-sm"
                    >
                        <p
                            class="mb-1 text-sm font-bold uppercase tracking-wider text-gray-500"
                        >
                            Total Doctors
                        </p>
                        <p class="text-4xl font-black text-blue-600">
                            {{ totalDoctors }}
                        </p>
                    </div>
                </div>

                <div
                    class="space-y-4 rounded-3xl border border-gray-100 bg-white p-6 shadow-sm"
                >
                    <div
                        class="flex flex-col gap-4 md:flex-row md:items-center"
                    >
                        <div class="relative w-full md:w-2/3">
                            <i
                                class="pi pi-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"
                            ></i>
                            <input
                                v-model="search"
                                type="text"
                                placeholder="Search doctor by name..."
                                class="w-full rounded-2xl border border-gray-200 py-3 pl-11 pr-4 text-base text-gray-800 shadow-sm outline-none transition-all focus:border-blue-500 focus:ring-4 focus:ring-blue-100"
                            />
                        </div>

                        <select
                            v-model="selectedSpecialty"
                            class="w-full cursor-pointer rounded-2xl border border-gray-200 px-4 py-3 text-base font-medium text-gray-800 shadow-sm outline-none transition-all focus:border-blue-500 focus:ring-4 focus:ring-blue-100 md:w-1/3"
                        >
                            <option
                                v-for="spec in specialties"
                                :key="spec"
                                :value="spec"
                            >
                                {{ spec === 'all' ? 'All Specialties' : spec }}
                            </option>
                        </select>
                    </div>

                    <div
                        class="flex flex-wrap gap-2 border-t border-gray-50 pt-2"
                    >
                        <button
                            v-for="spec in specialties"
                            :key="spec"
                            @click="setSpecialty(spec)"
                            class="rounded-full border px-4 py-2 text-sm font-semibold transition-all duration-200"
                            :class="
                                selectedSpecialty === spec
                                    ? 'scale-105 transform border-blue-600 bg-blue-600 text-white shadow-md'
                                    : 'border-gray-200 bg-gray-50 text-gray-600 hover:border-gray-300 hover:bg-gray-100'
                            "
                        >
                            {{ spec === 'all' ? 'View All' : spec }}
                        </button>
                    </div>
                </div>

                <div
                    class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3"
                >
                    <div
                        v-if="!filteredDoctors.length"
                        class="col-span-full rounded-3xl border border-dashed border-gray-300 bg-white p-16 text-center"
                    >
                        <i class="pi pi-users mb-4 text-4xl text-gray-300"></i>
                        <p class="text-xl font-bold text-gray-700">
                            No doctors found
                        </p>
                        <p class="mt-2 text-base text-gray-500">
                            Try adjusting your search or specialty filters.
                        </p>
                    </div>

                    <Card
                        v-for="doctor in filteredDoctors"
                        :key="doctor.id"
                        class="overflow-hidden rounded-3xl border border-gray-100 bg-white shadow-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-xl"
                    >
                        <template #title>
                            <div
                                class="flex flex-col items-center gap-3 p-4 text-center"
                            >
                                <img
                                    :src="`/storage/${doctor.profile_picture}`"
                                    class="h-20 w-20 rounded-full border-4 border-blue-50 object-cover shadow-sm"
                                    alt="Doctor Profile"
                                />

                                <div class="w-full">
                                    <p
                                        class="truncate text-lg font-extrabold text-gray-900"
                                    >
                                        Dr. {{ doctor.name }}
                                    </p>
                                    <p
                                        class="mx-auto mt-2 inline-block w-fit rounded-lg bg-blue-50 px-3 py-1 text-sm font-bold text-blue-600"
                                    >
                                        {{ doctor.specialty }}
                                    </p>
                                </div>
                            </div>
                        </template>

                        <template #content>
                            <div class="px-4 pb-4 pt-2">
                                <button
                                    @click="openBooking(doctor)"
                                    class="flex w-full items-center justify-center gap-2 rounded-xl bg-blue-600 px-4 py-3 text-sm font-bold text-white shadow-sm transition-colors hover:bg-blue-700"
                                >
                                    <i class="pi pi-calendar-plus"></i> Book Now
                                </button>
                            </div>
                        </template>
                    </Card>
                </div>
            </div>
        </section>

        <Dialog
            v-model:visible="showModal"
            modal
            header="Confirm Selection"
            :style="{ width: '28rem' }"
            class="p-fluid"
        >
            <div
                v-if="selectedDoctor"
                class="flex flex-col items-center space-y-4 pt-2 text-center"
            >
                <img
                    :src="`/storage/${selectedDoctor.profile_picture}`"
                    class="h-24 w-24 rounded-full border-4 border-gray-100 object-cover shadow-sm"
                    alt="Doctor Profile"
                />

                <div>
                    <h3 class="text-xl font-bold text-gray-900">
                        Dr. {{ selectedDoctor.name }}
                    </h3>
                    <p class="mt-1 text-base font-medium text-blue-600">
                        {{ selectedDoctor.specialty }}
                    </p>
                </div>

                <div
                    class="mt-4 w-full rounded-xl border border-gray-100 bg-gray-50 p-4 text-sm text-gray-600"
                >
                    You are about to view the available schedules for this
                    physician.
                </div>

                <div
                    class="flex w-full justify-end gap-3 border-t border-gray-100 pt-4"
                >
                    <Button
                        label="Cancel"
                        severity="secondary"
                        variant="text"
                        @click="showModal = false"
                    />
                    <Link
                        :href="
                            route('patient.book', { code: selectedDoctor.code })
                        "
                        class="flex-1"
                    >
                        <Button
                            label="View Schedules"
                            class="w-full"
                            icon="pi pi-arrow-right"
                            iconPos="right"
                        />
                    </Link>
                </div>
            </div>
        </Dialog>
    </AuthLayout>
</template>
