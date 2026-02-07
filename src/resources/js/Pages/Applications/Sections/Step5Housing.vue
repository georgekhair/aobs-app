<script setup>
defineProps(['form'])
</script>

<template>
  <div class="space-y-6">
    <h2 class="text-2xl font-bold text-gray-800 border-b pb-2">معلومات السكن</h2>

    <!-- outer card -->
    <div class="bg-gray-100 p-4 rounded-lg space-y-4">

      <!-- نوع السكن -->
      <div class="bg-white p-4 rounded-lg shadow flex flex-col md:flex-row md:items-center md:justify-between">
        <label class="text-sm font-medium text-gray-700 mb-1 md:mb-0">نوع السكن</label>
        <select
          v-model="form.housing_info.housing_type"
          class="form-input w-full md:w-1/2 rounded-md border-gray-300 shadow-sm
                 focus:border-blue-500 focus:ring focus:ring-blue-200
                 appearance-none pr-4 bg-no-repeat bg-left bg-[length:1.25rem_1.25rem]
                 bg-[url('data:image/svg+xml;utf8,<svg fill=\'%23666\' height=\'24\' viewBox=\'0 0 24 24\' width=\'24\' xmlns=\'http://www.w3.org/2000/svg\'><path d=\'M7 10l5 5 5-5z\'/></svg>')]"
        >
          <option value="owned">ملك</option>
          <option value="rented">إيجار</option>
        </select>
      </div>

      <!-- أملاك الأسرة -->
      <div class="bg-white p-4 rounded-lg shadow flex flex-col">
        <label class="text-sm font-medium text-gray-700 mb-1">أملاك الأسرة</label>
        <textarea
          v-model="form.housing_info.family_assets"
          rows="3"
          class="form-input w-full rounded-md border-gray-300 shadow-sm
                 focus:border-blue-500 focus:ring focus:ring-blue-200"
        ></textarea>
      </div>

      <!-- تأمين صحي toggle + نوع التأمين -->
      <div class="bg-white p-4 rounded-lg shadow flex flex-col md:flex-row md:items-center md:justify-between">
        <button
          type="button"
          @click="form.housing_info.has_insurance = !form.housing_info.has_insurance"
          :class="form.housing_info.has_insurance
            ? 'px-4 py-2 bg-green-500 text-white rounded-md shadow'
            : 'px-4 py-2 bg-gray-200 text-gray-700 rounded-md shadow'"
        >
          {{ form.housing_info.has_insurance ? '✔️ تأمين صحي' : 'تأمين صحي' }}
        </button>
        <input
          v-if="form.housing_info.has_insurance"
          v-model="form.housing_info.insurance_type"
          placeholder="نوع التأمين"
          class="form-input mt-3 md:mt-0 md:ml-4 w-full md:w-1/2 rounded-md border-gray-300 shadow-sm
                 focus:border-blue-500 focus:ring focus:ring-blue-200"
        />
      </div>

      <!-- بطاقة وكالة toggle -->
      <div class="bg-white p-4 rounded-lg shadow">
        <button
          type="button"
          @click="form.housing_info.has_unrwa_card = !form.housing_info.has_unrwa_card"
          :class="form.housing_info.has_unrwa_card
            ? 'px-4 py-2 bg-green-500 text-white rounded-md shadow'
            : 'px-4 py-2 bg-gray-200 text-gray-700 rounded-md shadow'"
        >
          {{ form.housing_info.has_unrwa_card ? '✔️ بطاقة وكالة' : 'بطاقة وكالة' }}
        </button>
      </div>

      <!-- هل يوجد سيارة toggle -->
      <div class="bg-white p-4 rounded-lg shadow">
        <button
          type="button"
          @click="form.housing_info.has_car = !form.housing_info.has_car"
          :class="form.housing_info.has_car
            ? 'px-4 py-2 bg-green-500 text-white rounded-md shadow'
            : 'px-4 py-2 bg-gray-200 text-gray-700 rounded-md shadow'"
        >
          {{ form.housing_info.has_car ? '✔️ يوجد سيارة' : 'هل يوجد سيارة؟' }}
        </button>
      </div>

             <!-- عدد العاملين في الأسرة -->
      <div class="bg-white p-4 rounded-lg shadow flex flex-col md:flex-row md:items-center md:justify-between">
        <label class="text-sm font-medium text-gray-700 mb-1 md:mb-0">عدد العاملين في الأسرة</label>
        <input
          v-model="form.housing_info.number_of_workers"
          type="number" min="0"
          class="form-input w-full md:w-1/2 rounded-md border-gray-300 shadow-sm
                 focus:border-blue-500 focus:ring focus:ring-blue-200"
        />
      </div>

      <!-- قيمة الدخل الشهري للأسرة -->
      <div class="bg-white p-4 rounded-lg shadow flex flex-col md:flex-row md:items-center md:justify-between">
        <label class="text-sm font-medium text-gray-700 mb-1 md:mb-0">قيمة الدخل الشهري للأسرة</label>
        <input
          v-model="form.housing_info.monthly_income"
          type="number" min="0" step="0.01"
          class="form-input w-full md:w-1/2 rounded-md border-gray-300 shadow-sm
                 focus:border-blue-500 focus:ring focus:ring-blue-200"
        />
      </div>

    <!-- ✅ مساعدة وزارة الشؤون الاجتماعية toggle + details -->
