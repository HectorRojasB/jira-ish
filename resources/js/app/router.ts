import { createRouter, createWebHistory } from "vue-router";
import { me } from "@/features/auth/api";

export const router = createRouter({
    history: createWebHistory(),
    routes: [
        { path: "/", redirect: "/dashboard" },
        {
            path: "/login",
            name: "login",
            component: () => import("@/pages/auth/Login.vue"),
            meta: { requiresGuest: true },
        },
        {
            path: "/dashboard",
            name: "dashboard",
            component: () => import("@/pages/Dashboard.vue"),
            meta: { requiresAuth: true },
        },
    ],
});

router.beforeEach(async (to) => {
    if (!to.meta.requiresAuth && !to.meta.requiresGuest) {
        return true;
    }

    const isAuthenticated = await me()
        .then(() => true)
        .catch(() => false);

    if (to.meta.requiresAuth && !isAuthenticated) {
        return { path: "/login" };
    }

    if (to.meta.requiresGuest && isAuthenticated) {
        return { path: "/dashboard" };
    }

    return true;
});
