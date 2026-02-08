<script setup>
import AppLayout from '@/Layouts/AppLayout.vue'
import { ref, computed } from 'vue'
import { useForm } from '@inertiajs/vue3'
import axios from 'axios'

import Step1 from './Sections/Step1Applicant.vue'
import Step2 from './Sections/Step2Family.vue'
import Step3 from './Sections/Step3Students.vue'
import Step4 from './Sections/Step4Married.vue'
import Step5 from './Sections/Step5Housing.vue'
import Step6 from './Sections/Step6Health.vue'
import Step7 from './Sections/Step7Assistance.vue'
import Step8 from './Sections/Step8Review.vue'

const props = defineProps({
  applicant: { type: Object, default: null }
})

// Build initial payload, including any saved documents on edit:
const initial = props.applicant
  ? ({
      id:                props.applicant.id,
      status:            props.applicant.status,
      applicant_name:    props.applicant.applicant_name,
      beneficiary_name:  props.applicant.beneficiary_name,
      birth_date:        props.applicant.birth_date,
      id_number:         props.applicant.id_number,
      id_type:           props.applicant.id_type,
      occupation:        props.applicant.occupation,
      address:           props.applicant.address,
      phone:             props.applicant.phone,
      family_members:    props.applicant.family_members,
      students:          props.applicant.students,
      married_members:   props.applicant.married_members,
      housing_info: {
        housing_type:   props.applicant.housing_info.housing_type,
        has_insurance:  props.applicant.housing_info.has_insurance,
        insurance_type: props.applicant.housing_info.insurance_type,
        has_unrwa_card: props.applicant.housing_info.has_unrwa_card,
        has_car:        props.applicant.housing_info.has_car,
        family_assets:  props.applicant.housing_info.family_assets,
        number_of_workers:            props.applicant.housing_info.number_of_workers,
        monthly_income:               props.applicant.housing_info.monthly_income,
        receives_ministry_assistance: props.applicant.housing_info.receives_ministry_assistance,
        receives_other_assistance:    props.applicant.housing_info.receives_other_assistance,
        association_assistance:       props.applicant.housing_info.association_assistance,
        ministry_assistance_details: props.applicant.housing_info.ministry_assistance_details || '',
        other_assistance_details:    props.applicant.housing_info.other_assistance_details || '',
      },
      health_description: props.applicant.health_description,
      living_description: props.applicant.living_description,
      notes:               props.applicant.notes,
      assistance_request: {
        medical:          props.applicant.assistance_request.medical,
        humanitarian:     props.applicant.assistance_request.humanitarian,
        educational:      props.applicant.assistance_request.educational,
        has_documents:    props.applicant.assistance_request.has_documents,
        surgery_location: props.applicant.assistance_request.surgery_location,
      },
      documents: props.applicant.documents || [],
      deleted_documents: [],
    })
  : {
      applicant_name:   '',
      beneficiary_name: '',
      birth_date:       '',
      id_number:        '',
      id_type:          'palestinian',
      occupation:       '',
      address:          '',
      phone:            '',
      family_members:   [],
      students:         [],
      married_members:  [],
      housing_info: {
        housing_type:   'owned',
        has_insurance:  false,
        insurance_type: '',
        has_unrwa_card: false,
        has_car:        false,
        family_assets:  '',
        number_of_workers:            '',
        monthly_income:               '',
        receives_ministry_assistance: false,
        ministry_assistance_details: '',
        receives_other_assistance:    false,
        other_assistance_details: '',
        association_assistance:       '',
        ministry_assistance_details: '',
        other_assistance_details: '',
      },
      health_description: '',
      living_description: '',
      notes:               '',
      assistance_request: {
        medical:         false,
        humanitarian:    false,
        educational:     false,
        has_documents:   false,
        surgery_location:'',
      },
      documents: [],
    }

const form        = useForm(initial)
const steps       = [Step1, Step2, Step3, Step4, Step5, Step6, Step7, Step8]
const currentStep = ref(1)
const isValid     = ref(false)

// -------------------------
// Upload progress
// -------------------------
const uploadProgress = ref(0)
const isUploading = ref(false)

const isReadOnly = computed(() =>
  ['approved', 'rejected'].includes(props.applicant?.review_status)
)

function advance() {
  if (!isValid.value) {
    return alert('يرجى تعبئة جميع الحقول المطلوبة')
  }
  currentStep.value++
}

function onFileChange(files) {
  form.documents = files
}

