<script setup>
import AppLayout from '@/Layouts/AppLayout.vue'

defineProps({
  logs: Array,
  applicant: Object
})

function isBase64Image(str) {
  return typeof str === 'string' && str.startsWith('data:image');
}

function formatJson(data) {
  try {
    return typeof data === 'string'
      ? JSON.stringify(JSON.parse(data), null, 2)
      : JSON.stringify(data, null, 2)
  } catch {
    return data;
  }
}
</script>

<template>
  <AppLayout :title="`سجل النشاط - ${applicant.name}`">
    <template #header>
      <h2 class="text-xl font-semibold text-gray-800 leading-tight">
        📜 سجل النشاط - {{ applicant.name }}
      </h2>
    </template>

    <div class="max-w-7xl mx-auto p-6">
      <div class="bg-white border shadow rounded-md p-4">
        <table class="w-full text-sm table-auto border-collapse">
          <thead class="bg-gray-100 text-gray-700">
            <tr>
              <th class="p-2 border-b text-start">الوصف</th>
              <th class="p-2 border-b text-start">بواسطة</th>
              <th class="p-2 border-b text-start">التفاصيل</th>
              <th class="p-2 border-b text-start">التاريخ</th>
            </tr>
          </thead>
          <tbody>
            <tr
              v-for="log in logs"
              :key="log.id"
              class="hover:bg-gray-50 border-b align-top"
            >
              <td class="p-2 font-medium text-gray-800">{{ log.description }}</td>
              <td class="p-2 text-gray-700">{{ log.causer }}</td>
              <td class="p-2 font-mono text-xs text-gray-600 whitespace-pre-wrap bg-gray-50 rounded max-w-[400px] overflow-x-auto">
                <template v-if="log.properties.reviewer_signature && isBase64Image(log.properties.reviewer_signature)">
                  <div class="space-y-2">
                    <span class="text-gray-500">التوقيع:</span>
                    <img
                      :src="log.properties.reviewer_signature"
                      alt="توقيع"
                      class="border rounded shadow max-w-xs"
                    />
                    <details>
                      <summary class="cursor-pointer text-blue-600 hover:underline">عرض التفاصيل الأخرى</summary>
                      <pre>{{ formatJson({ ...log.properties, reviewer_signature: '[تم إخفاء الصورة]' }) }}</pre>
                    </details>
                  </div>
                </template>
                <template v-else>
                  <pre>{{ formatJson(log.properties) }}</pre>
                </template>
              </td>
              <td class="p-2 text-gray-500">{{ log.created_at }}</td>
            </tr>
          </tbody>
        </table>

        <div v-if="!logs.length" class="text-gray-500 text-sm mt-4">
          لا يوجد سجلات نشاط متاحة لهذا المستخدم.
        </div>
      </div>
    </div>
  </AppLayout>
</template>