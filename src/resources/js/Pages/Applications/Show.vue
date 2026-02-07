<script setup>
import AppLayout from '@/Layouts/AppLayout.vue'
import { computed } from 'vue'
import { Link, usePage } from '@inertiajs/vue3'

const props = defineProps({
    applicant: Object
})
const printPage = () => {
    window.print()
}
const page = usePage()
const user = computed(() => page.props.auth.user)

const canEdit = computed(() => user.value?.permissions.includes('application.edit'))
const canReview = computed(() => user.value?.permissions.includes('application.review'))
const isAdmin = computed(() => user.value?.roles.includes('admin'))
</script>


<template>
    <AppLayout>

        <template #header>
            <h2 class="text-xl font-bold text-gray-800 leading-tight">👁️ عرض الطلب</h2>
        </template>

        <div class="max-w-6xl mx-auto px-4 py-6 space-y-8">

            <!-- Action Buttons -->
            <div class="flex justify-end gap-3 no-print">
                <template v-if="user?.roles.includes('admin') || user?.roles.includes('committee')">
                    <Link v-if="canEdit" :href="route('applications.edit', applicant.id)"
                        class="inline-flex items-center justify-center gap-1 text-white  font-medium px-4 py-2 rounded transition duration-150 ease-in-out"
                        :class="[
                            applicant.review_status === 'approved' || applicant.review_status === 'rejected'
                                ? 'bg-gray-400 cursor-not-allowed pointer-events-none'
                                : 'bg-blue-600 hover:bg-blue-700'
                        ]">
                    ✏️ تعديل
                    </Link>
                    <Link :href="route('applications.review.form', applicant.id)"
                        class="inline-flex items-center justify-center gap-1 text-white  font-medium px-4 py-2 rounded transition duration-150 ease-in-out"
                        :class="[
                            applicant.review_status === 'approved' || applicant.review_status === 'rejected'
                                ? 'bg-gray-400 cursor-not-allowed pointer-events-none'
                                : 'bg-yellow-500 hover:bg-yellow-600'
                        ]">
                    🧐 مراجعة
                    </Link>

                    <Link v-if="isAdmin" :href="route('applications.activity-log', applicant.id)"
                        class="inline-flex items-center justify-center gap-1 bg-gray-700 text-white  font-medium px-4 py-2 rounded hover:bg-gray-800 transition duration-150 ease-in-out">
                    📜 سجل النشاط
                    </Link>
                </template>

                <button @click="printPage"
                    class="inline-flex items-center justify-center gap-1 bg-green-600 text-white  font-medium px-4 py-2 rounded hover:bg-green-700 transition duration-150 ease-in-out">
                    🖨️ طباعة
                </button>
                
            </div>

            <!-- Print Header (Visible only in print) -->
            <div class="print-only text-center mb-6 border-b pb-4">
                <img src="/logo-wide.svg" alt="Logo" class="mx-auto h-16 mb-2" />
                <h1 class="text-2xl font-bold">🔍 استعراض طلب المساعدة</h1>
                <p class=" text-gray-700 mt-1">
                    رقم الطلب: {{ applicant.id }} | تاريخ الطباعة: {{ new Date().toLocaleDateString('ar-EG') }}
                </p>
            </div>
            <div v-if="applicant.review_status === 'approved' || applicant.review_status === 'rejected'"
                class="text-center mb-6 border-b pb-4">
                <h1 class="text-2xl font-bold text-blue-600">تمت المراجعة بالفعل</h1>
            </div>
            <div v-if="applicant.review_status === 'approved'"
                class="mt-6 p-6 bg-green-50 border border-green-200 rounded-lg shadow">
                <h3 class="text-xl font-semibold text-green-700 mb-4">✅ تمت الموافقة على الطلب</h3>

                <div class=" text-gray-800 space-y-2">
                    <div><strong>📅 تاريخ الموافقة:</strong> {{ new
                        Date(applicant.updated_at).toLocaleDateString('en-US') }}
                    </div>
                    <div><strong>📄 رقم الجلسة:</strong> {{ applicant.session_number || '—' }}</div>
                    <div><strong>📝 ملاحظات المراجعة:</strong> {{ applicant.review_notes }}</div>
                    <div><strong>💰 المبلغ المستحق للدفع:</strong> {{ applicant.review_to_pay_amount }} شيكل</div>
                </div>

                <div v-if="applicant.reviewer_signature" class="mt-4">
                    <h4 class="font-semibold text-blue-600 mb-2">✍️ التوقيع الرقمي:</h4>
                    <img :src="applicant.reviewer_signature" alt="توقيع المراجع"
                        class="border rounded shadow w-full max-w-md" />
                </div>
            </div>

            <div v-if="applicant.review_status === 'rejected'"
                class="mt-6 p-6 bg-red-50 border border-red-200 rounded-lg shadow">
                <h3 class="text-xl font-semibold text-red-700 mb-4">❌ تم رفض الطلب</h3>

                <div class=" text-gray-800 space-y-2">
                    <div><strong>📅 تاريخ الرفض:</strong> {{ new Date(applicant.updated_at).toLocaleDateString('en-US')
                        }}</div>
                    <div><strong>📄 رقم الجلسة:</strong> {{ applicant.session_number || '—' }}</div>
                    <div><strong>📝 ملاحظات المراجعة:</strong> {{ applicant.review_notes }}</div>
                </div>

                <div v-if="applicant.reviewer_signature" class="mt-4">
                    <h4 class="font-semibold text-blue-600 mb-2">✍️ التوقيع الرقمي:</h4>
                    <img :src="applicant.reviewer_signature" alt="توقيع المراجع"
                        class="border rounded shadow w-full max-w-md" />
                </div>
            </div>
            <div v-if="applicant.review_status === 'pending'"
                class="mt-6 p-6 bg-orange-50 border border-orange-200 rounded-lg shadow">
                <h3 class="text-xl font-semibold text-orange-700 mb-4">⏳ تم ارجاع الطلب</h3>

                <div class=" text-gray-800 space-y-2">
                    <div><strong>📅 تاريخ الارجاع:</strong> {{ new
                        Date(applicant.updated_at).toLocaleDateString('en-US') }}
                    </div>
                    <div><strong>📝 ملاحظات المراجعة:</strong> {{ applicant.review_notes }}</div>
                </div>

                <div v-if="applicant.reviewer_signature" class="mt-4">
                    <h4 class="font-semibold text-blue-600 mb-2">✍️ التوقيع الرقمي:</h4>
                    <img :src="applicant.reviewer_signature" alt="توقيع المراجع"
                        class="border rounded shadow w-full max-w-md" />
                </div>
            </div>

            <!-- Basic Info -->
            <!-- Applicant Info -->
            <section class="bg-white shadow rounded p-6 border border-gray-200 avoid-break">
                <h3 class="text-xl font-semibold text-blue-600 mb-4">👤 بيانات مقدم الطلب</h3>

                <div class="w-full overflow-x-auto">
                    <table class="w-full table-auto  text-gray-700 border-t border-gray-100">
                        <tbody>
                            <tr class="border-b border-gray-100">
                                <td class="p-2 font-medium w-1/4">اسم مقدم الطلب:</td>
                                <td class="p-2">{{ applicant.applicant_name }}</td>
                                <td class="p-2 font-medium w-1/4">اسم المستفيد:</td>
                                <td class="p-2">{{ applicant.beneficiary_name }}</td>
                            </tr>
                            <tr class="border-b border-gray-100">
                                <td class="p-2 font-medium">تاريخ الميلاد:</td>
                                <td class="p-2">{{ applicant.birth_date }}</td>
                                <td class="p-2 font-medium">رقم الهوية:</td>
                                <td class="p-2">{{ applicant.id_number }}</td>
                            </tr>
                            <tr class="border-b border-gray-100">
                                <td class="p-2 font-medium">نوع الهوية:</td>
                                <td class="p-2">
                                    <span :class="[
                                        'inline-flex items-center px-2 py-1 rounded-full  font-medium',
                                        applicant.id_type === 'palestinian'
                                            ? 'bg-green-100 text-green-800'
                                            : 'bg-gray-100 text-gray-600'
                                    ]">
                                        {{ applicant.id_type === 'palestinian' ? 'فلسطينية' : 'إسرائيلية' }}
                                    </span>
                                </td>
                                <td class="p-2 font-medium">المهنة:</td>
                                <td class="p-2">{{ applicant.occupation }}</td>
                            </tr>
                            <tr class="border-b border-gray-100">
                                <td class="p-2 font-medium">مكان السكن:</td>
                                <td class="p-2">{{ applicant.address }}</td>
                                <td class="p-2 font-medium">رقم الهاتف:</td>
                                <td class="p-2">{{ applicant.phone }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>


            <!-- Family Members -->
            <section class="bg-white shadow rounded p-6 border border-gray-200 space-y-4 avoid-break">
                <h3 class="text-xl font-semibold text-blue-600 mb-4">👨‍👩‍👧‍👦 أفراد الأسرة</h3>
                <div v-if="applicant.family_members?.length" class="overflow-x-auto">
                    <table class="w-full border">
                        <thead class="bg-gray-100 text-gray-700">
                            <tr>
                                <th class="p-2">الاسم</th>
                                <th class="p-2">صلة القرابة</th>
                                <th class="p-2">العمر</th>
                                <th class="p-2">الحالة الاجتماعية</th>
                                <th class="p-2">المهنة</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="(member, i) in applicant.family_members" :key="i" class="border-t">
                                <td class="p-2">{{ member.name }}</td>
                                <td class="p-2">{{ member.relationship }}</td>
                                <td class="p-2">{{ member.age }}</td>
                                <td class="p-2">{{ member.marital_status }}</td>
                                <td class="p-2">{{ member.occupation }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <p v-else class="text-gray-500 italic">لا يوجد أفراد أسرة</p>
            </section>

            <!-- Students -->
            <section class="bg-white shadow rounded p-6 border border-gray-200 space-y-4 avoid-break">
                <h3 class="text-xl font-semibold text-blue-600 mb-4">🎓 الأبناء في المدارس/الجامعات</h3>
                <div v-if="applicant.students?.length" class="overflow-x-auto">
                    <table class="w-full border">
                        <thead class="bg-gray-100 text-gray-700">
                            <tr>
                                <th class="p-2">الاسم</th>
                                <th class="p-2">اسم المؤسسة</th>
                                <th class="p-2">القسط السنوي</th>
                                <th class="p-2">هل هناك تغطية؟</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="(student, i) in applicant.students" :key="i" class="border-t">
                                <td class="p-2">{{ student.name }}</td>
                                <td class="p-2">{{ student.institution }}</td>
                                <td class="p-2">{{ student.tuition }}</td>
                                <td class="p-2">
                                    <span :class="student.is_covered ? 'text-green-600' : 'text-gray-500'">
                                        {{ student.is_covered ? 'نعم' : 'لا' }}
                                    </span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <p v-else class="text-gray-500 italic">لا يوجد طلاب</p>
            </section>

            <!-- Married Members -->
            <section class="bg-white shadow rounded p-6 border border-gray-200 space-y-4 avoid-break">
                <h3 class="text-xl font-semibold text-blue-600 mb-4">💍 أفراد الأسرة المتزوجون</h3>
                <div v-if="applicant.married_members?.length" class="overflow-x-auto">
                    <table class="w-full border">
                        <thead class="bg-gray-100 text-gray-700">
                            <tr>
                                <th class="p-2">الاسم</th>
                                <th class="p-2">عدد الأبناء</th>
                                <th class="p-2">مكان السكن</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="(m, i) in applicant.married_members" :key="i" class="border-t">
                                <td class="p-2">{{ m.name }}</td>
                                <td class="p-2">{{ m.children_count }}</td>
                                <td class="p-2">{{ m.residence }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <p v-else class="text-gray-500 italic">لا يوجد أفراد متزوجون</p>
            </section>

            <!-- Health & Living -->
            <section class="bg-white shadow rounded p-6 border border-gray-200 avoid-break">
                <h3 class="text-xl font-semibold text-blue-600 mb-6">🩺 الوضع الصحي والمعيشي</h3>

                <div class="grid gap-6">
                    <!-- Health Description -->
                    <div>
                        <div class="flex items-center gap-2  text-gray-600 mb-1">
                            <svg class="w-5 h-5 text-red-400" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M18.364 5.636l-12.728 12.728m0-12.728l12.728 12.728" />
                            </svg>
                            <span>الوضع الصحي:</span>
                        </div>
                        <div
                            class="bg-gray-50 border border-gray-200 p-4 rounded text-gray-800 leading-relaxed ">
                            {{ applicant.health_and_living?.health_description || '—' }}
                        </div>
                    </div>

                    <!-- Living Description -->
                    <div>
                        <div class="flex items-center gap-2  text-gray-600 mb-1">
                            <svg class="w-5 h-5 text-green-400" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h2l1 2 2-6 2 6 1-2h2" />
                            </svg>
                            <span>تفاصيل إضافية حول الوضع المعيشي:</span>
                        </div>
                        <div
                            class="bg-gray-50 border border-gray-200 p-4 rounded text-gray-800 leading-relaxed ">
                            {{ applicant.health_and_living?.living_description || '—' }}
                        </div>
                    </div>
                </div>
            </section>

            <!-- Housing Info -->
            <section class="bg-white shadow rounded p-6 border border-gray-200 avoid-break">
                <h3 class="text-xl font-semibold text-blue-600 mb-4">🏠 معلومات السكن</h3>

                <div class="space-y-2 text-gray-700 ">
                    <!-- Row -->
                    <div class="flex border-gray-200 pt-2">
                        <div class="w-1/2 flex">
                            <dt class="w-32 font-medium">نوع السكن:</dt>
                            <dd class="flex-1">{{ applicant.housing_info?.housing_type || '—' }}</dd>
                        </div>
                        <div class="w-1/2 flex">
                            <dt class="w-32 font-medium">الدخل الشهري:</dt>
                            <dd class="flex-1">{{ applicant.housing_info?.monthly_income || '—' }}</dd>
                        </div>
                    </div>

                    <!-- Row -->
                    <div class="flex border-t border-gray-200 pt-2">
                        <div class="w-1/2 flex">
                            <dt class="w-32 font-medium">تأمين صحي:</dt>
                            <dd class="flex-1">
                                <span
                                    :class="applicant.housing_info?.has_insurance ? 'text-green-600' : 'text-gray-500'">
                                    {{ applicant.housing_info?.has_insurance ? 'نعم' : 'لا' }}
                                </span>
                            </dd>
                        </div>
                        <div class="w-1/2 flex" v-if="applicant.housing_info?.has_insurance">
                            <dt class="w-32 font-medium">نوع التأمين:</dt>
                            <dd class="flex-1">{{ applicant.housing_info?.insurance_type || '—' }}</dd>
                        </div>
                    </div>

                    <!-- Row -->
                    <div class="flex border-t border-gray-200 pt-2">
                        <div class="w-1/2 flex">
                            <dt class="w-32 font-medium">بطاقة وكالة:</dt>
                            <dd class="flex-1">
                                <span
                                    :class="applicant.housing_info?.has_unrwa_card ? 'text-green-600' : 'text-gray-500'">
                                    {{ applicant.housing_info?.has_unrwa_card ? 'نعم' : 'لا' }}
                                </span>
                            </dd>
                        </div>
                        <div class="w-1/2 flex">
                            <dt class="w-32 font-medium">هل يوجد سيارة؟</dt>
                            <dd class="flex-1">
                                <span :class="applicant.housing_info?.has_car ? 'text-green-600' : 'text-gray-500'">
                                    {{ applicant.housing_info?.has_car ? 'نعم' : 'لا' }}
                                </span>
                            </dd>
                        </div>
                    </div>

                    <!-- Row -->
                    <div class="flex border-t border-gray-200 pt-2">
                        <div class="w-1/2 flex">
                            <dt class="w-32 font-medium">عدد العاملين:</dt>
                            <dd class="flex-1">{{ applicant.housing_info?.number_of_workers || '—' }}</dd>
                        </div>
                        <div class="w-1/2 flex">
                            <dt class="w-32 font-medium">أملاك الأسرة:</dt>
                            <dd class="flex-1">{{ applicant.housing_info?.family_assets || '—' }}</dd>
                        </div>
                    </div>

                    <!-- Row -->
                    <div class="flex border-t border-gray-200 pt-2">
                        <div class="w-1/2 flex">
                            <dt class="w-32 font-medium">مساعدة الشؤون:</dt>
                            <dd class="flex-1">
                                <span
                                    :class="applicant.housing_info?.receives_ministry_assistance ? 'text-green-600' : 'text-gray-500'">
                                    {{ applicant.housing_info?.receives_ministry_assistance ? 'نعم' : 'لا' }}
                                </span>
                            </dd>
                        </div>
                        <div class="w-1/2 flex">
                            <dt class="w-32 font-medium">مساعدات أخرى:</dt>
                            <dd class="flex-1">
                                <span
                                    :class="applicant.housing_info?.receives_other_assistance ? 'text-green-600' : 'text-gray-500'">
                                    {{ applicant.housing_info?.receives_other_assistance ? 'نعم' : 'لا' }}
                                </span>
                            </dd>
                        </div>
                    </div>

                    <!-- Row -->
                    <div class="flex border-t border-gray-200 pt-2 pb-2">
                        <div class="w-1/2 flex">
                            <dt class="w-32 font-medium">مساعدات الجمعية:</dt>
                            <dd class="flex-1">{{ applicant.housing_info?.association_assistance || '—' }}</dd>
                        </div>
                        <div class="w-1/2"></div>
                    </div>
                </div>
            </section>

            <!-- Assistance -->
            <section class="bg-white shadow rounded p-6 border border-gray-200 space-y-4 avoid-break">
                <h3 class="text-xl font-semibold text-blue-600 mb-4">🤝 المساعدة المطلوبة</h3>
                <ul class="list-disc list-inside space-y-1">
                    <li v-if="applicant.assistance_request?.medical">💊 طبية</li>
                    <li v-if="applicant.assistance_request?.humanitarian">🧺 إنسانية</li>
                    <li v-if="applicant.assistance_request?.educational">📚 تعليمية</li>
                    <li v-if="applicant.assistance_request?.medical && applicant.assistance_request?.surgery_location">
                        🏥 <strong>مكان العملية:</strong> {{ applicant.assistance_request.surgery_location }}
                    </li>
                </ul>
            </section>

            <!-- Documents -->
            <!-- Documents -->
<section class="bg-white shadow rounded p-6 border border-gray-200 space-y-6 avoid-break">
    <h3 class="text-xl font-semibold text-blue-600 mb-2">📎 المستندات المرفقة</h3>

    <div v-if="Array.isArray(applicant.documents) && applicant.documents.length" class="space-y-6">
        <div v-for="doc in applicant.documents" :key="doc.id" class="space-y-2">
            <!-- If the file is an image -->
            <template v-if="doc.url && /\.(jpe?g|png|gif|bmp|webp)$/i.test(doc.url)">
                <img :src="doc.url" :alt="doc.name || 'صورة'" class="max-w-full max-h-[500px] border rounded shadow" />
                <div class="text-sm text-gray-600">{{ doc.name || doc.file_name }}</div>
            </template>

            <!-- For non-image files -->
            <template v-else>
                <a :href="doc.download_url || doc.url" class="text-blue-600 hover:underline" target="_blank">
                    📄 {{ doc.name || doc.file_name || 'مستند' }}
                </a>
            </template>
        </div>
    </div>

    <p v-else class="text-gray-500 italic">لا توجد مستندات مرفقة</p>
</section>
        </div>
        
        <!-- Print Footer (Visible only in print) -->
        <div class="print-only text-center mt-8  text-gray-500">
            صفحة خاصة بالاستخدام الداخلي - {{ new Date().toLocaleDateString('ar-EG') }}
        </div>
    </AppLayout>
</template>
<style>
.print-only {
    display: none;
}

@media print {
    html[dir="rtl"] {
        direction: rtl;
    }

    @page {
        size: A4;
        margin: 2cm;
        background-color: white !important;
    }

    .print-only {
        display: block !important;
    }

    header,
    nav,
    .action-buttons,
    .inertia-progress,
    .no-print {
        display: none !important;
    }

    body {
        background: white !important;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }

    section {
        page-break-inside: avoid;
    }

    a:link::after,
    a:visited::after {
        content: "";
    }

    .avoid-break {
        break-inside: avoid;
        page-break-inside: avoid;
    }

    .bg-gray-50 {
        background-color: white;
    }
}
</style>