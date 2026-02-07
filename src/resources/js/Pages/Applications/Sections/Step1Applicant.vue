<script setup>
import { ref, watch } from 'vue'

const props = defineProps(['form'])
const emit = defineEmits(['validationStatus'])

const errors = ref({})

// Validation function
const validate = () => {
  const e = {}
  if (!props.form.applicant_name) e.applicant_name = 'الاسم مطلوب'
  if (!props.form.beneficiary_name) e.beneficiary_name = 'اسم المستفيد مطلوب'
  if (!props.form.birth_date) e.birth_date = 'تاريخ الميلاد مطلوب'
  if (!props.form.id_number) e.id_number = 'رقم الهوية مطلوب'
  if (!props.form.id_type) e.id_type = 'نوع الهوية مطلوب'
  if (!props.form.occupation) e.occupation = 'المهنة مطلوبة'
  if (!props.form.address) e.address = 'العنوان مطلوب'
  if (!props.form.phone) e.phone = 'رقم الهاتف مطلوب'

  errors.value = e
  emit('validationStatus', Object.keys(e).length === 0)
}

// Watch the form for real-time validation
watch(() => props.form, validate, { deep: true, immediate: true })
</script>

<template>
  <div class="space-y-6">
    <h2 class="text-2xl font-bold text-gray-800 border-b pb-2">بيانات مقدم الطلب</h2>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">اسم مقدم الطلب</label>
        <input v-model="form.applicant_name" type="text"
          :class="['w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200', errors.applicant_name && 'border-red-500']" />
        <span v-if="errors.applicant_name" class="text-red-500 text-sm">{{ errors.applicant_name }}</span>
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">اسم المستفيد</label>
        <input v-model="form.beneficiary_name" type="text"
          :class="['w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200', errors.beneficiary_name && 'border-red-500']" />
        <span v-if="errors.beneficiary_name" class="text-red-500 text-sm">{{ errors.beneficiary_name }}</span>
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">تاريخ الميلاد</label>
        <input v-model="form.birth_date" type="date"
          :class="['w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200', errors.birth_date && 'border-red-500']" />
        <span v-if="errors.birth_date" class="text-red-500 text-sm">{{ errors.birth_date }}</span>
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">رقم الهوية</label>
        <input v-model="form.id_number" type="text"
          :class="['w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200', errors.id_number && 'border-red-500']" />
        <span v-if="errors.id_number" class="text-red-500 text-sm">{{ errors.id_number }}</span>
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">نوع الهوية</label>
        <select v-model="form.id_type"
          :class="['w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 appearance-none pr-4 bg-[url(\'data:image/svg+xml;utf8,<svg fill=\\\'%23666\\\' height=\\\'24\\\' viewBox=\\\'0 0 24 24\\\' width=\\\'24\\\' xmlns=\\\'http://www.w3.org/2000/svg\\\'><path d=\\\'M7 10l5 5 5-5z\\\'/></svg>\')] bg-no-repeat bg-left bg-[length:1.25rem_1.25rem] bg-[center_left_0.5rem]', errors.id_type && 'border-red-500']">
          <option value="">اختر النوع</option>
          <option value="palestinian">فلسطينية</option>
          <option value="israeli">إسرائيلية</option>
        </select>
        <span v-if="errors.id_type" class="text-red-500 text-sm">{{ errors.id_type }}</span>
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">المهنة</label>
        <input v-model="form.occupation" type="text"
          :class="['w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200', errors.occupation && 'border-red-500']" />
        <span v-if="errors.occupation" class="text-red-500 text-sm">{{ errors.occupation }}</span>
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">مكان السكن</label>
        <input v-model="form.address" type="text"
          :class="['w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200', errors.address && 'border-red-500']" />
        <span v-if="errors.address" class="text-red-500 text-sm">{{ errors.address }}</span>
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">رقم الهاتف</label>
        <input v-model="form.phone" type="text"
          :class="['w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200', errors.phone && 'border-red-500']" />
        <span v-if="errors.phone" class="text-red-500 text-sm">{{ errors.phone }}</span>
      </div>
    </div>
  </div>
</template>