<script setup lang="ts">
import Sidebar from '@/Components/Sidebar.vue';
import Toast from 'primevue/toast';

defineProps<{ headerTitle?: string }>();
</script>

<template>
    <Toast position="bottom-right" />

    <div class="flex min-h-screen w-full bg-gray-50">
        <!-- SIDEBAR (fixed width, NEVER in flow) -->
        <aside class="w-[14rem] flex-shrink-0 border-r bg-white">
            <Sidebar />
        </aside>

        <!-- MAIN CONTENT AREA -->
        <div class="flex flex-1 flex-col">
            <header class="hidden"></header>

            <!-- PAGE CONTENT -->
            <main class="flex-1 overflow-y-auto">
                <slot />
            </main>
        </div>
    </div>
</template>
