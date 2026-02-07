<script setup>
import { useForm } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'
import SignaturePad from 'vue3-signature'
import { computed, ref } from 'vue'

const props = defineProps({
    applicant: Object,
    auth: Object
})

const signatureRef = ref(null)

const isReviewer = computed(() => {
    return props.auth?.user?.roles?.includes('admin') || props.auth?.user?.roles?.includes('committee')
})

const form = useForm({
    review_status: props.applicant.review_status || '',
    review_notes: props.applicant.review_notes || '',
    review_to_pay_amount: props.applicant.review_to_pay_amount || '',
    reviewer_signature: props.applicant.reviewer_signature || '',
    session_number: props.applicant.session_number || '',
})

const submit = () => {
  form.clearErrors()

  // Validate review status
  if (!form.review_status) {
    form.setError('review_status', 'يرجى اختيار حالة المراجعة.')
  }
  if (form.review_status === 'approved' && !form.session_number.trim()) {
    form.setError('session_number', 'يرجى إدخال رقم الجلسة.');
    }
  // Validate review notes
  if (!form.review_notes || !form.review_notes.trim()) {
    form.setError('review_notes', 'يرجى إدخال ملاحظات المراجعة.')
  }

  // Validate signature only if approved
  if (form.review_status === 'approved') {
    if (!signatureRef.value || signatureRef.value.isEmpty()) {
      form.setError('reviewer_signature', 'يرجى توقيع المراجعة قبل الحفظ.')
    }
  }

  // Prevent submission if any validation fails
  if (form.hasErrors) return

  // Capture signature if available
  if (signatureRef.value) {
    form.reviewer_signature = signatureRef.value.save()
  }

  form.post(route('applications.review.submit', props.applicant.id))
}

const clearSignature = () => {
    if (signatureRef.value) {
        signatureRef.value.clear()
    }
    form.reviewer_signature = ''
}
</script>

