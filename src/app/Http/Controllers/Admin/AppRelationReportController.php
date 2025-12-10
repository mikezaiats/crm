<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Jobs\ProcessDataExportJob;
use App\Models\Application;
use App\Models\AppRelationLog;
use App\Models\ErrorLog;
use App\Models\RegulationEntity;
use App\Models\User;
use Illuminate\Http\Request;
use Throwable;

class AppRelationReportController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request, $export = 0)
    {
        $user = $this->user;

        $closers = User::getActiveCloserUsers();

        $followers = User::getActiveFollowerUsers();

        $applications = Application::query()->userApplications();

        $regulation_entities = RegulationEntity::getRegulationEntities();

        if ($request->has('application_id')) {
            $application_id = $request->get('application_id');
            $applications->identifierId($application_id);
        }

        if ($request->has('name')) {
            $applications->name($request->get('name'));
        }

        if ($request->has('email')) {
            $applications->email($request->get('email'));
        }

        $referral_selected = $request->get('referral');
        if (!empty($referral_selected)) {
            $applications->whereHas('appRelation', function ($c) use ($referral_selected) {
                $c->whereIn('parent_app_id', $referral_selected);
            });
        }

        $follower_selected = $request->get('follower');
        if (!empty($follower_selected)) {
            $applications->whereHas('appRelation', function ($c) use ($follower_selected) {
                $c->whereIn('follower_app_id', $follower_selected);
            });
        }

        $closer_selected = $request->get('closer');
        if (!empty($closer_selected)) {
            $applications->whereHas('appRelation', function ($c) use ($closer_selected) {
                $c->whereIn('closer_app_id', $closer_selected);
            });
        }

        if ($request->has('comment')) {
            $applications->whereHas('appRelationLogs', function ($q) use ($request) {
                $q->comment($request->get('comment'));
            });
        }

        if ($request->has('country')) {
            $applications->country($request->get('country'));
        }

        if ($request->has('citizenship')) {
            $applications->citizenship($request->get('citizenship'));
        }

        if ($request->has('mt_accounts')) {
            $applications->mtAccount($request->get('mt_accounts'));
        }

        if ($request->has('from_app_date') && is_valid_date($request->get('from_app_date'))) {
            $applications->whereDate('created_at', '>=', $request->get('from_app_date'));
        }

        if ($request->has('to_app_date') && is_valid_date($request->get('to_app_date'))) {
            $applications->whereDate('created_at', '<=', $request->get('to_app_date'));
        }

        if ($request->has('has_deposited')) {
            $applications->hasDeposit();
        }

        if ($request->has('min_deposit_amount')) {
            $applications->depositFrom($request->get('min_deposit_amount'));
        }

        if ($request->has('max_deposit_amount')) {
            $applications->depositTo($request->get('max_deposit_amount'));
        }

        if ($request->has('has_withdrawal')) {
            $applications->hasWithdrawn();
        }

        if ($request->has('min_withdraw_amount')) {
            $applications->withdrawFrom($request->get('min_withdraw_amount'));
        }

        if ($request->has('max_withdraw_amount')) {
            $applications->withdrawTo($request->get('max_withdraw_amount'));
        }

        if ($request->has('regulation_entity')) {
            $applications->affiliateWebsite($request->get('regulation_entity'));
        }

        if ($request->has('relationship_changed')) {
            $applications->RelationshipChangedCount();
        }

        if ($request->has('has_not_withdrawal')) {
            $applications->hasNotWithdrawn();
        }

        if ($request->has('has_not_deposited')) {
            $applications->hasNotDeposit();
        }

        if ($request->has('has_trading_account')) {
            $applications->hasReal();
        }

        $applications->latest('id')->with([
            'mainUser.application.appType',
            'mainUser.application.company.country',
            'mainUser.country',
            'mainUser.userCitizenship',
            'affiliateWebsite.regulationEntity',
            'appType:id,display_name',
        ]);

        if ($export) {
            return $applications->with([
                'appRelationLogs.followerApplication.mainUser',
                'appRelationLogs.closerApplication.mainUser',
                'appRelationLogs.parentApplication.mainUser',
                'appRelationLogs.executedBy'
            ]);
        }

        $applications = $applications->with([
            'appRelation.followerApplication.mainUser',
            'appRelation.closerApplication.mainUser',
            'appRelation.parentApplication.mainUser',
            'appRelation.latestLog',
            'appOpportunityOption.opportunityOption',
        ])
          ->withCount('relationLogCount')
          ->withAggregate('latestLogin', 'created_at')
          ->paginate();

        return view('templates.crm.admin.reports.app_relations', compact(
            'applications',
            'request',
            'regulation_entities',
            'closers',
            'followers',
        ));
    }

    public function show($app_id)
    {
        $user_app = Application::query()->with(['mainUser'])->findOrFail($app_id);

        $app_relation_logs = AppRelationLog::query()
        ->where('child_app_id', $app_id)
        ->with([
            'followerApplication.mainUser',
            'closerApplication.mainUser',
            'parentApplication.mainUser',
            'executedBy'
        ])->latest('id')->paginate();

        return view('templates.crm.admin.reports.show', compact('user_app', 'app_relation_logs'));
    }

    public function export(Request $request)
    {
        try {
            $query = $this->index(request: $request, export: true);

            ProcessDataExportJob::dispatch(
                exportType: 'app_relation_histories',
                baseQuery: $query->toSql(),
                bindings: $query->getBindings(),
                filters: $request->all(),
                user: auth()->user(),
                fileName: 'App Relation History',
            );

            session()->flash('info', __('content.export_send_by_mail'));
        } catch (Throwable $e) {
            session()->flash('info', __('content.request_failed'));

            ErrorLog::query()->create([
                'user_id' => auth()->user()?->id,
                'application_id' => auth()->user()?->application_id,
                'table_name' => 'export',
                'error' => $e->getMessage(),
                'ip_address' => ip_address(),
                'request' => json_encode($request->request->all()),
            ]);
        }

        return redirect()->back();
    }
}
