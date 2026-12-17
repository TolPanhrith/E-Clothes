<script setup>
import { reactive, ref } from 'vue'
import { UserPlus } from 'lucide-vue-next'
import { useAuthStore } from '@/stores/authStore'
import { useRouter } from 'vue-router';

const authStore = useAuthStore();
const router = useRouter();

const form = reactive({
  name: '',
  email: '',
  password: '',
  password_confirmation: '',
})

const error = ref('')

const isValidEmail = (email) => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)

const handleRegister = async () => {
  error.value = ''

  if (!form.name || !form.email || !form.password || !form.password_confirmation) {
    error.value = 'Please fill in all fields.'
    return
  }

  if (!isValidEmail(form.email)) {
    error.value = 'Please enter a valid email address.'
    return
  }

  if (form.password.length < 8) {
    error.value = 'Password must be at least 8 characters.'
    return
  }

  if (form.password !== form.password_confirmation) {
    error.value = 'Passwords do not match.'
    return
  }

  try {
    await authStore.register(form)

    router.push("/")
  } catch (err) {
    error.value =
      err.response?.data?.message ||
      authStore.error ||
      'Registration failed. Please try again.'
  }
}
</script>

<template>
  <main class="bg-slate-50">
    <section class="container mx-auto flex min-h-[70vh] items-center justify-center px-5 py-12">
      <form class="w-full max-w-md rounded-lg bg-white p-6 shadow-sm" @submit.prevent="handleRegister">
        <div class="mb-6 flex items-center gap-3">
          <span class="rounded-lg bg-black p-3 text-yellow-400">
            <UserPlus :size="24" />
          </span>
          <div>
            <h1 class="text-3xl font-bold text-slate-950">Register</h1>
            <p class="text-slate-600">Create your account.</p>
          </div>
        </div>

        <p v-if="error" class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm font-semibold text-red-700">
          {{ error }}
        </p>

        <label class="block">
          <span class="font-semibold text-slate-700">Name</span>
          <input
            v-model="form.name"
            type="text"
            class="mt-2 h-12 w-full rounded-lg border border-slate-200 px-4 text-slate-800 outline-none transition focus:border-yellow-400 focus:ring-2 focus:ring-yellow-100"
            placeholder="Your name"
          />
        </label>

        <label class="mt-4 block">
          <span class="font-semibold text-slate-700">Email address</span>
          <input
            v-model="form.email"
            type="email"
            class="mt-2 h-12 w-full rounded-lg border border-slate-200 px-4 text-slate-800 outline-none transition focus:border-yellow-400 focus:ring-2 focus:ring-yellow-100"
            placeholder="you@example.com"
          />
        </label>

        <label class="mt-4 block">
          <span class="font-semibold text-slate-700">Password</span>
          <input
            v-model="form.password"
            type="password"
            class="mt-2 h-12 w-full rounded-lg border border-slate-200 px-4 text-slate-800 outline-none transition focus:border-yellow-400 focus:ring-2 focus:ring-yellow-100"
            placeholder="At least 8 characters"
          />
        </label>

        <label class="mt-4 block">
          <span class="font-semibold text-slate-700">Confirm password</span>
          <input
            v-model="form.password_confirmation"
            type="password"
            class="mt-2 h-12 w-full rounded-lg border border-slate-200 px-4 text-slate-800 outline-none transition focus:border-yellow-400 focus:ring-2 focus:ring-yellow-100"
            placeholder="Repeat your password"
          />
        </label>

        <button
          :disabled="authStore.loading"
          class="mt-6 h-12 w-full rounded-lg bg-yellow-400 font-bold text-black transition hover:bg-yellow-500 disabled:opacity-60"
        >
          {{ authStore.loading ? 'Creating account...' : 'Register' }}
        </button>

        <p class="mt-4 text-center text-sm text-slate-600">
          Already have an account?
          <RouterLink to="/login" class="font-bold text-yellow-600 transition hover:text-yellow-700">
            Login
          </RouterLink>
        </p>
      </form>
    </section>
  </main>
</template>