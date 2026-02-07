<script setup>
import AppLayout from '@/Layouts/AppLayout.vue'
import { router } from '@inertiajs/vue3'
import { ref, watch, computed } from 'vue'
import useApplicantPermissions from '@/Composables/useApplicantPermissions'

const props = defineProps({
  applications: {
    type: Object,
    required: true,
  },
  filters: {
    type: Object,
    default: () => ({
      search: '',
      status: '',
      sort: '',
    }),
  },
})

function getAssistanceType(app) {
  const req = app.assistance_request
  if (!req) return '—'

  const types = []
  if (req.medical) types.push('طبي')
  if (req.humanitarian) types.push('إنساني')
  if (req.educational) types.push('تعليمي')

  return types.length ? types.join('، ') : '—'
}

const search = ref(props.filters.search)
const status = ref(props.filters.status)
const sort = ref(props.filters.sort)
const reviewStatus = ref(props.filters.review_status || '')
const dateFrom = ref(props.filters.date_from || '')
const dateTo = ref(props.filters.date_to || '')

watch([search, status, sort, reviewStatus, dateFrom, dateTo], () => {
  router.get(
    route('applications.index'),
    {
      search: search.value,
      status: status.value,
      sort: sort.value,
      review_status: reviewStatus.value,
      date_from: dateFrom.value,
      date_to: dateTo.value,
    },
    { preserveState: true, replace: true }
  )
})

function deleteDraft(id) {
  if (!confirm('هل أنت متأكد أنك تريد حذف هذه المسودة؟')) return

  router.delete(route('applications.destroy', id), {
    preserveState: true,
    onError: (errors) => {
      alert(Object.values(errors).flat().join('\n'))
    },
  })
}

function cloneApp(id) {
  if (!confirm('هل أنت متأكد أنك تريد استنساخ هذا الطلب؟')) return

  router.post(
    route('applications.clone', id),
    {},
    {
      preserveState: true,
      onError: (errors) => alert(Object.values(errors).flat().join('\n')),
    }
  )
}

function getPerms(app) {
  const perms = useApplicantPermissions(app)
  return {
    canView: perms.canView.value,
    canEdit: perms.canEdit.value,
    canClone: perms.canClone.value,
    canDelete: perms.canDelete.value,
  }
}

const totalAmount = computed(() => {
  return props.applications.data.reduce((sum, app) => {
    return sum + (parseFloat(app.review_to_pay_amount) || 0)
  }, 0)
})

</script>

