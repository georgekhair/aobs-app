<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { ref, computed } from 'vue';

const props = defineProps({
  logs: Array
});

const logs = props.logs;

const search = ref('');
const currentPage = ref(1);
const perPage = 10;

// Filter logs based on search
const filteredLogs = computed(() => {
  if (!search.value) return logs;

  return logs.filter(log =>
    [
      log.description,
      log.causer,
      log.subject_type,
      log.subject_id,
      log.created_at,
      JSON.stringify(log.properties) // ✅ Search inside التفاصيل
    ]
      .some(field =>
        String(field || '')
          .toLowerCase()
          .includes(search.value.toLowerCase())
      )
  );
});

// Paginate filtered logs
const totalPages = computed(() => Math.ceil(filteredLogs.value.length / perPage));

const paginatedLogs = computed(() => {
  const start = (currentPage.value - 1) * perPage;
  return filteredLogs.value.slice(start, start + perPage);
});

function goToPage(page) {
  if (page >= 1 && page <= totalPages.value) {
    currentPage.value = page;
  }
}

function formatJson(data) {
  try {
    return typeof data === 'string'
      ? JSON.stringify(JSON.parse(data), null, 2)
      : JSON.stringify(data, null, 2);
  } catch {
    return data;
  }
}

function downloadCSV() {
  const headers = ['ID', 'الوصف', 'المستخدم', 'الموضوع', 'التفاصيل', 'التاريخ'];
  const rows = filteredLogs.value.map(log => [
    log.id,
    log.description,
    log.causer,
    `${log.subject_type} #${log.subject_id ?? ''}`,
    JSON.stringify(log.properties),
    log.created_at,
  ]);

  const csvContent = [headers, ...rows]
    .map(row => row.map(cell => `"${String(cell).replace(/"/g, '""')}"`).join(','))
    .join('\n');

  const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
  const link = document.createElement('a');
  link.href = URL.createObjectURL(blob);
  link.setAttribute('download', 'activity_log.csv');
  link.click();
}
</script>

<template>
  <AppLayout title="سجل النشاط">
    <template #header>
      <h2 class="text-xl font-semibold text-gray-800 leading-tight">📜 سجل النشاط</h2>
    </template>

    <div class="max-w-7xl mx-auto p-6 space-y-4">
      <!-- Filter + Export -->
      <div class="flex flex-col md:flex-row justify-between gap-4">
        <input
          type="text"
          v-model="search"
          placeholder="🔍 ابحث في السجل..."
          class="border border-gray-300 rounded px-4 py-2 text-sm w-full md:w-1/3"
        />
        <button
          @click="downloadCSV"
          class="bg-blue-600 text-white px-4 py-2 rounded text-sm hover:bg-blue-700"
        >
          ⬇️ تصدير كـ CSV
        </button>
      </div>

      <!-- Table -->
      <div class="bg-white border shadow rounded-md p-4 overflow-x-auto">
        <table class="w-full text-sm table-auto border-collapse">
          <thead class="bg-gray-100 text-gray-700">
            <tr>
              <th class="p-2 border-b text-start">#</th>
              <th class="p-2 border-b text-start">الوصف</th>
              <th class="p-2 border-b text-start">بواسطة</th>
              <th class="p-2 border-b text-start">الموضوع</th>
              <th class="p-2 border-b text-start">التفاصيل</th>
              <th class="p-2 border-b text-start">التاريخ</th>
            </tr>
          </thead>
          <tbody>
            <tr
              v-for="log in paginatedLogs"
              :key="log.id"
              class="hover:bg-gray-50 border-b align-top"
            >
              <td class="p-2">{{ log.id }}</td>
              <td class="p-2 font-medium text-gray-800">{{ log.description }}</td>
              <td class="p-2 text-gray-700">{{ log.causer }}</td>
              <td class="p-2">{{ log.subject_type }} #{{ log.subject_id }}</td>
              <td class="p-2 font-mono text-xs text-gray-600 whitespace-pre-wrap bg-gray-50 rounded">
                <pre>{{ formatJson(log.properties) }}</pre>
              </td>
              <td class="p-2 text-gray-500">{{ log.created_at }}</td>
            </tr>
          </tbody>
        </table>

        <div v-if="!filteredLogs.length" class="text-gray-500 text-sm mt-4">
          لا يوجد سجلات مطابقة لبحثك.
        </div>
      </div>

      <!-- Pagination -->
<div class="flex justify-between items-center mt-6 flex-wrap gap-2 text-sm text-gray-600">
  <div>
    عرض {{ (currentPage - 1) * perPage + 1 }} إلى
    {{ Math.min(currentPage * perPage, filteredLogs.length) }} من
    {{ filteredLogs.length }} سجل
  </div>

  <div class="flex items-center gap-1">
    <!-- First -->
    <button
      class="px-3 py-1 border rounded hover:bg-gray-100"
      @click="goToPage(1)"
      :disabled="currentPage === 1"
    >
      الأولى
    </button>

    <!-- Previous -->
    <button
      class="px-3 py-1 border rounded hover:bg-gray-100"
      @click="goToPage(currentPage - 1)"
      :disabled="currentPage === 1"
    >
      السابق
    </button>

    <!-- Page Indicator -->
    <span class="px-3 py-1 text-gray-700">
      الصفحة {{ currentPage }} من {{ totalPages }}
    </span>

    <!-- Next -->
    <button
      class="px-3 py-1 border rounded hover:bg-gray-100"
      @click="goToPage(currentPage + 1)"
      :disabled="currentPage === totalPages"
    >
      التالي
    </button>

    <!-- Last -->
    <button
      class="px-3 py-1 border rounded hover:bg-gray-100"
      @click="goToPage(totalPages)"
      :disabled="currentPage === totalPages"
    >
      الأخيرة
    </button>
  </div>
</div>
    </div>
  </AppLayout>
</template>