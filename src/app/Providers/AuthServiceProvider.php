<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\Applicant;
use App\Policies\ApplicantPolicy;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    //protected $policies = [
      //  Applicant::class => ApplicantPolicy::class,
    //];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        $this->registerPolicies();

        //
        // Define custom Gates if you want, e.g.:
        Gate::define('application.approve', fn($user, $app) => $user->hasPermissionTo('application.approve'));
        Gate::define('application.return',  fn($user, $app) => $user->hasPermissionTo('application.return'));
        // …etc…
    }
}
