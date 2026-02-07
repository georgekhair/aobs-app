<script setup>
import { ref } from 'vue';
const { form } = defineProps(['form']);

const newMember = ref({
  name: '',
  relationship: '',
  age: '',
  marital_status: '',
  occupation: ''
});

const addMember = () => {
  if (newMember.value.name) {
    form.family_members.push({ ...newMember.value });
    newMember.value = { name: '', relationship: '', age: '', marital_status: '', occupation: '' };
  }
};
const removeMember = (index) => form.family_members.splice(index, 1);
</script>

<template>
  <div class="space-y-6">
    <h2 class="text-2xl font-bold text-gray-800 border-b pb-2">أفراد الأسرة</h2>

    <div class="grid grid-cols-1 md:grid-cols-6 gap-4">
      <input
        v-model="newMember.name"
        placeholder="الاسم"
        class="form-input rounded-md border-gray-300 shadow-sm"
      />

      <select
        v-model="newMember.relationship"
        class="form-input appearance-none pr-4 rounded-md border-gray-300 shadow-sm bg-no-repeat bg-left bg-[length:1.25rem_1.25rem] bg-[url('data:image/svg+xml;utf8,<svg fill=\'%23666\' height=\'24\' viewBox=\'0 0 24 24\' width=\'24\' xmlns=\'http://www.w3.org/2000/svg\'><path d=\'M7 10l5 5 5-5z\'/></svg>')]"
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
        v-model="newMember.age"
        placeholder="العمر"
        type="number"
        class="form-input rounded-md border-gray-300 shadow-sm"
      />

      <select
        v-model="newMember.marital_status"
        class="form-input appearance-none pr-4 rounded-md border-gray-300 shadow-sm bg-no-repeat bg-left bg-[length:1.25rem_1.25rem] bg-[url('data:image/svg+xml;utf8,<svg fill=\'%23666\' height=\'24\' viewBox=\'0 0 24 24\' width=\'24\' xmlns=\'http://www.w3.org/2000/svg\'><path d=\'M7 10l5 5 5-5z\'/></svg>')]"
      >
        <option disabled value="">الحالة الاجتماعية</option>
        <option>أعزب</option>
        <option>متزوج</option>
        <option>مطلق</option>
        <option>أرمل</option>
      </select>

      <input
        v-model="newMember.occupation"
        placeholder="المهنة"
        class="form-input rounded-md border-gray-300 shadow-sm"
      />

      <!-- Green “إضافة فرد” button -->
      <button
        @click="addMember"
        class="w-full py-2 bg-green-500 text-white rounded-md shadow hover:bg-green-600 transition self-end"
      >
        إضافة فرد
      </button>
    </div>

    <ul class="mt-6 space-y-4 bg-gray-100 p-4 rounded-lg">
        <li
            v-for="(member, i) in form.family_members"
            :key="i"
            class="flex flex-col sm:flex-row justify-between p-6 bg-white rounded-lg shadow-sm hover:shadow transition"
        >
            <!-- details grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-2 flex-1">
            <div class="flex items-center border-b border-gray-200 py-2">
                <span class="w-32 font-semibold text-gray-600 text-sm">الاسم:</span>
                <span class="text-gray-800 text-base">{{ member.name }}</span>
            </div>
            <div class="flex items-center border-b border-gray-200 py-2">
                <span class="w-32 font-semibold text-gray-600 text-sm">صلة القرابة:</span>
                <span class="text-gray-800 text-base">{{ member.relationship }}</span>
            </div>
            <div class="flex items-center border-b border-gray-200 py-2">
                <span class="w-32 font-semibold text-gray-600 text-sm">العمر:</span>
                <span class="text-gray-800 text-base">{{ member.age }}</span>
            </div>
            <div class="flex items-center border-b border-gray-200 py-2">
                <span class="w-32 font-semibold text-gray-600 text-sm">الحالة الاجتماعية:</span>
                <span class="text-gray-800 text-base">{{ member.marital_status }}</span>
            </div>
            <div class="flex items-center py-2 sm:col-span-2">
                <span class="w-32 font-semibold text-gray-600 text-sm">المهنة:</span>
                <span class="text-gray-800 text-base">{{ member.occupation }}</span>
            </div>
            </div>

            <!-- delete button -->
            <button
            @click="removeMember(i)"
            class="mt-4 sm:mt-0 sm:ml-6 text-red-600 hover:text-red-800 font-medium text-sm"
            >
            حذف
            </button>
        </li>
    </ul>
  </div>
</template>