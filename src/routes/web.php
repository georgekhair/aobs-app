<?php

use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Cookie;
use Inertia\Inertia;

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\ApplicantReviewController;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;

// Public route
Route::get('/', fn () => Inertia::render('Welcome', [
    'canLogin'       => Route::has('login'),
    'canRegister'    => Route::has('register'),
    'laravelVersion' => Application::VERSION,
    'phpVersion'     => PHP_VERSION,
]));

Route::get('/csrf-cookie', function () {
    return response()->json(['status' => 'ok']);
});

// Authenticated & Verified Users
Route::middleware(['auth', 'verified'])->group(function () {

    /**
     * SECRETARY & ADMIN: Routes that MUST come before dynamic {applicant} routes
     */
    Route::middleware('role:secretary|admin')->group(function () {
        Route::get('/applications/create', [ApplicationController::class, 'create'])->name('applications.create');
        Route::post('/applications', [ApplicationController::class, 'store'])->name('applications.store');
        Route::get('/applications/{applicant}/edit', [ApplicationController::class, 'edit'])->name('applications.edit');
        Route::put('/applications/{applicant}', [ApplicationController::class, 'update'])->name('applications.update');
        Route::delete('/applications/{applicant}', [ApplicationController::class, 'destroy'])->name('applications.destroy');
        Route::post('/applications/{applicant}/clone', [ApplicationController::class, 'clone'])->name('applications.clone');
        Route::post('/applications/{applicant}/submit', [ApplicationController::class, 'submit'])->name('applications.submit')->middleware('can:application.submit');
    });

    /**
     * COMMITTEE & ADMIN: Review-related routes
     */
    Route::middleware('role:secretary|committee|admin')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('/applications/{applicant}/review', [ApplicantReviewController::class, 'create'])
            ->name('applications.review.form')
            ->can('application.review');

        Route::post('/applications/{applicant}/review', [ApplicantReviewController::class, 'store'])
            ->name('applications.review.submit')
            ->can('application.review');


    });

    /**
     * ADMIN ONLY: Logs and user management
     */
    Route::middleware('role:admin')->group(function () {
        Route::get('/activity-log', [ActivityLogController::class, 'index'])->name('activity-log.index');

        Route::prefix('admin')->name('admin.')->group(function () {
            Route::get('/users', [UserManagementController::class, 'index'])->name('users.index');
            Route::post('/users', [UserManagementController::class, 'store'])->name('users.store');
            Route::put('/users/{user}', [UserManagementController::class, 'update'])->name('users.update');
            Route::delete('/users/{user}', [UserManagementController::class, 'destroy'])->name('users.destroy');
        });
    });

    /**
     * ALL AUTHENTICATED USERS
     */
    Route::get('/applications', [ApplicationController::class, 'index'])->name('applications.index');
    Route::get('/applications/{applicant}/activity-log', [ApplicationController::class, 'activityLog'])->name('applications.activity-log');

    // NOTE: This must come AFTER all static routes like `/create`, `/edit`, `/review`
    Route::get('/applications/{applicant}', [ApplicationController::class, 'show'])->name('applications.show');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');


    Route::get('/test-session', function (\Illuminate\Http\Request $request) {
        return response()->json([
            'csrf_from_meta' => $request->header('X-CSRF-TOKEN'),
            'csrf_from_session' => $request->session()->token(),
            'user' => auth()->user(),
            'session_cookie' => $request->cookie('aobs_session'),
        ]);
    });
});

// Auth scaffolding
require __DIR__ . '/auth.php';
