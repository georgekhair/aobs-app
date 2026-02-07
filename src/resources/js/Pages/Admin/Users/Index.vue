<script setup>
import AppLayout from '@/Layouts/AppLayout.vue'
import { ref, computed } from 'vue'
import { router } from '@inertiajs/vue3'

const props = defineProps({
    users: { type: Object, required: true },
    roles: { type: Array, default: () => [] },
    permissions: { type: Array, default: () => [] },
    filters: { type: Object, default: () => ({}) },
})

const form = ref({
    name: '',
    email: '',
    password: '',
    confirmPassword: '',
    roles: [],
    permissions: [],
})

const filters = ref({ search: props.filters.search || '' })

const editingUser = ref(null)

const passwordsMatch = computed(() => {
    return form.value.password === form.value.confirmPassword
})

function updateFilters() {
    router.get(route('admin.users.index'), filters.value, {
        preserveState: true,
        replace: true,
    })
}

function editUser(user) {
    editingUser.value = user
    form.value = {
        name: user.name,
        email: user.email,
        password: '',
        confirmPassword: '',
        roles: Array.isArray(user.roles) ? user.roles.map(r => r.name) : [],
        permissions: Array.isArray(user.permissions) ? user.permissions.map(p => p.name) : [],
    }
}

function submit() {
    const payload = { ...form.value, confirmPassword: undefined }

    if (editingUser.value) {
        router.put(route('admin.users.update', editingUser.value.id), payload)
    } else {
        router.post(route('admin.users.store'), payload)
    }

    resetForm()
}

function resetForm() {
    form.value = {
        name: '',
        email: '',
        password: '',
        confirmPassword: '',
        roles: [],
        permissions: []
    }
    editingUser.value = null
}

function deactivate(userId) {
    if (confirm('هل أنت متأكد أنك تريد إلغاء تفعيل هذا المستخدم؟')) {
        router.delete(route('admin.users.destroy', userId))
    }
}
</script>

<template>
    <AppLayout title="إدارة المستخدمين">
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">👥 إدارة المستخدمين</h2>
        </template>

        <div class="max-w-7xl mx-auto p-6 space-y-6">
            <!-- Search -->
            <div class="flex items-center justify-between">
                <input v-model="filters.search" @input="updateFilters" type="text"
                    class="form-input px-3 py-1 text-sm w-64 rounded border-gray-300"
                    placeholder="🔍 البحث عن مستخدم" />
            </div>

            <!-- Form -->
            <form @submit.prevent="submit"
                class="grid grid-cols-1 md:grid-cols-2 gap-4 bg-white p-4 rounded-md shadow border">

                <!-- Left Side -->
                <div class="space-y-2">
                    <h3 class="text-md font-bold mb-2">{{ editingUser ? 'تعديل مستخدم' : 'مستخدم جديد' }}</h3>

                    <input v-model="form.name" type="text" placeholder="الاسم الكامل"
                        class="form-input w-full text-sm" required />

                    <input v-model="form.email" type="email" placeholder="البريد الإلكتروني"
                        class="form-input w-full text-sm" required />

                    <input v-model="form.password" type="password" placeholder="كلمة المرور"
                        class="form-input w-full text-sm" :required="!editingUser" />

                    <input v-model="form.confirmPassword" type="password" placeholder="تأكيد كلمة المرور"
                        class="form-input w-full text-sm"
                        :class="{ 'border-red-500': form.confirmPassword && !passwordsMatch }"
                        :required="!editingUser" />

                    <p v-if="form.confirmPassword && !passwordsMatch" class="text-sm text-red-500">
                        كلمتا المرور غير متطابقتين
                    </p>
                </div>

                <!-- Right Side -->
                <div class="space-y-2">
                    <label class="block text-sm font-medium">الأدوار</label>
                    <select v-model="form.roles" multiple class="form-multiselect w-full text-sm h-24">
                        <option v-for="role in roles" :key="role.id" :value="role.name">
                            {{ role.name }}
                        </option>
                    </select>

                    <label class="block text-sm font-medium">الصلاحيات</label>
                    <select v-model="form.permissions" multiple class="form-multiselect w-full text-sm h-24">
                        <option v-for="perm in permissions" :key="perm.id" :value="perm.name">
                            {{ perm.name }}
                        </option>
                    </select>

                    <div class="flex gap-2 mt-2">
                        <button type="submit"
                            :disabled="!editingUser && form.confirmPassword && !passwordsMatch"
                            :class="[
                                'px-4 py-1 rounded text-sm transition',
                                (!editingUser && form.confirmPassword && !passwordsMatch)
                                    ? 'bg-gray-400 text-white cursor-not-allowed'
                                    : 'bg-blue-600 hover:bg-blue-700 text-white'
                            ]">
                            💾 حفظ
                        </button>

                        <button type="button" @click="resetForm"
                            class="bg-gray-300 hover:bg-gray-400 px-4 py-1 rounded text-sm transition">
                            🔁 إلغاء
                        </button>
                    </div>
                </div>
            </form>

            <!-- User Table -->
            <div class="bg-white p-4 rounded-md shadow border">
                <table class="w-full text-sm text-left">
                    <thead class="bg-gray-100 text-gray-700">
                        <tr>
                            <th class="p-2 border-b">الاسم</th>
                            <th class="p-2 border-b">البريد الإلكتروني</th>
                            <th class="p-2 border-b">الأدوار</th>
                            <th class="p-2 border-b">الصلاحيات</th>
                            <th class="p-2 border-b">الإجراء</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="user in users.data" :key="user.id" class="hover:bg-gray-50">
                            <td class="p-2 border-b">{{ user.name }}</td>
                            <td class="p-2 border-b">{{ user.email }}</td>
                            <td class="p-2 border-b">{{ user.roles?.map(r => r.name).join(', ') }}</td>
                            <td class="p-2 border-b">{{ user.permissions?.map(p => p.name).join(', ') }}</td>
                            <td class="p-2 border-b space-x-2">
                                <button @click="editUser(user)" class="text-blue-600 hover:underline">✏️ تعديل</button>
                                <button @click="deactivate(user.id)" class="text-red-600 hover:underline">🚫 تعطيل</button>
                            </td>
                        </tr>
                    </tbody>
                </table>

                <!-- Pagination -->
                <div class="mt-4 flex justify-center gap-2">
                    <button v-for="link in users.links" :key="link.label + link.url" @click="router.get(link.url)"
                        v-html="link.label"
                        :class="['px-3 py-1 rounded text-sm', { 'bg-blue-600 text-white': link.active, 'text-gray-700': !link.active }]"
                        :disabled="!link.url" />
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<style scoped>
.form-input,
.form-multiselect {
    border: 1px solid #ccc;
    padding: 0.4rem;
    border-radius: 4px;
}
.border-red-500 {
    border-color: #f56565;
}
</style>