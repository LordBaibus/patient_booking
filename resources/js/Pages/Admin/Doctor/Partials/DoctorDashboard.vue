<script setup lang="ts">
import DashboardDialog from '@/Pages/Admin/Partials/DashboardDialog.vue';
import { Doctor } from '@/types';
import { CalendarOptions, EventApi, EventInput } from '@fullcalendar/core';
import scrollGridPlugin from '@fullcalendar/scrollgrid';
import timeGridPlugin from '@fullcalendar/timegrid';
import FullCalendar from '@fullcalendar/vue3';
import { Link } from '@inertiajs/vue3';
import { useQuery } from '@tanstack/vue-query';
import axios from 'axios';
import { useToast } from 'primevue';
import { computed, reactive, ref } from 'vue';

const props = defineProps<{
    doctor: Doctor;
    slots: EventInput[];
    timeRange: [string, string];
    clinicCounts: { clinic: string; count: number }[];
}>();

const toast = useToast();
const dialogRef = ref<InstanceType<typeof DashboardDialog>>();
const refetchEnabled = ref(true);

const events = computed(() => fetchedData.value?.slots ?? []);
const fetchedClinicCounts = computed(
    () => fetchedData.value?.clinicCounts ?? [],
);

const { data: fetchedData, refetch: refetchSlots } = useQuery({
    queryKey: ['doctorAppointments'],
    refetchInterval: 2000,
    initialData: {
        slots: props.slots,
        clinicCounts: props.clinicCounts,
    },
    enabled: refetchEnabled,
    queryFn: async () => {
        try {
            const res = await axios.get(
                route('admin.dashboard.fetch', { code: props.doctor!.code }),
            );
            if (!res.data.success) throw new Error(res.data.message);
            return {
                slots: res.data.slots,
                clinicCounts: res.data.clinicCounts,
            };
        } catch (error: unknown) {
            const err = error as Error;
            refetchEnabled.value = false;
            toast.add({
                severity: 'error',
                summary: 'Please reload the website.',
                detail: err.message,
            });
            return null;
        }
    },
});

const calendarOptions: CalendarOptions = reactive({
    plugins: [timeGridPlugin, scrollGridPlugin],
    initialView: 'timeGridWeek',
    allDaySlot: false,
    nowIndicator: false,
    stickyFooterScrollbar: true,
    slotDuration: '00:60:00',
    dayHeaderFormat: { weekday: 'short', day: '2-digit', month: 'short' },
    stickyHeaderDates: true,
    firstDay: new Date().getDay(),
    timeZone: 'utc',
    slotMinTime: props.timeRange[0],
    slotMaxTime: props.timeRange[1],
    events: events as any,
    dayMinWidth: 100,
    eventClick(info) {
        dialogRef.value?.setSlot(info.event);
    },
});

async function onDelete(
    slot: EventApi,
    reason: string,
    setIsLoading: (v: boolean) => void,
) {
    try {
        const res = await axios.post(route('appointment.reject', slot.id), {
            reason,
        });
        if (!res.data.success) {
            throw new Error(res.data.message);
        }
        toast.add({
            severity: 'success',
            summary: 'Cancelled successfully',
            life: 3000,
        });
        dialogRef.value?.setSlot(null);
    } catch (e) {
        const err = e as Error;
        toast.add({
            severity: 'error',
            summary: 'Something went wrong while rejecting the appointment',
            detail: err.message,
            life: 3000,
        });
    } finally {
        setIsLoading(false);
        await refetchSlots();
    }
}

async function onApproveClick(
    slot: EventApi,
    setIsLoading: (v: boolean) => void,
) {
    try {
        const res = await axios.post(route('appointment.approve', slot.id), {
            start: slot.start,
        });
        if (!res.data.success) {
            throw new Error(res.data.message);
        }
        toast.add({
            severity: 'success',
            summary: 'Approved!',
            life: 3000,
        });
        dialogRef.value?.setSlot(null);
    } catch (e) {
        const err = e as Error;
        toast.add({
            severity: 'error',
            summary: 'Something went wrong while approving the appointment',
            detail: err.message,
            life: 3000,
        });
    } finally {
        setIsLoading(false);
        await refetchSlots();
    }
}
</script>

<template>
    <DashboardDialog
        ref="dialogRef"
        :on-delete="onDelete"
        :doctor="doctor"
        :on-approve="onApproveClick"
    />

    <section class="flex flex-col gap-4 p-8">
        <div class="flex justify-between">
            <h3 class="text-2xl font-medium">Dr. {{ doctor!.name }}</h3>
            <div class="flex gap-4">
                <Link
                    :href="route('schedule.view', doctor.id)"
                    class="btn btn-outline flex items-center gap-3"
                >
                    Schedule
                </Link>
                <Link
                    :href="route('doctor.list')"
                    class="btn btn-outline flex items-center gap-3"
                >
                    <i class="pi pi-arrow-right-arrow-left"></i>
                    Select Other
                </Link>
            </div>
        </div>
        <div
            class="flex flex-wrap items-center gap-4"
            v-if="fetchedClinicCounts"
        >
            Clinics:
            <p
                class="rounded-md bg-gray-400 px-2 py-1 text-white"
                v-for="c of fetchedClinicCounts"
                v-bind:key="c.clinic"
            >
                {{ c.clinic }} ({{ c.count }})
            </p>
        </div>
        <div class="flex-1">
            <FullCalendar ref="calendarRef" :options="calendarOptions" />
        </div>
    </section>
</template>
