<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use App\Models\Applicant;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $start = $request->input('start_date');
        $end = $request->input('end_date');

        // Parse to Carbon dates if valid
        $startDate = $start ? Carbon::parse($start)->startOfDay() : null;
        $endDate = $end ? Carbon::parse($end)->endOfDay() : null;

        // Helper to apply date filters
        $withDate = function ($query) use ($startDate, $endDate) {
            if ($startDate)
                $query->where('created_at', '>=', $startDate);
            if ($endDate)
                $query->where('created_at', '<=', $endDate);
        };

        // 1) Counts
        $submitted = Applicant::where('status', 'submitted')->where($withDate)->count();
        $drafts = Applicant::where('status', 'draft')->where($withDate)->count();

        // 1b) avg days to submit
        $avgDays = Applicant::where('status', 'submitted')
            ->where($withDate)
            ->select(DB::raw('AVG(DATEDIFF(updated_at, created_at)) as avg_diff'))
            ->value('avg_diff') ?? 0;

        // 2) Assistance-type counts (submitted only)
        $medicalSubmitted = Applicant::where('status', 'submitted')
            ->whereHas('assistanceRequest', fn($q) => $q->where('medical', true))
            ->where($withDate)->count();

        $humanitarianSubmitted = Applicant::where('status', 'submitted')
            ->whereHas('assistanceRequest', fn($q) => $q->where('humanitarian', true))
            ->where($withDate)->count();

        $educationalSubmitted = Applicant::where('status', 'submitted')
            ->whereHas('assistanceRequest', fn($q) => $q->where('educational', true))
            ->where($withDate)->count();

        // 2b) Drafts
        $medicalDrafts = Applicant::where('status', 'draft')
            ->whereHas('assistanceRequest', fn($q) => $q->where('medical', true))
            ->where($withDate)->count();

        $humanitarianDrafts = Applicant::where('status', 'draft')
            ->whereHas('assistanceRequest', fn($q) => $q->where('humanitarian', true))
            ->where($withDate)->count();

        $educationalDrafts = Applicant::where('status', 'draft')
            ->whereHas('assistanceRequest', fn($q) => $q->where('educational', true))
            ->where($withDate)->count();

        // 3) Status breakdown
        $statusBreakdown = Applicant::select('status', DB::raw('count(*) as total'))
            ->when($startDate, fn($q) => $q->where('created_at', '>=', $startDate))
            ->when($endDate, fn($q) => $q->where('created_at', '<=', $endDate))
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

        // 3b) Stacked bar
        $requestsByTypeByStatus = [];
        foreach (['medical', 'humanitarian', 'educational'] as $field) {
            $label = ucfirst($field);
            $requestsByTypeByStatus[$label] = [
                'submitted' => Applicant::where('status', 'submitted')
                    ->whereHas('assistanceRequest', fn($q) => $q->where($field, true))
                    ->where($withDate)->count(),
                'draft' => Applicant::where('status', 'draft')
                    ->whereHas('assistanceRequest', fn($q) => $q->where($field, true))
                    ->where($withDate)->count(),
            ];
        }

        // 4) Approved amount
        $approvedAmountsByType = [];

        foreach (['medical', 'educational', 'humanitarian'] as $type) {
            $approvedAmountsByType[ucfirst($type)] = Applicant::where('review_status', 'approved')
                ->whereHas('assistanceRequest', fn($q) => $q->where($type, true))
                ->where($withDate)
                ->sum('review_to_pay_amount');
        }

        // 5) Recent apps
        $recentApps = Applicant::when($startDate, fn($q) => $q->where('created_at', '>=', $startDate))
            ->when($endDate, fn($q) => $q->where('created_at', '<=', $endDate))
            ->latest()
            ->take(5)
            ->get(['id', 'applicant_name', 'status', 'created_at']);

        // 6) Review status breakdown for submitted apps only
        $reviewBreakdown = Applicant::where('status', 'submitted')
            ->when($startDate, fn($q) => $q->where('created_at', '>=', $startDate))
            ->when($endDate, fn($q) => $q->where('created_at', '<=', $endDate))
            ->select('review_status', DB::raw('count(*) as total'))
            ->groupBy('review_status')
            ->pluck('total', 'review_status')
            ->toArray();

        $reviewStatusByType = [];
        $types = ['medical', 'educational', 'humanitarian'];
        $statuses = ['approved', 'rejected', 'pending', null];

        foreach ($types as $type) {
            $label = ucfirst($type);
            foreach ($statuses as $status) {
                $query = Applicant::where('status', 'submitted')
                    ->whereHas('assistanceRequest', fn($q) => $q->where($type, true));

                if ($status === null) {
                    $query->whereNull('review_status');
                } else {
                    $query->where('review_status', $status);
                }

                // ✅ THIS IS CRITICAL
                if ($startDate) {
                    $query->where('created_at', '>=', $startDate);
                }
                if ($endDate) {
                    $query->where('created_at', '<=', $endDate);
                }

                $reviewStatusByType[$label][$status ?? 'not_reviewed'] = $query->count();
            }
        }


        return Inertia::render('Dashboard', [
            'counts' => [
                'Submitted Apps' => $submitted,
                'Draft Apps' => $drafts,
                'Avg Days to Submit' => round($avgDays, 1),
                'Medical (Submitted)' => $medicalSubmitted,
                'Medical (Draft)' => $medicalDrafts,
                'Humanitarian (Submitted)' => $humanitarianSubmitted,
                'Humanitarian (Draft)' => $humanitarianDrafts,
                'Educational (Submitted)' => $educationalSubmitted,
                'Educational (Draft)' => $educationalDrafts,
            ],
            'statusBreakdown' => $statusBreakdown,
            'requestsByTypeByStatus' => $requestsByTypeByStatus,
            'approvedAmountsByType' => $approvedAmountsByType,
            'reviewBreakdown' => $reviewBreakdown,
            'reviewStatusByType' => $reviewStatusByType,
            'recentApps' => $recentApps,
            'filters' => [
                'start' => $start,
                'end' => $end,
            ],
        ]);
    }
}