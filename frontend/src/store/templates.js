import { create } from 'zustand';
import client from '../api/client';

export const useTemplateStore = create((set) => ({
    templates: [],
    loading: false,

    fetchTemplates: async () => {
        set({ loading: true });
        try {
            const response = await client.get('/email-templates');
            set({ templates: response.data, loading: false });
        } catch (e) {
            set({ loading: false });
        }
    },

    createTemplate: async (data) => {
        try {
            const response = await client.post('/email-templates', data);
            set((state) => ({ templates: [response.data, ...state.templates] }));
            return response.data;
        } catch (e) {
            throw e;
        }
    }
}));
