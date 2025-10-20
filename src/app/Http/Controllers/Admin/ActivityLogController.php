<?php

namespace App\Http\Controllers\Admin;

use App\Models\ActivityLog;
use App\Models\Application;
use App\Models\CompanyAuthorizedIndividualDocument;
use App\Models\CompanyAuthorizedSignatoryDocument;
use App\Models\CompanyDocument;
use App\Models\CompanyHoldersOwnersDocument;
use App\Models\UserDocument;
use Illuminate\Http\Request;

class ActivityLogController
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request)
    {
        $logs = ActivityLog::query();

        if ($request->has('log_name')) {
            $logs->logName($request->get('log_name'));
        }

        if ($request->has('description')) {
            $logs->description($request->get('description'));
        }

        if ($request->has('causer_id')) {
            $logs->causerId($request->get('causer_id'));
        }

        if ($request->has('subject_type')) {
            $className = str_replace('\\\\', '\\', $request->get('subject_type'));

            if (class_exists($className)) {
                $logs->subjectType(app($className));
            }
        }

        if ($request->has('subject_id')) {
            $logs->subjectId($request->get('subject_id'));
        }

        if ($request->has('properties')) {
            $logs->properties($request->get('properties'));
        }

        if ($request->has('from_date')) {
            $logs->fromDate($request->get('from_date'));
        }

        if ($request->has('to_date')) {
            $logs->toDate($request->get('to_date'));
        }

        if ($request->has('ip_address')) {
            $logs->ipAddress($request->get('ip_address'));
        }

        $logs = $logs->with([
            'causer.application',
            'causer.role:id,name',
        ])
        ->latest('id')
        ->paginate();

        return view('templates.crm.admin.activity-log.index', compact('logs', 'request'));
    }

    public function show($id)
    {
        $readonly = null;
        if (!$this->user->can('edit-activity_log')) {
            $readonly = 'disabled';
        }

        $log = ActivityLog::query()->findOrFail($id);

        return $this->edit($log, $readonly);
    }

    public function edit(ActivityLog $log, $readonly = null)
    {
        return view('templates.crm.admin.activity-log.edit', compact('log', 'readonly'));
    }

    public function documentsActivity($id)
    {
        $application = Application::query()
            ->whereHas('user', function ($query) use ($id) {
                $query->where('id', $id);
            })
            ->with([
                'user.userDocument',
                'company.companyDocuments',
                'company.companyManagers.managerDocument',
                'company.companyHoldersOwners.userDocument',
                'company.companyIndividuals.individualDocument',
                'company.companySignatories.signatoryDocument'
            ])
            ->firstOrFail();

        $company_documents = $application?->company?->companyDocuments?->pluck('id')->flatten() ?: [];

        $company_holder_owner_documents = $application?->company?->companyHoldersOwners
            ?->map(fn ($holder) => $holder->userDocument?->pluck('id'))->flatten() ?: [];

        $company_individual_documents = $application?->company?->companyIndividuals
            ?->map(fn ($individual) => $individual->individualDocument?->pluck('id'))->flatten() ?: [];

        $company_signatory_documents = $application?->company?->companySignatories
            ?->map(fn ($signatory) => $signatory->signatoryDocument?->pluck('id'))->flatten() ?: [];

        $user_documents = $application?->user?->map(fn ($user) => $user->userDocument?->pluck('id'))->collapse()->flatten() ?: [];

        $user_document_activity = $this->fetchAndFormatDocumentActivity(UserDocument::class, $user_documents);

        $company_document_activity = $this->fetchAndFormatDocumentActivity(CompanyDocument::class, $company_documents);

        $company_holder_owner_document_activity = $this->fetchAndFormatDocumentActivity(CompanyHoldersOwnersDocument::class, $company_holder_owner_documents);

        $company_individual_document_activity = $this->fetchAndFormatDocumentActivity(CompanyAuthorizedIndividualDocument::class, $company_individual_documents);

        $company_signatory_document_activity = $this->fetchAndFormatDocumentActivity(CompanyAuthorizedSignatoryDocument::class, $company_signatory_documents);

        $all_activities = array_merge($user_document_activity, $company_document_activity, $company_holder_owner_document_activity, $company_individual_document_activity, $company_signatory_document_activity);

        return view('templates.crm.admin.activity-log.documents-activity', compact('all_activities', 'application'));
    }

    // Refactored function to handle repeated logic
    private function fetchAndFormatDocumentActivity($documentType, $documentIds)
    {
        return ActivityLog::query()->with(['causer'])->whereIn('subject_id', $documentIds)
            ->where('subject_type', $documentType)
            ->get()
            ->map(function ($activity) {
                $activity = $activity->toArray();
                $activity = $this->updatePath($activity, 'attributes');
                $activity = $this->updatePath($activity, 'old');
                $activity = $this->updatePath($activity, 'new');

                return $activity;
            })
            ->filter(function ($activity) {
                return $this->hasPath($activity);
            })
            ->map(function ($activity) {
                return [
                    'path' => $activity['properties']['attributes']['path'] ?? null,
                    'type' => $activity['properties']['attributes']['type'] ?? null,
                    'causer' => $activity['causer']['application_id'] ?? 'N/A',
                    'causer_name' => (isset($activity['causer']['application_id'])) ? $activity['causer']['first_name'] . ' ' . $activity['causer']['last_name'] : 'N/A',
                    'created_at' => $activity['created_at'],
                    'event' => $activity['event'],
                ];
            })
            ->values()
            ->toArray();
    }

    private function prependAssetPath($path)
    {
        return asset('/storage/user-documents/' . $path);
    }

    private function updatePath($activity, $attribute)
    {
        if (isset($activity['properties'][$attribute]['path'])) {
            $activity['properties'][$attribute]['path'] = $this->prependAssetPath($activity['properties'][$attribute]['path']);
        }

        return $activity;
    }

    private function hasPath($activity)
    {
        return isset($activity['properties']['attributes']['path'])
        || isset($activity['properties']['old']['path'])
        || isset($activity['properties']['new']['path']);
    }
}
