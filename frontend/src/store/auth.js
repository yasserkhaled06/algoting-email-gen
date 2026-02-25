import { create } from 'zustand';
import client from '../api/client';

export const useAuthStore = create((set) => ({
    user: JSON.parse(localStorage.getItem('user')) || null,
    token: localStorage.getItem('token') || null,
    isAuthenticated: !!localStorage.getItem('token'),
    loading: false,
    error: null,

    login: async (email, password) => {
        set({ loading: true, error: null });
        try {
            const response = await client.post('/auth/login', { email, password });
            const { user, token } = response.data;

            localStorage.setItem('token', token);
            localStorage.setItem('user', JSON.stringify(user));

            set({ user, token, isAuthenticated: true, loading: false });
            return true;
        } catch (err) {
            set({
                error: err.response?.data?.message || 'Erreur lors de la connexion',
                loading: false
            });
            return false;
        }
    },

    logout: async () => {
        try {
            await client.post('/auth/logout');
        } catch (e) {
            // Ignorer si déjà expiré
        } finally {
            localStorage.removeItem('token');
            localStorage.removeItem('user');
            set({ user: null, token: null, isAuthenticated: false });
        }
    },

    fetchMe: async () => {
        try {
            const response = await client.get('/auth/me');
            const user = response.data;
            localStorage.setItem('user', JSON.stringify(user));
            set({ user });
        } catch (e) {
            // Session expirée
        }
    }
}));
