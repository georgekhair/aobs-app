<script setup>
import { Link } from '@inertiajs/vue3'
</script>

<template>
  <div class="min-h-screen bg-white font-sans rtl">
    <!-- Hero Section -->
    <section class="bg-gradient-to-b from-white to-gray-50 py-20 border-b border-gray-200">
      <div class="max-w-7xl mx-auto px-6 text-center">
        <!-- Logo and Titles -->
        <div class="flex flex-col items-center gap-3 mb-8">
          <img src="/logo-wide.svg" alt="Logo" class="h-24 w-auto" />
          <h1 class="text-4xl font-bold text-gray-800">مرحباً بكم في جمعية الإحسان الخيرية</h1>
          <p class="text-lg text-gray-600 max-w-2xl">
            نسعى لخدمة المجتمع من خلال تقديم الدعم والمساعدة للعائلات المحتاجة.
          </p>
        </div>

        <!-- Action Buttons -->
        <div class="flex flex-wrap justify-center gap-4 mt-6">
          <Link
            href="/applications/create"
            class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold py-3 px-5 rounded shadow transition"
          >
            📝 تقديم طلب مساعدة
          </Link>
          <Link
            href="/dashboard"
            class="inline-flex items-center gap-2 bg-gray-200 hover:bg-gray-300 text-gray-800 text-sm font-semibold py-3 px-5 rounded shadow transition"
          >
            📊 لوحة التحكم
          </Link>
        </div>
      </div>
    </section>

    <!-- Features Section -->
    <section class="py-16 bg-gray-50">
      <div class="max-w-6xl mx-auto px-6 grid grid-cols-1 md:grid-cols-3 gap-8 text-center">
        <div class="bg-white p-6 rounded-lg shadow hover:shadow-md transition">
          <div class="text-4xl mb-3">🤝</div>
          <h3 class="text-lg font-bold text-blue-700 mb-2">المساعدة الإنسانية</h3>
          <p class="text-sm text-gray-600 leading-relaxed">
            توفير الدعم المالي والخدمات الأساسية للأسر المحتاجة.
          </p>
        </div>
        <div class="bg-white p-6 rounded-lg shadow hover:shadow-md transition">
          <div class="text-4xl mb-3">📋</div>
          <h3 class="text-lg font-bold text-blue-700 mb-2">طلبات شفافة</h3>
          <p class="text-sm text-gray-600 leading-relaxed">
            نظام إلكتروني لمتابعة حالة الطلبات والتأكد من الشفافية.
          </p>
        </div>
        <div class="bg-white p-6 rounded-lg shadow hover:shadow-md transition">
          <div class="text-4xl mb-3">👨‍👩‍👧‍👦</div>
          <h3 class="text-lg font-bold text-blue-700 mb-2">مجتمع متكاتف</h3>
          <p class="text-sm text-gray-600 leading-relaxed">
            نعمل معًا من أجل مستقبل أفضل لأفراد مجتمعنا.
          </p>
        </div>
      </div>
    </section>
  </div>
</template>

<style scoped>
.rtl {
  direction: rtl;
}
</style>