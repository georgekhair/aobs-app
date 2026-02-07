<script setup>
import { ref, onMounted } from 'vue'

const props = defineProps(['form'])
const form = props.form

const fileError = ref('')

// on edit, if there are already docs, flip the toggle on
onMounted(() => {
  if (Array.isArray(form.documents) && form.documents.length) {
    form.assistance_request.has_documents = true
  }
})
// Ensure only one assistance type can be active at a time
function selectType(type) {
  form.assistance_request.medical = type === 'medical'
  form.assistance_request.humanitarian = type === 'humanitarian'
  form.assistance_request.educational = type === 'educational'
}
function handleFiles(event) {
  const picked = Array.from(event.target.files)
  if (!picked.length) {
    fileError.value = 'يرجى رفع المستندات المطلوبة.'
    form.documents = []
  } else {
    fileError.value = ''
    // merge new picks with any existing ones
    form.documents = [...(form.documents || []), ...picked]
  }
}
</script>

<template>
  <div class="space-y-6">
    <h2 class="text-2xl font-bold text-gray-800 border-b pb-2">نوع المساعدة المطلوبة</h2>

    <div class="bg-gray-100 p-4 rounded-lg space-y-4">
      <div class="bg-white p-4 rounded-lg shadow space-y-4">

        <!-- toggle buttons -->
        <div class="flex flex-wrap gap-3">
          <button
            type="button"
            @click="selectType('medical')"
            :class="form.assistance_request.medical
              ? 'px-4 py-2 bg-green-500 text-white rounded-md shadow'
              : 'px-4 py-2 bg-gray-200 text-gray-700 rounded-md shadow'"
          >
            {{ form.assistance_request.medical ? '✔️ طبية' : 'طبية' }}
          </button>

          <button
            type="button"
            @click="selectType('humanitarian')"
            :class="form.assistance_request.humanitarian
              ? 'px-4 py-2 bg-green-500 text-white rounded-md shadow'
              : 'px-4 py-2 bg-gray-200 text-gray-700 rounded-md shadow'"
          >
            {{ form.assistance_request.humanitarian ? '✔️ إنسانية' : 'إنسانية' }}
          </button>

          <button
            type="button"
            @click="selectType('educational')"
            :class="form.assistance_request.educational
              ? 'px-4 py-2 bg-green-500 text-white rounded-md shadow'
              : 'px-4 py-2 bg-gray-200 text-gray-700 rounded-md shadow'"
          >
            {{ form.assistance_request.educational ? '✔️ دراسية' : 'دراسية' }}
          </button>
        </div>

        <!-- surgery location -->
        <div v-if="form.assistance_request.medical" class="space-y-2">
          <label class="block text-sm font-medium text-gray-700">أين ستُجرى العملية؟</label>
          <input
            v-model="form.assistance_request.surgery_location"
            type="text"
            placeholder="اسم المستشفى أو المركز الطبي"
            class="form-input w-full rounded-md border-gray-300 shadow-sm
                   focus:border-blue-500 focus:ring focus:ring-blue-200"
          />
        </div>

        <!-- medical reports toggle -->
        <!-- reports toggle and uploader (now available for all types) -->
<div class="space-y-2">
  <button
    type="button"
    @click="form.assistance_request.has_documents = !form.assistance_request.has_documents"
    :class="form.assistance_request.has_documents
      ? 'px-4 py-2 bg-green-500 text-white rounded-md shadow'
      : 'px-4 py-2 bg-gray-200 text-gray-700 rounded-md shadow'"
  >
    {{ form.assistance_request.has_documents ? '✔️ مستندات داعمة' : 'هل توجد مستندات داعمة؟' }}
  </button>

  <div v-if="form.assistance_request.has_documents" class="space-y-2">
    <label class="block text-sm font-medium text-gray-700">ارفع المستندات:</label>
    <input
      type="file"
      multiple
      @change="handleFiles"
      accept=".pdf,.jpg,.jpeg,.png"
      class="form-input w-full rounded-md border-gray-300 shadow-sm
             focus:border-blue-500 focus:ring focus:ring-blue-200"
    />
    <p v-if="fileError" class="text-red-500 text-sm">{{ fileError }}</p>

    <!-- preview both old & new -->
    <ul class="mt-2 list-disc list-inside text-sm text-gray-700">
      <li v-for="(file, idx) in form.documents" :key="idx" class="flex items-center gap-2">
        <template v-if="file.download_url">
          <a :href="file.download_url" target="_blank" class="text-blue-600 hover:underline">
            📎 {{ file.name }}
          </a>
        </template>
        <template v-else>
          📎 {{ file.name }}
        </template>
      </li>
    </ul>
  </div>
</div>

      </div>
    </div>
  </div>
</template>