<script setup>
import { reactive } from 'vue'

const { form } = defineProps(['form'])

const newStudent = reactive({
  name: '',
  institution: '',
  level: '',
  tuition: '',
  is_covered: false,
})

function addStudent() {
  if (!newStudent.name) return
  form.students.push({ ...newStudent })
  Object.assign(newStudent, {
    name: '',
    institution: '',
    level: '',
    tuition: '',
    is_covered: false,
  })
}

function removeStudent(i) {
  form.students.splice(i, 1)
}
</script>

<template>
  <div class="space-y-6">
    <h2 class="text-2xl font-bold text-gray-800 border-b pb-2">
      الأبناء في المدارس / الجامعات
    </h2>

    <!-- inputs + “تغطية” toggle + “إضافة” button all in one row -->
    <div class="grid grid-cols-1 md:grid-cols-6 gap-3 items-end">
      <input
        v-model="newStudent.name"
        placeholder="الاسم"
        class="form-input rounded-md border-gray-300 shadow-sm"
      />

      <input
        v-model="newStudent.institution"
        placeholder="اسم المدرسة / الجامعة"
        class="form-input rounded-md border-gray-300 shadow-sm"
      />

      <select
        v-model="newStudent.level"
        class="form-input appearance-none pr-4 rounded-md border-gray-300 shadow-sm
               bg-no-repeat bg-left bg-[length:1.25rem_1.25rem]
               bg-[url('data:image/svg+xml;utf8,<svg fill=\'%23666\' height=\'24\' viewBox=\'0 0 24 24\' width=\'24\' xmlns=\'http://www.w3.org/2000/svg\'><path d=\'M7 10l5 5 5-5z\'/></svg>')]"
      >
        <option disabled value="">اختر المرحلة الدراسية</option>
        <option value="ابتدائي">ابتدائي</option>
        <option value="إعدادي">إعدادي</option>
        <option value="ثانوي">ثانوي</option>
        <option value="جامعي">جامعي</option>
        <option value="دراسات عليا">دراسات عليا</option>
      </select>

      <input
        v-model="newStudent.tuition"
        placeholder="قيمة القسط"
        type="number"
        class="form-input rounded-md border-gray-300 shadow-sm"
      />

      <!-- تغطية toggle button -->
      <button
        type="button"
        @click="newStudent.is_covered = !newStudent.is_covered"
        :class="newStudent.is_covered
          ? 'px-3 py-2 bg-green-100 text-green-800 rounded-md shadow flex items-center justify-center'
          : 'px-3 py-2 bg-gray-100 text-gray-600 rounded-md shadow flex items-center justify-center'"
      >
        <svg
          v-if="newStudent.is_covered"
          class="w-4 h-4 ml-1"
          fill="currentColor"
          viewBox="0 0 20 20"
        >
          <path
            fill-rule="evenodd"
            d="M16.707 5.293a1 1 0 00-1.414 0L7 13.586l-2.293-2.293a1 1 0 00-1.414 1.414l3 3a1 1 0 001.414 0l9-9a1 1 0 000-1.414z"
            clip-rule="evenodd"
          />
        </svg>
        <svg
          v-else
          class="w-4 h-4 ml-1"
          fill="currentColor"
          viewBox="0 0 20 20"
        >
          <path
            fill-rule="evenodd"
            d="M10 8.586l4.95-4.95a1 1 0 111.414 1.414L11.414 10l4.95 4.95a1 1 0 11-1.414 1.414L10 11.414l-4.95 4.95a1 1 0 11-1.414-1.414L8.586 10l-4.95-4.95a1 1 0 011.414-1.414L10 8.586z"
            clip-rule="evenodd"
          />
        </svg>
        {{ newStudent.is_covered ? 'تغطية' : 'تغطية؟' }}
      </button>

      <!-- Add button -->
      <button
        @click="addStudent"
        class="px-4 py-2 bg-green-500 text-white rounded-md shadow hover:bg-blue-700 transition"
      >
        إضافة
      </button>
    </div>

    <!-- styled list of students -->
    <ul class="mt-4 space-y-4 bg-gray-100 p-4 rounded-lg">
      <li
        v-for="(s, i) in form.students"
        :key="i"
        class="flex flex-col sm:flex-row justify-between p-6 bg-white rounded-lg shadow-sm hover:shadow transition"
      >
        <!-- details grid with light separators -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-2 flex-1">
          <div class="flex items-center border-b border-gray-200 pb-2">
            <span class="w-32 font-semibold text-gray-600 text-sm">الاسم:</span>
            <span class="text-gray-800 text-base">{{ s.name }}</span>
          </div>
          <div class="flex items-center border-b border-gray-200 pb-2">
            <span class="w-32 font-semibold text-gray-600 text-sm">المؤسسة:</span>
            <span class="text-gray-800 text-base">{{ s.institution }}</span>
          </div>
          <div class="flex items-center border-b border-gray-200 pb-2">
            <span class="w-32 font-semibold text-gray-600 text-sm">المرحلة:</span>
            <span class="text-gray-800 text-base">{{ s.level }}</span>
          </div>
          <div class="flex items-center border-b border-gray-200 pb-2">
            <span class="w-32 font-semibold text-gray-600 text-sm">القسط:</span>
            <span class="text-gray-800 text-base">{{ s.tuition }} ILS</span>
          </div>
          <div class="flex items-center pt-2 sm:col-span-2">
            <span class="w-32 font-semibold text-gray-600 text-sm">تغطية:</span>
            <span
              :class="[
                'inline-flex items-center px-2 py-1 rounded-full text-sm font-medium',
                s.is_covered ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-600'
              ]"
            >
              {{ s.is_covered ? '✔️' : '✖' }}
              <span class="mr-1">{{ s.is_covered ? 'تغطية' : 'بدون' }}</span>
            </span>
          </div>
        </div>

        <!-- delete button -->
        <button
          @click="removeStudent(i)"
          class="mt-4 sm:mt-0 sm:ml-6 text-red-600 hover:text-red-800 font-medium text-sm"
        >
          حذف
        </button>
      </li>
    </ul>
  </div>
</template>