<script setup>
import { ref } from 'vue'
const { form } = defineProps(['form'])

const newMarried = ref({
  name: '',
  relationship: '',
  age: '',
  marital_status: '',
  occupation: ''
})

function addMarried() {
  if (!newMarried.value.name) return
  form.married_members.push({ ...newMarried.value })
  newMarried.value = {
    name: '',
    relationship: '',
    age: '',
    marital_status: '',
    occupation: ''
  }
}

function removeMarried(i) {
  form.married_members.splice(i, 1)
}
</script>

<template>
  <div class="space-y-6">
    <h2 class="text-2xl font-bold text-gray-800 border-b pb-2">
      أفراد الأسرة المتزوجون
    </h2>

    <!-- input row -->
    <div class="grid grid-cols-1 md:grid-cols-6 gap-4 items-end">
      <input
        v-model="newMarried.name"
        placeholder="الاسم"
        class="form-input rounded-md border-gray-300 shadow-sm"
      />

      <select
        v-model="newMarried.relationship"
        class="form-input appearance-none pr-4 rounded-md border-gray-300 shadow-sm
               bg-no-repeat bg-left bg-[length:1.25rem_1.25rem]
               bg-[url('data:image/svg+xml;utf8,<svg fill=\'%23666\' height=\'24\' viewBox=\'0 0 24 24\' width=\'24\' xmlns=\'http://www.w3.org/2000/svg\'><path d=\'M7 10l5 5 5-5z\'/></svg>')]"
      >
        <option disabled value="">صلة القرابة</option>
        <option>أب</option>
        <option>أم</option>
        <option>ابن</option>
        <option>ابنة</option>
        <option>زوج</option>
        <option>زوجة</option>
        <option>أخ</option>
        <option>أخت</option>
        <option>جد</option>
        <option>جدة</option>
        <option>أخرى</option>
      </select>

      <input
        v-model="newMarried.age"
        type="number"
        placeholder="العمر"
        class="form-input rounded-md border-gray-300 shadow-sm"
      />

      <select
        v-model="newMarried.marital_status"
        class="form-input appearance-none pr-4 rounded-md border-gray-300 shadow-sm
               bg-no-repeat bg-left bg-[length:1.25rem_1.25rem]
               bg-[url('data:image/svg+xml;utf8,<svg fill=\'%23666\' height=\'24\' viewBox=\'0 0 24 24\' width=\'24\' xmlns=\'http://www.w3.org/2000/svg\'><path d=\'M7 10l5 5 5-5z\'/></svg>')]"
      >
        <option disabled value="">الحالة الاجتماعية</option>
        <option>أعزب</option>
        <option>متزوج</option>
        <option>مطلق</option>
        <option>أرمل</option>
      </select>

      <input
        v-model="newMarried.occupation"
        placeholder="المهنة"
        class="form-input rounded-md border-gray-300 shadow-sm"
      />

      <!-- Add button -->
      <button
        @click="addMarried"
        class="px-4 py-2 bg-green-500 text-white rounded-md shadow hover:bg-blue-700 transition"
      >
        إضافة
      </button>
    </div>

    <!-- list of married members -->
    <ul class="mt-6 space-y-4 bg-gray-100 p-4 rounded-lg">
      <li
        v-for="(m, i) in form.married_members"
        :key="i"
        class="flex flex-col sm:flex-row justify-between p-6 bg-white rounded-lg shadow-sm hover:shadow transition"
      >
        <!-- details grid with separators -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 divide-y divide-gray-200 flex-1">
          <div class="py-2 flex">
            <span class="w-32 font-semibold text-gray-600 text-sm">الاسم:</span>
            <span class="text-gray-800 text-base">{{ m.name }}</span>
          </div>
          <div class="py-2 flex">
            <span class="w-32 font-semibold text-gray-600 text-sm">صلة القرابة:</span>
            <span class="text-gray-800 text-base">{{ m.relationship }}</span>
          </div>
          <div class="py-2 flex">
            <span class="w-32 font-semibold text-gray-600 text-sm">العمر:</span>
            <span class="text-gray-800 text-base">{{ m.age }}</span>
          </div>
          <div class="py-2 flex">
            <span class="w-32 font-semibold text-gray-600 text-sm">الحالة الاجتماعية:</span>
            <span class="text-gray-800 text-base">{{ m.marital_status }}</span>
          </div>
          <div class="py-2 flex sm:col-span-2">
            <span class="w-32 font-semibold text-gray-600 text-sm">المهنة:</span>
            <span class="text-gray-800 text-base">{{ m.occupation }}</span>
          </div>
        </div>

        <!-- remove button -->
        <button
          @click="removeMarried(i)"
          class="mt-4 sm:mt-0 sm:ml-6 text-red-600 hover:text-red-800 font-medium text-sm"
        >
          حذف
        </button>
      </li>
    </ul>
  </div>
</template>