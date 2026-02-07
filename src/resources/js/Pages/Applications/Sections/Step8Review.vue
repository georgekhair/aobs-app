<script setup>
const { form } = defineProps(['form'])
function deleteDoc(i) {
   const file = form.documents[i]
   // if it’s an existing one, record its ID for backend deletion
   if (file.id) {
     form.deleted_documents.push(file.id)
   }
   // remove from the list shown
   form.documents.splice(i, 1)
 }
</script>

<template>
  <div class="space-y-8">

    <!-- Applicant Info -->
    <div class="bg-white p-6 rounded-lg shadow">
      <h3 class="text-xl font-semibold text-blue-600 mb-4">بيانات مقدم الطلب</h3>
      <dl class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-3 text-gray-700">
        <div class="flex">
          <dt class="w-32 font-medium">اسم مقدم الطلب:</dt>
          <dd class="flex-1">{{ form.applicant_name }}</dd>
        </div>
        <div class="flex">
          <dt class="w-32 font-medium">اسم المستفيد:</dt>
          <dd class="flex-1">{{ form.beneficiary_name }}</dd>
        </div>
        <div class="flex">
          <dt class="w-32 font-medium">تاريخ الميلاد:</dt>
          <dd class="flex-1">{{ form.birth_date }}</dd>
        </div>
        <div class="flex">
          <dt class="w-32 font-medium">رقم الهوية:</dt>
          <dd class="flex-1">{{ form.id_number }}</dd>
        </div>
        <div class="flex">
          <dt class="w-32 font-medium">نوع الهوية:</dt>
          <dd class="flex-1">
            <span
              :class="[
                'inline-flex items-center px-2 py-1 rounded-full text-sm font-medium',
                form.id_type === 'palestinian' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-600'
              ]"
            >
              {{ form.id_type === 'palestinian' ? 'فلسطينية' : 'إسرائيلية' }}
            </span>
          </dd>
        </div>
        <div class="flex">
          <dt class="w-32 font-medium">المهنة:</dt>
          <dd class="flex-1">{{ form.occupation }}</dd>
        </div>
        <div class="flex">
          <dt class="w-32 font-medium">مكان السكن:</dt>
          <dd class="flex-1">{{ form.address }}</dd>
        </div>
        <div class="flex">
          <dt class="w-32 font-medium">رقم الهاتف:</dt>
          <dd class="flex-1">{{ form.phone }}</dd>
        </div>
      </dl>
    </div>

    <!-- Family Members -->
    <div v-if="form.family_members.length" class="bg-white p-6 rounded-lg shadow overflow-x-auto">
      <h3 class="text-xl font-semibold text-blue-600 mb-4">أفراد الأسرة</h3>
      <table class="min-w-full divide-y divide-gray-200 text-gray-700">
        <thead class="bg-gray-50">
          <tr>
            <th class="px-4 py-2 text-right text-sm font-medium">الاسم</th>
            <th class="px-4 py-2 text-right text-sm font-medium">صلة القرابة</th>
            <th class="px-4 py-2 text-right text-sm font-medium">العمر</th>
            <th class="px-4 py-2 text-right text-sm font-medium">الحالة</th>
            <th class="px-4 py-2 text-right text-sm font-medium">المهنة</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
          <tr v-for="(m,i) in form.family_members" :key="i">
            <td class="px-4 py-2 whitespace-nowrap">{{ m.name }}</td>
            <td class="px-4 py-2 whitespace-nowrap">{{ m.relationship }}</td>
            <td class="px-4 py-2 whitespace-nowrap">{{ m.age }}</td>
            <td class="px-4 py-2 whitespace-nowrap">{{ m.marital_status }}</td>
            <td class="px-4 py-2 whitespace-nowrap">{{ m.occupation }}</td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Students -->
    <div v-if="form.students.length" class="bg-white p-6 rounded-lg shadow overflow-x-auto">
      <h3 class="text-xl font-semibold text-blue-600 mb-4">الأبناء في المدارس/الجامعات</h3>
      <table class="min-w-full divide-y divide-gray-200 text-gray-700">
        <thead class="bg-gray-50">
          <tr>
            <th class="px-4 py-2 text-right text-sm font-medium">الاسم</th>
            <th class="px-4 py-2 text-right text-sm font-medium">المؤسسة</th>
            <th class="px-4 py-2 text-right text-sm font-medium">القسط السنوي</th>
            <th class="px-4 py-2 text-right text-sm font-medium">مغطى بالقسط</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
          <tr v-for="(s,i) in form.students" :key="i">
            <td class="px-4 py-2 whitespace-nowrap">{{ s.name }}</td>
            <td class="px-4 py-2 whitespace-nowrap">{{ s.institution }}</td>
            <td class="px-4 py-2 whitespace-nowrap">{{ s.tuition }} ILS</td>
            <td class="px-4 py-2 whitespace-nowrap">
              <span
                :class="[
                  'inline-flex items-center px-2 py-1 rounded-full text-sm font-medium',
                  s.is_covered ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-600'
                ]"
              >
                {{ s.is_covered ? 'تغطية' : 'بدون' }}
              </span>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Married Members -->
    <div v-if="form.married_members.length" class="bg-white p-6 rounded-lg shadow overflow-x-auto">
      <h3 class="text-xl font-semibold text-blue-600 mb-4">أفراد الأسرة المتزوجون</h3>
      <table class="min-w-full divide-y divide-gray-200 text-gray-700">
        <thead class="bg-gray-50">
          <tr>
            <th class="px-4 py-2 text-right text-sm font-medium">الاسم</th>
            <th class="px-4 py-2 text-right text-sm font-medium">صلة القرابة</th>
            <th class="px-4 py-2 text-right text-sm font-medium">العمر</th>
            <th class="px-4 py-2 text-right text-sm font-medium">المهنة</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
          <tr v-for="(m,i) in form.married_members" :key="i">
            <td class="px-4 py-2 whitespace-nowrap">{{ m.name }}</td>
            <td class="px-4 py-2 whitespace-nowrap">{{ m.relationship }}</td>
            <td class="px-4 py-2 whitespace-nowrap">{{ m.age }}</td>
            <td class="px-4 py-2 whitespace-nowrap">{{ m.occupation }}</td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Health & Living -->
    <div class="bg-white p-6 rounded-lg shadow">
      <h3 class="text-xl font-semibold text-blue-600 mb-4">الوضع الصحي والمعيشي</h3>
      <dl class="space-y-3 text-gray-700">
        <div class="flex">
          <dt class="w-32 font-medium">الوضع الصحي:</dt>
          <dd class="flex-1">{{ form.health_description }}</dd>
        </div>
        <div class="flex">
          <dt class="w-32 font-medium">الوضع المعيشي:</dt>
          <dd class="flex-1">{{ form.living_description }}</dd>
        </div>
        <div v-if="form.notes" class="flex">
          <dt class="w-32 font-medium">ملاحظات إضافية:</dt>
          <dd class="flex-1">{{ form.notes }}</dd>
        </div>
      </dl>
    </div>

    <!-- Housing Info -->
