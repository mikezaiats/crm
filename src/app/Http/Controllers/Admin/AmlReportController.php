<?php

namespace App\Http\Controllers\Admin;

use Exception;
use Carbon\Carbon;
use App\Models\User;
use App\Models\Country;
use App\Models\ErrorLog;
use App\Models\AmlResult;
use App\Models\MtAccount;
use App\Models\Application;
use Illuminate\Http\Request;
use App\Models\RegulationEntity;
use Illuminate\Support\Facades\DB;
use App\Jobs\ProcessDataExportJob;
use App\Http\Controllers\Controller;
use App\Helpers\ArrayPaginationHelper;
use App\Models\MTSync\Real\MTRealAccount;
use Illuminate\Database\Eloquent\Builder;

class AmlReportController extends Controller
{
    public function index(Request $request, $export = 0)
    {
        $aml_report = Application::query()
            ->userApplications()
            ->leftJoin('mt_accounts', function ($join) {
                $join->on('applications.id', '=', 'mt_accounts.application_id')
                    ->whereNull('mt_accounts.deleted_at');
            })
            ->select(
                'applications.*',
                DB::raw('GROUP_CONCAT(mt_accounts.login SEPARATOR ", ") as logins'),
                DB::raw('GROUP_CONCAT(mt_accounts.id SEPARATOR ", ") as mt_id')
            )
            ->groupBy('applications.id');

        if (!$request->has('with_no_aml_users')) {
            $aml_report->whereHas('mainUser.amlResult');
        }

        if ($request->has('from_app_date') && is_valid_date($request->get('from_app_date'))) {
            $aml_report->whereDate('applications.created_at', '>=', $request->get('from_app_date'));
        }

        if ($request->has('to_app_date') && is_valid_date($request->get('to_app_date'))) {
            $aml_report->whereDate('applications.created_at', '<=', $request->get('to_app_date'));
        }

        if ($request->has('type')) {
            $aml_report->whereHas('mainUser', function ($q) use ($request) {
                $q->whereHas('amlResult', function ($a) use ($request) {
                    $a->byType($request->type);
                });
            });
        }

        if ($request->has('entity')) {
            $entity = $request->get('entity');
            $aml_report->whereHas('affiliateWebsite', function ($query) use ($entity) {
                $query->whereHas('regulationEntity', function ($query) use ($entity) {
                    $query->whereIn('id', $entity);
                });
            });
        }

        if ($request->has('app_ids')) {
            $aml_report->whereIn('applications.id', explode(',', (string) $request->get('app_ids')));
        }

        if ($request->has('countries')) {
            $aml_report->whereHas('mainUser', function ($q) use ($request) {
                $q->whereIn('country_id', $request->get('countries'));
            });
        }

        if ($request->has('nationalities')) {
            $aml_report->whereHas('mainUser', function ($q) use ($request) {
                $q->whereIn('citizenship_id', $request->get('nationalities'));
            });
        }

        if ($request->has('age_group')) {
            $aml_report->whereHas('mainUser', function ($q) use ($request) {
                if ($request->get('age_group') == '60+') {
                    $sixtyYearsAgo = Carbon::now()->subYears(60)->startOfYear();
                    $q->where('birthdate', '<=', $sixtyYearsAgo);

                    return $q;
                }

                $ageRange = explode('-', $request->get('age_group'));
                $dateFrom = Carbon::now()->subYears($ageRange[0])->endOfYear();
                $dateTo = Carbon::now()->subYears($ageRange[1])->startOfYear();
                $q->whereBetween('birthdate', [$dateFrom, $dateTo]);
            });
        }

        if ($request->has('high_risk')) {
            $aml_report->whereHas('mainUser', function ($q) use ($request) {
                $q->whereHas('country', function ($q) use ($request) {
                    $q->whereHas('riskLevels', function ($q2) {
                        $q2->whereIn('risk_level', ['3', '4', '5']);
                    });
                });
            });
        }

        $aml_report = $aml_report->with([
            'appType',
            'affiliateWebsite.regulationEntity',
            'mainUser.country',
            'mainUser.userCitizenship',
            'mainUser.amlResult',
            'disabledApplication',
            'archivedApplication',
            'suspendedApplication',
        ]);

        $activeDateFilterEnabled = $request->has('active_from_date') && is_valid_date($request->get('active_from_date'))
            && $request->has('active_to_date') && is_valid_date($request->get('active_to_date'));

        // loop on top of each record and check if it in active ids then return the result
        if ($activeDateFilterEnabled) {
            $active_from_date = $request->date('active_from_date')->startOfDay();
            $active_to_date = $request->date('active_to_date')->startOfDay();

            $activeAccounts = $this->getActiveAccounts(
                $active_from_date,
                $active_to_date,
            );

            $aml_report = $aml_report->get()->map(function ($item) use ($activeAccounts) {
                $mt_ids = explode(', ', $item->mt_id);
                $isActive = false;
                foreach ($mt_ids as $mt_id) {
                    if (in_array($mt_id, $activeAccounts)) {
                        $isActive = true;

                        break;
                    }
                }

                if (request()->has('active_only') && !$isActive) {
                    return;
                }

                $item->isActive = $isActive;

                return $item;
            })->filter(function ($item) {
                return !is_null($item);
            });
        }

        if ($export) {
            return $activeDateFilterEnabled ? $aml_report : $aml_report->get();
        }

        $aml_report = $activeDateFilterEnabled ? ArrayPaginationHelper::paginate($request, $aml_report) : $aml_report->paginate();

        $entities = RegulationEntity::query()->pluck('name', 'id')->toArray();

        $countries = Country::query()->pluck('name', 'id')->toArray();

        $nationalities = Country::query()->pluck('nationality', 'id')->toArray();

        $types = AmlResult::$TYPES;

        $ageGroups = User::$age_ranges;

        return view('templates.crm.admin.aml_report.index', compact('aml_report', 'entities', 'types', 'request', 'countries', 'nationalities', 'ageGroups'));
    }

