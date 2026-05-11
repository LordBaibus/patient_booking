<script setup lang="ts">
import BookSlotDialog from '@/Components/Schedule/BookSlotDialog.vue';
import { Doctor } from '@/types';
import { Link } from '@inertiajs/vue3';
import { useQuery } from '@tanstack/vue-query';
import axios from 'axios';
import dayjs from 'dayjs';
import { useToast } from 'primevue/usetoast';
import { computed, ref } from 'vue';

const toast = useToast();

const props = defineProps<{
    doctor: Doctor;
    slots: any;
    hiddenDays: number[];
    timeRange: [string, string];
    dateRange: [string, string];
}>();

// Refs & State
const bookSlotDialogRef = ref<InstanceType<typeof BookSlotDialog>>();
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
const { data: fetchedSlots, refetch: refetchSlots } = useQuery({
    queryKey: ['bookingSlots', selectedDate],
    refetchInterval: 2000,
    initialData: props.slots,
    enabled: refetchEnabled,
    queryFn: async () => {
        try {
            const res = await axios.get(
                route('patient.book.fetch', { code: props.doctor!.code }),
            );
            if (!res.data.success) throw new Error(res.data.message);
            return res.data.slots;
        } catch (error: unknown) {
            const err = error as Error;
            refetchEnabled.value = false;
            toast.add({
                severity: 'error',
                summary: 'Please reload the website.',
                detail: err.message,
            });
            return [];
        }
    },
});

