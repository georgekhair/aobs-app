<script setup>
defineProps(['form'])
</script>

<template>
  <div class="space-y-6">
    <h2 class="text-2xl font-bold text-gray-800 border-b pb-2">الوضع الصحي والمعيشي</h2>

    <!-- Group wrapper -->
    <div class="bg-gray-100 p-4 rounded-lg space-y-4">

      <!-- شرح عن الوضع الصحي -->
      <div class="bg-white p-4 rounded-lg shadow">
        <label class="block text-sm font-medium text-gray-700 mb-2">شرح عن الوضع الصحي</label>
        <textarea
          v-model="form.health_description"
          rows="4"
          class="form-input w-full rounded-md border-gray-300 shadow-sm
                 focus:border-blue-500 focus:ring focus:ring-blue-200"
          placeholder="اكتب هنا تفاصيل الحالة الصحية..."
        ></textarea>
      </div>

      <!-- شرح عن الوضع المعيشي -->
      <div class="bg-white p-4 rounded-lg shadow">
        <label class="block text-sm font-medium text-gray-700 mb-2">شرح عن الوضع المعيشي</label>
        <textarea
          v-model="form.living_description"
          rows="4"
          class="form-input w-full rounded-md border-gray-300 shadow-sm
                 focus:border-blue-500 focus:ring focus:ring-blue-200"
          placeholder="اكتب هنا تفاصيل الوضع المعيشي..."
        ></textarea>
      </div>

    </div>
  </div>
</template>