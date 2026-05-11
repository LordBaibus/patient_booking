<script setup lang="ts">
import { Doctor } from '@/types';
import { Link } from '@inertiajs/vue3';
import dayjs from 'dayjs';
import Button from 'primevue/button';
import Dialog from 'primevue/dialog';
import InputText from 'primevue/inputtext';
import Tag from 'primevue/tag';
import { computed, ref } from 'vue';

const selectedSlot = ref<any | null>(null);
const isLoading = ref(false);


const showConfirmDialog = ref(false);

const visible = computed({
    get: () => selectedSlot.value != null,
    set: (val: boolean) => {
        if (!val) {
            selectedSlot.value = null;
            showConfirmDialog.value = false; // Reset confirm dialog if main closes
        }
    },
});

const { onSubmit, onDelete, doctor } = defineProps<{
    onSubmit: (slot: any, setIsLoading: (v: boolean) => void) => void;
    onDelete: (slot: any, setIsLoading: (v: boolean) => void) => void;
    doctor: Doctor;
}>();

defineExpose({
    setSlot(e: any | null) {
        selectedSlot.value = e;
    },
});

const time = computed(() => {
    if (!selectedSlot.value?.start) return '';

    const startDayjs = dayjs(selectedSlot.value.start);
    const endDayjs = selectedSlot.value.extendedProps?.end
        ? dayjs(selectedSlot.value.extendedProps.end)
        : startDayjs.add(1, 'hour');

    return (
        startDayjs.format('YYYY-MM-DD (dddd) h:mm A') +
        endDayjs.format(' to h:mm A')
    );
});

const appointmentDateStr = computed(() => {
    if (!selectedSlot.value?.start) return '';
    return dayjs(selectedSlot.value.start).format('MMMM D, YYYY [at] h:mm A');
});

function submit() {
    isLoading.value = true;
    onSubmit(selectedSlot.value!, (v: boolean) => (isLoading.value = v));
}

// Opens the custom confirmation dialog instead of the browser alert
function onCancel() {
    showConfirmDialog.value = true;
}

// Executes the actual deletion when they click "Yes" in the custom dialog
function confirmCancel() {
    isLoading.value = true;
    onDelete(selectedSlot.value!, (v: boolean) => {
        isLoading.value = v;
        if (!v) showConfirmDialog.value = false;
    });
}

const dialogHeader = computed(() => {
    return selectedSlot.value?.extendedProps?.type === 'free'
        ? 'Book Appointment'
        : 'Appointment with ' + doctor.name;
});

const statusToSeverity: Record<string, string> = {
    rejected: 'warn',
    cancelled: 'warn',
    pending: 'info',
};

const getSeverity = (status: string) => statusToSeverity[status] || 'success';
</script>

