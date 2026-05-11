<script setup lang="ts">
import { EventInfo } from '@/Components/Schedule/ScheduleCalendarCreator.vue';
import { EventInput } from '@fullcalendar/core';
import dayjs from 'dayjs';
import { useToast } from 'primevue';
import Button from 'primevue/button';
import DatePicker from 'primevue/datepicker';
import Dialog from 'primevue/dialog';
import InputText from 'primevue/inputtext';
import { computed, reactive, watch, watchEffect } from 'vue';

const selectedEvent = defineModel<EventInfo | null>();
const props = defineProps<{
    addEvent: (e: EventInput) => void;
}>();

const toast = useToast();

const now = dayjs().minute(0).second(0);
const data = reactive({
    clinic: '',
    start: now.toDate(),
    end: now.add(1, 'h').toDate(),
});

const visible = computed({
    get: () => selectedEvent.value != null,
    set: (val: boolean) => {
        if (!val) selectedEvent.value = null;
    },
});

watch(selectedEvent, (eventVal) => {
    if (eventVal) {
        data.clinic =
            eventVal.type === 'edit'
                ? eventVal.event.extendedProps?.clinic
                : '';
        if (eventVal.type === 'edit') {
            data.start = eventVal.event.start ?? new Date();
            data.end = eventVal.event.end ?? new Date();
        } else {
            data.start = eventVal.event.start;
            data.end = dayjs(eventVal.event.start).add(1, 'hour').toDate();
        }
    }
});

watchEffect(() => {
    const start = dayjs(data.start);
    const end = dayjs(data.end);

    const startMinutes = start.hour() * 60 + start.minute();
    const endMinutes = end.hour() * 60 + end.minute();

    if (startMinutes >= endMinutes) {
        // If start is greater than or equal to end, shift end forward by 1 hour
        data.end = start.add(1, 'hour').toDate();
        toast.add({
            severity: 'warn',
            detail: 'Start time must be earlier than End time',
            life: 2500,
        });
    }
});

function save() {
    if (selectedEvent.value?.type === 'edit') {
        const eventDay = dayjs(selectedEvent.value.event.start);
        selectedEvent.value.event.setExtendedProp('clinic', data.clinic);
        selectedEvent.value.event.setStart(
            eventDay.hour(dayjs(data.start).hour()).toDate(),
        );
        selectedEvent.value.event.setEnd(
            eventDay.hour(dayjs(data.end).hour()).toDate(),
        );
        selectedEvent.value.event.setProp('title', data.clinic);
    } else {
        props.addEvent({
            ...data,
            title: data.clinic,
        });
    }
    visible.value = false;
}

function removeEvent() {
    if (selectedEvent.value?.type === 'edit') {
        selectedEvent.value.event.remove();
        visible.value = false;
    }
}

const isInvalidData = computed(
    () => !data.clinic || dayjs(data.start).isSame(data.end),
);
</script>

<template>
    <Dialog
        v-model:visible="visible"
        modal
        :header="(selectedEvent?.type === 'new' ? 'Add' : 'Edit') + ' Schedule'"
        :style="{ width: '25rem' }"
    >
        <span class="mb-8 block text-surface-500 dark:text-surface-400">
            <span v-if="selectedEvent?.type === 'edit'">Update</span>
            <span v-else>Add</span>
            the following information.
        </span>
        <form @submit.prevent="save" class="flex flex-col gap-4">
            <div class="flex items-center gap-4">
                <label for="clinic" class="w-24 font-semibold">Clinic</label>
                <InputText
                    id="clinic"
                    class="flex-auto"
                    autocomplete="off"
                    placeholder="Alphamed Diagnostics"
                    v-model="data.clinic"
                    autofocus
                />
            </div>
            <div class="flex items-center gap-4">
                <label for="clinic" class="w-24 font-semibold">Start</label>
                <DatePicker
                    time-only
                    v-model="data.start"
                    :step-minute="60"
                    hour-format="12"
                />
                <label for="clinic" class="w-24 font-semibold">End</label>
                <DatePicker
                    time-only
                    v-model="data.end"
                    :step-minute="60"
                    hour-format="12"
                />
            </div>

            <div class="flex justify-end gap-2">
                <Button
                    type="button"
                    severity="danger"
                    label="Remove"
                    @click="removeEvent"
                    icon="pi pi-trash"
                    v-if="selectedEvent?.type === 'edit'"
                />
                <Button
                    type="button"
                    label="Cancel"
                    severity="secondary"
                    @click="visible = false"
                />
                <Button
                    type="submit"
                    :label="selectedEvent?.type === 'new' ? 'Add' : 'Edit'"
                    :disabled="isInvalidData"
                    icon="pi pi-pencil"
                />
            </div>
        </form>
    </Dialog>
</template>