// Check if the user already has an active appointment in the fetched slots
const hasActiveAppointment = computed(() => {
    if (!fetchedSlots.value) return false;
    return fetchedSlots.value.some(
        (s: any) =>
            s.type === 'current' ||
            s.status === 'pending' ||
            s.status === 'approved',
    );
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
            if (
                backendSlot.type === 'current' ||
                backendSlot.status === 'pending' ||
                backendSlot.status === 'approved'
            ) {
                state = 'booked_by_me';
            } else {
                state = 'available';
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
    if (slot.state === 'unavailable') return;

    if (slot.state === 'available' && hasActiveAppointment.value) {
        toast.add({
            severity: 'warn',
            summary: 'Limit Reached',
            detail: 'You already have an active appointment. Please edit or cancel it below.',
            life: 4000,
        });
        return;
    }

    bookSlotDialogRef.value?.setSlot({
        id: slot.rawData?.id,
        start: new Date(slot.exactDateTime),
        extendedProps: slot.rawData || {},
    } as any);
}

// On Submit (Naive Local Time Fix Applied)
function onSubmit(slot: any, setDialogLoading: (value: boolean) => void) {
    axios
        .post(route('patient.book'), {
            date: dayjs(slot.start).format('YYYY-MM-DD HH:mm:ss'),
            code: props.doctor!.code,
        })
        .then((response) => {
            if (!response.data.success) {
                toast.add({
                    severity: 'error',
                    summary: response.data.message,
                    life: 3000,
                });
                return;
            }
            toast.add({
                severity: 'success',
                summary: 'Booked successfully',
                life: 3000,
            });
        })
        .catch((err) => {
            toast.add({
                severity: 'error',
                summary: 'Something went wrong.',
                detail: err.message,
            });
        })
        .finally(() => {
            setDialogLoading(false);
            bookSlotDialogRef.value?.setSlot(null);
            refetchSlots();
        });
}

// On Delete (Cancel Appointment)
async function onDelete(slot: any, setDialogLoading: (value: boolean) => void) {
    try {
        const res = await axios.post(route('appointment.cancel', slot.id));
        if (!res.data.success) throw new Error(res.data.message);

        toast.add({
            severity: 'success',
            summary: 'Cancelled successfully',
            life: 3000,
        });
        bookSlotDialogRef.value?.setSlot(null);
    } catch (e) {
        const err = e as Error;
        toast.add({
            severity: 'error',
            summary: 'Failed to cancel',
            detail: err.message,
            life: 3000,
        });
    } finally {
        setDialogLoading(false);
        await refetchSlots();
    }
}
</script>

<template>
    <BookSlotDialog
        :doctor="doctor"
        :on-submit="onSubmit"
        :on-delete="onDelete"
        ref="bookSlotDialogRef"
    />

    <section class="min-h-screen bg-gray-50 font-sans">
        <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
            <div
                class="mb-8 flex flex-col justify-between gap-4 border-b border-gray-200 pb-6 md:flex-row md:items-end"
            >
                <div>
                    <h1
                        class="text-4xl font-extrabold tracking-tight text-gray-900"
                    >
                        Book Appointment
                    </h1>
                    <p class="mt-2 text-base font-medium text-gray-500">
                        Select an available time slot for your consultation.
                    </p>
                </div>
                <Link
                    :href="route('patient.doctors')"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-6 py-3 text-sm font-bold text-white shadow-md transition-all hover:bg-blue-700 hover:shadow-lg"
                >
                    <i class="pi pi-users text-sm"></i> Switch Doctor
                </Link>
            </div>

            <div
                v-if="hasActiveAppointment"
                class="mb-8 flex items-start gap-4 rounded-2xl border border-blue-200 bg-blue-50 p-5 shadow-sm"
            >
                <i class="pi pi-info-circle mt-0.5 text-xl text-blue-600"></i>
                <div>
                    <h3 class="text-base font-bold text-blue-900">
                        Active Appointment Detected
                    </h3>
                    <p class="mt-1 text-sm leading-relaxed text-blue-700">
                        You already have an appointment scheduled. To book a
                        different time, please select your currently booked slot
                        (highlighted in teal) and choose to modify or cancel it.
                    </p>
                </div>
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

                    <div
                        class="rounded-3xl border border-blue-100 bg-gradient-to-b from-blue-50 to-white p-7 shadow-sm"
                    >
                        <h3
                            class="mb-4 flex items-center gap-2 text-sm font-extrabold uppercase tracking-wider text-blue-900"
                        >
                            <i class="pi pi-check-circle"></i> Booking
                            Guidelines
                        </h3>
                        <ul class="space-y-4 text-sm font-medium text-gray-700">
                            <li class="flex items-start gap-3">
                                <i class="pi pi-clock mt-0.5 text-blue-500"></i>
                                <span
                                    >Please arrive at the clinic
                                    <strong>15 minutes</strong> prior to your
                                    scheduled time.</span
                                >
                            </li>
                            <li class="flex items-start gap-3">
                                <i
                                    class="pi pi-calendar-times mt-0.5 text-blue-500"
                                ></i>
                                <span
                                    >Cancellations must be made at least
                                    <strong>24 hours</strong> in advance.</span
                                >
                            </li>
                            <li class="flex items-start gap-3">
                                <i
                                    class="pi pi-id-card mt-0.5 text-blue-500"
                                ></i>
                                <span
                                    >Bring a valid ID and any previous medical
                                    records relevant to your visit.</span
                                >
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="lg:col-span-8">
                    <div
                        class="h-full rounded-3xl border border-gray-100 bg-white p-7 shadow-sm md:p-10"
                    >
                        <div
                            class="mb-8 flex flex-col justify-between gap-5 border-b border-gray-100 pb-6 sm:flex-row sm:items-center"
                        >
                            <h3 class="text-2xl font-extrabold text-gray-900">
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
                                    Your Booking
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
                                :disabled="slot.state === 'unavailable'"
                                :class="[
                                    'relative flex flex-col items-center justify-center rounded-2xl border-2 px-3 py-6 transition-all duration-200 ease-in-out',

                                    // Available Styles
                                    slot.state === 'available'
                                        ? 'group cursor-pointer border-blue-100 bg-white hover:border-blue-500 hover:bg-blue-50 hover:shadow-lg'
                                        : '',

                                    // User's Appointment Styles
                                    slot.state === 'booked_by_me'
                                        ? 'transform cursor-pointer border-teal-600 bg-teal-500 shadow-md hover:scale-[1.03]'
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
                                            ? 'Your Appt'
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
</template>
