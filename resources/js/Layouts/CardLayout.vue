<script setup lang="ts">
import Sidebar from '@/Components/Sidebar.vue';
import { usePage } from '@inertiajs/vue3';

const page = usePage();
const isAuthPage = !page.props.auth?.user;
</script>

<template>
    <!-- OUTER WRAPPER -->
    <div
        class="w-full bg-gray-50"
        :class="
            isAuthPage
                ? 'flex min-h-screen items-center justify-center'
                : 'flex h-screen'
        "
    >
        <!-- Sidebar only for logged in -->
        <Sidebar v-if="!isAuthPage" />

        <!-- MAIN -->
        <main :class="isAuthPage ? 'w-auto' : 'flex flex-1 flex-col'">
            <!-- Header only for app pages -->
            <header
                v-if="!isAuthPage"
                class="shrink-0 border-b bg-white shadow-sm"
            >
                <slot name="header" />
            </header>

            <!-- CONTENT -->
            <section
                :class="
                    isAuthPage
                        ? 'flex w-full items-center justify-center'
                        : 'flex-1 overflow-y-auto'
                "
            >
                <div
                    :class="
                        isAuthPage
                            ? 'w-auto'
                            : 'mx-auto w-full max-w-7xl px-6 py-6'
                    "
                >
                    <slot />
                </div>
            </section>
        </main>
    </div>
</template>
