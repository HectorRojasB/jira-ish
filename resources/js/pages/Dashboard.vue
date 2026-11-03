<script setup lang="ts">
import { useRouter } from 'vue-router';
import PlaceholderPattern from '@/components/PlaceholderPattern.vue';
import { Button } from '@/components/ui/button';
import { logout } from '@/features/auth/api';

const router = useRouter();

async function doLogout() {
    await logout();
    router.push('/login');
}
</script>

<template>
    <div class="flex h-full min-h-svh flex-1 flex-col gap-4 overflow-x-auto p-4">
        <div class="flex items-center justify-between">
            <h1 class="text-xl font-medium">Dashboard</h1>
            <Button variant="outline" @click="doLogout">Log out</Button>
        </div>

        <div class="grid auto-rows-min gap-4 md:grid-cols-3">
            <div
                class="relative aspect-video overflow-hidden rounded-xl border border-sidebar-border/70 dark:border-sidebar-border"
            >
                <PlaceholderPattern />
            </div>
            <div
                class="relative aspect-video overflow-hidden rounded-xl border border-sidebar-border/70 dark:border-sidebar-border"
            >
                <PlaceholderPattern />
            </div>
            <div
                class="relative aspect-video overflow-hidden rounded-xl border border-sidebar-border/70 dark:border-sidebar-border"
            >
                <PlaceholderPattern />
            </div>
        </div>
        <div
            class="relative min-h-[100vh] flex-1 rounded-xl border border-sidebar-border/70 md:min-h-min dark:border-sidebar-border"
        >
            <PlaceholderPattern />
        </div>
    </div>
</template>
