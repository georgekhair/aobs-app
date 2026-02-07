<?php

namespace App\Http\Controllers;



use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Illuminate\Support\Facades\Log;
use Illuminate\Auth\Access\AuthorizationException;
use Spatie\Activitylog\Models\Activity;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Carbon;

use App\Models\{
    Applicant,
    FamilyMember,
    Student,
    MarriedMember,
    HousingInfo,
    AssistanceRequest,
    HealthAndLiving
};

class ApplicationController extends Controller
{
    use AuthorizesRequests;
    public function index(Request $request)
{
    //$query = Applicant::query();
    $query = Applicant::with('assistanceRequest');

    if (Auth::user()->hasRole('committee')) {
        $query->where('status', '!=', 'draft');
    }

    // 1) SEARCH by name or ID#
    if ($search = $request->input('search')) {
        $query->where(function ($q) use ($search) {
            $q->where('applicant_name', 'like', "%{$search}%")
              ->orWhere('id_number', 'like', "%{$search}%");
        });
    }

    // 2) FILTER by status (submitted vs draft)
    if ($status = $request->input('status')) {
        $query->where('status', $status);
    }

    // 3) FILTER by review_status
    if ($reviewStatus = $request->input('review_status')) {
        $query->where('review_status', $reviewStatus);
    }
    // 3b) FILTER by assistance type
    if ($type = $request->input('assistance_type')) {
        $query->whereHas('assistanceRequest', fn($q) => $q->where($type, true));
    }
    // 4) FILTER by date range
    if ($dateFrom = $request->input('date_from')) {
        $query->whereDate('created_at', '>=', $dateFrom);
    }

    if ($dateTo = $request->input('date_to')) {
        $query->whereDate('created_at', '<=', $dateTo);
    }

    // 5) SORT by creation date
    if ($sort = $request->input('sort')) {
        $dir = in_array($sort, ['asc', 'desc']) ? $sort : 'desc';
        $query->orderBy('created_at', $dir);
    } else {
        $query->latest();
    }

    // 6) PAGINATE and carry forward the query string
    $applications = $query->paginate(10)->withQueryString();

    return Inertia::render('Applications/Index', [
        'applications' => $applications,
        'filters' => $request->only([
            'search',
            'status',
            'sort',
            'review_status',
            'date_from',
            'date_to',
        ]),
    ]);
}


    public function create()
    {
        // blank form
        return Inertia::render('Applications/Form');
    }

    public function store(Request $request)
    {
        // 1) decode any JSON‐encoded arrays/objects from the FormData
        $jsonFields = [
            'family_members',
            'students',
            'married_members',
            'housing_info',
            'assistance_request',
        ];
        $data = $request->all();
        foreach ($jsonFields as $f) {
            if (isset($data[$f]) && is_string($data[$f])) {
                $data[$f] = json_decode($data[$f], true) ?: [];
            }
        }

        // 2) validate
        $request->validate([
            'applicant_name' => 'required|string|max:255',
            'id_number'      => 'required|string|max:50',
            'id_type'        => 'required|in:palestinian,israeli',
            'documents.*'    => 'file|mimes:pdf,jpg,jpeg,png|max:10240',
        ]);

        // 3) persist atomically
        DB::transaction(function () use ($data, $request) {
            // core applicant
            $applicant = Applicant::create([
                'applicant_name'   => $data['applicant_name']   ?? '',
                'beneficiary_name' => $data['beneficiary_name'] ?? '',
                'birth_date'       => $data['birth_date']       ?? null,
                'id_number'        => $data['id_number']        ?? '',
                'id_type'          => $data['id_type']          ?? '',
                'occupation'       => $data['occupation']       ?? '',
                'address'          => $data['address']          ?? '',
                'phone'            => $data['phone']            ?? '',
                'status'           => 'draft',
            ]);

            // family, students, married
            foreach ($data['family_members']  ?? [] as $row) {
                $applicant->familyMembers()->create($row);
            }
            foreach ($data['students']        ?? [] as $row) {
                $applicant->students()->create($row);
            }
            foreach ($data['married_members'] ?? [] as $row) {
                $applicant->marriedMembers()->create($row);
            }

            // one-to-one housing & assistance
            if (!empty($data['housing_info'])) {
                $applicant->housingInfo()->create($data['housing_info']);
            }
            if (!empty($data['assistance_request'])) {
                $applicant->assistanceRequest()->create($data['assistance_request']);
            }

            // health & living
            $applicant->healthAndLiving()->create([
                'health_description' => $data['health_description'] ?? '',
                'living_description' => $data['living_description'] ?? '',
                'notes'              => $data['notes']              ?? '',
            ]);

            // document uploads
            if ($request->hasFile('documents')) {
                foreach ($request->file('documents') as $file) {
                    $path = $file->store('documents', 'public');
                    $applicant->documents()->create([
                        'file_path'    => $path,
                        'original_name'=> $file->getClientOriginalName(),
                    ]);
                }
            }
        });

        return redirect()
            ->route('applications.index')
            ->with('success', 'تم حفظ الطلب بنجاح');
    }

