<script setup lang="ts">
import AppointmentChangeDialog from '@/Components/Appointment/AppointmentChangeDialog.vue';
import AuthLayout from '@/Layouts/AuthLayout.vue';
import { Doctor } from '@/types';
import { Head, Link, router } from '@inertiajs/vue3';
import { useQuery } from '@tanstack/vue-query';
import axios from 'axios';
import dayjs from 'dayjs';
import { useToast } from 'primevue/usetoast';
import { computed, ref } from 'vue';

const props = defineProps<{
    doctor: Doctor;
    slots: any;
    hiddenDays: number[];
    timeRange: [string, string];
    dateRange: [string, string];
    appointmentId: number;
}>();

const dialogRef = ref<InstanceType<typeof AppointmentChangeDialog>>();
const toast = useToast();
const refetchEnabled = ref(true);

// Default to tomorrow or the first available valid date range
const selectedDate = ref(props.dateRange[0] || dayjs().format('YYYY-MM-DD'));

// --- DATE NAVIGATION LOGIC ---
const canGoPrev = computed(() => {
    if (!props.dateRange[0]) return true;
    return dayjs(selectedDate.value).isAfter(dayjs(props.dateRange[0]), 'day');
});

const canGoNext = computed(() => {
    if (!props.dateRange[1]) return true;
    return dayjs(selectedDate.value).isBefore(dayjs(props.dateRange[1]), 'day');
});

function prevDay() {
    if (!canGoPrev.value) return;
    selectedDate.value = dayjs(selectedDate.value)
        .subtract(1, 'day')
        .format('YYYY-MM-DD');
}

function nextDay() {
    if (!canGoNext.value) return;
    selectedDate.value = dayjs(selectedDate.value)
        .add(1, 'day')
        .format('YYYY-MM-DD');
}
// ---------------------------------

// Fetch slots from Laravel
const { data: fetchedSlots, refetch: refetchSlots } = useQuery<any>({
    queryKey: ['changeEvents', selectedDate],
    refetchInterval: 2000,
    initialData: props.slots,
    enabled: refetchEnabled,
    queryFn: async () => {
        try {
            const res = await axios.get(
                route('appointment.change.fetch', props.appointmentId),
            );
            if (!res.data.success) throw new Error(res.data.message);
            return res.data.slots;
        } catch (e) {
            const err = e as Error;
            refetchEnabled.value = false;
            toast.add({
                severity: 'error',
                summary: 'Please reload the website.',
                detail: err.message,
                life: 3000,
            });
            return [];
        }
    },
});

// Generate 6 AM to 6 PM slots with exact Match logic
const processedSlots = computed(() => {
    const slots = [];
    for (let hour = 6; hour <= 17; hour++) {
        const timeString = `${hour.toString().padStart(2, '0')}:00:00`;
        const exactDateTimeString = `${selectedDate.value} ${timeString}`;

        const backendSlot = fetchedSlots.value?.find((s: any) => {
            return (
                dayjs(s.start).format('YYYY-MM-DD HH:mm:ss') ===
                exactDateTimeString
            );
        });

        let state = 'unavailable';

        if (backendSlot) {
            if (backendSlot.type === 'current') {
                state = 'booked_by_me'; // Highlights their current time slot
            } else if (backendSlot.type === 'free') {
                state = 'available'; // Only allow booking on explicitly 'free' slots
            }
        }

        slots.push({
            time: timeString,
            displayTime: dayjs(exactDateTimeString).format('h:mm A'),
            exactDateTime: exactDateTimeString,
            state: state,
            rawData: backendSlot,
        });
    }
    return slots;
});

// Handle clicking a time slot block
function handleSlotClick(slot: any) {
    if (slot.state === 'unavailable' || slot.state === 'booked_by_me') return;

    dialogRef.value?.setSlot({
        id: slot.rawData?.id,
        start: new Date(slot.exactDateTime),
        extendedProps: slot.rawData || {},
    } as any);
}

