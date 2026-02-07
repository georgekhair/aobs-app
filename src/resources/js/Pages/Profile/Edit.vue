<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import UpdatePasswordForm from './Partials/UpdatePasswordForm.vue';
import UpdateProfileInformationForm from './Partials/UpdateProfileInformationForm.vue';
import { Head } from '@inertiajs/vue3';

defineProps({
    mustVerifyEmail: Boolean,
    status: String,
});
</script>

<template>
    <Head title="الملف الشخصي" />

    <AppLayout title="الملف الشخصي">
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">👤 الملف الشخصي</h2>
        </template>

        <div class="max-w-7xl mx-auto p-6 space-y-6">
            <div class="bg-white p-4 shadow rounded-md border">
                <UpdateProfileInformationForm
                    :must-verify-email="mustVerifyEmail"
                    :status="status"
                    class="max-w-xl"
                />
            </div>

            <div class="bg-white p-4 shadow rounded-md border">
                <UpdatePasswordForm class="max-w-xl" />
            </div>
        </div>
    </AppLayout>
</template>