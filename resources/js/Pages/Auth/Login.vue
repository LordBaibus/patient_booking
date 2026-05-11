<script setup lang="ts">
import Input from '@/Components/Input.vue';
import CardLayout from '@/Layouts/CardLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import Button from 'primevue/button';

const form = useForm({
    email: '',
    password: '',
});

function onFormSubmit() {
    form.post(route('login'));
}
</script>

<template>
    <Head title="Patient Login" />

    <CardLayout>
        <!-- Centering Wrapper: Guarantees horizontal and vertical centering -->
        <div
            class="flex min-h-[85vh] w-full items-center justify-center px-4 sm:px-0"
        >
            <!-- The Visual Card Container -->
            <div
                class="w-full max-w-md overflow-hidden rounded-2xl bg-white shadow-2xl ring-1 ring-gray-100 transition-all"
            >
                <!-- Professional Branding Header Section -->
                <div class="bg-blue-600 px-6 py-8 text-center sm:px-10">
                    <div
                        class="mb-4 inline-flex h-16 w-16 items-center justify-center rounded-full bg-white/20 text-white shadow-inner backdrop-blur-sm"
                    >
                        <i class="pi pi-calendar-plus text-3xl"></i>
                    </div>
                    <h2 class="text-2xl font-bold tracking-tight text-white">
                        Patient Portal
                    </h2>
                    <p class="mt-2 text-sm font-medium text-blue-100">
                        Welcome back! Please sign in to manage your
                        appointments.
                    </p>
                </div>

                <!-- Form Section -->
                <div class="px-6 py-8 sm:px-10">
                    <form
                        @submit.prevent="onFormSubmit"
                        class="flex flex-col gap-5"
                    >
                        <Input
                            :error="form.errors.email"
                            id="email"
                            label="Email Address"
                            type="email"
                            v-model="form.email"
                            icon="pi pi-envelope"
                        />

                        <div class="flex flex-col gap-1">
                            <Input
                                :error="form.errors.password"
                                id="password"
                                label="Password"
                                type="password"
                                v-model="form.password"
                                icon="pi pi-lock"
                            />
                            <div class="flex justify-end">
                                <Link
                                    :href="route('password.request')"
                                    class="text-sm font-semibold text-blue-600 transition-colors hover:text-blue-800 hover:underline"
                                >
                                    Forgot Password?
                                </Link>
                            </div>
                        </div>

                        <!-- Primary Action -->
                        <Button
                            type="submit"
                            label="Sign In"
                            icon="pi pi-sign-in"
                            class="mt-4 w-full rounded-lg py-3 font-semibold shadow-md transition-transform hover:-translate-y-0.5"
                            :loading="form.processing"
                        />

                        <!-- Visual Divider -->
                        <div class="relative mt-4 flex items-center py-3">
                            <div
                                class="flex-grow border-t border-gray-200"
                            ></div>
                            <span
                                class="mx-4 flex-shrink-0 text-xs font-medium uppercase text-gray-400"
                                >New Patient?</span
                            >
                            <div
                                class="flex-grow border-t border-gray-200"
                            ></div>
                        </div>

                        <!-- Secondary Action -->
                        <Link
                            :href="route('register')"
                            class="flex w-full items-center justify-center rounded-lg border-2 border-blue-600 bg-transparent px-4 py-2.5 text-sm font-bold text-blue-600 transition-colors hover:bg-blue-50 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:ring-offset-2"
                        >
                            Create an Account
                        </Link>
                    </form>
                </div>
            </div>
        </div>
    </CardLayout>
</template>
