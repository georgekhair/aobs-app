<script setup>
import InputError from '@/Components/InputError.vue'
import InputLabel from '@/Components/InputLabel.vue'
import PrimaryButton from '@/Components/PrimaryButton.vue'
import TextInput from '@/Components/TextInput.vue'
import { Link, useForm, usePage } from '@inertiajs/vue3'

defineProps({
  mustVerifyEmail: Boolean,
  status: String,
})

const user = usePage().props.auth.user

const form = useForm({
  name: user.name,
  email: user.email, // will not be editable
})
</script>

<template>
  <section>
    <header>
      <h2 class="text-lg font-medium text-gray-900">👤 معلومات الحساب</h2>

      <p class="mt-1 text-sm text-gray-600">
        يمكنك تعديل الاسم فقط. لا يمكن تغيير البريد الإلكتروني.
      </p>
    </header>

    <form @submit.prevent="form.patch(route('profile.update'))" class="mt-6 space-y-6">
      <div>
        <InputLabel for="name" value="الاسم الكامل" />

        <TextInput
          id="name"
          type="text"
          class="mt-1 block w-full"
          v-model="form.name"
          required
          autofocus
          autocomplete="name"
        />

        <InputError class="mt-2" :message="form.errors.name" />
      </div>

      <div>
        <InputLabel for="email" value="البريد الإلكتروني" />

        <TextInput
          id="email"
          type="email"
          class="mt-1 block w-full bg-gray-100 text-gray-500 cursor-not-allowed"
          v-model="form.email"
          disabled
          autocomplete="username"
        />

        <InputError class="mt-2" :message="form.errors.email" />
      </div>

      <div v-if="mustVerifyEmail && user.email_verified_at === null">
        <p class="mt-2 text-sm text-red-600">
          لم يتم التحقق من بريدك الإلكتروني.
          <Link
            :href="route('verification.send')"
            method="post"
            as="button"
            class="rounded-md text-sm text-gray-600 underline hover:text-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
          >
            اضغط هنا لإعادة إرسال رابط التحقق.
          </Link>
        </p>

        <div
          v-show="status === 'verification-link-sent'"
          class="mt-2 text-sm font-medium text-green-600"
        >
          تم إرسال رابط تحقق جديد إلى بريدك الإلكتروني.
        </div>
      </div>

      <div class="flex items-center gap-4">
        <PrimaryButton :disabled="form.processing">💾 حفظ</PrimaryButton>

        <Transition
          enter-active-class="transition ease-in-out"
          enter-from-class="opacity-0"
          leave-active-class="transition ease-in-out"
          leave-to-class="opacity-0"
        >
          <p v-if="form.recentlySuccessful" class="text-sm text-green-600">
            ✅ تم الحفظ بنجاح.
          </p>
        </Transition>
      </div>
    </form>
  </section>
</template>