async function submit() {
  const fd = new FormData()

  // ✅ Ensure all optional nested keys always exist
  const safeHousing = {
    housing_type: form.housing_info.housing_type || 'owned',
    has_insurance: !!form.housing_info.has_insurance,
    insurance_type: form.housing_info.insurance_type || '',
    has_unrwa_card: !!form.housing_info.has_unrwa_card,
    has_car: !!form.housing_info.has_car,
    family_assets: form.housing_info.family_assets || '',
    number_of_workers: form.housing_info.number_of_workers || 0,
    monthly_income: form.housing_info.monthly_income || 0,
    receives_ministry_assistance: !!form.housing_info.receives_ministry_assistance,
    ministry_assistance_details: form.housing_info.ministry_assistance_details || '',
    receives_other_assistance: !!form.housing_info.receives_other_assistance,
    other_assistance_details: form.housing_info.other_assistance_details || '',
    association_assistance: form.housing_info.association_assistance || '',
  }

  const safeAssistance = {
    medical: !!form.assistance_request.medical,
    humanitarian: !!form.assistance_request.humanitarian,
    educational: !!form.assistance_request.educational,
    has_documents: !!form.assistance_request.has_documents,
    surgery_location: form.assistance_request.surgery_location || '',
  }

  Object.entries(form.data()).forEach(([k, v]) => {
    if (k === 'documents') return
    if (k === 'housing_info') return
    if (k === 'assistance_request') return

    fd.append(k, v ?? '')
  })

  // ✅ Explicit JSON encoding (Laravel-safe)
  fd.append('housing_info', JSON.stringify(safeHousing))
  fd.append('assistance_request', JSON.stringify(safeAssistance))
  fd.append('family_members', JSON.stringify(form.family_members || []))
  fd.append('students', JSON.stringify(form.students || []))
  fd.append('married_members', JSON.stringify(form.married_members || []))
  fd.append('deleted_documents', JSON.stringify(form.deleted_documents || []))

  // ✅ Files
  form.documents
    .filter((f) => f instanceof File)
    .forEach((file) => fd.append('documents[]', file))

  const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')

  isUploading.value = true
  uploadProgress.value = 0

  try {
    if (form.id) {
      fd.append('_method', 'PUT')
      await axios.post(`/applications/${form.id}`, fd, {
        headers: { 'X-CSRF-TOKEN': csrfToken },
        onUploadProgress: (e) => {
          if (e.lengthComputable) {
            uploadProgress.value = Math.round((e.loaded * 100) / e.total)
          }
        }
      })
    } else {
      await axios.post('/applications', fd, {
        headers: { 'X-CSRF-TOKEN': csrfToken },
        onUploadProgress: (e) => {
          if (e.lengthComputable) {
            uploadProgress.value = Math.round((e.loaded * 100) / e.total)
          }
        }
      })
    }

    window.location.href = '/applications'

  } catch (error) {
    console.error(error?.response?.data || error)
    alert('فشل حفظ الطلب — تحقق من الحقول المطلوبة')
  } finally {
    isUploading.value = false
  }
}

async function submitToCommittee() {
  if (!form.id) return

  try {
    await axios.post(`/applications/${form.id}/submit`)
    window.location.href = '/applications'
  } catch (error) {
    console.error('Error submitting to committee:', error)
    alert('فشل إرسال الطلب إلى اللجنة')
  }
}
</script>

<template>
  <AppLayout>

    <div class="max-w-4xl mx-auto p-8 bg-white rounded shadow">
      <!-- progress bar -->
      <div class="mb-4">
        <div class="h-2 bg-gray-200 rounded">
          <div
            class="h-2 bg-blue-500 rounded"
            :style="{ width: `${(currentStep / 8) * 100}%` }"
          />
        </div>
        <p class="text-center text-sm mt-1">خطوة {{ currentStep }} من 8</p>
      </div>

      <!-- dynamic step -->
      <component
        :is="steps[currentStep - 1]"
        v-model:form="form"
        @validationStatus="isValid = $event"
        @fileChange="onFileChange"
        :readonly="isReadOnly.value"
      />

      <!-- navigation -->
      <div class="flex justify-between mt-6">
        <!-- Previous -->
        <button
          v-if="!isReadOnly.value && currentStep > 1"
          @click="currentStep--"
          class="px-4 py-2 bg-gray-300 rounded"
        >
          السابق
        </button>

        <!-- Next -->
        <button
          v-if="!isReadOnly.value && currentStep < 8"
          @click="advance"
          class="px-4 py-2 bg-blue-500 text-white rounded"
        >
          التالي
        </button>

        <!-- Submit -->
        <button
          v-if="!isReadOnly.value && currentStep === 8"
          @click="submit"
          :disabled="isUploading"
          class="px-4 py-2 bg-green-600 text-white rounded disabled:opacity-50"
        >
          {{ isUploading ? 'جاري الرفع...' : '✅ حفظ الطلب' }}
        </button>

        <button
          v-if="!isReadOnly.value && form.id && form.status === 'draft' && currentStep === 8"
          @click="submitToCommittee"
          :disabled="isUploading"
          class="px-4 py-2 bg-blue-700 text-white rounded ml-2 disabled:opacity-50"
        >
        {{ isUploading ? 'جاري الرفع...' : 'حفظ وإرسال إلى اللجنة' }}

        </button>
      </div>
    </div>
  </AppLayout>
</template>
