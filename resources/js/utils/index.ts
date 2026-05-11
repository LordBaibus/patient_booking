import { EventApi } from '@fullcalendar/core';
import dayjs from 'dayjs';
import { ToastServiceMethods } from 'primevue';

type EventType = {
    id: string;
    title: string;
    start: string;
    end: string;
    break_start?: string;
    break_end?: string;
    clinic: any;
    day: 0 | 1 | 2 | 3 | 4 | 5 | 6;
};

export function validateSchedule(
    events: EventType[],
    toast: ToastServiceMethods,
) {
    if (events.length === 0) {
        toast.add({
            detail: 'Please add a schedule.',
            life: 2000,
            closable: false,
        });
        return false;
    }
    const eventCountsByDate = events.reduce(
        (acc, event) => {
            const dateKey = dayjs(event.start).day();
            acc[dateKey] = (acc[dateKey] || 0) + 1;
            return acc;
        },
        {} as Record<string, number>,
    );
    const [maxDate, maxCount] = Object.entries(eventCountsByDate).reduce(
        ([maxD, maxC], [date, count]) =>
            count > maxC ? [date, count] : [maxD, maxC],
        ['', 0],
    );

    if (maxCount > 2) {
        toast.add({
            detail: `There are ${maxCount} events in ${dayjs(maxDate).format('dddd')}`,
            life: 2000,
            severity: 'error',
        });
        return false;
    }

    let safe = true;
    for (const event of events) {
        if (!event.clinic) {
            safe = false;
            toast.add({
                detail: `Please add a clinic in ${dayjs(event.start).format('dddd')}`,
                life: 2000,
                severity: 'error',
            });
            break;
        }
    }
    return safe;
}

export function transformEventsToSchedule(
    eventsFromCalendar: EventApi[],
    toast: ToastServiceMethods,
): EventType[] | null {
    try {
        return Object.values(
            eventsFromCalendar.reduce(
                (obj, cur) => {
                    if (cur.start && obj[cur.start.toDateString()]) {
                        obj[cur.start?.toDateString()].push(cur);
                    } else {
                        obj[cur.start?.toDateString()!] = [cur];
                    }
                    return obj;
                },
                {} as Record<string, EventApi[]>,
            ),
        ).map(([first, second]) => {
            if (second == null) {
                return {
                    id: first.id,
                    title: first.title,
                    start: dayjs(first.start!).format('YYYY-MM-DDTHH:mm:ss'), // no Z suffix
                    end: dayjs(first.end!).format('YYYY-MM-DDTHH:mm:ss'),
                    clinic: first.extendedProps.clinic,
                    day: dayjs(first.start).day(),
                };
            }
            if (
                first.extendedProps.clinic.toLowerCase() !==
                second.extendedProps.clinic.toLowerCase()
            ) {
                toast.add({
                    severity: 'error',
                    summary: 'Invalid Schedule',
                    detail:
                        'Schedules must have the same name at ' +
                        dayjs(first.start).format('dddd'),
                    life: 2500,
                });
                throw new Error('Something');
            }
            const start =
                first.start!.getTime() < second.start!.getTime()
                    ? first.start
                    : second.start;
            const breakStart =
                first.end!.getTime() < second.end!.getTime()
                    ? first.end
                    : second.end;
            const breakEnd =
                first.start!.getTime() >= second.start!.getTime()
                    ? first.start
                    : second.start;
            const end =
                first.end!.getTime() > second.end!.getTime()
                    ? first.end
                    : second.end;
            return {
                id: first.id,
                title: first.title,
                start: dayjs(start!).format('YYYY-MM-DDTHH:mm:ss'), // no Z suffix
                end: dayjs(end!).format('YYYY-MM-DDTHH:mm:ss'),
                clinic: first.extendedProps.clinic,
                day: dayjs(first.start).day(),
                break_start: dayjs(breakStart!).format('YYYY-MM-DDTHH:mm:ss'),
                break_end: dayjs(breakEnd!).format('YYYY-MM-DDTHH:mm:ss'),
            };
        });
    } catch (e) {
        return null;
    }
}
