<script setup lang="ts">
import Input from '@/Components/Input.vue';
import CardLayout from '@/Layouts/CardLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import Button from 'primevue/button';

defineProps<{
    status?: string;
}>();

const form = useForm({
    email: '',
});

const submit = () => {
    form.post(route('password.email'));
};
</script>

<template>
    <Head title="Forgot Password" />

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
                        <!-- Unlock icon to represent password recovery -->
                        <i class="pi pi-unlock text-3xl"></i>
                    </div>
                    <h2 class="text-2xl font-bold tracking-tight text-white">
                        Recover Access
                    </h2>
                    <p class="mt-2 text-sm font-medium text-blue-100">
                        Patient Portal Password Reset
                    </p>
                </div>

                <!-- Form Section -->
                <div class="px-6 py-8 sm:px-10">
                    <!-- Contextual Help Text -->
                    <p
                        class="mb-6 text-center text-sm leading-relaxed text-gray-500"
                    >
                        Forgot your password? No problem. Enter your email
                        address below and we'll send you a secure link to choose
                        a new one.
                    </p>

                    <!-- Success Status Banner -->
                    <div
                        v-if="status"
                        class="mb-6 flex items-center gap-3 rounded-lg bg-green-50 p-4 text-sm font-medium text-green-700 ring-1 ring-green-600/20"
                    >
                        <i
                            class="pi pi-check-circle text-lg text-green-600"
                        ></i>
                        <span>{{ status }}</span>
                    </div>

                    <form @submit.prevent="submit" class="flex flex-col gap-5">
                        <Input
                            id="email"
                            label="Email Address"
                            type="email"
                            v-model="form.email"
                            :error="form.errors.email"
                            icon="pi pi-envelope"
                        />

                        <!-- Primary Action -->
                        <Button
                            type="submit"
                            label="Send Reset Link"
                            icon="pi pi-send"
                            class="mt-2 w-full rounded-lg py-3 font-semibold shadow-md transition-transform hover:-translate-y-0.5"
                            :loading="form.processing"
                        />
                    </form>

                    <!-- Back to Login Navigation -->
                    <div class="mt-8 text-center">
                        <Link
                            :href="route('login')"
                            class="inline-flex items-center text-sm font-semibold text-gray-500 transition-colors hover:text-blue-600"
                        >
                            <i class="pi pi-arrow-left mr-2 text-xs"></i>
                            Back to Login
                        </Link>
                    </div>
                </div>
            </div>
        </div>
    </CardLayout>
</template>
