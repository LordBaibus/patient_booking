<script setup lang="ts">
import AuthLayout from '@/Layouts/AuthLayout.vue';
import { Doctor } from '@/types';
import { Head, Link } from '@inertiajs/vue3';
import axios from 'axios';
import { useConfirm, useToast } from 'primevue';
import Button from 'primevue/button';
import Card from 'primevue/card';
import ConfirmDialog from 'primevue/confirmdialog';

defineProps<{
    doctors: Doctor[];
}>();

const confirm = useConfirm();
const toast = useToast();

function deleteDoctor(id: number) {
    confirm.require({
        message: 'This is irreversible. Please confirm',
        header: 'Delete doctor?',
        icon: 'pi pi-exclamation-triangle',
        rejectProps: {
            label: 'Cancel',
            severity: 'secondary',
            outlined: true,
        },
        acceptProps: {
            label: 'Remove Doctor',
            severity: 'danger',
        },
        accept: async () => {
            try {
                const res = await axios.delete(
                    route('doctor.delete', { id: id }),
                );
                if (!res.data.success) throw new Error(res.data.message);
                toast.add({
                    severity: 'success',
                    summary: 'Doctor deleted successfully',
                });
                window.location.reload();
            } catch (e) {
                const err = e as Error;
                toast.add({
                    severity: 'error',
                    detail: err.message,
                });
            }
        },
    });
}
</script>

<template>
    <Head title="List of Doctors" />
    <ConfirmDialog></ConfirmDialog>
    <AuthLayout headerTitle="Doctors">
        <section class="p-8">
            <div class="mb-6 flex w-full justify-between">
                <h3 class="text-lg font-bold">Doctors</h3>
                <Link :href="route('doctor.create')" class="btn btn-primary"
                    >Create</Link
                >
            </div>
            <div class="flex flex-wrap gap-4">
                <Card
                    class="mx-auto w-full max-w-md"
                    v-for="doctor in doctors"
                    :key="doctor.id"
                >
                    <!-- Doctor Info -->
                    <template #title>
                        <div class="flex items-center justify-between gap-4">
                            <div class="flex flex-1 items-center gap-4">
                                <img
                                    :src="`/storage/${doctor.profile_picture}`"
                                    :alt="`Photo of Dr. ${doctor.name}`"
                                    class="h-16 w-16 rounded-full object-cover"
                                />
                                <p class="text-xl font-semibold">
                                    Dr. {{ doctor.name }}
                                </p>
                            </div>
                            <Link
                                :href="route('doctor.edit', { id: doctor.id })"
                                class="btn btn-outline text-base"
                            >
                                Edit
                            </Link>
                        </div>
                    </template>

                    <template #subtitle>
                        <div class="text-sm text-gray-600">
                            Specialization: {{ doctor.specialty }}
                        </div>
                    </template>

                    <!-- Actions -->
                    <template #content>
                        <div
                            class="mt-4 flex flex-wrap items-center gap-2 text-sm"
                        >
                            <Button
                                label="Delete"
                                icon="pi pi-trash"
                                @click="deleteDoctor(doctor.id)"
                                severity="danger"
                                class="!h-auto w-full max-w-24 !py-2 text-sm font-medium md:w-auto"
                                size="small"
                            />
                            <template v-if="doctor.schedules_exists">
                                <Link
                                    :href="route('schedule.view', doctor.id)"
                                    class="btn btn-text flex-1"
                                >
                                    Schedule
                                </Link>
                                <Link
                                    :href="
                                        route('admin.dashboard', {
                                            code: doctor.code,
                                        })
                                    "
                                    class="btn btn-primary flex-1"
                                >
                                    Select Doctor
                                </Link>
                            </template>
                            <Link
                                v-else
                                :href="route('schedule.create', doctor.id)"
                                class="btn btn-primary flex-1"
                            >
                                Create Schedule
                            </Link>
                        </div>
                    </template>
                </Card>
                <p class="text-sm text-gray-600" v-if="doctors.length === 0">
                    No Doctors yet...
                </p>
            </div>
        </section>
    </AuthLayout>
</template>
