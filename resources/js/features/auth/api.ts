import { http } from "@/shared/api/http";

export async function login(email: string, password: string) {
    await http.get("/sanctum/csrf-cookie");
    const { data } = await http.post("/api/login", { email, password });
    return data;
}

export const me = () => http.get("/api/me").then((r) => r.data);
export const logout = () => http.post("/api/logout");