<template>
    <AppLayout>
        <template #header>
            <h2 class="text-xl font-semibold text-gray-800 leading-tight">🧐 مراجعة الطلب</h2>
        </template>

        <div class="max-w-4xl mx-auto py-10 px-6">
            <div v-if="isReviewer">
                <form @submit.prevent="submit"
                    class="bg-white p-8 rounded-xl shadow-md space-y-6 border border-gray-200">
                    <!-- Review Status -->
                    <!-- Review Status -->
                    <div class="bg-white p-4 rounded-lg shadow">
                        <h4 class="text-xl font-semibold text-blue-600 mb-4">🔘 حالة المراجعة</h4>

                        <div class="flex flex-col sm:flex-row gap-3">
                            <button type="button" @click="form.review_status = 'approved'" :class="form.review_status === 'approved'
                                ? 'px-4 py-2 bg-green-500 text-white rounded-md shadow'
                                : 'px-4 py-2 bg-gray-200 text-gray-700 rounded-md shadow'">
                                ✔️ موافق
                            </button>

                            <button type="button" @click="form.review_status = 'rejected'" :class="form.review_status === 'rejected'
                                ? 'px-4 py-2 bg-red-500 text-white rounded-md shadow'
                                : 'px-4 py-2 bg-gray-200 text-gray-700 rounded-md shadow'">
                                ❌ مرفوض
                            </button>

                            <button type="button" @click="form.review_status = 'pending'" :class="form.review_status === 'pending'
                                ? 'px-4 py-2 bg-yellow-500 text-white rounded-md shadow'
                                : 'px-4 py-2 bg-gray-200 text-gray-700 rounded-md shadow'">
                                ⏳ قيد الانتظار
                            </button>
                        </div>
                        <p v-if="form.errors.review_status" class="text-red-600 text-sm mt-2">{{
                            form.errors.review_status }}
                        </p>
                    </div>
                    <!-- Applicant Summary -->
                    <!-- Applicant Summary -->
                    <div class="bg-gray-50 border border-gray-200 rounded-lg p-6 shadow mb-6">
                        <h3 class="text-xl font-semibold text-blue-600 mb-4">👤 ملخص الطلب</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm text-gray-700">
                            <div><strong>📛 اسم مقدم الطلب:</strong> {{ applicant.applicant_name }}</div>
                            <div><strong>👥 المستفيد:</strong> {{ applicant.beneficiary_name }}</div>
                            <div><strong>📅 تاريخ الميلاد:</strong> {{ applicant.birth_date }}</div>
                            <div><strong>🆔 رقم الهوية:</strong> {{ applicant.id_number }}</div>
                            <div><strong>📞 رقم الهاتف:</strong> {{ applicant.phone }}</div>
                            <div><strong>📍 العنوان:</strong> {{ applicant.address }}</div>


                        </div>

                    </div>
                    <section class="bg-white shadow rounded p-6 border border-gray-200 space-y-4 avoid-break">
                        <h3 class="text-xl font-semibold text-blue-600 mb-4">🤝 المساعدة المطلوبة</h3>
                        <ul class="list-disc list-inside space-y-1">
                            <li v-if="applicant.assistance_request?.medical">💊 طبية</li>
                            <li v-if="applicant.assistance_request?.humanitarian">🧺 إنسانية</li>
                            <li v-if="applicant.assistance_request?.educational">📚 تعليمية</li>
                            <li
                                v-if="applicant.assistance_request?.medical && applicant.assistance_request?.surgery_location">
                                🏥 <strong>مكان العملية:</strong> {{ applicant.assistance_request.surgery_location }}
                            </li>
                        </ul>
                    </section>
                    <!-- Session Number -->
                    <div class="bg-white p-4 rounded-lg shadow">
                    <h4 class="text-xl font-semibold text-blue-600 mb-4">🔢 رقم الجلسة</h4>
                    <input
                        type="text"
                        v-model="form.session_number"
                        class="w-full border rounded px-3 py-2"
                        placeholder="أدخل رقم الجلسة"
                    />
                    <p v-if="form.errors.session_number" class="text-red-600 text-sm mt-1">
                        {{ form.errors.session_number }}
                    </p>
                    </div>
                    <!-- Review Notes -->
                    <div>
                        <h4 class="text-xl font-semibold text-blue-600 mb-4">📝 ملاحظات المراجعة</h4>
                        <textarea v-model="form.review_notes"
                            class="w-full border border-gray-300 rounded-md shadow-sm px-3 py-2 focus:ring-blue-500 focus:border-blue-500"
                            rows="4" placeholder="أدخل ملاحظات المراجعة هنا..."></textarea>
                        <p v-if="form.errors.review_notes" class="text-red-600 text-sm mt-1">{{ form.errors.review_notes
                            }}</p>
                    </div>

                    <!-- Amount to be Paid (visible only if 'approved') -->
                    <div v-if="form.review_status === 'approved'" class="bg-white p-4 rounded-lg shadow">
                        <h4 class="text-xl font-semibold text-blue-600 mb-4">💰 المبلغ المستحق للدفع</h4>
                        <input type="number" v-model="form.review_to_pay_amount" step="0.01"
                            class="w-full border rounded px-3 py-2" />
                        <p v-if="form.errors.review_to_pay_amount" class="text-red-600 text-sm mt-1">
                            {{ form.errors.review_to_pay_amount }}
                        </p>
                    </div>

                    <!-- Signature Pad (only when approved) -->
                    <div v-if="form.review_status === 'approved'" class="bg-white p-4 rounded-lg shadow">
                        <h4 class="text-xl font-semibold text-blue-600 mb-4">✍️ التوقيع الرقمي</h4>
                        <div class="border rounded">
                            <SignaturePad ref="signatureRef"
                                :options="{ minWidth: 1, maxWidth: 3, penColor: 'black' }" />
                        </div>
                        <div class="flex justify-end mt-2">
                            <button type="button" @click="clearSignature" class="text-sm text-red-600 hover:underline">
                                مسح التوقيع
                            </button>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex justify-between items-center pt-4">
                    <button
                        type="button"
                        @click="$inertia.visit(route('applications.show', applicant.id))"
                        class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-semibold px-6 py-2 rounded-md shadow-sm transition"
                    >
                         ➡️ رجوع
                    </button>

                    <button
                        type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-2 rounded-md shadow-sm transition"
                    >
                        ✅ حفظ المراجعة
                    </button>
                    </div>
                </form>
            </div>

            <div v-else class="bg-red-50 border border-red-200 text-red-700 p-4 rounded text-center shadow-sm mt-6">
                ⛔️ ليس لديك صلاحية لمراجعة هذا الطلب.
            </div>
        </div>
    </AppLayout>
</template>

<style scoped>
/* You can add additional scoped styles if needed */
</style>