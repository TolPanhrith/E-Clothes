<script setup>
import { useCartStore } from '@/stores/cartStore';
import { Minus, Plus, ShoppingBag, Trash2 } from 'lucide-vue-next'



const cartStore = useCartStore()

const formatPrice = (price) => price.toFixed(2)
</script>

<template>
  <main class="bg-slate-50">
    <section class="container mx-auto px-5 py-12">
      <div class="mb-8 flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
        <div>
          <p class="text-sm font-semibold uppercase tracking-wide text-yellow-600">Shopping cart</p>
          <h1 class="mt-2 text-4xl font-bold text-slate-950">Your Cart</h1>
          <p class="mt-3 text-slate-600">Review your items before checkout.</p>
        </div>

        <button
          v-if="cartStore.items.length"
          class="h-11 rounded-lg bg-black px-5 font-bold text-white transition hover:bg-slate-800"
          @click="cartStore.clearCart()"
        >
          Empty cart
        </button>
      </div>

      <div v-if="!cartStore.items.length" class="rounded-lg border border-dashed border-slate-300 bg-white p-10 text-center">
        <ShoppingBag class="mx-auto text-yellow-500" :size="48" />
        <h2 class="mt-4 text-2xl font-bold text-slate-950">Your cart is empty</h2>
        <p class="mt-2 text-slate-600">Add products from the shop to start your order.</p>
        <RouterLink
          to="/products"
          class="mt-6 inline-flex h-11 items-center rounded-lg bg-yellow-400 px-5 font-bold text-black transition hover:bg-yellow-500"
        >
          Browse products
        </RouterLink>
      </div>

      <div v-else class="grid gap-6 lg:grid-cols-[1fr_360px]">
        <div class="space-y-4">
          <article
            v-for="item in cartStore.items"
            :key="item.id"
            class="grid gap-4 rounded-lg border border-slate-200 bg-white p-4 shadow-sm md:grid-cols-[120px_1fr_auto]"
          >
            <RouterLink :to="'/products/' + item.id" class="flex h-32 items-center justify-center rounded-lg bg-slate-50 p-3">
              <img :src="item.image" :alt="item.title" class="max-h-full w-full object-contain" />
            </RouterLink>

            <div>
              <RouterLink :to="'/products/' + item.id" class="font-bold text-slate-950 transition hover:text-yellow-600">
                {{ item.title }}
              </RouterLink>
              <p class="mt-2 font-bold text-yellow-600">${{ formatPrice(item.price) }}</p>

              <div class="mt-4 flex w-fit items-center overflow-hidden rounded-lg border border-slate-200">
                <button
                  class="flex h-10 w-10 items-center justify-center text-slate-700 transition hover:bg-slate-100"
                  @click="cartStore.decreaseQuantity(item.id)"
                >
                  <Minus :size="16" />
                </button>
                <span class="flex h-10 min-w-12 items-center justify-center border-x border-slate-200 font-bold text-slate-950">
                  {{ item.quantity }}
                </span>
                <button
                  class="flex h-10 w-10 items-center justify-center text-slate-700 transition hover:bg-slate-100"
                  @click="cartStore.addToCart(item)"
                >
                  <Plus :size="16" />
                </button>
              </div>
            </div>

            <div class="flex items-center justify-between gap-4 md:flex-col md:items-end">
              <p class="text-lg font-bold text-slate-950">${{ formatPrice(item.price * item.quantity) }}</p>
              <button
                class="flex h-10 items-center gap-2 rounded-lg px-3 font-semibold text-red-600 transition hover:bg-red-50"
                @click="cartStore.removeFromCart(item.id)"
              >
                <Trash2 :size="17" />
                Remove
              </button>
            </div>
          </article>
        </div>

        <aside class="h-fit rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
          <h2 class="text-2xl font-bold text-slate-950">Order Summary</h2>
          <div class="mt-5 space-y-3 border-b border-slate-200 pb-5">
            <div class="flex justify-between text-slate-600">
              <span>Total items</span>
              <span class="font-bold text-slate-950">{{ cartStore.totalItems }}</span>
            </div>
            <div class="flex justify-between text-slate-600">
              <span>Subtotal</span>
              <span class="font-bold text-slate-950">${{ formatPrice(cartStore.totalPrice) }}</span>
            </div>
          </div>
          <div class="mt-5 flex items-center justify-between text-xl font-bold text-slate-950">
            <span>Order total</span>
            <span>${{ formatPrice(cartStore.totalPrice) }}</span>
          </div>
          <button class="mt-6 h-12 w-full rounded-lg bg-yellow-400 font-bold text-black transition hover:bg-yellow-500">
            Checkout
          </button>
        </aside>
      </div>
    </section>
  </main>
</template>