    public function edit(Applicant $applicant)
    {

        if (in_array($applicant->review_status, ['approved', 'rejected'])) {
            return response()->json(['message' => 'Cannot edit an approved or rejected application.'], 403);
        }
        $this->authorize('update', $applicant);

        // eager-load all relations
        $applicant->load([
            'familyMembers',
            'students',
            'marriedMembers',
            'housingInfo',
            'healthAndLiving',
            'assistanceRequest',
            'documents',
        ]);

        activity()
        ->causedBy(auth()->user())
        ->performedOn($applicant)
        ->withProperties([
            'action' => 'viewed edit form',
        ])
        ->log('User opened application edit page');

        // flatten into a single props array
        return Inertia::render('Applications/Form', [
            'applicant' => [
                ...$applicant->toArray(),

                'family_members'   => $applicant->familyMembers,
                'students'         => $applicant->students,
                'married_members'  => $applicant->marriedMembers,

                'housing_info' => [
                    'housing_type'   => optional($applicant->housingInfo)->housing_type,
                    'has_insurance'  => (bool) optional($applicant->housingInfo)->has_insurance,
                    'insurance_type' => optional($applicant->housingInfo)->insurance_type,
                    'has_unrwa_card' => (bool) optional($applicant->housingInfo)->has_unrwa_card,
                    'has_car'        => (bool) optional($applicant->housingInfo)->has_car,
                    'family_assets'  => optional($applicant->housingInfo)->family_assets,
                    'number_of_workers'            => optional($applicant->housingInfo)->number_of_workers,
                    'monthly_income'               => optional($applicant->housingInfo)->monthly_income,
                    'receives_ministry_assistance' => (bool) optional($applicant->housingInfo)->receives_ministry_assistance,
                    'ministry_assistance_details' => optional($applicant->housingInfo)->ministry_assistance_details ?? '',
                    'receives_other_assistance'    => (bool) optional($applicant->housingInfo)->receives_other_assistance,
                    'other_assistance_details'    => optional($applicant->housingInfo)->other_assistance_details ?? '',
                    'association_assistance'       => optional($applicant->housingInfo)->association_assistance ?? '',
                ],

                'health_description' => optional($applicant->healthAndLiving)->health_description,
                'living_description' => optional($applicant->healthAndLiving)->living_description,
                'notes'              => optional($applicant->healthAndLiving)->notes,

                'assistance_request' => [
                    'medical'          => (bool) optional($applicant->assistanceRequest)->medical,
                    'humanitarian'     => (bool) optional($applicant->assistanceRequest)->humanitarian,
                    'educational'      => (bool) optional($applicant->assistanceRequest)->educational,
                    'has_documents'    => (bool) optional($applicant->assistanceRequest)->has_documents,
                    'surgery_location' => optional($applicant->assistanceRequest)->surgery_location,
                ],
                'documents' => $applicant->documents->map(function($doc) {
                    return [
                        'id'            => $doc->id,
                        'name'          => $doc->original_name,
                        'download_url'  => Storage::url($doc->file_path),
                    ];
                })->toArray(),
            ],
        ]);

        foreach ($applicant->documents as $doc) {
            \Log::info(sprintf(
                "Doc #%d → path: %s → exists on disk? %s",
                $doc->id,
                $doc->file_path,
                Storage::disk('public')->exists($doc->file_path) ? '✅ yes' : '❌ no'
            ));
        }

    }

