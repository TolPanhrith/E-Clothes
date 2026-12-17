<script setup>
import { computed, onMounted, ref } from 'vue'
import { storeToRefs } from 'pinia'
import { Search, SlidersHorizontal, Star, ShoppingCart } from 'lucide-vue-next'
import { useProductStore } from '@/stores/productStore'
import { useCartStore } from '@/stores/cartStore'




const productStore = useProductStore()
const cartStore = useCartStore()
const { e_clothes, shirts, accessories, loading, error } = storeToRefs(productStore)

const activeCategory = ref('All')
const searchTerm = ref('')
const sortBy = ref('featured')

const categories = computed(() => [
  { name: 'E-Clothes', label: 'E-Clothes', products: e_clothes.value },
  { name: 'Shirts', label: 'Shirts', products: shirts.value },
  { name: 'Accessories', label: 'Accessories', products: accessories.value },

])

const allProducts = computed(() =>
  categories.value.flatMap((category) =>
    category.products.map((product) => ({
      ...product,
      categoryLabel: category.label,
    })),
  ),
)

const filteredProducts = computed(() => {
  const keyword = searchTerm.value.trim().toLowerCase()

  let products = allProducts.value.filter((product) => {
    const matchesCategory =
      activeCategory.value === 'All' || product.categoryLabel === activeCategory.value
    const matchesSearch =
      !keyword ||
      product.title.toLowerCase().includes(keyword) ||
      (product.description?.toLowerCase() || '').includes(keyword)

    return matchesCategory && matchesSearch
  })

  if (sortBy.value === 'price-low') {
    products = [...products].sort((a, b) => a.price - b.price)
  }

  if (sortBy.value === 'price-high') {
    products = [...products].sort((a, b) => b.price - a.price)
  }

  if (sortBy.value === 'rating') {
    products = [...products].sort((a, b) => (b.rating?.rate || 0) - (a.rating?.rate || 0))
  }

  return products
})

onMounted(async () => {
  if (!allProducts.value.length) {
    await productStore.fetchAPIHomeview()
  }
})
</script>

<template>
  <main class="bg-slate-50">
    <section class="container mx-auto px-5 py-10">
      <div class="mb-8 flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
        <div>
          <p class="text-sm font-semibold uppercase tracking-wide text-yellow-600">Shop collection</p>
          <h1 class="mt-2 text-4xl font-bold text-slate-950">Products</h1>
          <p class="mt-3 max-w-2xl text-slate-600">
            Browse clothes, electronics, and jewelry from our live product catalog.
          </p>
        </div>

        <div class="flex items-center gap-2 rounded-lg bg-white px-4 py-3 shadow-sm">
          <ShoppingCart class="text-yellow-500" :size="22" />
          <span class="font-semibold text-slate-800">{{ filteredProducts.length }} items</span>
        </div>
      </div>

      <div class="mb-8 grid gap-4 rounded-lg border border-slate-200 bg-white p-4 shadow-sm lg:grid-cols-[1fr_auto_auto]">
        <label class="relative block">
          <Search class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400" :size="20" />
          <input
            v-model="searchTerm"
            type="search"
            placeholder="Search product name or description"
            class="h-12 w-full rounded-lg border border-slate-200 pl-10 pr-4 text-slate-800 outline-none transition focus:border-yellow-400 focus:ring-2 focus:ring-yellow-100"
          />
        </label>

        <div class="flex flex-wrap gap-2">
          <button
            class="h-12 rounded-lg px-4 font-semibold transition"
            :class="activeCategory === 'All' ? 'bg-black text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200'"
            @click="activeCategory = 'All'"
          >
            All
          </button>
          <button
            v-for="category in categories"
            :key="category.label"
            class="h-12 rounded-lg px-4 font-semibold transition"
            :class="activeCategory === category.label ? 'bg-black text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200'"
            @click="activeCategory = category.label"
          >
            {{ category.name }}
          </button>
        </div>

        <label class="relative block min-w-48">
          <SlidersHorizontal class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400" :size="20" />
          <select
            v-model="sortBy"
            class="h-12 w-full appearance-none rounded-lg border border-slate-200 bg-white pl-10 pr-4 font-semibold text-slate-700 outline-none transition focus:border-yellow-400 focus:ring-2 focus:ring-yellow-100"
          >
            <option value="featured">Featured</option>
            <option value="price-low">Price low to high</option>
            <option value="price-high">Price high to low</option>
            <option value="rating">Top rated</option>
          </select>
        </label>
      </div>

      <div v-if="error" class="mb-6 rounded-lg border border-red-200 bg-red-50 p-4 font-semibold text-red-700">
        {{ error }}
      </div>

      <div v-if="loading" class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
        <div v-for="item in 8" :key="item" class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
          <div class="h-56 animate-pulse rounded-lg bg-slate-100"></div>
          <div class="mt-4 h-4 w-28 animate-pulse rounded bg-slate-100"></div>
          <div class="mt-3 h-12 animate-pulse rounded bg-slate-100"></div>
          <div class="mt-3 h-16 animate-pulse rounded bg-slate-100"></div>
          <div class="mt-4 h-11 animate-pulse rounded bg-slate-100"></div>
        </div>
      </div>

      <div v-else-if="filteredProducts.length" class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
        <article
          v-for="item in filteredProducts"
          :key="item.id"
          class="group flex min-h-full flex-col rounded-lg border border-slate-200 bg-white p-4 shadow-sm transition hover:-translate-y-1 hover:shadow-lg"
        >
          <RouterLink :to="'/products/' + item.id" class="flex h-56 items-center justify-center rounded-lg bg-slate-50 p-4">
            <img :src="item.image" :alt="item.title" class="max-h-full w-full object-contain" />
          </RouterLink>

          <div class="mt-4 flex flex-1 flex-col">
            <p class="text-xs font-bold uppercase tracking-wide text-yellow-600">{{ item.categoryLabel }}</p>
            <RouterLink :to="'/products/' + item.id" class="mt-2 block">
              <h2 class="line-clamp-2 min-h-12 font-bold text-slate-950 transition hover:text-yellow-600">{{ item.title }}</h2>
            </RouterLink>
            <p class="mt-2 line-clamp-3 text-sm text-slate-600">{{ item.description }}</p>

            <div class="mt-4 flex items-center justify-between">
              <span class="text-xl font-bold text-slate-950">${{ item.price }}</span>
              <span class="flex items-center gap-1 text-sm font-semibold text-slate-600">
                <Star class="fill-yellow-400 text-yellow-400" :size="17" />
                {{ item.rating?.rate || 'New' }}
              </span>
            </div>

            <RouterLink
              :to="'/products/' + item.id"
              class="mt-4 flex h-11 items-center justify-center rounded-lg border border-slate-200 px-4 font-bold text-slate-700 transition hover:border-yellow-400 hover:text-yellow-600"
            >
              View Details
            </RouterLink>

            <button
              class="mt-2 flex h-11 items-center justify-center gap-2 rounded-lg bg-yellow-400 px-4 font-bold text-black transition hover:bg-yellow-500"
              @click="cartStore.addToCart(item)"
            >
              <ShoppingCart :size="18" />
              Add to cart
            </button>
          </div>
        </article>
      </div>

      <div v-else class="rounded-lg border border-dashed border-slate-300 bg-white p-10 text-center">
        <h2 class="text-2xl font-bold text-slate-950">No products found</h2>
        <p class="mt-2 text-slate-600">Try another search or choose a different category.</p>
      </div>
    </section>
  </main>
</template>
