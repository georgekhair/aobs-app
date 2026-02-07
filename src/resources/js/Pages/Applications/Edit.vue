<script setup>
import AppLayout from '@/Layouts/AppLayout.vue'
import { useForm } from '@inertiajs/vue3'
import { ref, computed } from 'vue'

import Step1Applicant from './Sections/Step1Applicant.vue'
import Step2Family    from './Sections/Step2Family.vue'
import Step3Students  from './Sections/Step3Students.vue'
import Step4Married   from './Sections/Step4Married.vue'
import Step5Housing   from './Sections/Step5Housing.vue'
import Step6Health    from './Sections/Step6Health.vue'
import Step7Assistance from './Sections/Step7Assistance.vue'
import Step8Review    from './Sections/Step8Review.vue'

const props = defineProps({
  applicant: { type: Object, default: () => ({}) },
})

// which step we’re on
const currentStep = ref(1)

// pick the correct section component
const currentComponent = computed(() => [
  Step1Applicant,
  Step2Family,
  Step3Students,
  Step4Married,
  Step5Housing,
  Step6Health,
  Step7Assistance,
  Step8Review,
][currentStep.value - 1])

// build/use our Inertia form
const form = useForm({
  id:                props.applicant.id || null,
  applicant_name:    props.applicant.applicant_name || '',
  beneficiary_name:  props.applicant.beneficiary_name || '',
  birth_date:        props.applicant.birth_date || '',
  id_number:         props.applicant.id_number || '',
  id_type:           props.applicant.id_type || 'palestinian',
  occupation:        props.applicant.occupation || '',
  address:           props.applicant.address || '',
  phone:             props.applicant.phone || '',
  family_members:    props.applicant.family_members || [],
  students:          props.applicant.students || [],
  married_members:   props.applicant.married_members || [],
  housing_info: {
    housing_type: props.applicant.housing_info?.housing_type ?? 'owned',
    has_insurance: props.applicant.housing_info?.has_insurance ?? false,
    insurance_type: props.applicant.housing_info?.insurance_type ?? '',
    has_unrwa_card: props.applicant.housing_info?.has_unrwa_card ?? false,
    has_car: props.applicant.housing_info?.has_car ?? false,
    family_assets: props.applicant.housing_info?.family_assets ?? '',
    number_of_workers: props.applicant.housing_info?.number_of_workers ?? 0,
    monthly_income: props.applicant.housing_info?.monthly_income ?? 0,
    receives_ministry_assistance: props.applicant.housing_info?.receives_ministry_assistance ?? false,
    ministry_assistance_details: props.applicant.housing_info?.ministry_assistance_details ?? '',
    receives_other_assistance: props.applicant.housing_info?.receives_other_assistance ?? false,
    other_assistance_details: props.applicant.housing_info?.other_assistance_details ?? '',
    association_assistance: props.applicant.housing_info?.association_assistance ?? '',
  },
  health_description:    props.applicant.health_and_living?.health_description || '',
  living_description:    props.applicant.health_and_living?.living_description || '',
  assistance_request:    props.applicant.assistance_request || {
    medical: false,
    humanitarian: false,
    educational: false,
    has_documents: false,
    surgery_location: '',
  },
  documents: [],
})

// step navigation
const nextStep = () => {
  if (currentStep.value < 8) currentStep.value++
}
const prevStep = () => {
  if (currentStep.value > 1) currentStep.value--
}

// final submit
const submit = () => {
  form.put(route('applications.update', form.id), {
    onSuccess: () => { currentStep.value = 1 },
  })
}

</script>

<template>
  <AppLayout>
    <div class="max-w-5xl mx-auto bg-white rounded-xl p-8 shadow mt-8" dir="rtl">
      <!-- Progress Bar -->
      <div class="mb-8">
        <div class="w-full bg-gray-200 rounded-full h-2.5">
          <div
            class="bg-blue-500 h-2.5 rounded-full transition-all duration-300"
            :style="{ width: `${(currentStep / 8) * 100}%` }"
          ></div>
        </div>
        <p class="mt-2 text-sm text-gray-600 text-center">
          الخطوة {{ currentStep }} من 8
        </p>
      </div>

      <!-- current form section -->
      <component :is="currentComponent" v-model:form="form" />

      <!-- navigation -->
      <div
        :class="[
          'flex mt-6',
          currentStep === 1 ? 'justify-end' : 'justify-between'
        ]"
      >
        <button
          v-if="currentStep > 1"
          @click="prevStep"
          class="px-4 py-2 bg-gray-300 rounded"
        >
          السابق
        </button>

        <button
          v-if="currentStep < 8"
          @click="nextStep"
          class="px-4 py-2 bg-blue-500 text-white rounded"
        >
          التالي
        </button>

        <button
          v-if="currentStep === 8"
          @click="submit"
          class="px-4 py-2 bg-green-600 text-white rounded"
        >
          ✅ إرسال الطلب
        </button>
        <PrimaryButton @click="submitToCommittee" v-if="canSubmit && form.status === 'draft'">
        إرسال إلى اللجنة
      </PrimaryButton>
      </div>
    </div>
  </AppLayout>
</template>
