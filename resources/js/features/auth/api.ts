import { http } from "@/shared/api/http";

export async function login(email: string, password: string, remember = false) {
    await http.get("/sanctum/csrf-cookie");
    const { data } = await http.post("/api/auth/login", { email, password, remember });
    return data; // { two_factor: boolean }
}

export const me = () => http.get("/api/me").then((r) => r.data);
export const logout = () => http.post("/api/auth/logout");