<div class="bg-white p-6 rounded-lg shadow">
  <h3 class="text-xl font-semibold text-blue-600 mb-4">معلومات السكن</h3>
  <dl class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-3 text-gray-700">

    <div class="flex">
      <dt class="w-32 font-medium">نوع السكن:</dt>
      <dd class="flex-1">{{ form.housing_info.housing_type === 'owned' ? 'ملك' : 'إيجار' }}</dd>
    </div>

    <div class="flex">
      <dt class="w-32 font-medium">أملاك الأسرة:</dt>
      <dd class="flex-1">{{ form.housing_info.family_assets || '—' }}</dd>
    </div>

    <div class="flex">
      <dt class="w-32 font-medium">بطاقة وكالة:</dt>
      <dd class="flex-1">
        <span
          :class="[
            'inline-flex items-center px-2 py-1 rounded-full text-sm font-medium',
            form.housing_info.has_unrwa_card ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-600'
          ]"
        >
          {{ form.housing_info.has_unrwa_card ? 'نعم' : 'لا' }}
        </span>
      </dd>
    </div>

    <div class="flex">
      <dt class="w-32 font-medium">هل يوجد سيارة؟</dt>
      <dd class="flex-1">
        <span
          :class="[
            'inline-flex items-center px-2 py-1 rounded-full text-sm font-medium',
            form.housing_info.has_car ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-600'
          ]"
        >
          {{ form.housing_info.has_car ? 'نعم' : 'لا' }}
        </span>
      </dd>
    </div>

    <div v-if="form.housing_info.has_insurance" class="flex">
      <dt class="w-32 font-medium">نوع التأمين:</dt>
      <dd class="flex-1">{{ form.housing_info.insurance_type }}</dd>
    </div>

    <div class="flex">
      <dt class="w-32 font-medium">عدد العاملين:</dt>
      <dd class="flex-1">{{ form.housing_info.number_of_workers }}</dd>
    </div>

    <div class="flex">
      <dt class="w-32 font-medium">الدخل الشهري:</dt>
      <dd class="flex-1">{{ form.housing_info.monthly_income }} ILS</dd>
    </div>

    <!-- ✅ Ministry Assistance -->
    <div class="flex">
      <dt class="w-32 font-medium">مساعدة وزارة الشؤون:</dt>
      <dd class="flex-1">
        <span
          :class="[
            'inline-flex items-center px-2 py-1 rounded-full text-sm font-medium',
            form.housing_info.receives_ministry_assistance
              ? 'bg-green-100 text-green-800'
              : 'bg-gray-100 text-gray-600'
          ]"
        >
          {{ form.housing_info.receives_ministry_assistance ? 'نعم' : 'لا' }}
        </span>
      </dd>
    </div>

    <!-- ✅ Ministry Assistance Details -->
    <div
      v-if="form.housing_info.receives_ministry_assistance && form.housing_info.ministry_assistance_details"
      class="flex col-span-2"
    >
      <dt class="w-32 font-medium">تفاصيل المساعدة من الوزارة:</dt>
      <dd class="flex-1">{{ form.housing_info.ministry_assistance_details }}</dd>
    </div>

    <!-- ✅ Other Assistance -->
    <div class="flex">
      <dt class="w-32 font-medium">مساعدات أخرى:</dt>
      <dd class="flex-1">
        <span
          :class="[
            'inline-flex items-center px-2 py-1 rounded-full text-sm font-medium',
            form.housing_info.receives_other_assistance
              ? 'bg-green-100 text-green-800'
              : 'bg-gray-100 text-gray-600'
          ]"
        >
          {{ form.housing_info.receives_other_assistance ? 'نعم' : 'لا' }}
        </span>
      </dd>
    </div>

    <!-- ✅ Other Assistance Details -->
    <div
      v-if="form.housing_info.receives_other_assistance && form.housing_info.other_assistance_details"
      class="flex col-span-2"
    >
      <dt class="w-32 font-medium">تفاصيل المساعدات من مؤسسات أخرى:</dt>
      <dd class="flex-1">{{ form.housing_info.other_assistance_details }}</dd>
    </div>

    <div class="flex">
      <dt class="w-32 font-medium">مساعدات الجمعية:</dt>
      <dd class="flex-1">{{ form.housing_info.association_assistance || '—' }}</dd>
    </div>

  </dl>
