<script setup lang="ts">
import { ref } from "vue";
import { login, me, logout } from "./api";

const user = ref<any>(null);
const error = ref("");

async function doLogin() {
    try {
        await login("test@example.com", "password");
        user.value = await me();
    } catch (e: any) {
        error.value = e.response?.data?.message ?? e.message;
    }
}
</script>

<template>
    <button @click="doLogin">Loginxx</button>
    <button @click="logout().then(() => (user = null))">Logout</button>
    <pre>{{ user ?? error }}</pre>
</template>
