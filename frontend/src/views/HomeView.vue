<script setup>
import { onMounted, computed } from 'vue'
import { storeToRefs } from 'pinia'
import { ShoppingCart } from 'lucide-vue-next'


import { useProductStore } from '@/stores/productStore'
import { useCartStore } from '@/stores/cartStore'


const productStore = useProductStore()
const cartStore = useCartStore()

const {
  e_clothes,
  shirts,
  accessories,
  loading,
  error
} = storeToRefs(productStore)

onMounted(async () => {
  await productStore.fetchAPIHomeview()
})

const categories = computed(() => [
  { name: 'E-Clothes', label: 'E-Clothes', products: e_clothes.value },
  { name: 'Shirts', label: 'Shirts', products: shirts.value },
  { name: 'Accessories', label: 'Accessories', products: accessories.value },
])

</script>

<template>
  <main>
    <div class="container mx-auto px-5 py-10">
      <div v-if="error" class="mb-6 rounded-lg border border-red-200 bg-red-50 p-4 font-semibold text-red-700">
        {{ error }}
      </div>

      <div v-if="loading" class="grid gap-4 md:grid-cols-2 lg:grid-cols-4">
        <div v-for="item in 8" :key="item" class="rounded-lg border border-slate-200 p-4 shadow">
          <div class="h-48 animate-pulse rounded-lg bg-slate-100"></div>
          <div class="mt-4 h-5 w-3/4 animate-pulse rounded bg-slate-100"></div>
          <div class="mt-3 h-5 w-1/3 animate-pulse rounded bg-slate-100"></div>
          <div class="mt-3 h-16 animate-pulse rounded bg-slate-100"></div>
        </div>
      </div>

      <template v-else>
        <section
          v-for="category in categories"
          :key="category.label"
          class="mb-12"
        >
          <h1 class="text-3xl font-bold mb-5">
            {{ category.label }}
          </h1>

          <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-4">

            <div
              v-for="item in category.products"
              :key="item.id"
              class="flex flex-col rounded-lg border p-4 shadow transition hover:shadow-lg"
            >
              <RouterLink :to="'/products/' + item.id" class="block">
                <img
                  :src="item.image"
                  :alt="item.title"
                  class="h-48 w-full object-contain"
                />
              </RouterLink>

              <RouterLink :to="'/products/' + item.id" class="mt-3 block">
                <h2 class="line-clamp-2 font-bold text-slate-950 transition hover:text-yellow-600">
                  {{ item.title }}
                </h2>
              </RouterLink>

              <p class="text-yellow-500 font-bold mt-2">
                ${{ item.price }}
              </p>

              <p class="text-gray-600 text-sm mt-2 line-clamp-3">
                {{ item.description }}
              </p>

              <div class="mt-auto grid gap-2 pt-4">
                <RouterLink
                  :to="'/products/' + item.id"
                  class="flex h-10 items-center justify-center rounded-lg border border-slate-200 font-bold text-slate-700 transition hover:border-yellow-400 hover:text-yellow-600"
                >
                  View Details
                </RouterLink>
                <button
                  class="flex h-10 items-center justify-center gap-2 rounded-lg bg-yellow-400 font-bold text-black transition hover:bg-yellow-500"
                  @click="cartStore.addToCart(item)"
                >
                  <ShoppingCart :size="17" />
                  Add to Cart
                </button>
              </div>
            </div>

          </div>
        </section>
      </template>

    </div>
  </main>
</template>
