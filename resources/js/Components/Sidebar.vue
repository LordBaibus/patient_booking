<script setup lang="ts">
import { Link, router, usePage } from '@inertiajs/vue3';
import Button from 'primevue/button';
import Drawer from 'primevue/drawer';
import Popover from 'primevue/popover';
import { ref } from 'vue';

const loggingOut = ref(false);
const drawerVisible = ref(false);
const overlayRef = ref();

const { props } = usePage();
const user = props.auth?.user ?? null;

const navLinks = user
    ? (user.role === 'patient'
          ? [
                {
                    text: 'Book Appointment',
                    link: route('patient.book'),
                    icon: 'pi-calendar',
                },
                {
                    text: 'Doctors',
                    link: route('patient.doctors'),
                    icon: 'pi-user',
                },
                {
                    text: 'My Appointments',
                    link: route('patient.feed'),
                    icon: 'pi-list',
                },
            ]
          : [
                {
                    text: 'Dashboard',
                    link: route('admin.dashboard'),
                    icon: 'pi-home',
                },
                {
                    text: 'Doctors',
                    link: route('doctor.list'),
                    icon: 'pi-user',
                },
                {
                    text: 'Patients',
                    link: route('patient.list'),
                    icon: 'pi-users',
                },
            ]
      ).map((v) => ({
          ...v,
          active: v.link === window.location.href.split('?')[0],
      }))
    : [];

function toggleUserMenu(event: Event) {
    overlayRef.value.toggle(event);
}

function logout() {
    loggingOut.value = true;
    router.post(route('logout'));
}
</script>

<template>
    <div v-if="user">
        <!-- 📱 Mobile Button -->
        <div class="fixed right-4 top-4 z-50 sm:hidden">
            <Button
                @click="drawerVisible = true"
                icon="pi pi-bars"
                class="shadow-md"
            />
        </div>

        <!-- 🖥️ Desktop Sidebar -->
        <aside
            class="fixed left-0 top-0 hidden h-screen w-60 flex-col border-r bg-white px-5 py-6 sm:flex"
        >
            <div class="mb-8">
                <h1 class="text-lg font-bold text-blue-700">
                    Patient Booking Portal
                </h1>
                <p class="text-xs text-gray-500">
                    Appointment Management System
                </p>
            </div>

            <nav class="flex flex-1 flex-col gap-2">
                <Link
                    v-for="link in navLinks"
                    :key="link.link"
                    :href="link.link"
                    class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition"
                    :class="
                        link.active
                            ? 'border-l-4 border-blue-600 bg-blue-50 font-semibold text-blue-700'
                            : 'text-gray-600 hover:bg-gray-100'
                    "
                >
                    <i :class="`pi ${link.icon}`"></i>
                    <span>{{ link.text }}</span>
                </Link>
            </nav>

            <div class="mt-6 border-t pt-4">
                <div class="rounded-xl bg-gray-50 p-3">
                    <p class="text-xs text-gray-500">Logged in as</p>
                    <p class="font-semibold text-gray-800">
                        {{
                            user?.role === 'patient'
                                ? user.patient.first_name +
                                  ' ' +
                                  user.patient.last_name
                                : user?.admin.name
                        }}
                    </p>

                    <Button
                        class="mt-3 w-full"
                        icon="pi pi-user"
                        label="Account"
                        size="small"
                        variant="outlined"
                        @click="toggleUserMenu"
                    />
                </div>

                <Popover ref="overlayRef">
                    <div class="flex min-w-[180px] flex-col gap-2 p-2">
                        <Link
                            :href="route('profile.edit')"
                            class="rounded px-3 py-2 text-sm hover:bg-gray-100"
                        >
                            Profile Settings
                        </Link>

                        <Button
                            @click="logout"
                            :loading="loggingOut"
                            label="Logout"
                            severity="danger"
                            variant="text"
                            icon="pi pi-sign-out"
                            class="justify-start"
                        />
                    </div>
                </Popover>
            </div>
        </aside>

        <!-- 📱 Mobile Drawer -->
        <Drawer v-model:visible="drawerVisible" position="left" class="w-72">
            <div class="flex h-full flex-col">
                <div class="mb-6">
                    <h1 class="text-lg font-bold text-blue-700">
                        Patient Booking Portal
                    </h1>
                    <p class="text-xs text-gray-500">Navigation</p>
                </div>

                <nav class="flex flex-col gap-2">
                    <Link
                        v-for="link in navLinks"
                        :key="link.link"
                        :href="link.link"
                        @click="drawerVisible = false"
                        class="rounded-lg px-3 py-2 text-sm"
                        :class="
                            link.active
                                ? 'bg-blue-50 font-semibold text-blue-700'
                                : 'text-gray-600 hover:bg-gray-100'
                        "
                    >
                        {{ link.text }}
                    </Link>
                </nav>

                <div class="mt-auto border-t pt-4">
                    <p class="text-xs text-gray-500">Signed in as</p>
                    <p class="font-medium text-gray-800">
                        {{
                            user?.role === 'patient'
                                ? user.patient.first_name
                                : user?.admin.name
                        }}
                    </p>

                    <Button
                        class="mt-3 w-full"
                        icon="pi pi-sign-out"
                        label="Logout"
                        severity="danger"
                        variant="outlined"
                        @click="logout"
                        :loading="loggingOut"
                    />
                </div>
            </div>
        </Drawer>
    </div>
</template>