</div>

    <!-- Assistance Request -->
    <div class="bg-white p-6 rounded-lg shadow overflow-x-auto">
      <h3 class="text-xl font-semibold text-blue-600 mb-4">المساعدة المطلوبة</h3>
      <table class="min-w-full divide-y divide-gray-200 text-gray-700">
        <thead class="bg-gray-50">
          <tr>
            <th class="px-4 py-2 text-right text-sm font-medium">طبية</th>
            <th class="px-4 py-2 text-right text-sm font-medium">إنسانية</th>
            <th class="px-4 py-2 text-right text-sm font-medium">تعليمية</th>
            <th class="px-4 py-2 text-right text-sm font-medium">مستندات</th>
            <th class="px-4 py-2 text-right text-sm font-medium">مكان العملية</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
          <tr>
            <td class="px-4 py-2 whitespace-nowrap">
              <span
                :class="[
                  'inline-flex items-center px-2 py-1 rounded-full text-sm font-medium',
                  form.assistance_request.medical ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-600'
                ]"
              >
                {{ form.assistance_request.medical ? 'نعم' : 'لا' }}
              </span>
            </td>
            <td class="px-4 py-2 whitespace-nowrap">
              <span
                :class="[
                  'inline-flex items-center px-2 py-1 rounded-full text-sm font-medium',
                  form.assistance_request.humanitarian ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-600'
                ]"
              >
                {{ form.assistance_request.humanitarian ? 'نعم' : 'لا' }}
              </span>
            </td>
            <td class="px-4 py-2 whitespace-nowrap">
              <span
                :class="[
                  'inline-flex items-center px-2 py-1 rounded-full text-sm font-medium',
                  form.assistance_request.educational ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-600'  
                ]"
              >
                {{ form.assistance_request.educational ? 'نعم' : 'لا' }}
              </span>
            </td>
            <td class="px-4 py-2 whitespace-nowrap">
              <span
                :class="[
                  'inline-flex items-center px-2 py-1 rounded-full text-sm font-medium',
                  form.assistance_request.has_documents ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-600'
                ]"
              >
                {{ form.assistance_request.has_documents ? 'نعم' : 'لا' }}
              </span>
            </td>
            <td class="px-4 py-2 whitespace-nowrap">
              <span
                :class="[
                  'inline-flex items-center px-2 py-1 rounded-full text-sm font-medium',
                  form.assistance_request.medical ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-600'
                ]"
              >
                {{ form.assistance_request.medical ? form.assistance_request.surgery_location : '—' }}
              </span>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- attached documents -->
    <section v-if="form.documents.length" class="border p-4 rounded-md bg-white">
    <h3 class="text-lg font-semibold mb-2 text-blue-700">المستندات المرفقة</h3>
    <ul class="list-disc list-inside space-y-1 text-gray-700">
      <li v-for="(file, idx) in form.documents" :key="idx" class="flex items-center justify-between">
        <div>
          <template v-if="file.download_url">
            <a :href="file.download_url" target="_blank" class="text-blue-600 hover:underline">
              📎 {{ file.name }}
            </a>
          </template>
          <template v-else>
            📎 {{ file.name }}
          </template>
        </div>
        <button @click="deleteDoc(idx)"
                class="text-red-500 text-sm hover:underline ml-4">
          حذف
        </button>
      </li>
    </ul>
  </section>

  </div>
</template>