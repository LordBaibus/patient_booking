<script setup lang="ts">
import { Doctor } from '@/types';
import { EventApi } from '@fullcalendar/core';
import dayjs from 'dayjs';
import Button from 'primevue/button';
import Dialog from 'primevue/dialog';
import InputText from 'primevue/inputtext';
import Popover from 'primevue/popover';
import { computed, ref } from 'vue';

const selectedSlot = ref<EventApi | null>(null);
const isLoading = ref(false);
const visible = computed({
    get: () => selectedSlot.value != null,
    set: (val: boolean) => {
        if (!val) selectedSlot.value = null;
    },
});

const rejectPopover = ref<InstanceType<typeof Popover>>();
const rejectionReason = ref('');

const { onDelete, onApprove } = defineProps<{
    onDelete: (
        slot: EventApi,
        reason: string,
        setIsLoading: (v: boolean) => void,
    ) => void;
    onApprove: (slot: EventApi, setIsLoading: (v: boolean) => void) => void;
    doctor: Doctor;
}>();

defineExpose({
    setSlot(e: EventApi | null) {
        selectedSlot.value = e;
    },
});

const time = computed(() => {
    return (
        dayjs.utc(selectedSlot.value?.start).format('YYYY-MM-DD (dddd) h a') +
        dayjs.utc(selectedSlot.value?.end).format(' to h a')
    );
});

function onRejectClick(event: any) {
    if (!rejectionReason.value?.trim()) {
        return;
    }
    isLoading.value = true;
    onDelete(
        selectedSlot.value!,
        rejectionReason.value,
        (v) => (isLoading.value = v),
    );
    rejectionReason.value = '';
    rejectPopover.value?.hide();
}

function onApproveClick() {
    isLoading.value = true;
    onApprove(selectedSlot.value!, (v) => (isLoading.value = v));
}
</script>

<template>
    <Dialog
        v-model:visible="visible"
        modal
        header="Appointment Information"
        :style="{ width: '25rem' }"
        :dismissable-mask="!isLoading"
    >
        <form class="flex flex-col gap-4">
            <div class="flex flex-col gap-2">
                <label for="patient">Patient</label>
                <InputText
                    id="patient"
                    readonly
                    :value="
                        selectedSlot?.extendedProps.patient ?? 'PATIENT NAME'
                    "
                />
            </div>
            <div class="flex flex-col gap-2">
                <label for="clinic">Clinic</label>
                <InputText
                    readonly
                    id="clinic"
                    :value="selectedSlot?.extendedProps.clinic"
                />
            </div>
            <div class="flex flex-col gap-2">
                <label for="time">Time</label>
                <InputText id="time" readonly :value="time" />
            </div>
            <div class="flex flex-col gap-2">
                <label for="clinic">Status</label>
                <InputText
                    readonly
                    id="status"
                    :value="selectedSlot?.extendedProps.status"
                />
            </div>
            <div class="flex gap-2">
                <template
                    v-if="selectedSlot?.extendedProps.status === 'Pending'"
                >
                    <Button
                        label="Reject "
                        icon="pi pi-trash"
                        severity="danger"
                        @click="rejectPopover?.toggle($event)"
                        :loading="isLoading"
                        class="w-full"
                    />
                    <Popover ref="rejectPopover">
                        <form
                            class="flex flex-col gap-2"
                            @submit.prevent="onRejectClick"
                        >
                            <h3 class="font-bold">Reason for Rejection</h3>
                            <InputText
                                placeholder="Because I said so"
                                autofocus
                                v-model="rejectionReason"
                            />
                            <Button
                                type="submit"
                                label="Confirm"
                                severity="danger"
                                :disabled="!rejectionReason.trim()"
                            />
                        </form>
                    </Popover>
                    <Button
                        label="Approve"
                        icon="pi pi-check"
                        severity="primary"
                        @click="onApproveClick"
                        :loading="isLoading"
                        class="w-full"
                    />
                </template>
                <template v-else>
                    <Button
                        label="Close"
                        severity="secondary"
                        class="w-full"
                        @click="visible = false"
                    />
                </template>
            </div>
        </form>
    </Dialog>
</template>
