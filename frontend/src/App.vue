<template>
  <div>
    <Navbar/>
    <Slide/>
    <RouterView></RouterView>
    <Footer></Footer>
  </div>
</template>

<script setup>
import Footer from './components/Footer.vue';
import Navbar from './components/Navbar.vue';
import Slide from './components/Slide.vue';


</script>

<style lang="scss" scoped>

</style>