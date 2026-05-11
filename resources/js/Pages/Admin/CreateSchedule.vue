<script setup lang="ts">
import ScheduleCalendarCreator from '@/Components/Schedule/ScheduleCalendarCreator.vue';
import AuthLayout from '@/Layouts/AuthLayout.vue';
import { Doctor } from '@/types';
import { transformEventsToSchedule, validateSchedule } from '@/utils';
import { EventApi } from '@fullcalendar/core';
import { Head, router, usePage } from '@inertiajs/vue3';
import dayjs from 'dayjs';
import { useConfirm, useToast } from 'primevue';
import Button from 'primevue/button';
import ConfirmDialog from 'primevue/confirmdialog';
import { ref, watchEffect } from 'vue';

const toast = useToast();
const confirmPopup = useConfirm();

const calendarRef = ref<InstanceType<typeof ScheduleCalendarCreator>>();

const props = defineProps<{
    doctor: Doctor;
}>();

watchEffect(() => {
    const { props: pageProps } = usePage();
    if (pageProps.flash?.message) {
        toast.add({
            severity: 'error',
            summary: 'Error',
            detail: pageProps.flash.message,
        });
    }
});

function resetButtonClick() {
    confirmPopup.require({
        message: 'Are you sure you want to reset everything?',
        icon: 'pi pi-exclamation-triangle',
        rejectProps: {
            label: 'Cancel',
            severity: 'secondary',
            outlined: true,
        },
        acceptProps: {
            label: 'Reset',
            severity: 'danger',
        },
        accept: () => {
            calendarRef.value?.resetCalendar();
        },
    });
}

function finishButtonClicked() {
    const eventsFromCalendar = calendarRef.value!.getCalendarEvents();
    const events = transformEventsToSchedule(eventsFromCalendar, toast);
    if (!events || !validateSchedule(events, toast)) return;

    router.post(route('schedule.store', props.doctor.id), { events });
}
</script>

<template>
    <Head title="Create a Schedule" />
    <ConfirmDialog />
    <AuthLayout header-title="Create Schedule">
        <section class="flex flex-col p-8">
            <h3 class="text-lg">Dr. {{ doctor.name }}</h3>
            <div class="flex w-full justify-end gap-3">
                <Button
                    label="Clear"
                    severity="danger"
                    @click="resetButtonClick"
                    icon="pi pi-refresh"
                />
                <Button
                    label="Finish"
                    @click="finishButtonClicked"
                    icon="pi pi-check"
                />
            </div>
            <div class="flex-1 p-4">
                <ScheduleCalendarCreator :toast="toast" ref="calendarRef" />
            </div>
        </section>
    </AuthLayout>
</template>
