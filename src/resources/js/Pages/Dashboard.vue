<script setup>
import { ref, computed } from 'vue'
import { usePage, Link, router } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'
import { Doughnut, Bar } from 'vue-chartjs'
import {
  Chart as ChartJS,
  ArcElement,
  Tooltip,
  Legend,
  CategoryScale,
  LinearScale,
  BarElement,
  PointElement,
  LineElement,
  Title,
} from 'chart.js'

ChartJS.register(
  ArcElement, Tooltip, Legend,
  CategoryScale, LinearScale,
  BarElement, PointElement, LineElement, Title
)

const page = usePage()

const reviewStatusByType = computed(() => page.props.reviewStatusByType || {})

const filters = ref({
  start: page.props.filters?.start || '',
  end: page.props.filters?.end || '',
})

const applyFilter = () => {
  router.get(route('dashboard'), {
    start_date: filters.value.start,
    end_date: filters.value.end,
  }, {
    preserveState: true,
    replace: true,
  })
}

const getCount = (label) => page.props.counts?.[label] ?? 0

const reviewBreakdown = computed(() => page.props.reviewBreakdown || {})

const doughnutData = computed(() => {
  const breakdown = reviewBreakdown.value
  return {
    labels: Object.keys(breakdown).map(arabicReviewLabel),
    datasets: [{
      data: Object.values(breakdown),
      backgroundColor: ['#22C55E', '#EF4444', '#FBBF24', '#9CA3AF'],
    }],
  }
})

const stackedBarReviewData = computed(() => {
  const types = Object.keys(reviewStatusByType.value)
  const statuses = ['approved', 'rejected', 'pending', 'not_reviewed']

  const colors = {
    approved: '#22C55E',
    rejected: '#EF4444',
    pending: '#FBBF24',
    not_reviewed: '#9CA3AF',
  }

  return {
    labels: types.map(t => ({
      medical: 'طبي',
      educational: 'تعليمي',
      humanitarian: 'إنساني',
    }[t.toLowerCase()] || t)),

    datasets: statuses.map(status => ({
      label: {
        approved: 'تمت الموافقة',
        rejected: 'مرفوض',
        pending: 'قيد المراجعة',
        not_reviewed: 'لم يتم المراجعة بعد',
      }[status],
      backgroundColor: colors[status],
      data: types.map(type => reviewStatusByType.value[type]?.[status] || 0),
      stack: 'review',
    }))
  }
})

const stackedBarData = computed(() => {
  const byStatus = page.props.requestsByTypeByStatus || {}
  const types = Object.keys(byStatus)
  return {
    labels: types,
    datasets: [
      {
        label: 'تم الإرسال',
        data: types.map(t => byStatus[t].submitted || 0),
        backgroundColor: '#3B82F6',
      },
      {
        label: 'مسودة',
        data: types.map(t => byStatus[t].draft || 0),
        backgroundColor: '#FBBF24',
      },
    ],
  }
})

const arabicReviewLabel = (status) => {
  switch (status) {
    case 'approved': return 'تمت الموافقة'
    case 'pending': return 'قيد المراجعة'
    case 'rejected': return 'مرفوض'
    case 'returned': return 'معاد للتعديل'
    case 'not_reviewed':
    case null:
    case '':
    default: return 'لم يتم المراجعة بعد'
  }
}

const approvedAmounts = computed(() => page.props.approvedAmountsByType || {})
const approvedAmount = computed(() => {
  const amounts = page.props.approvedAmountsByType || {}
  return Object.values(amounts).reduce((sum, val) => sum + (parseFloat(val) || 0), 0).toLocaleString()
})
const recent = computed(() => page.props.recentApps || [])
</script>

