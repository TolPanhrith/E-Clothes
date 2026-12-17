<script setup>
import { BadgeCheck, Gem, Laptop, Shirt, Truck } from 'lucide-vue-next'

const values = [
  {
    icon: Shirt,
    title: 'Everyday style',
    text: 'Clothing picks that are easy to wear, compare, and match with your wardrobe.',
  },
  {
    icon: Laptop,
    title: 'Useful tech',
    text: 'Electronics chosen for practical specs, clear pricing, and reliable product details.',
  },
  {
    icon: Gem,
    title: 'Finishing touches',
    text: 'Jewelry pieces that add polish without making shopping complicated.',
  },
]
</script>

<template>
  <main class="bg-white">
    <section class="container mx-auto grid gap-10 px-5 py-12 lg:grid-cols-[1.1fr_0.9fr] lg:items-center">
      <div>
        <p class="text-sm font-semibold uppercase tracking-wide text-yellow-600">About our store</p>
        <h1 class="mt-3 text-4xl font-bold leading-tight text-slate-950 md:text-5xl">
          A simple online shop for style, devices, and jewelry.
        </h1>
        <p class="mt-5 text-lg text-slate-600">
          We built this ecommerce website to make shopping feel clean and direct. Customers can browse
          clothes, electronics, and jewelry in one place with clear product images, prices, and descriptions.
        </p>

        <div class="mt-8 grid gap-4 sm:grid-cols-3">
          <div class="rounded-lg bg-slate-50 p-4">
            <p class="text-3xl font-bold text-slate-950">20+</p>
            <p class="mt-1 text-sm font-semibold text-slate-600">Live products</p>
          </div>
          <div class="rounded-lg bg-slate-50 p-4">
            <p class="text-3xl font-bold text-slate-950">4</p>
            <p class="mt-1 text-sm font-semibold text-slate-600">Main categories</p>
          </div>
          <div class="rounded-lg bg-slate-50 p-4">
            <p class="text-3xl font-bold text-slate-950">24/7</p>
            <p class="mt-1 text-sm font-semibold text-slate-600">Online catalog</p>
          </div>
        </div>
      </div>

      <div class="rounded-lg bg-black p-6 text-white shadow-xl">
        <div class="rounded-lg bg-white p-5">
          <img
            src="https://images.unsplash.com/photo-1441986300917-64674bd600d8?auto=format&fit=crop&w=900&q=80"
            alt="Modern retail store"
            class="h-80 w-full rounded-lg object-cover"
          />
        </div>
        <div class="mt-6 flex items-start gap-3">
          <BadgeCheck class="mt-1 text-yellow-400" :size="24" />
          <p class="text-slate-200">
            Our goal is to keep the experience beginner-friendly, responsive, and ready for future features
            like cart checkout, login, and order management.
          </p>
        </div>
      </div>
    </section>

    <section class="border-y border-slate-200 bg-slate-50">
      <div class="container mx-auto grid gap-5 px-5 py-10 md:grid-cols-3">
        <article v-for="value in values" :key="value.title" class="rounded-lg bg-white p-6 shadow-sm">
          <component :is="value.icon" class="text-yellow-500" :size="30" />
          <h2 class="mt-4 text-xl font-bold text-slate-950">{{ value.title }}</h2>
          <p class="mt-2 text-slate-600">{{ value.text }}</p>
        </article>
      </div>
    </section>

    <section class="container mx-auto px-5 py-12">
      <div class="grid gap-6 rounded-lg bg-slate-950 p-6 text-white md:grid-cols-[1fr_auto] md:items-center">
        <div>
          <h2 class="text-2xl font-bold">Fast browsing, clear products, easy shopping.</h2>
          <p class="mt-2 text-slate-300">
            This project connects a Vue frontend with live API data so every category page feels active.
          </p>
        </div>
        <div class="flex items-center gap-3 rounded-lg bg-white/10 px-5 py-4">
          <Truck class="text-yellow-400" :size="28" />
          <span class="font-bold">Ready for delivery features</span>
        </div>
      </div>
    </section>
  </main>
</template>
