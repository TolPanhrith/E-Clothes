<template>
    <div class="relative w-full  overflow-hidden rounded-lg">

        <img
            :src="slides[currentSlide]"
            alt="banner"
            class="w-full h-120 object-cover transition-all duration-500"
        />

        <div
            class="absolute bottom-4 left-1/2 -translate-x-1/2 flex gap-2"
        >
            <button
                v-for="(slide, index) in slides"
                :key="index"
                @click="currentSlide = index"
                class="w-2 h-2 md:w-3 md:h-3 rounded-full"
                :class="
                    currentSlide === index
                        ? 'bg-white'
                        : 'bg-white/50'
                "
            />
        </div>

    </div>
</template>

<script setup>
import { ref, onMounted, onUnmounted } from 'vue'

const slides = [
    'https://i.pinimg.com/1200x/15/b4/e7/15b4e791cdb5dba6efff9573f2af9006.jpg',
    'https://i.pinimg.com/1200x/c8/2a/99/c82a991fbab532f23d1261fe6c171bd6.jpg',
    'https://i.pinimg.com/736x/16/05/fe/1605feca3b5e85f5f70493bb6b7b015a.jpg'
]

const currentSlide = ref(0)

let interval = null

onMounted(() => {
    interval = setInterval(() => {
        currentSlide.value =
            (currentSlide.value + 1) % slides.length
    }, 3000)
})

onUnmounted(() => {
    clearInterval(interval)
})
</script>