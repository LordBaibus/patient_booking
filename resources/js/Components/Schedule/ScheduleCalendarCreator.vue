<script setup lang="ts">
import ScheduleEditDialog from '@/Components/Schedule/ScheduleEditDialog.vue';
import { CalendarOptions, EventApi, EventInput } from '@fullcalendar/core';
import interactionPlugin from '@fullcalendar/interaction';
import scrollGridPlugin from '@fullcalendar/scrollgrid';
import timeGridPlugin from '@fullcalendar/timegrid';
import FullCalendar from '@fullcalendar/vue3';
import { ToastServiceMethods } from 'primevue';
import { reactive, ref } from 'vue';

const { toast, initialEvents } = defineProps<{
    toast: ToastServiceMethods;
    initialEvents?: EventInput[];
}>();

const calendarRef = ref<any>();

export type EventInfo =
    | {
          event: EventApi;
          type: 'edit';
      }
    | {
          event: {
              title: string;
              start: Date;
              id: string;
          };
          type: 'new';
      };
const selectedEvent = ref<EventInfo | null>(null);

defineExpose({
    resetCalendar: (asInitial = false): void => {
        if (asInitial) {
            calendarOptions.events =
                JSON.parse(JSON.stringify(initialEvents)) ?? [];
        } else {
            calendarOptions.events = [];
        }
    },
    getCalendarEvents: (): EventApi[] => {
        return calendarRef.value.getApi().getEvents();
    },
});

const calendarOptions: CalendarOptions = reactive({
    plugins: [timeGridPlugin, interactionPlugin, scrollGridPlugin],
    dayMinWidth: 100,
    initialView: 'timeGridWeek',
    allDaySlot: false,
    nowIndicator: false,
    stickyFooterScrollbar: true,
    dragScroll: true,
    slotDuration: '00:60:00',
    height: '100vh',
    dayHeaderFormat: { weekday: 'long' },
    headerToolbar: false,
    editable: true,
    droppable: true,
    expandRows: true,
    eventOverlap: false,
    stickyHeaderDates: true,
    initialEvents: initialEvents,
    eventClick(info) {
        selectedEvent.value = {
            event: info.event,
            type: 'edit',
        };
    },
    eventResize: function (info) {
        if (info.event.start?.getDate() !== info.event.end?.getDate()) {
            toast.add({
                severity: 'warn',
                detail: 'Invalid end time',
                life: 2000,
            });
            info.revert();
        }
    },
    eventDrop(info) {
        if (info.event.start?.getDate() !== info.event.end?.getDate()) {
            toast.add({
                severity: 'warn',
                detail: 'Invalid end time',
                life: 2000,
            });
            info.revert();
            return;
        }
        const events = info.view.calendar.getEvents();
        const hasConflict =
            events.filter((event) => {
                return (
                    event.id !== info.event.id && // skip the moved event
                    event.start &&
                    event.start.getDate() === info.event.start?.getDate()
                );
            }).length > 1;

        if (hasConflict) {
            toast.add({
                severity: 'warn',
                detail: 'Max of two schedules per day.',
                life: 2000,
            });
            info.revert();
        }
    },
    dateClick(info) {
        const events = info.view.calendar.getEvents();
        if (
            events.filter((e) => e.start?.getDate() === info.date.getDate())
                .length > 1
        ) {
            toast.add({
                severity: 'warn',
                detail: 'Max of two schedules per day.',
                life: 2000,
            });
            return;
        }
        selectedEvent.value = {
            event: {
                title: 'Schedule',
                start: info.date,
                id: new Date().toString(),
            },
            type: 'new',
        };
    },
});

function addEvent(event: EventInput): void {
    const calendarApi = calendarRef.value?.getApi();
    if (!calendarApi) return;

    calendarApi.addEvent(event);
}
</script>

<template>
    <ScheduleEditDialog v-model="selectedEvent" :addEvent="addEvent" />
    <FullCalendar ref="calendarRef" :options="calendarOptions" />
</template>