// On Submit (Naive Local Time Fix Applied)
async function onSubmit(event: any, setIsLoading: (v: boolean) => void) {
    try {
        // Sending strict local string, NO UTC CONVERSION
        const formattedDate = dayjs(event.start).format('YYYY-MM-DD HH:mm:ss');

        const res = await axios.post(
            route('appointment.change', props.appointmentId),
            { date: formattedDate },
        );
        if (!res.data.success) {
            throw new Error(res.data.message);
        }

        toast.add({
            severity: 'success',
            summary: 'Appointment updated!',
            life: 3000,
        });

        router.visit(route('patient.book'));
    } catch (e) {
        const err = e as Error;
        toast.add({
            severity: 'error',
            detail: err.message,
            summary: 'Something went wrong.',
            life: 3000,
        });
    } finally {
        setIsLoading(false);
        dialogRef.value?.setSlot(null);
        await refetchSlots();
    }
}
</script>

<template>
    <Head title="Change Appointment Time" />

    <AppointmentChangeDialog
        ref="dialogRef"
        :on-submit="onSubmit"
        :doctor="doctor"
    />

    <AuthLayout header-title="Change Time">
        <section class="min-h-screen bg-gray-50 font-sans">
            <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
                <div
                    class="mb-8 flex flex-col justify-between gap-4 border-b border-gray-200 pb-6 md:flex-row md:items-end"
                >
                    <div>
                        <h1
                            class="text-4xl font-extrabold tracking-tight text-gray-900"
                        >
                            Update Appointment
                        </h1>
                        <p class="mt-2 text-base font-medium text-gray-500">
                            Please select a new available time slot for your
                            consultation.
                        </p>
                    </div>

                    <Link
                        :href="route('patient.book')"
                        class="inline-flex items-center justify-center gap-2 rounded-xl border-2 border-gray-200 bg-white px-6 py-3 text-sm font-bold text-gray-700 shadow-sm transition-all hover:border-gray-300 hover:bg-gray-50"
                    >
                        <i class="pi pi-times text-sm"></i> Cancel Change
                    </Link>
                </div>

                <div class="grid grid-cols-1 gap-10 lg:grid-cols-12">
                    <div class="flex flex-col gap-8 lg:col-span-4">
                        <div
                            class="flex items-center gap-5 rounded-3xl border border-gray-100 bg-white p-7 shadow-sm"
                        >
                            <div
                                class="flex h-16 w-16 items-center justify-center rounded-full bg-blue-100 text-2xl font-bold text-blue-600 shadow-inner"
                            >
                                {{ doctor.name.charAt(0) }}
                            </div>
                            <div>
                                <p class="text-xl font-bold text-gray-900">
                                    Dr. {{ doctor.name }}
                                </p>
                                <p
                                    class="mt-2 w-fit rounded-lg bg-blue-50 px-3 py-1 text-sm font-semibold text-blue-600"
                                >
                                    {{ doctor.specialty }}
                                </p>
                            </div>
                        </div>

                        <div
                            class="rounded-3xl border border-gray-100 bg-white p-7 shadow-sm"
                        >
                            <label
                                class="mb-4 block text-sm font-extrabold uppercase tracking-wider text-gray-800"
                                >Select Date</label
                            >

                            <div class="flex items-center gap-3">
                                <button
                                    @click="prevDay"
                                    :disabled="!canGoPrev"
                                    class="flex h-14 w-14 items-center justify-center rounded-xl border-2 border-gray-200 bg-white text-gray-600 shadow-sm transition-all hover:border-gray-300 hover:bg-gray-50 focus:border-blue-500 focus:ring-4 focus:ring-blue-100 disabled:cursor-not-allowed disabled:opacity-50"
                                >
                                    <i class="pi pi-chevron-left text-lg"></i>
                                </button>

                                <div class="relative flex-1">
                                    <input
                                        type="date"
                                        v-model="selectedDate"
                                        :min="dateRange[0]"
                                        :max="dateRange[1]"
                                        class="h-14 w-full cursor-pointer rounded-xl border-2 border-gray-200 px-4 text-center text-lg font-bold text-gray-800 shadow-sm outline-none transition-all focus:border-blue-500 focus:ring-4 focus:ring-blue-100"
                                    />
                                </div>

                                <button
                                    @click="nextDay"
                                    :disabled="!canGoNext"
                                    class="flex h-14 w-14 items-center justify-center rounded-xl border-2 border-gray-200 bg-white text-gray-600 shadow-sm transition-all hover:border-gray-300 hover:bg-gray-50 focus:border-blue-500 focus:ring-4 focus:ring-blue-100 disabled:cursor-not-allowed disabled:opacity-50"
                                >
                                    <i class="pi pi-chevron-right text-lg"></i>
                                </button>
                            </div>

                            <div
                                class="mt-6 rounded-xl border border-gray-100 bg-gray-50 p-4 text-center"
                            >
                                <p
                                    class="mb-1 text-xs font-bold uppercase tracking-widest text-gray-500"
                                >
                                    Viewing Schedules For
                                </p>
                                <p class="text-lg font-extrabold text-gray-900">
                                    {{
                                        dayjs(selectedDate).format(
                                            'dddd, MMMM D, YYYY',
                                        )
                                    }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="lg:col-span-8">
                        <div
                            class="h-full rounded-3xl border border-gray-100 bg-white p-7 shadow-sm md:p-10"
                        >
                            <div
                                class="mb-8 flex flex-col justify-between gap-5 border-b border-gray-100 pb-6 sm:flex-row sm:items-center"
                            >
                                <h3
                                    class="text-2xl font-extrabold text-gray-900"
                                >
                                    Available Time Slots
                                </h3>

                                <div
                                    class="flex flex-wrap items-center gap-5 text-xs font-bold uppercase tracking-wider text-gray-600"
                                >
                                    <div class="flex items-center gap-2">
                                        <span
                                            class="h-4 w-4 rounded-full border-2 border-blue-400 bg-white shadow-sm"
                                        ></span>
                                        Available
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <span
                                            class="h-4 w-4 rounded-full bg-teal-500 shadow-sm"
                                        ></span>
                                        Current Time
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <span
                                            class="h-4 w-4 rounded-full border border-gray-200 bg-gray-100"
                                        ></span>
                                        Unavailable
                                    </div>
                                </div>
                            </div>

                            <div
                                class="grid grid-cols-2 gap-5 sm:grid-cols-3 lg:grid-cols-4"
                            >
                                <button
                                    v-for="slot in processedSlots"
                                    :key="slot.time"
                                    @click="handleSlotClick(slot)"
                                    :disabled="
                                        slot.state === 'unavailable' ||
                                        slot.state === 'booked_by_me'
                                    "
                                    :class="[
                                        'relative flex flex-col items-center justify-center rounded-2xl border-2 px-3 py-6 transition-all duration-200 ease-in-out',

                                        // Available Styles
                                        slot.state === 'available'
                                            ? 'group cursor-pointer border-blue-100 bg-white hover:border-blue-500 hover:bg-blue-50 hover:shadow-lg'
                                            : '',

                                        // User's CURRENT Appointment Style (Unclickable but visually distinct)
                                        slot.state === 'booked_by_me'
                                            ? 'cursor-not-allowed border-teal-600 bg-teal-500 shadow-md'
                                            : '',

                                        // Unavailable Styles
                                        slot.state === 'unavailable'
                                            ? 'cursor-not-allowed border-gray-200 bg-gray-50 opacity-60'
                                            : '',
                                    ]"
                                >
                                    <span
                                        :class="[
                                            'text-lg font-black tracking-tight md:text-xl',
                                            slot.state === 'available'
                                                ? 'text-gray-700 group-hover:text-blue-700'
                                                : '',
                                            slot.state === 'booked_by_me'
                                                ? 'text-white'
                                                : '',
                                            slot.state === 'unavailable'
                                                ? 'text-gray-400'
                                                : '',
                                        ]"
                                    >
                                        {{ slot.displayTime }}
                                    </span>

                                    <span
                                        :class="[
                                            'mt-2 text-[11px] font-bold uppercase tracking-widest',
                                            slot.state === 'available'
                                                ? 'text-blue-500 group-hover:text-blue-700'
                                                : '',
                                            slot.state === 'booked_by_me'
                                                ? 'text-teal-100'
                                                : '',
                                            slot.state === 'unavailable'
                                                ? 'text-gray-400'
                                                : '',
                                        ]"
                                    >
                                        {{
                                            slot.state === 'booked_by_me'
                                                ? 'Current Time'
                                                : slot.state === 'available'
                                                  ? 'Available'
                                                  : 'Unavailable'
                                        }}
                                    </span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </AuthLayout>
</template>