    public function update(Request $request, Applicant $applicant)
    {

        // 1) decode JSON‐encoded arrays/objects
        $jsonFields = [
            'family_members',
            'students',
            'married_members',
            'housing_info',
            'assistance_request',
        ];
        $data = $request->all();
        foreach ($jsonFields as $f) {
            if (isset($data[$f]) && is_string($data[$f])) {
                $data[$f] = json_decode($data[$f], true) ?: [];
            }
        }

        // 1a) decode the list of document IDs to delete
        $deleted = [];
        if (isset($data['deleted_documents']) && is_string($data['deleted_documents'])) {
            $deleted = json_decode($data['deleted_documents'], true) ?: [];
        }

        // 2) validate
        $request->validate([
            'applicant_name' => 'required|string|max:255',
            'id_number'      => 'required|string|max:50',
            'id_type'        => 'required|in:palestinian,israeli',
            'documents.*'    => 'file|mimes:pdf,jpg,jpeg,png|max:10240',
        ]);

        // 3) transactionally update everything
        DB::transaction(function () use ($data, $request, $applicant, $deleted) {
            // 3a) delete any “to be removed” docs
            if (!empty($deleted)) {
                $toDelete = $applicant
                    ->documents()
                    ->whereIn('id', $deleted)
                    ->get();
                foreach ($toDelete as $doc) {
                    Storage::disk('public')->delete($doc->file_path);
                    $doc->delete();
                }
            }

            // 3b) update core applicant
            $applicant->update([
                'applicant_name'   => $data['applicant_name']   ?? '',
                'beneficiary_name' => $data['beneficiary_name'] ?? '',
                'birth_date'       => $data['birth_date']       ?? null,
                'id_number'        => $data['id_number']        ?? '',
                'id_type'          => $data['id_type']          ?? '',
                'occupation'       => $data['occupation']       ?? '',
                'address'          => $data['address']          ?? '',
                'phone'            => $data['phone']            ?? '',
                //'status'           => 'submitted',
            ]);

            // 3c) wipe & re‐create family / student / married lists
            $applicant->familyMembers()->delete();
            $applicant->students()->delete();
            $applicant->marriedMembers()->delete();
            foreach ($data['family_members']  ?? [] as $r) {
                $applicant->familyMembers()->create($r);
            }
            foreach ($data['students']        ?? [] as $r) {
                $applicant->students()->create($r);
            }
            foreach ($data['married_members'] ?? [] as $r) {
                $applicant->marriedMembers()->create($r);
            }

            // 3d) upsert housing & assistance one‐to‐ones
            $applicant->housingInfo()
                ->updateOrCreate([], $data['housing_info'] ?? []);

            $applicant->assistanceRequest()
                ->updateOrCreate([], $data['assistance_request'] ?? []);

            // 3e) upsert health & living
            $applicant->healthAndLiving()
                ->updateOrCreate([], [
                    'health_description' => $data['health_description'] ?? '',
                    'living_description' => $data['living_description'] ?? '',
                    'notes'              => $data['notes']              ?? '',
                ]);

            // 3f) attach any brand‐new uploaded documents
            if ($request->hasFile('documents')) {
                foreach ($request->file('documents') as $file) {
                    $path = $file->store('documents', 'public');
                    $applicant->documents()->create([
                        'file_path'     => $path,
                        'original_name' => $file->getClientOriginalName(),
                    ]);
                }
            }
        });

        return redirect()
            ->route('applications.index')
            ->with('success', 'تم تحديث الطلب بنجاح');
    }

    /**
     * Only allow deletion of draft applications
     */
    public function destroy(Applicant $applicant)
    {
        if ($applicant->status !== 'draft') {
            return back()->withErrors(['delete' => 'لا يمكن حذف الطلب إلا في حالة المسودة.']);
        }

        DB::transaction(function () use ($applicant) {
            // delete all relations first if needed
            $applicant->familyMembers()->delete();
            $applicant->students()->delete();
            $applicant->marriedMembers()->delete();
            $applicant->housingInfo()->delete();
            $applicant->assistanceRequest()->delete();
            $applicant->healthAndLiving()->delete();
            $applicant->documents()->delete();

            $applicant->delete();
        });

        return back()->with('success', 'تم حذف المسودة بنجاح.');
    }

    /**
     * Make a draft copy of an existing application (with all relations).
     */
    public function clone(Applicant $applicant)
    {
        DB::transaction(function () use (&$clone, $applicant) {
            // 1) Replicate the core applicant model, excluding the status and resetting review fields manually
            $clone = $applicant->replicate();

            $clone->status         = 'draft';
            $clone->review_status  = null;
            $clone->review_notes   = null;
            $clone->submitted_at   = null;
            $clone->approved_at    = null;
            $clone->rejected_at    = null;
            $clone->session_number = null;

            $clone->push();

            // 2) Copy has-many relationships
            foreach ([
                'familyMembers'   => $applicant->familyMembers,
                'students'        => $applicant->students,
                'marriedMembers'  => $applicant->marriedMembers,
            ] as $relation => $items) {
                foreach ($items as $item) {
                    $clone->{$relation}()->create($item->toArray());
                }
            }

            // 3) Copy one-to-one relationships
            if ($h = $applicant->housingInfo) {
                $clone->housingInfo()->create($h->toArray());
            }
            if ($a = $applicant->assistanceRequest) {
                $clone->assistanceRequest()->create($a->toArray());
            }
            if ($hl = $applicant->healthAndLiving) {
                $clone->healthAndLiving()->create($hl->toArray());
            }

            // 4) Copy document records, reusing the file paths
            foreach ($applicant->documents as $doc) {
                $clone->documents()->create([
                    'file_path'     => $doc->file_path,
                    'original_name' => $doc->original_name,
                ]);
            }
        });

        // Redirect to edit wizard on step 1
        return redirect()
            ->route('applications.edit', $clone->id)
            ->with('success', 'تم استنساخ الطلب كمسودة');
    }

