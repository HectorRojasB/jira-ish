<script setup lang="ts">
import { isAxiosError } from "axios";
import { reactive, ref } from "vue";
import { useRouter } from "vue-router";
import AppLogoIcon from "@/components/AppLogoIcon.vue";
import InputError from "@/components/InputError.vue";
import PasswordInput from "@/components/PasswordInput.vue";
import { Button } from "@/components/ui/button";
import { Checkbox } from "@/components/ui/checkbox";
import { Input } from "@/components/ui/input";
import { Label } from "@/components/ui/label";
import { Spinner } from "@/components/ui/spinner";
import { login } from "@/features/auth/api";

const router = useRouter();

const form = reactive({
    email: "",
    password: "",
    remember: false,
});

const errors = ref<{ email?: string; password?: string }>({});
const processing = ref(false);

async function submit() {
    processing.value = true;
    errors.value = {};

    try {
        await login(form.email, form.password, form.remember);
        router.push("/dashboard");
    } catch (error) {
        if (isAxiosError(error) && error.response?.status === 422) {
            const fieldErrors = error.response.data.errors ?? {};
            errors.value = {
                email: fieldErrors.email?.[0],
                password: fieldErrors.password?.[0],
            };
        } else {
            errors.value = { email: "Something went wrong. Please try again." };
        }
    } finally {
        form.password = "";
        processing.value = false;
    }
}
</script>

<template>
    <div
        class="flex min-h-svh flex-col items-center justify-center gap-6 bg-background p-6 md:p-10"
    >
        <div class="w-full max-w-sm">
            <div class="flex flex-col gap-8">
                <div class="flex flex-col items-center gap-4">
                    <div class="space-y-2 text-center">
                        <h1 class="text-xl font-medium">
                            Log in to your account
                        </h1>
                        <p class="text-center text-sm text-muted-foreground">
                            Enter your email and password below to log in
                        </p>
                    </div>
                </div>

                <form class="flex flex-col gap-6" @submit.prevent="submit">
                    <div class="grid gap-6">
                        <div class="grid gap-2">
                            <Label for="email">Email address</Label>
                            <Input
                                id="email"
                                v-model="form.email"
                                type="email"
                                name="email"
                                required
                                autofocus
                                :tabindex="1"
                                autocomplete="email"
                                placeholder="email@example.com"
                            />
                            <InputError :message="errors.email" />
                        </div>

                        <div class="grid gap-2">
                            <Label for="password">Password</Label>
                            <PasswordInput
                                id="password"
                                v-model="form.password"
                                name="password"
                                required
                                :tabindex="2"
                                autocomplete="current-password"
                                placeholder="Password"
                            />
                            <InputError :message="errors.password" />
                        </div>

                        <div class="flex items-center justify-between">
                            <Label
                                for="remember"
                                class="flex items-center space-x-3"
                            >
                                <Checkbox
                                    id="remember"
                                    v-model="form.remember"
                                    name="remember"
                                    :tabindex="3"
                                />
                                <span>Remember me</span>
                            </Label>
                        </div>

                        <Button
                            type="submit"
                            class="mt-4 w-full"
                            :tabindex="4"
                            :disabled="processing"
                            data-test="login-button"
                        >
                            <Spinner v-if="processing" />
                            Log in
                        </Button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</template>
