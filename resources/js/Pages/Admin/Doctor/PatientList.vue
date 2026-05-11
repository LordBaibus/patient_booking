<script setup lang="ts">
import AuthLayout from '@/Layouts/AuthLayout.vue';
import { Patient, User } from '@/types';
import { Head, router } from '@inertiajs/vue3';
import axios from 'axios';
import { useConfirm, useToast } from 'primevue';
import Button from 'primevue/button';
import Column from 'primevue/column';
import ConfirmPopup from 'primevue/confirmpopup';
import DataTable from 'primevue/datatable';

type UserPatient = User & { patient: Patient; requests_count: number };

defineProps<{
    patients: UserPatient[];
}>();

const toast = useToast();
const confirm = useConfirm();

function onDeleteClick(userId: number) {
    confirm.require({
        message: 'Are you sure you want to delete this user?',
        acceptProps: {
            icon: 'pi pi-trash',
            label: 'Delete',
            severity: 'danger',
            variant: 'text',
        },
        rejectProps: {
            label: 'Cancel',
        },
        accept() {
            deleteUser(userId);
        },
    });
}

async function deleteUser(userId: number) {
    try {
        const res = await axios.delete(route('patient.delete', userId));
        if (!res.data.success) {
            throw new Error(res.data.message);
        }
        toast.add({
            severity: 'info',
            summary: 'Deleted the user',
            life: 3000,
        });
        router.reload();
    } catch (e) {
        const err = e as Error;
        console.error(err);
        toast.add({
            severity: 'error',
            detail: err.message,
            summary: 'Something went wrong.',
            life: 3000,
        });
    }
}
</script>

<template>
    <AuthLayout header-title="Patient List">
        <ConfirmPopup />
        <Head title="Patient List" />
        <section class="mx-auto p-6">
            <p
                v-if="patients.length === 0"
                class="text-md font-light text-gray-500"
            >
                No users...
            </p>

            <DataTable
                v-else
                :value="patients"
                :scrollable="true"
                scrollHeight="80vh"
                class="p-datatable-sm"
            >
                <!-- Name & Email Column -->
                <Column header="Name & Email" style="width: 33%">
                    <template #body="{ data }">
                        <div>
                            <div class="text-sm font-medium text-gray-900">
                                {{ data.patient.first_name }}
                                {{ data.patient.last_name }}
                            </div>
                            <div class="text-xs text-gray-600">
                                {{ data.email }}
                            </div>
                        </div>
                    </template>
                </Column>

                <!-- Appointments Count -->
                <Column header="# of Appointments" style="width: 33%">
                    <template #body="{ data }">
                        <span class="text-sm text-gray-600">
                            {{ data.requests_count }}
                        </span>
                    </template>
                </Column>

                <!-- Actions -->
                <Column
                    header="Actions"
                    style="width: 34%"
                    bodyClass="text-right"
                >
                    <template #body="{ data }">
                        <Button
                            label="Delete"
                            icon="pi pi-trash"
                            variant="text"
                            severity="danger"
                            @click="onDeleteClick(data.id)"
                        />
                    </template>
                </Column>
            </DataTable>
        </section>
    </AuthLayout>
</template>
