<script setup>
import { reactive, ref } from 'vue'
import { Mail, MapPin, MessageSquare, Phone } from 'lucide-vue-next'

const form = reactive({
  name: '',
  email: '',
  subject: '',
  message: '',
})

const errors = reactive({
  name: '',
  email: '',
  subject: '',
  message: '',
})

const successMessage = ref('')

const isValidEmail = (email) => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)

const clearErrors = () => {
  errors.name = ''
  errors.email = ''
  errors.subject = ''
  errors.message = ''
}

const submitContact = () => {
  clearErrors()
  successMessage.value = ''

  if (!form.name.trim()) errors.name = 'Full name is required.'
  if (!form.email.trim()) {
    errors.email = 'Email address is required.'
  } else if (!isValidEmail(form.email)) {
    errors.email = 'Please enter a valid email address.'
  }
  if (!form.subject.trim()) errors.subject = 'Subject is required.'
  if (!form.message.trim()) errors.message = 'Message is required.'

  if (errors.name || errors.email || errors.subject || errors.message) return

  form.name = ''
  form.email = ''
  form.subject = ''
  form.message = ''
  successMessage.value = 'Thanks for contacting us. Your message has been sent.'
}
</script>

<template>
  <main class="bg-slate-50">
    <section class="container mx-auto px-5 py-12">
      <div class="mb-8 max-w-3xl">
        <p class="text-sm font-semibold uppercase tracking-wide text-yellow-600">Contact us</p>
        <h1 class="mt-3 text-4xl font-bold text-slate-950">Need help with your order?</h1>
        <p class="mt-4 text-lg text-slate-600">
          Send us a message about products, delivery, returns, or account support. Our team will get back to you soon.
        </p>
      </div>

      <div class="grid gap-6 lg:grid-cols-[0.85fr_1.15fr]">
        <aside class="space-y-4">
          <div class="rounded-lg bg-white p-6 shadow-sm">
            <div class="flex items-start gap-4">
              <span class="rounded-lg bg-yellow-100 p-3 text-yellow-600">
                <Phone :size="24" />
              </span>
              <div>
                <h2 class="font-bold text-slate-950">Phone</h2>
                <p class="mt-1 text-slate-600">+855 12 345 678</p>
              </div>
            </div>
          </div>

          <div class="rounded-lg bg-white p-6 shadow-sm">
            <div class="flex items-start gap-4">
              <span class="rounded-lg bg-yellow-100 p-3 text-yellow-600">
                <Mail :size="24" />
              </span>
              <div>
                <h2 class="font-bold text-slate-950">Email</h2>
                <p class="mt-1 text-slate-600">support@mywebstore.com</p>
              </div>
            </div>
          </div>

          <div class="rounded-lg bg-white p-6 shadow-sm">
            <div class="flex items-start gap-4">
              <span class="rounded-lg bg-yellow-100 p-3 text-yellow-600">
                <MapPin :size="24" />
              </span>
              <div>
                <h2 class="font-bold text-slate-950">Location</h2>
                <p class="mt-1 text-slate-600">Phnom Penh, Cambodia</p>
              </div>
            </div>
          </div>
        </aside>

        <form class="rounded-lg bg-white p-6 shadow-sm" @submit.prevent="submitContact">
          <div class="mb-6 flex items-center gap-3">
            <span class="rounded-lg bg-black p-3 text-yellow-400">
              <MessageSquare :size="24" />
            </span>
            <div>
              <h2 class="text-2xl font-bold text-slate-950">Send a message</h2>
              <p class="text-slate-600">We usually reply within one business day.</p>
            </div>
          </div>

          <p
            v-if="successMessage"
            class="mb-5 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm font-semibold text-green-700"
          >
            {{ successMessage }}
          </p>

          <div class="grid gap-4 md:grid-cols-2">
            <label class="block">
              <span class="font-semibold text-slate-700">Full name</span>
              <input
                v-model="form.name"
                type="text"
                class="mt-2 h-12 w-full rounded-lg border border-slate-200 px-4 text-slate-800 outline-none transition focus:border-yellow-400 focus:ring-2 focus:ring-yellow-100"
                placeholder="Your name"
              />
              <span v-if="errors.name" class="mt-1 block text-sm font-semibold text-red-600">{{ errors.name }}</span>
            </label>

            <label class="block">
              <span class="font-semibold text-slate-700">Email address</span>
              <input
                v-model="form.email"
                type="email"
                class="mt-2 h-12 w-full rounded-lg border border-slate-200 px-4 text-slate-800 outline-none transition focus:border-yellow-400 focus:ring-2 focus:ring-yellow-100"
                placeholder="you@example.com"
              />
              <span v-if="errors.email" class="mt-1 block text-sm font-semibold text-red-600">{{ errors.email }}</span>
            </label>
          </div>

          <label class="mt-4 block">
            <span class="font-semibold text-slate-700">Subject</span>
            <input
              v-model="form.subject"
              type="text"
              class="mt-2 h-12 w-full rounded-lg border border-slate-200 px-4 text-slate-800 outline-none transition focus:border-yellow-400 focus:ring-2 focus:ring-yellow-100"
              placeholder="How can we help?"
            />
            <span v-if="errors.subject" class="mt-1 block text-sm font-semibold text-red-600">{{ errors.subject }}</span>
          </label>

          <label class="mt-4 block">
            <span class="font-semibold text-slate-700">Message</span>
            <textarea
              v-model="form.message"
              rows="6"
              class="mt-2 w-full resize-none rounded-lg border border-slate-200 px-4 py-3 text-slate-800 outline-none transition focus:border-yellow-400 focus:ring-2 focus:ring-yellow-100"
              placeholder="Write your message here"
            ></textarea>
            <span v-if="errors.message" class="mt-1 block text-sm font-semibold text-red-600">{{ errors.message }}</span>
          </label>

          <button
            type="submit"
            class="mt-6 h-12 rounded-lg bg-yellow-400 px-6 font-bold text-black transition hover:bg-yellow-500"
          >
            Send message
          </button>
        </form>
      </div>
    </section>
  </main>
</template>
