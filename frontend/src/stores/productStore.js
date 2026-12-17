import { defineStore } from "pinia";
import api from "@/servers/api.js";

export const useProductStore = defineStore("products", {
  state: () => ({
    e_clothes: [],
    shirts: [],
    accessories: [],

    men_clothes: [],
    women_clothes: [],
    electronics: [],
    jewelry: [],

    loading: false,
    error: null,
  }),

  actions: {
    async fetchAPIHomeview() {
      this.loading = true;
      this.error = null;

      try {
        const { data } = await api.get("/products");

        const byName = (name) =>
          data.filter(
            (product) =>
              product.category?.name?.toLowerCase() === name.toLowerCase(),
          );

        this.e_clothes = byName("E-Clothes");
        this.shirts = byName("Shirts");
        this.accessories = byName("Accessories");

        this.men_clothes = byName("Men's Clothes");
        this.women_clothes = byName("Women's Clothes");
        this.electronics = byName("Electronics");
        this.jewelry = byName("Jewelry");
      } catch (error) {
        console.error("Failed to fetch products:", error);

        this.error =
          error.response?.data?.message || "Failed to load products.";
      } finally {
        this.loading = false;
      }
    },
  },
});
