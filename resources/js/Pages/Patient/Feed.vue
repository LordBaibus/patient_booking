<script setup lang="ts">
import Layout from '@/Layouts/AuthLayout.vue';
import { Appointment } from '@/types';
import { Head, Link } from '@inertiajs/vue3';
import dayjs from 'dayjs';
import Badge from 'primevue/badge';
import Column from 'primevue/column';
import DataTable from 'primevue/datatable';
import { computed } from 'vue';

const props = defineProps<{
    appointments: Appointment[];
}>();

function getBadgeSeverity(status: string) {
    switch (status) {
        case 'approved':
            return 'success';
        case 'pending':
            return 'info';
        case 'rejected':
            return 'danger';
        case 'cancelled':
            return 'warn';
        default:
            return 'warn';
    }
}

const stats = computed(() => {
    const total = props.appointments.length;
    const approved = props.appointments.filter(
        (a) => a.status === 'approved',
    ).length;
    const pending = props.appointments.filter(
        (a) => a.status === 'pending',
    ).length;
    const cancelled = props.appointments.filter(
        (a) => a.status === 'cancelled',
    ).length;
    return { total, approved, pending, cancelled };
});
</script>

<template>
    <Layout header-title="">
        <Head title="Appointments" />

        <section
            class="flex min-h-screen w-full flex-col items-center bg-gray-50 font-sans"
        >
            <div
                class="mx-auto w-full max-w-7xl space-y-8 px-4 py-10 sm:px-6 lg:px-8"
            >
                <div class="flex flex-col gap-2 border-b border-gray-200 pb-6">
                    <h1
                        class="text-4xl font-extrabold tracking-tight text-gray-900"
                    >
                        Appointment Records
                    </h1>
                    <p class="text-base font-medium text-gray-500">
                        Clinical scheduling history and consultation tracking
                    </p>
                </div>

                <div class="grid grid-cols-2 gap-5 md:grid-cols-4">
                    <div
                        class="flex flex-col justify-center rounded-3xl border border-gray-100 bg-white p-6 shadow-sm"
                    >
                        <p
                            class="mb-1 text-sm font-bold uppercase tracking-wider text-gray-500"
                        >
                            Total
                        </p>
                        <p class="text-4xl font-black text-gray-800">
                            {{ stats.total }}
                        </p>
                    </div>
                    <div
                        class="flex flex-col justify-center rounded-3xl border border-gray-100 bg-white p-6 shadow-sm"
                    >
                        <p
                            class="mb-1 text-sm font-bold uppercase tracking-wider text-gray-500"
                        >
                            Approved
                        </p>
                        <p class="text-4xl font-black text-green-600">
                            {{ stats.approved }}
                        </p>
                    </div>
                    <div
                        class="flex flex-col justify-center rounded-3xl border border-gray-100 bg-white p-6 shadow-sm"
                    >
                        <p
                            class="mb-1 text-sm font-bold uppercase tracking-wider text-gray-500"
                        >
                            Pending
                        </p>
                        <p class="text-4xl font-black text-blue-600">
                            {{ stats.pending }}
                        </p>
                    </div>
                    <div
                        class="flex flex-col justify-center rounded-3xl border border-gray-100 bg-white p-6 shadow-sm"
                    >
                        <p
                            class="mb-1 text-sm font-bold uppercase tracking-wider text-gray-500"
                        >
                            Cancelled
                        </p>
                        <p class="text-4xl font-black text-yellow-600">
                            {{ stats.cancelled }}
                        </p>
                    </div>
                </div>

                <div
                    v-if="appointments.length === 0"
                    class="flex flex-col items-center justify-center rounded-3xl border border-dashed border-gray-300 bg-white p-16 text-center"
                >
                    <i class="pi pi-calendar mb-4 text-5xl text-gray-300"></i>
                    <p class="text-xl font-bold text-gray-700">
                        No appointment records found
                    </p>
                    <p class="mt-2 text-base text-gray-500">
                        Once you book consultations, they will appear here.
                    </p>

                    <Link
                        :href="route('patient.doctors')"
                        class="mt-8 inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-6 py-3 text-sm font-bold text-white shadow-md transition-all hover:bg-blue-700 hover:shadow-lg"
                    >
                        <i class="pi pi-calendar-plus text-sm"></i> Book an
                        Appointment
                    </Link>
                </div>

                <div
                    v-else
                    class="overflow-hidden rounded-3xl border border-gray-100 bg-white p-4 shadow-sm sm:p-6"
                >
                    <DataTable
                        :value="appointments"
                        :scrollable="true"
                        scrollHeight="70vh"
                        class="p-datatable-sm"
                        stripedRows
                    >
                        <Column header="Status" style="width: 18%">
                            <template #body="{ data }">
                                <div class="flex flex-col gap-1.5">
                                    <Badge
                                        class="w-fit px-3 py-1 text-xs font-bold capitalize"
                                        :value="data.status"
                                        :severity="
                                            getBadgeSeverity(data.status)
                                        "
                                    />
                                    <span
                                        class="text-[11px] font-medium text-gray-400"
                                    >
                                        Updated
                                        {{
                                            dayjs(data.updated_at).format(
                                                'MMM DD • h:mm A',
                                            )
                                        }}
                                    </span>
                                </div>
                            </template>
                        </Column>

                        <Column header="Physician" style="width: 22%">
                            <template #body="{ data }">
                                <Link
                                    :href="
                                        route('patient.book', {
                                            code: data.doctor.code,
                                        })
                                    "
                                    class="text-base font-extrabold text-blue-600 transition-colors hover:text-blue-800"
                                >
                                    Dr. {{ data.doctor.name }}
                                </Link>
                                <p
                                    class="mt-0.5 text-xs font-medium text-gray-500"
                                >
                                    {{ data.doctor.specialty || 'General' }}
                                </p>
                            </template>
                        </Column>

                        <Column header="Schedule" style="width: 30%">
                            <template #body="{ data }">
                                <div class="flex flex-col">
                                    <p class="text-sm font-bold text-gray-900">
                                        {{
                                            dayjs(data.start).format(
                                                'dddd, MMMM DD, YYYY',
                                            )
                                        }}
                                    </p>
                                    <p
                                        class="mt-0.5 text-sm font-medium text-gray-600"
                                    >
                                        {{ dayjs(data.start).format('h:mm A') }}
                                        → {{ dayjs(data.end).format('h:mm A') }}
                                    </p>
                                </div>
                            </template>
                        </Column>

                        <Column header="Clinical Notes" style="width: 30%">
                            <template #body="{ data }">
                                <div
                                    class="border-l-4 border-gray-100 py-1 pl-4"
                                >
                                    <p
                                        class="text-sm font-medium leading-relaxed text-gray-700"
                                    >
                                        {{
                                            data.reason ||
                                            'No clinical notes provided'
                                        }}
                                    </p>
                                </div>
                            </template>
                        </Column>
                    </DataTable>
                </div>
            </div>
        </section>
    </Layout>
</template>
