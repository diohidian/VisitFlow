import axios from "axios";
import { authToken, deleteCookie } from "../utils/cookie";

const api = axios.create({
    baseURL: "http://127.0.0.1:8000",
});

api.interceptors.request.use((config) => {
    if (config.url !== "/api/login") {
        const token = authToken();
        if (token) {
            config.headers.Authorization = `Bearer ${token}`;
        }
    }

    return config;
});

api.interceptors.response.use(
    (response) => response,
    (cause) => {
        if (
            axios.isAxiosError(cause)
            && cause.response?.status === 401
            && cause.config?.url !== "/api/login"
        ) {
            deleteCookie("userData");
            if (typeof window !== "undefined") {
                window.location.assign("/login");
            }
        }

        return Promise.reject(cause);
    },
);

// Api untuk get semua data activity
export const getActivity = async () => {
    const data = await api.get("/api/activity");
    return  data
};

export const getDashboardData = async () => {
    const data = await api.get("/api/dashboard");
    return data
}

// Api untuk buat tambah data activity
export const storeActivity = async (activity) => {
    const data = await api.post("/api/activity", activity);
    return data
}

// Api untuk mengubah status activity
export const updateActivityStatus = async (id, status) => {
    const data = await api.put(`/api/activity/${id}`, { 
        status: status
     });
    return data
}

// Api untuk menghapus data activity
export const deleteActivity = async (id) => {
    const data = await api.delete(`/api/activity/${id}`);
    return data
}

// Api untuk get semua data entity entity
export const getEntity = async () => {
    const data = await api.get("/api/entity");
    return data
};

// Api untuk mendapatkan daftar sales aktif
export const getSales = async () => {
    const data = await api.get("/api/sales");
    return data
};

// api untuk login admin
export const loginAdmin = async (credentials) => {
    const data = await api.post("/api/login", credentials);
    return data
}