<template>
    <Dialog
        v-model:visible="visible"
        modal
        :header="dialogHeader"
        :style="{ width: '25rem' }"
        :dismissable-mask="!isLoading"
    >
        <form
            @submit.prevent="submit"
            class="flex flex-col gap-4"
            v-if="selectedSlot?.extendedProps?.type === 'free'"
        >
            <div class="flex flex-col gap-2">
                <label for="doctor" class="font-bold">Doctor</label>
                <InputText id="doctor" readonly :value="doctor.name" />
            </div>

            <div
                class="flex flex-col gap-2"
                v-if="selectedSlot?.extendedProps?.clinic"
            >
                <label for="clinic" class="font-bold">Clinic</label>
                <InputText
                    readonly
                    id="clinic"
                    :value="selectedSlot?.extendedProps.clinic"
                />
            </div>

            <div class="flex flex-col gap-2">
                <label for="time" class="font-bold">Time</label>
                <InputText id="time" readonly :value="time" />
            </div>

            <div
                class="mt-4 flex justify-end gap-2 border-t border-gray-100 pt-4"
            >
                <Button
                    type="button"
                    label="Cancel"
                    variant="text"
                    severity="secondary"
                    @click="visible = false"
                />
                <Button
                    type="submit"
                    label="Confirm Booking"
                    icon="pi pi-calendar-plus"
                    :loading="isLoading"
                />
            </div>
        </form>

        <div class="flex flex-col gap-4" v-else>
            <Tag
                :value="selectedSlot?.extendedProps?.status || 'Pending'"
                :severity="
                    getSeverity(
                        selectedSlot?.extendedProps?.status || 'pending',
                    )
                "
                class="w-fit px-3 py-1 text-sm capitalize"
            />

            <div
                class="flex items-center justify-start gap-2 rounded-xl border border-gray-100 bg-gray-50 px-4 py-3"
                v-if="selectedSlot?.extendedProps?.status === 'rejected'"
            >
                <label for="reason" class="font-bold text-gray-700"
                    >Reason:
                </label>
                <span class="text-sm font-medium capitalize text-gray-900">
                    {{ selectedSlot?.extendedProps?.reason }}
                </span>
            </div>

            <div
                class="flex items-center justify-start gap-2 rounded-xl border border-gray-100 bg-gray-50 px-4 py-3"
                v-if="selectedSlot?.extendedProps?.clinic"
            >
                <label for="clinic" class="font-bold text-gray-700"
                    >Clinic:</label
                >
                <span class="text-sm font-medium text-gray-900">
                    {{ selectedSlot?.extendedProps.clinic }}
                </span>
            </div>

            <div
                class="flex items-center justify-start gap-2 rounded-xl border border-gray-100 bg-gray-50 px-4 py-3"
            >
                <label for="time" class="font-bold text-gray-700">Time:</label>
                <span class="text-sm font-medium text-gray-900">
                    {{ time }}
                </span>
            </div>

            <div
                class="flex items-center justify-start gap-2 rounded-xl border border-gray-100 bg-gray-50 px-4 py-3"
                v-if="selectedSlot?.extendedProps?.booked_at"
            >
                <label for="booked_at" class="font-bold text-gray-700"
                    >Booked at:
                </label>
                <span class="text-sm font-medium text-gray-900">
                    {{
                        dayjs(selectedSlot?.extendedProps.booked_at).format(
                            'YYYY-MM-DD (dddd) h:mm A',
                        )
                    }}
                </span>
            </div>

            <div class="mt-2 flex flex-col gap-3 border-t border-gray-100 pt-4">
                <template
                    v-if="
                        selectedSlot?.extendedProps?.status === 'pending' ||
                        selectedSlot?.extendedProps?.type === 'current'
                    "
                >
                    <Link
                        v-if="selectedSlot?.id"
                        :href="route('appointment.change', selectedSlot?.id)"
                        class="w-full"
                    >
                        <Button
                            label="Change Time"
                            icon="pi pi-calendar-times"
                            severity="info"
                            class="w-full"
                            outlined
                        />
                    </Link>
                    <Button
                        type="button"
                        label="Cancel Appointment"
                        icon="pi pi-trash"
                        severity="danger"
                        :loading="isLoading"
                        @click="onCancel"
                    />
                </template>
                <template v-else>
                    <Button
                        label="Close"
                        severity="secondary"
                        @click="visible = false"
                    />
                </template>
            </div>
        </div>
    </Dialog>

    <Dialog
        v-model:visible="showConfirmDialog"
        modal
        header="Cancel Appointment"
        :style="{ width: '28rem' }"
        :closable="!isLoading"
        :dismissable-mask="!isLoading"
    >
        <div class="flex flex-col gap-4 pt-2 text-gray-800">
            <p class="text-base">
                You are about to cancel your scheduled consultation on:
            </p>

            <div
                class="rounded-lg border border-gray-200 bg-gray-50 p-3 text-center shadow-inner"
            >
                <strong class="text-lg text-gray-900">{{
                    appointmentDateStr
                }}</strong>
            </div>

            <div
                class="flex items-start gap-3 rounded-xl border border-red-100 bg-red-50 p-4 text-sm text-red-700"
            >
                <i class="pi pi-exclamation-triangle mt-0.5 text-lg"></i>
                <p class="font-medium leading-relaxed">
                    If you proceed, this time slot will be released. You will
                    need to submit a new booking request if you wish to see the
                    doctor at another time.
                </p>
            </div>

            <div
                class="mt-4 flex justify-end gap-3 border-t border-gray-100 pt-5"
            >
                <Button
                    label="Keep Appointment"
                    severity="secondary"
                    variant="text"
                    @click="showConfirmDialog = false"
                    :disabled="isLoading"
                />
                <Button
                    label="Yes, Cancel Appointment"
                    severity="danger"
                    icon="pi pi-calendar-minus"
                    @click="confirmCancel"
                    :loading="isLoading"
                />
            </div>
        </div>
    </Dialog>
</template>
