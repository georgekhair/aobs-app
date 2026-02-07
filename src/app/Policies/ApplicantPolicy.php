<?php

namespace App\Policies;

use App\Models\Applicant;
use App\Models\User;

class ApplicantPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('application.view');
    }

    public function view(User $user, Applicant $applicant): bool
    {
        if ($applicant->status === 'draft') {
            return $user->hasPermissionTo('application.view_draft');
        }

        return $user->hasPermissionTo('application.view');
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('application.create');
    }

    public function update(User $user, Applicant $applicant): bool
    {

        return true;
    }

    public function delete(User $user, Applicant $applicant): bool
    {
        return $user->hasPermissionTo('application.delete') && $applicant->status === 'draft';
    }

    public function clone(User $user, Applicant $applicant): bool
    {
        return $user->hasPermissionTo('application.clone')
            && $applicant->status !== 'draft'
            && in_array($applicant->review_status, ['approved', 'rejected']);
    }

    public function review(User $user, Applicant $applicant): bool
    {
        return $user->hasPermissionTo('application.review');
    }

    public function submitReview(User $user, Applicant $applicant): bool
    {
        return $this->review($user, $applicant);
    }

    public function approve(User $user, Applicant $applicant): bool
    {
        return $user->hasPermissionTo('application.approve');
    }

    public function reject(User $user, Applicant $applicant): bool
    {
        return $user->hasPermissionTo('application.reject');
    }

    public function return(User $user, Applicant $applicant): bool
    {
        return $user->hasPermissionTo('application.return');
    }

    public function restore(User $user, Applicant $applicant): bool
    {
        return false;
    }

    public function forceDelete(User $user, Applicant $applicant): bool
    {
        return false;
    }
}
