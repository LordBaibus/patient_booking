<script setup lang="ts">
import Input from '@/Components/Input.vue';
import CardLayout from '@/Layouts/CardLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import Button from 'primevue/button';

defineProps<{}>();
const form = useForm({
    email: '',
    password: '',
    password_confirmation: '',
    first_name: '',
    last_name: '',
    mobile: '',
});

function submit() {
    form.transform((v) => ({
        ...v,
        mobile: v.mobile.replaceAll('-', ''),
    })).post(route('register'));
}
</script>

<template>
    <Head title="Patient Registration" />

    <CardLayout>
        <!-- Centering Wrapper: Guarantees horizontal and vertical centering with some vertical padding for smaller screens -->
        <div
            class="flex min-h-[85vh] w-full items-center justify-center px-4 py-10 sm:px-0"
        >
            <!-- The Visual Card Container (max-w-lg to accommodate side-by-side inputs) -->
            <div
                class="w-full max-w-lg overflow-hidden rounded-2xl bg-white shadow-2xl ring-1 ring-gray-100 transition-all"
            >
                <!-- Professional Branding Header Section -->
                <div class="bg-blue-600 px-6 py-8 text-center sm:px-10">
                    <div
                        class="mb-4 inline-flex h-16 w-16 items-center justify-center rounded-full bg-white/20 text-white shadow-inner backdrop-blur-sm"
                    >
                        <!-- User-plus icon to signify account creation -->
                        <i class="pi pi-user-plus text-3xl"></i>
                    </div>
                    <h2 class="text-2xl font-bold tracking-tight text-white">
                        Create an Account
                    </h2>
                    <p class="mt-2 text-sm font-medium text-blue-100">
                        Join the Patient Portal to schedule and manage your
                        appointments.
                    </p>
                </div>

                <!-- Form Section -->
                <div class="px-6 py-8 sm:px-10">
                    <form @submit.prevent="submit" class="flex flex-col gap-5">
                        <!-- Name Fields: Side-by-side on tablet/desktop, stacked on mobile -->
                        <div class="flex flex-col gap-5 sm:flex-row">
                            <Input
                                id="first_name"
                                label="First Name"
                                :error="form.errors.first_name"
                                v-model="form.first_name"
                                type="text"
                                icon="pi pi-user"
                                class="w-full"
                            />
                            <Input
                                id="last_name"
                                label="Last Name"
                                :error="form.errors.last_name"
                                v-model="form.last_name"
                                type="text"
                                class="w-full"
                            />
                        </div>

                        <Input
                            id="email"
                            label="Email Address"
                            :error="form.errors.email"
                            v-model="form.email"
                            type="email"
                            icon="pi pi-envelope"
                        />

                        <Input
                            id="mobile"
                            label="Mobile Number"
                            :error="form.errors.mobile"
                            v-model="form.mobile"
                            icon="pi pi-phone"
                            mask="0999-999-9999"
                        />

                        <!-- Password Fields: Side-by-side on tablet/desktop, stacked on mobile -->
                        <div class="flex flex-col gap-5 sm:flex-row">
                            <Input
                                id="password"
                                label="Password"
                                :error="form.errors.password"
                                v-model="form.password"
                                type="password"
                                icon="pi pi-lock"
                                class="w-full"
                            />
                            <Input
                                id="password_confirmation"
                                label="Confirm Password"
                                :error="form.errors.password_confirmation"
                                v-model="form.password_confirmation"
                                type="password"
                                icon="pi pi-lock"
                                class="w-full"
                            />
                        </div>

                        <!-- Primary Action -->
                        <Button
                            type="submit"
                            label="Register Account"
                            icon="pi pi-check"
                            class="mt-4 w-full rounded-lg py-3 font-semibold shadow-md transition-transform hover:-translate-y-0.5"
                            :loading="form.processing"
                        />

                        <!-- Visual Divider -->
                        <div class="relative mt-2 flex items-center py-3">
                            <div
                                class="flex-grow border-t border-gray-200"
                            ></div>
                            <span
                                class="mx-4 flex-shrink-0 text-xs font-medium uppercase text-gray-400"
                                >Or</span
                            >
                            <div
                                class="flex-grow border-t border-gray-200"
                            ></div>
                        </div>

                        <!-- Secondary Action / Login Link -->
                        <div
                            class="text-center text-sm font-medium text-gray-600"
                        >
                            Already have an account?
                            <Link
                                :href="route('login')"
                                class="ml-1 font-semibold text-blue-600 transition-colors hover:text-blue-800 hover:underline"
                            >
                                Sign In
                            </Link>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </CardLayout>
</template>
