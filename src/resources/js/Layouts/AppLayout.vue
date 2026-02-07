<script setup>
import { Link, router } from '@inertiajs/vue3'
import { ref } from 'vue'
import { onClickOutside } from '@vueuse/core'

const adminMenuOpen = ref(false)
const userMenuOpen = ref(false)
const helpMenuOpen = ref(false)

const adminMenuRef = ref(null)
const userMenuRef = ref(null)
const helpMenuRef = ref(null)

onClickOutside(adminMenuRef, () => adminMenuOpen.value = false)
onClickOutside(userMenuRef, () => userMenuOpen.value = false)
onClickOutside(helpMenuRef, () => helpMenuOpen.value = false)

function logout() {
  router.post(route('logout'))
}
</script>

<template>
  <div class="flex flex-col min-h-0 bg-gray-50 font-sans">
    <!-- Header -->
    <header class="bg-white shadow border-b">
      <div class="max-w-7xl mx-auto px-4 py-4 flex flex-col md:flex-row items-center justify-between gap-4">
        <!-- Logo + Title -->
        <div class="flex items-center space-x-3 rtl:space-x-reverse">
          <img src="/logo-wide.svg" alt="Logo" class="h-10 w-auto" />
          <span class="text-xl font-semibold text-gray-800 whitespace-nowrap">جمعية الإحسان الخيرية</span>
        </div>

        <!-- Menu -->
        <nav class="flex flex-wrap gap-4 text-sm font-medium text-gray-700 items-center">
          <Link href="/" class="nav-link">🏠 الرئيسية</Link>
          <!-- Help Dropdown -->
          <div class="relative" ref="helpMenuRef">
            <button @click="helpMenuOpen = !helpMenuOpen" class="nav-link inline-flex items-center gap-1">
              📝 طلب مساعدة
              <svg class="w-4 h-4 transition-transform" :class="{ 'rotate-180': helpMenuOpen }" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
              </svg>
            </button>

            <div
              v-show="helpMenuOpen"
              class="absolute right-0 z-10 mt-2 w-44 bg-white border rounded-md shadow-lg transition-all duration-200"
            >
              <Link href="/applications/create" class="dropdown-link" @click="helpMenuOpen = false">➕ طلب جديد</Link>
              <Link href="/applications" class="dropdown-link" @click="helpMenuOpen = false">📄 كل الطلبات</Link>
            </div>
          </div>
          <Link href="/dashboard" class="nav-link">📊 لوحة التحكم</Link>

          <!-- Admin Dropdown -->
          <div v-if="$page.props.auth.user?.roles.includes('admin')" class="relative" ref="adminMenuRef">
            <button @click="adminMenuOpen = !adminMenuOpen" class="nav-link inline-flex items-center gap-1">
              ⚙️ أدوات الإدارة
              <svg class="w-4 h-4 transition-transform" :class="{ 'rotate-180': adminMenuOpen }" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
              </svg>
            </button>

            <div
              v-show="adminMenuOpen"
              class="absolute right-0 z-10 mt-2 w-44 bg-white border rounded-md shadow-lg transition-all duration-200"
            >
              <Link href="/admin/users" class="dropdown-link" @click="adminMenuOpen = false">👥 إدارة المستخدمين</Link>
              <Link href="/activity-log" class="dropdown-link" @click="adminMenuOpen = false">📜 سجل النشاط</Link>
            </div>
          </div>

          <!-- Profile / Logout Dropdown -->
          <div v-if="$page.props.auth.user" class="relative" ref="userMenuRef">
            <button @click="userMenuOpen = !userMenuOpen" class="nav-link inline-flex items-center gap-1">
              👤 {{ $page.props.auth.user.name }}
              <svg class="w-4 h-4 transition-transform" :class="{ 'rotate-180': userMenuOpen }" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
              </svg>
            </button>

            <div
              v-show="userMenuOpen"
              class="absolute right-0 z-10 mt-2 w-44 bg-white border rounded-md shadow-lg transition-all duration-200"
            >
              <Link href="/profile" class="dropdown-link" @click="userMenuOpen = false">👤 الملف الشخصي</Link>
              <button @click="logout" class="dropdown-link text-left w-full">🚪 تسجيل الخروج</button>
            </div>
          </div>
        </nav>
      </div>
    </header>

    <!-- Main Content -->
    <main class="flex-grow max-w-7xl w-full mx-auto p-6">
      <slot />
    </main>
  </div>
</template>

<style scoped>
.nav-link {
  padding: 0.5rem 0.75rem;
  border-radius: 6px;
  transition: background 0.2s, color 0.2s;
  display: flex;
  align-items: center;
  gap: 0.5rem;
}
.nav-link:hover {
  background-color: #f3f4f6;
  color: #2563eb;
}

.dropdown-link {
  display: block;
  width: 100%;
  padding: 0.5rem 1rem;
  color: #374151;
  font-size: 0.875rem;
  transition: background 0.2s, color 0.2s;
  text-align: start;
}
.dropdown-link:hover {
  background-color: #f9fafb;
  color: #1d4ed8;
}
</style>