<template>
  <AppLayout>
    <template #header>
      <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        📋 الطلبات المُقدمة
      </h2>
    </template>

    <div class="max-w-7xl mx-auto py-6 px-4">
      <!-- Filters -->
      <div class="mb-4 flex flex-wrap gap-4">
      <input
        v-model="search"
        type="text"
        placeholder="🔍 ابحث بالاسم أو رقم الهوية"
        class="px-3 py-2 border rounded w-full sm:w-auto"
      />

      <select v-model="status" class="form-input rtl:pr-8 rtl:pl-2 appearance-none bg-[url('data:image/svg+xml;utf8,<svg fill=\'%23333\' height=\'24\' viewBox=\'0 0 24 24\' width=\'24\' xmlns=\'http://www.w3.org/2000/svg\'><path d=\'M7 10l5 5 5-5z\'/></svg>')] bg-no-repeat bg-[left_0.5rem_left]">
        <option value="">جميع الحالات</option>
        <option value="submitted">📬 المُقدمة</option>
        <option value="draft">📝 المسودات</option>
      </select>

      <select v-model="reviewStatus" class="form-input rtl:pr-8 rtl:pl-2 appearance-none bg-[url('data:image/svg+xml;utf8,<svg fill=\'%23333\' height=\'24\' viewBox=\'0 0 24 24\' width=\'24\' xmlns=\'http://www.w3.org/2000/svg\'><path d=\'M7 10l5 5 5-5z\'/></svg>')] bg-no-repeat bg-[left_0.5rem_left]">
        <option value="">كل المراجعات</option>
        <option value="pending">⏳ قيد الانتظار</option>
        <option value="approved">✅ مقبول</option>
        <option value="rejected">❌ مرفوض</option>
      </select>

      <input
        v-model="dateFrom"
        type="date"
        class="form-input rounded-md border-gray-300 shadow-sm"
        placeholder="من"
      />
      <input
        v-model="dateTo"
        type="date"
        class="form-input rounded-md border-gray-300 shadow-sm"
        placeholder="إلى"
      />

      <select v-model="sort" class="form-input rtl:pr-8 rtl:pl-2 appearance-none bg-[url('data:image/svg+xml;utf8,<svg fill=\'%23333\' height=\'24\' viewBox=\'0 0 24 24\' width=\'24\' xmlns=\'http://www.w3.org/2000/svg\'><path d=\'M7 10l5 5 5-5z\'/></svg>')] bg-no-repeat bg-[left_0.5rem_left]">
        <option value="">ترتيب حسب</option>
        <option value="asc">🔼 الأقدم</option>
        <option value="desc">🔽 الأحدث</option>
      </select>
    </div>

      <!-- Applications Table -->
      <table class="w-full text-left border border-gray-300">
        <thead class="bg-gray-100">
          <tr>
            <th class="p-2 border-b">#</th>
            <th class="p-2 border-b">اسم المُتقدم</th>
            <th class="p-2 border-b">رقم الهوية</th>
            <th class="p-2 border-b">نوع المساعدة</th>
            <th class="p-2 border-b">الحالة</th>
            <th class="p-2 border-b">حالة المراجعة</th>
            <th class="p-2 border-b">تاريخ الإنشاء</th>
            <th class="p-2 border-b">المبلغ المدفوع</th>
            <th class="p-2 border-b">الإجراء</th>
          </tr>
        </thead>
        <tbody>
          <tr
            v-for="(app, idx) in applications.data"
            :key="app.id"
            class="hover:bg-gray-50"
          >
            <td class="p-2 border-b">
              {{ (applications.current_page - 1) * applications.per_page + idx + 1 }}
            </td>
            <td class="p-2 border-b">{{ app.applicant_name }}</td>
            <td class="p-2 border-b">{{ app.id_number }}</td>
            <td class="p-2 border-b">{{ getAssistanceType(app) }}</td>
            <td class="p-2 border-b">
              <span :class="{
                'text-green-600 font-semibold': app.status === 'submitted',
                'text-gray-500 italic': app.status === 'draft'
              }">
                {{ app.status }}
              </span>
            </td>
            <td class="p-2 border-b">
              <span :class="{
                'text-green-600 font-semibold': app.review_status === 'approved',
                'text-red-600 font-semibold': app.review_status === 'rejected',
                'text-yellow-600 font-semibold': app.review_status === 'pending'
              }">
                {{ app.review_status || '—' }}
              </span>
            </td>
            <td class="p-2 border-b">{{ new Date(app.created_at).toLocaleDateString() }}</td>
            <td class="p-2 border-b">
              {{ app.review_to_pay_amount ? `${app.review_to_pay_amount.toLocaleString()}` : '—' }}
            </td>
            <td class="p-2 border-b space-x-2">
              <template v-if="getPerms(app).canView">
                <a :href="`/applications/${app.id}`" class="text-indigo-600 hover:underline" title="عرض الطلب">
                  👁️ عرض
                </a>
              </template>

              <template v-if="getPerms(app).canEdit">
                <a :href="`/applications/${app.id}/edit`" class="text-blue-600 hover:underline">
                  📝 تعديل
                </a>
              </template>

              <template v-if="getPerms(app).canClone">
                <button @click="cloneApp(app.id)" class="text-gray-600 hover:text-gray-800" title="استنساخ الطلب">
                  📄 استنساخ
                </button>
              </template>

              <template v-if="getPerms(app).canDelete">
                <button @click="deleteDraft(app.id)" class="text-red-600 hover:underline">
                  🗑️ حذف
                </button>
              </template>
            </td>
          </tr>
        </tbody>
        <tfoot>
          <tr class="bg-gray-100 font-semibold">
            <td colspan="7" class="p-2 text-right">المجموع الكلي:</td>
            <td class="p-2">
              {{ totalAmount.toLocaleString() }} ILS
            </td>
            <td></td>
          </tr>
        </tfoot>
      </table>

      <!-- Pagination -->
      <div class="mt-6 flex flex-wrap gap-2">
        <button
          v-for="(link, i) in applications.links"
          :key="link.url || i"
          v-html="link.label"
          @click="link.url && router.visit(link.url)"
          :disabled="!link.url"
          class="px-3 py-1 border rounded"
          :class="{
            'bg-blue-600 text-white': link.active,
            'text-gray-400 cursor-not-allowed': !link.url
          }"
        />
      </div>
    </div>
  </AppLayout>
</template>