<script setup>
import { computed, onMounted, ref } from 'vue'
import { RouterLink, useRoute } from 'vue-router'
import { ArrowLeft, ShoppingCart, Star } from 'lucide-vue-next'
import api from '@/servers/api'
import { useCartStore } from '@/stores/cartStore'



const route = useRoute()
const cartStore = useCartStore()

const product = ref(null)
const loading = ref(false)
const error = ref(null)

const ratingText = computed(() => {
  if (!product.value?.rating) return 'No rating yet'

  return `${product.value.rating.rate} (${product.value.rating.count} reviews)`
})

onMounted(async () => {
  loading.value = true
  error.value = null

  try {
    const response = await api.get(`/products/${route.params.id}`)
    product.value = response.data
  } catch (err) {
    error.value = err.message
  } finally {
    loading.value = false
  }
})
</script>

<template>
  <main class="bg-slate-50">
    <section class="container mx-auto px-5 py-12">
      <RouterLink to="/products" class="mb-6 inline-flex items-center gap-2 font-bold text-slate-700 transition hover:text-yellow-600">
        <ArrowLeft :size="18" />
        Back to Products
      </RouterLink>

      <div v-if="loading" class="grid gap-8 rounded-lg bg-white p-6 shadow-sm lg:grid-cols-2">
        <div class="h-96 animate-pulse rounded-lg bg-slate-100"></div>
        <div class="space-y-4">
          <div class="h-6 w-28 animate-pulse rounded bg-slate-100"></div>
          <div class="h-10 w-4/5 animate-pulse rounded bg-slate-100"></div>
          <div class="h-24 animate-pulse rounded bg-slate-100"></div>
          <div class="h-12 w-36 animate-pulse rounded bg-slate-100"></div>
        </div>
      </div>

      <div v-else-if="error" class="rounded-lg border border-red-200 bg-red-50 p-5 text-red-700">
        {{ error }}
      </div>

      <article v-else-if="product" class="grid gap-8 rounded-lg bg-white p-6 shadow-sm lg:grid-cols-2">
        <div class="flex min-h-96 items-center justify-center rounded-lg bg-slate-50 p-8">
          <img :src="product.image" :alt="product.title" class="max-h-96 w-full object-contain" />
        </div>

        <div class="flex flex-col justify-center">
          <span class="w-fit rounded-full bg-yellow-100 px-3 py-1 text-sm font-bold capitalize text-yellow-700">
            {{ product.category?.name }}
          </span>
          <h1 class="mt-4 text-3xl font-bold leading-tight text-slate-950 md:text-4xl">
            {{ product.title }}
          </h1>

          <div class="mt-4 flex items-center gap-2 text-slate-600">
            <Star class="fill-yellow-400 text-yellow-400" :size="20" />
            <span class="font-semibold">{{ ratingText }}</span>
          </div>

          <p class="mt-5 text-lg text-slate-600">{{ product.description }}</p>
          <p class="mt-6 text-4xl font-bold text-slate-950">${{ product.price }}</p>

          <button
            class="mt-8 flex h-12 w-full items-center justify-center gap-2 rounded-lg bg-yellow-400 px-6 font-bold text-black transition hover:bg-yellow-500 sm:w-fit"
            @click="cartStore.addToCart(product)"
          >
            <ShoppingCart :size="20" />
            Add to cart
          </button>
        </div>
      </article>
    </section>
  </main>
</template>