    public function showReviewForm(Applicant $applicant)
    {
        $this->authorize('review', $applicant);
        return Inertia::render('Applications/ReviewForm', [
            'applicant' => $applicant,
        ]);
    }

    public function submitReview(Request $request, Applicant $applicant)
    {
        $this->authorize('submitReview', $applicant);
        // process review
    }

    public function approve(Applicant $applicant)
    {
        $this->authorize('approve', $applicant);

        // Approve logic…

        activity()
            ->causedBy(auth()->user())
            ->performedOn($applicant)
            ->withProperties([
                'status' => 'approved',
                'message' => 'Application approved by user',
            ])
            ->log('Application approved');

        return redirect()->back()->with('success', 'Application approved');
    }

    public function activityLog(Applicant $applicant)
    {
        $this->authorize('view', $applicant);

        $logs = Activity::where('subject_type', Applicant::class)
            ->where('subject_id', $applicant->id)
            ->latest()
            ->get()
            ->map(fn ($log) => [
                'id'          => $log->id,
                'description' => $log->description,
                'causer'      => $log->causer?->name ?? 'System',
                'properties'  => $log->properties,
                'created_at'  => $log->created_at->toDateTimeString(),
            ]);

        return Inertia::render('Applications/ActivityLog', [
            'applicant' => [
                'id'   => $applicant->id,
                'name' => $applicant->full_name ?? 'Applicant #' . $applicant->id,
            ],
            'logs' => $logs,
        ]);
    }

    public function show(Applicant $applicant)
    {
        $this->authorize('view', $applicant);

        $applicant->load([
            'familyMembers',
            'students',
            'marriedMembers',
            'housingInfo',
            'healthAndLiving',
            'assistanceRequest',
            'documents',
        ]);

        return Inertia::render('Applications/Show', [
            'applicant' => [
                ...$applicant->toArray(),

                'family_members'   => $applicant->familyMembers,
                'students'         => $applicant->students,
                'married_members'  => $applicant->marriedMembers,

                'housing_info' => [
                    'housing_type'   => optional($applicant->housingInfo)->housing_type,
                    'has_insurance'  => (bool) optional($applicant->housingInfo)->has_insurance,
                    'insurance_type' => optional($applicant->housingInfo)->insurance_type,
                    'has_unrwa_card' => (bool) optional($applicant->housingInfo)->has_unrwa_card,
                    'has_car'        => (bool) optional($applicant->housingInfo)->has_car,
                    'family_assets'  => optional($applicant->housingInfo)->family_assets,
                    'number_of_workers'            => optional($applicant->housingInfo)->number_of_workers,
                    'monthly_income'               => optional($applicant->housingInfo)->monthly_income,
                    'receives_ministry_assistance' => (bool) optional($applicant->housingInfo)->receives_ministry_assistance,
                    'ministry_assistance_details'  => optional($applicant->housingInfo)->ministry_assistance_details ?? '',
                    'receives_other_assistance'    => (bool) optional($applicant->housingInfo)->receives_other_assistance, // ← ADD THIS
                    'other_assistance_details'     => optional($applicant->housingInfo)->other_assistance_details ?? '',
                    'association_assistance'       => optional($applicant->housingInfo)->association_assistance,
                ],

                'health_description' => optional($applicant->healthAndLiving)->health_description,
                'living_description' => optional($applicant->healthAndLiving)->living_description,
                'notes'              => optional($applicant->healthAndLiving)->notes,

                'assistance_request' => [
                    'medical'          => (bool) optional($applicant->assistanceRequest)->medical,
                    'humanitarian'     => (bool) optional($applicant->assistanceRequest)->humanitarian,
                    'educational'      => (bool) optional($applicant->assistanceRequest)->educational,
                    'has_documents'    => (bool) optional($applicant->assistanceRequest)->has_documents,
                    'surgery_location' => optional($applicant->assistanceRequest)->surgery_location,
                ],

                'documents' => $applicant->documents->map(fn($doc) => [
                    'id'           => $doc->id,
                    'name'         => $doc->original_name,
                    'download_url' => Storage::url($doc->file_path),
                ]),
            ],
        ]);
    }

    public function submit(Applicant $applicant)
    {
        // Ensure user has permission
        $this->authorize('application.submit');

        // Prevent resubmission
        if ($applicant->status !== 'draft') {
            return redirect()->back()->with('error', 'Only draft applications can be submitted.');
        }

        $applicant->update([
            'status'       => 'submitted',
            'submitted_at' => Carbon::now(),
        ]);

        return redirect()->route('applications.index')->with('success', 'تم إرسال الطلب إلى اللجنة');
    }



}
