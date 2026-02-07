import { computed } from 'vue'
import { usePage } from '@inertiajs/vue3'

export default function useApplicantPermissions(app) {
  const page = usePage()
  const user = computed(() => page.props.auth.user)
  const permissions = computed(() => user.value?.permissions || [])

  const hasPermission = (perm) => permissions.value.includes(perm)

  const isDraft = computed(() => app.status === 'draft')
  const isSubmitted = computed(() => app.status !== 'draft')
  const isReviewed = computed(() =>
    ['approved', 'rejected'].includes(app.review_status)
  )
  const isPending = computed(() =>
    app.review_status === 'pending' || !app.review_status
  )

  return {
    isDraft,
    isSubmitted,
    isReviewed,
    isPending,

    canView: computed(() => {
        return (
            (isDraft.value && hasPermission('application.view_draft')) ||
            (isSubmitted.value && hasPermission('application.view'))
        )
    }),

    canEdit: computed(() =>
      hasPermission('application.edit') && isPending.value
    ),

    canDelete: computed(() =>
      hasPermission('application.delete') && isDraft.value
    ),

    canClone: computed(() =>
      hasPermission('application.clone') &&
      isSubmitted.value &&
      isReviewed.value
    ),
  }
}