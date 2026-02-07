<script setup>
import Checkbox from '@/Components/Checkbox.vue';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

defineProps({
  canResetPassword: Boolean,
  status: String,
});

const form = useForm({
  email: '',
  password: '',
  remember: false,
});

const submit = () => {
  form.post(route('login'), {
    onFinish: () => form.reset('password'),
  });
};
</script>

<template>
  <GuestLayout>
    <Head title="تسجيل الدخول" />

    <div class="min-h-screen flex items-center justify-center px-4 bg-gray-50 py-12 sm:px-6 lg:px-8">
      <div class="max-w-md w-full space-y-8 bg-white p-8 rounded-xl shadow-lg">
        <div class="text-center">
          <img src="/logo-wide.svg" alt="Logo" class="h-16 mx-auto mb-4" />
          <h2 class="mt-2 text-2xl font-bold text-gray-800">تسجيل الدخول</h2>
          <p class="mt-1 text-sm text-gray-500">يرجى إدخال بيانات الدخول الخاصة بك</p>
        </div>

        <div v-if="status" class="text-sm font-medium text-green-600 text-center">
          {{ status }}
        </div>

        <form class="mt-6 space-y-6" @submit.prevent="submit" dir="rtl">
          <!-- Email -->
          <div>
            <InputLabel for="email" value="البريد الإلكتروني" />
            <TextInput
              id="email"
              type="email"
              class="mt-1 block w-full"
              v-model="form.email"
              required
              autofocus
              autocomplete="username"
            />
            <InputError class="mt-2" :message="form.errors.email" />
          </div>

          <!-- Password -->
          <div>
            <InputLabel for="password" value="كلمة المرور" />
            <TextInput
              id="password"
              type="password"
              class="mt-1 block w-full"
              v-model="form.password"
              required
              autocomplete="current-password"
            />
            <InputError class="mt-2" :message="form.errors.password" />
          </div>

          <!-- Remember -->
          <div class="flex items-center justify-between">
            <label class="flex items-center text-sm text-gray-600">
              <Checkbox name="remember" v-model:checked="form.remember" />
              <span class="ms-2">تذكرني</span>
            </label>

            <Link
              v-if="canResetPassword"
              :href="route('password.request')"
              class="text-sm text-blue-600 hover:underline"
            >
              نسيت كلمة المرور؟
            </Link>
          </div>

          <!-- Submit -->
          <div>
            <PrimaryButton
              class="w-full justify-center py-3 text-base"
              :class="{ 'opacity-25': form.processing }"
              :disabled="form.processing"
            >
              تسجيل الدخول
            </PrimaryButton>
          </div>
        </form>
      </div>
    </div>
  </GuestLayout>
</template>