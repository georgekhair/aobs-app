<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use Spatie\Activitylog\Models\Activity;

class ActivityLogController extends Controller
{
    public function index()
    {
        $logs = Activity::with(['causer', 'subject'])
            ->orderByDesc('created_at')
            ->limit(100)
            ->get()
            ->map(function ($log) {
                return [
                    'id'          => $log->id,
                    'description' => $log->description,
                    'causer'      => $log->causer?->name ?? 'System',
                    'subject_type'=> class_basename($log->subject_type),
                    'subject_id'  => $log->subject_id,
                    'properties'  => $log->properties,
                    'created_at'  => $log->created_at->toDateTimeString(),
                ];
            });

        return Inertia::render('ActivityLog/Index', [
            'logs' => $logs,
        ]);
    }
}
