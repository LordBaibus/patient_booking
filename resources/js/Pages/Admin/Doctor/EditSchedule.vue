<script setup lang="ts">
import ScheduleCalendarCreator from '@/Components/Schedule/ScheduleCalendarCreator.vue';
import Layout from '@/Layouts/AuthLayout.vue';
import { Doctor } from '@/types';
import { transformEventsToSchedule, validateSchedule } from '@/utils';
import { EventApi, EventInput } from '@fullcalendar/core';
import { Head, Link, router } from '@inertiajs/vue3';
import axios from 'axios';
import dayjs from 'dayjs';
import { useToast } from 'primevue';
import Button from 'primevue/button';
import { ref } from 'vue';

const { doctor } = defineProps<{
    doctor: Doctor;
    schedule: EventInput[];
}>();

const toast = useToast();
const calendarRef = ref<InstanceType<typeof ScheduleCalendarCreator>>();



async function update() {
    const eventsFromCalendar = calendarRef.value?.getCalendarEvents()!;
    const events = transformEventsToSchedule(eventsFromCalendar, toast);
    if (!events || !validateSchedule(events, toast)) return;
    try {
        const res = await axios.post(route('schedule.update', doctor.id), {
            events,
        });
        if (!res.data.success) {
            throw new Error(res.data.message);
        }
        toast.add({
            severity: 'success',
            summary: 'Schedule updated successfully',
            life: 2000,
        });
        router.visit(route('schedule.view', doctor.id));
    } catch (e) {
        const err = e as Error;
        toast.add({
            severity: 'error',
            detail: err.message,
            summary: 'Something went wrong.',
            life: 2000,
        });
        console.error(err);
    }
}
</script>

<template>
    <Head title="Edit Schedule" />
    <Layout header-title="Edit Schedule">
        <section class="flex flex-col p-8">
            <h3 class="text-2xl">Dr. {{ doctor.name }}</h3>
            <p class="text-base text-gray-600">
                Edit the schedule of the doctor
            </p>
            <div class="flex w-full justify-between max-sm:flex-col">
                <Link :href="route('doctor.list')" class="btn btn-text">
                    Back
                </Link>
                <div class="flex w-full justify-end gap-3 max-sm:flex-col">
                    <Link
                        :href="route('schedule.view', doctor.id)"
                        class="btn btn-outline"
                    >
                        Back to View
                    </Link>
                    <Button
                        label="Reset"
                        icon="pi pi-refresh"
                        severity="danger"
                        @click="calendarRef?.resetCalendar(true)"
                    />
                    <Button label="Save" icon="pi pi-save" @click="update" />
                </div>
            </div>
            <div class="flex-1 p-4">
                <ScheduleCalendarCreator
                    :toast="toast"
                    ref="calendarRef"
                    :initial-events="schedule"
                />
            </div>
        </section>
    </Layout>
</template>
