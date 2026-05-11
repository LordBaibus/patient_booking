<script setup lang="ts">
import AuthLayout from '@/Layouts/AuthLayout.vue';
import DoctorDashboard from '@/Pages/Admin/Doctor/Partials/DoctorDashboard.vue';
import { Doctor } from '@/types';
import { EventInput } from '@fullcalendar/core';
import { Head } from '@inertiajs/vue3';

const props = defineProps<{
    doctor?: Doctor;
    slots?: EventInput[];
    timeRange?: [string, string];
    clinicCounts?: { clinic: string; count: number }[];
    errorMessage?: string;
}>();
</script>

<template>
    <Head title="Admin Dashboard" />
    <AuthLayout header-title="Admin Dashboard">
        <DoctorDashboard
            v-if="!errorMessage"
            :doctor="doctor!"
            :slots="slots!"
            :time-range="timeRange!"
            :clinic-counts="clinicCounts!"
        />
        <template v-else>
            <section
                class="container mx-auto flex h-full w-full flex-col items-center justify-center"
            >
                {{ errorMessage }}
                <Link :href="route('doctor.list')" class="btn btn-primary">
                    Select Doctor</Link
                >
            </section>
        </template>
    </AuthLayout>
</template>
