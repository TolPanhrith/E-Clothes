import { defineStore } from "pinia";
import api from "@/servers/api.js";

export const useAuthStore = defineStore("auth", {
  state: () => ({
    user: null,
    loading: false,
    error: null,
  }),

  actions: {
    async register(form) {
      this.loading = true;
      this.error = null;

      try {
        const response = await api.post("/register", {
          name: form.name,
          email: form.email,
          password: form.password,
          password_confirmation: form.password_confirmation,
        });

        this.user = response.data.user;

        return response.data;
      } catch (error) {
        this.error = error.response?.data?.message || "Registration failed.";

        throw error;
      } finally {
        this.loading = false;
      }
    },

    async login(form) {
      this.loading = true;
      this.error = null;

      try {
        const response = await api.post("/login", {
          email: form.email,
          password: form.password,
          remember: form.remember ?? false,
        });

        this.user = response.data.user;

        return response.data;
      } catch (error) {
        // ?. means don't crash if something doesn't exist.
        // || "Login failed." means:
        // If Laravel doesn't provide a message, use "Login failed."
        // throw error sends the error back to the component.

        this.error = error.response?.data?.message || "Login failed.";

        throw error;
      } finally {
        this.loading = false;
      }
    },

    async fetchUser() {
      try {
        const response = await api.get("/me");

        this.user = response.data.user;

        return this.user;
      } catch (error) {
        this.user = null;
        return null;
      }
    },

    async logout() {
      this.loading = true;

      try {
        await api.post("/logout");

        this.user = null;
      } catch (error) {
        this.error = error.response?.data?.message || "Logout failed.";
      } finally {
        this.loading = false;
      }
    },
  },
});