<div class="bg-white p-4 rounded-lg shadow flex flex-col md:flex-row md:items-center md:justify-between">
  <button
    type="button"
    @click="form.housing_info.receives_ministry_assistance = !form.housing_info.receives_ministry_assistance"
    :class="form.housing_info.receives_ministry_assistance
      ? 'px-4 py-2 bg-green-500 text-white rounded-md shadow'
      : 'px-4 py-2 bg-gray-200 text-gray-700 rounded-md shadow'"
  >
    {{ form.housing_info.receives_ministry_assistance
      ? '✔️ مساعدة وزارة الشؤون الاجتماعية'
      : 'مساعدة وزارة الشؤون الاجتماعية؟' }}
  </button>
  <input
    v-if="form.housing_info.receives_ministry_assistance"
    v-model="form.housing_info.ministry_assistance_details"
    placeholder="تفاصيل المساعدة من وزارة الشؤون"
    class="form-input mt-3 md:mt-0 md:ml-4 w-full md:w-1/2 rounded-md border-gray-300 shadow-sm
           focus:border-blue-500 focus:ring focus:ring-blue-200"
  />
</div>

<!-- ✅ مساعدات من أية مؤسسة toggle + details -->
<div class="bg-white p-4 rounded-lg shadow flex flex-col md:flex-row md:items-center md:justify-between">
  <button
    type="button"
    @click="form.housing_info.receives_other_assistance = !form.housing_info.receives_other_assistance"
    :class="form.housing_info.receives_other_assistance
      ? 'px-4 py-2 bg-green-500 text-white rounded-md shadow'
      : 'px-4 py-2 bg-gray-200 text-gray-700 rounded-md shadow'"
  >
    {{ form.housing_info.receives_other_assistance
      ? '✔️ مساعدات من أية مؤسسة'
      : 'مساعدات من أية مؤسسة؟' }}
  </button>
  <input
    v-if="form.housing_info.receives_other_assistance"
    v-model="form.housing_info.other_assistance_details"
    placeholder="تفاصيل المساعدات من مؤسسات أخرى"
    class="form-input mt-3 md:mt-0 md:ml-4 w-full md:w-1/2 rounded-md border-gray-300 shadow-sm
           focus:border-blue-500 focus:ring focus:ring-blue-200"
  />
</div>

      <!-- المساعدات التي تم الحصول عليها من الجمعية -->
      <div class="bg-white p-4 rounded-lg shadow flex flex-col">
        <label class="text-sm font-medium text-gray-700 mb-1">المساعدات التي تم الحصول عليها من الجمعية</label>
        <textarea
          v-model="form.housing_info.association_assistance"
          rows="3"
          class="form-input w-full rounded-md border-gray-300 shadow-sm
                 focus:border-blue-500 focus:ring focus:ring-blue-200"
        ></textarea>
      </div>


    </div>
  </div>
</template>