    public function export(Request $request)
    {
        try {
            $collection = $this->index(request: $request, export: true);

            ProcessDataExportJob::dispatch(
                exportType: 'aml_reports',
                filters: $request->all(),
                user: auth()->user(),
                fileName: 'AML Report',
                collectionData: $collection,
            );
            session()->flash('info', __('content.export_send_by_mail'));
        } catch (Exception $e) {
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

    private function getActiveAccounts($from, $to)
    {
        $activeAccounts = [];

        // getting all mt accounts
        $mt_real_account_ids = MtAccount::query()
        ->whereHas('application', function ($a) {
            $a->active()->userApplications();
        })->whereHas('mtGroup', function ($g) {
            $g->whereIn('account_type', ['real']);
        })->pluck('id')->toArray();

        if (count($mt_real_account_ids)) {
            $activeAccounts = MTRealAccount::query()
            ->select(['id', 'mt_account_id'])
            ->whereIntegerInRaw('mt_account_id', $mt_real_account_ids)
            ->where(function (Builder $query) use ($from, $to) {
                $query->whereHas('mt5Deals', function ($q) use ($from, $to) {
                    $q->whereBetween('time', [$from, $to]);
                })->orWhereHas('mt4Trades', function ($q) use ($from, $to) {
                    $q->whereBetween('open_time', [$from, $to]);
                });
            })
            ->toBase()
            ->pluck('mt_account_id')
            ->toArray();
        }

        return $activeAccounts;
    }

    public function getAmlResults($applicationId)
    {
        $aml_results = AmlResult::query()
            ->select('id', 'user_id', 'result')
            ->whereHas('user.application', function ($a) use ($applicationId) {
                $a->userApplications();
                $a->where('id', $applicationId);
            })
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => $aml_results,
        ]);
    }
}
