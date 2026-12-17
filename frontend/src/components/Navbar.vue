<template>
    <nav class="bg-black/80 w-full top-0 left-0 z-50">
        <div class="container mx-auto px-5 py-4">
            <div class="flex justify-between items-center">

                <RouterLink to="/" class="text-yellow-400 text-xl font-bold">
                    <div class="logo">
                        <span class="logo-mark">T</span>
                        <span class="logo-text">EN-12</span>
                    </div>
                </RouterLink>

                <div class="hidden items-center gap-6 md:flex">

                    <div class="flex gap-6">
                        <RouterLink
                            v-for="link in navLinks"
                            :key="link.to"
                            :to="link.to"
                            class="text-white hover:text-yellow-400 transition duration-300"
                            active-class="text-yellow-400 font-bold"
                            exact-active-class="text-yellow-400 font-bold"
                        >
                            {{ link.label }}
                        </RouterLink>
                    </div>

                    <RouterLink
                        to="/cart"
                        class="relative text-white hover:text-yellow-400 transition duration-300"
                        active-class="text-yellow-400 font-bold"
                    >
                        <ShoppingCart :size="24" />
                        <span
                            v-if="cartStore.totalItems > 0"
                            class="absolute -right-3 -top-3 flex h-5 min-w-5 items-center justify-center rounded-full bg-yellow-400 px-1 text-xs font-bold text-black"
                        >
                            {{ cartStore.totalItems }}
                        </span>
                    </RouterLink>

                    <RouterLink
                        to="/login"
                        class="flex items-center gap-2 bg-yellow-400 text-black px-4 py-2 rounded-lg hover:bg-yellow-500 transition duration-300"
                    >
                        <LogIn :size="18" />
                        <span>Login</span>
                    </RouterLink>
                </div>

                <button
                    class="flex h-10 w-10 items-center justify-center rounded-lg text-yellow-400 transition hover:bg-white/10 md:hidden"
                    @click="mobileMenuOpen = !mobileMenuOpen"
                >
                    <X v-if="mobileMenuOpen" :size="26" />
                    <Menu v-else :size="26" />
                </button>
            </div>

            <div v-if="mobileMenuOpen" class="mt-4 space-y-2 border-t border-yellow-400 pt-4 md:hidden">
                <RouterLink
                    v-for="link in navLinks"
                    :key="link.to"
                    :to="link.to"
                    class="block rounded-lg px-3 py-2 text-white transition hover:bg-white/10 hover:text-yellow-400"
                    active-class="text-yellow-400 font-bold"
                    exact-active-class="text-yellow-400 font-bold"
                    @click="mobileMenuOpen = false"
                >
                    {{ link.label }}
                </RouterLink>

                <RouterLink
                    to="/cart"
                    class="flex items-center justify-between rounded-lg px-3 py-2 text-yellow-400 transition hover:bg-white/10 hover:text-yellow-400"
                    active-class="text-yellow-400 font-bold"
                    @click="mobileMenuOpen = false"
                >
                    <span class="flex items-center gap-2">
                        <ShoppingCart :size="20" />
                        Cart
                    </span>
                    <span
                        v-if="cartStore.totalItems > 0"
                        class="flex h-5 min-w-5 items-center justify-center rounded-full bg-yellow-400 px-1 text-xs font-bold text-black"
                    >
                        {{ cartStore.totalItems }}
                    </span>
                </RouterLink>

                <RouterLink
                    to="/login"
                    class="flex items-center gap-2 rounded-lg bg-yellow-400 px-3 py-2 font-bold text-black transition hover:bg-yellow-500"
                    @click="mobileMenuOpen = false"
                >
                    <LogIn :size="18" />
                    Login
                </RouterLink>
            </div>
        </div>
    </nav>
</template>

<script setup>
import { ref } from 'vue'
import { LogIn, Menu, ShoppingCart, X } from 'lucide-vue-next'
import { useCartStore } from '../stores/cartStore'


const cartStore = useCartStore()
const mobileMenuOpen = ref(false)

const navLinks = [
    { to: '/', label: 'Home' },
    { to: '/products', label: 'Products' },
    { to: '/about', label: 'About' },
    { to: '/contacts', label: 'Contacts' },
]
</script>

<style>
.logo {
    display: flex;
    align-items: center;
    gap: 10px;
}

.logo-mark {
    width: 34px;
    height: 34px;
    background: #f5c518;
    color: #000;
    font-weight: bold;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 6px;
    flex-shrink: 0;
}

.logo-text {
    font-size: 18px;
    font-weight: 700;
    color: #f5c518;
    white-space: nowrap;
}
</style>