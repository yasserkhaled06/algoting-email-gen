import { create } from 'zustand';
import client from '../api/client';

export const useLeadStore = create((set, get) => ({
    leads: [],
    currentLead: null,
    loading: false,
    pagination: null,

    fetchLeads: async (params = {}) => {
        set({ loading: true });
        try {
            const response = await client.get('/leads', { params });
            set({
                leads: response.data.data,
                pagination: {
                    current_page: response.data.current_page,
                    last_page: response.data.last_page,
                    total: response.data.total
                },
                loading: false
            });
        } catch (e) {
            set({ loading: false });
        }
    },

    fetchLead: async (id) => {
        set({ loading: true });
        try {
            const response = await client.get(`/leads/${id}`);
            set({ currentLead: response.data, loading: false });
        } catch (e) {
            set({ loading: false });
        }
    },

    createLead: async (data) => {
        try {
            const response = await client.post('/leads', data);
            set((state) => ({ leads: [response.data, ...state.leads] }));
            return response.data;
        } catch (e) {
            throw e;
        }
    },

    recordCall: async (leadId, data) => {
        try {
            const response = await client.post(`/leads/${leadId}/calls`, data);
            // Refresh current lead to show new call in timeline
            get().fetchLead(leadId);
            return response.data;
        } catch (e) {
            throw e;
        }
    },

    scheduleAppointment: async (leadId, data) => {
        try {
            const response = await client.post(`/leads/${leadId}/appointments`, data);
            get().fetchLead(leadId);
            return response.data;
        } catch (e) {
            throw e;
        }
    }
}));
