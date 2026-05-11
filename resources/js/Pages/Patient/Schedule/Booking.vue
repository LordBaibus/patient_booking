<script setup lang="ts">
import AuthLayout from '@/Layouts/AuthLayout.vue';
import PatientBooking from '@/Pages/Patient/Schedule/Partials/PatientBooking.vue';
import { Doctor } from '@/types';
import { Head, Link } from '@inertiajs/vue3';

const props = defineProps<{
    doctor?: Doctor;
    slots?: any;
    hiddenDays?: number[];
    timeRange?: [string, string];
    dateRange?: [string, string];
    errorMessage?: string;
}>();
</script>
<template>
    <Head title="Book an Appointment" />
    <AuthLayout header-title="Booking">
        <PatientBooking
            v-if="!errorMessage"
            :doctor="doctor!"
            :slots="slots!"
            :hidden-days="hiddenDays!"
            :time-range="timeRange!"
            :date-range="dateRange!"
        />
        <section
            v-else
            class="container mx-auto flex h-full w-full flex-col items-center justify-center"
        >
            Invalid
            {{ errorMessage }}
            <Link :href="route('patient.doctors')" class="btn btn-primary">
                Select Doctor</Link
            >
        </section>
    </AuthLayout>
</template>