<template>
  <AppLayout>
    <template #header>
      <h2 class="text-2xl font-semibold">📊 لوحة المعلومات</h2>
    </template>

    <div class="space-y-8 p-6">

      <!-- 🔎 فلترة بالتاريخ -->
      <div class="flex flex-col md:flex-row items-start md:items-center gap-4">
        <div class="flex items-center gap-2">
          <label for="startDate">📅 من:</label>
          <input
            id="startDate"
            type="date"
            v-model="filters.start"
            class="border rounded px-2 py-1"
          />
        </div>
        <div class="flex items-center gap-2">
          <label for="endDate">📅 إلى:</label>
          <input
            id="endDate"
            type="date"
            v-model="filters.end"
            class="border rounded px-2 py-1"
          />
        </div>
        <button
          @click="applyFilter"
          class="bg-blue-500 text-white px-4 py-2 rounded shadow"
        >
          🔍 تطبيق الفلتر
        </button>
      </div>

      <!-- 📨 الطلبات المقدمة حسب النوع -->
      <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div
          v-for="label in ['Educational (Submitted)', 'Humanitarian (Submitted)', 'Medical (Submitted)']"
          :key="label"
          class="bg-blue-50 p-4 rounded-lg shadow text-center"
        >
          <p class="text-sm text-gray-600">
            {{
              label === 'Educational (Submitted)' ? 'طلب تعليمي (مقدم)' :
              label === 'Humanitarian (Submitted)' ? 'طلب إنساني (مقدم)' :
              label === 'Medical (Submitted)' ? 'طلب طبي (مقدم)' : label
            }}
          </p>
          <p class="mt-2 text-2xl font-bold">{{ getCount(label) }}</p>
        </div>
      </div>
      
      <!-- 🧾 حالة مراجعة اللجنة -->
      <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div
          v-for="(value, status) in reviewBreakdown"
          :key="status ?? 'not-reviewed'"
          class="bg-purple-50 p-4 rounded-lg shadow text-center"
        >
          <p class="text-sm text-gray-600">{{ arabicReviewLabel(status) }}</p>
          <p class="mt-2 text-2xl font-bold">{{ value }}</p>
        </div>
      </div> 
      <div class="grid grid-cols-1 md:grid-cols-1 gap-4">

      <div class="bg-white p-4 rounded-lg shadow flex flex-col justify-center items-center">
        <h3 class="font-medium text-center mb-1">💰 إجمالي المبلغ الموافق عليه</h3>
        <p class="text-3xl font-bold text-green-600">
          {{ approvedAmount }} ₪
        </p>
      </div>
      </div>
      <!-- 📈 الرسوم البيانية -->
      <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- الحالة -->
        
        <div class="bg-white p-4 rounded-lg shadow flex flex-col">
          <h3 class="font-medium mb-2 text-center">🧾 حالة الطلبات المقدمة حسب مراجعة اللجنة</h3>
          <div class="flex-1 flex justify-center items-center">
            <div class="w-64 h-64">
              <Doughnut
                class="w-full h-full"
                :data="doughnutData"
                :options="{
                  maintainAspectRatio: false,
                  plugins: {
                    legend: {
                      position: 'bottom',
                      labels: {
                        font: { size: 12 },
                      }
                    }
                  }
                }"
              />
            </div>
          </div>
        </div>

        <!-- النوع مقابل الحالة -->
        
<div class="bg-white p-4 rounded-lg shadow flex flex-col">
  <h3 class="font-medium mb-2 text-center">📋 الطلبات المقدمة حسب النوع وحالة المراجعة</h3>
  <div class="flex-1 h-64">
    <Bar
      class="w-full h-full"
      :data="stackedBarReviewData"
      :options="{
        maintainAspectRatio: false,
        responsive: true,
        plugins: {
          legend: {
            position: 'bottom',
            labels: {
              font: { size: 12 }
            }
          },
          title: {
            display: false
          }
        },
        scales: {
          x: { stacked: true },
          y: { stacked: true }
        }
      }"
    />
  </div>
</div>

        <!-- 💰 المبلغ الموافق عليه حسب نوع المساعدة -->
      <div class="bg-white p-4 rounded-lg shadow flex flex-col">
        <h3 class="font-medium text-center mb-2">💰 المبلغ الموافق عليه حسب نوع المساعدة</h3>
        <div class="space-y-2">
          <div
            v-for="(amount, type) in approvedAmounts"
            :key="type"
            class="flex justify-between border-b pb-1 text-sm"
          >
            <span>
              {{
                type === 'Medical' ? 'طبي' :
                type === 'Educational' ? 'تعليمي' :
                type === 'Humanitarian' ? 'إنساني' : type
              }}
            </span>
            <span class="font-semibold text-green-600">
              {{ Number(amount || 0).toLocaleString() }} ₪
            </span>
          </div>
        </div>
      </div>
      </div>

      <!-- 🛠️ إجراءات سريعة -->
      <div class="space-y-4">
        <h3 class="font-medium">إجراءات سريعة</h3>
        <div class="flex flex-col md:flex-row gap-2">
          <Link
            href="/applications/create"
            class="px-4 py-2 bg-green-500 text-white rounded shadow text-center"
          >+ إنشاء طلب جديد</Link>
          <button
            @click="$inertia.get(route('applications.index'), { sort:'desc' })"
            class="px-4 py-2 bg-blue-500 text-white rounded shadow"
          >🔍 عرض جميع الطلبات</button>
        </div>
      </div>

    </div>
  </AppLayout>
</template>