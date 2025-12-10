<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\ArrayPaginationHelper;
use App\Http\Controllers\Controller;
use App\Jobs\ProcessDataExportJob;
use App\Models\Application;
use App\Models\AppParentRelation;
use App\Models\ErrorLog;
use App\Models\Transaction;
use App\Models\TransactionType;
use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LeadsWidgetController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request, $export = 0)
    {
        $child = AppParentRelation::query()->where('parent_app_id', $this->user->application_id)->pluck('child_app_ids')->first();

        $data = [];

        if ($child) {
            $applications_ids = json_decode($child, true);

            $applications = Application::query()->whereIn('id', $applications_ids);

            if ($request->name) {
                $applications->name($request->get('name'));
            }

            if ($request->has('email')) {
                $applications->email($request->get('email'));
            }

            if ($request->has('has_deposited')) {
                $applications->hasDeposit();
            }

            if ($request->has('has_withdrawal')) {
                $applications->hasWithdrawn();
            }

            $child_ids = $applications->pluck('id')->toArray();

            $deposit = TransactionType::query()->whereIn('key', ['deposit', 'deposit_correction'])->pluck('id')->toArray();
            $withdraw = TransactionType::query()->whereIn('key', ['withdrawal', 'withdrawal_correction'])->pluck('id')->toArray();

            $deposits = implode(',', (array) $deposit);
            $withdraws = implode(',', (array) $withdraw);
            $transaction_summary = [];

            if ($child_ids) {
                $transactions = Transaction::select(
                    DB::raw('application_id'),
                    DB::raw("SUM(CASE WHEN transaction_type_id in ($deposits) THEN usd_amount ELSE 0 END) AS total_deposits"),
                    DB::raw("SUM(CASE WHEN transaction_type_id in ($withdraws) THEN usd_amount ELSE 0 END) AS total_withdrawals"),
                    DB::raw("SUM(CASE WHEN transaction_type_id in ($deposits) THEN 1 ELSE 0 END) AS num_deposits"),
                    DB::raw("SUM(CASE WHEN transaction_type_id in ($withdraws) THEN 1 ELSE 0 END) AS num_withdrawals"),
                    DB::raw('MIN(created_at) AS first_deposit_date'),
                    DB::raw('MAX(created_at) AS last_deposit_date'),
                )->where('status', Transaction::STATUS_APPROVED)->whereIntegerInRaw('application_id', $child_ids);

                $transactions = $transactions->groupBy('application_id')->get()->toArray();

                foreach ($transactions as $app_trans) {
                    $transaction_summary[$app_trans['application_id']] = [
                        'total_deposits' => $app_trans['total_deposits'],
                        'first_deposit_date' => $app_trans['first_deposit_date'],
                        'last_deposit_date' => $app_trans['last_deposit_date'],
                        'total_withdrawals' => $app_trans['total_withdrawals'],
                        'num_deposits' => $app_trans['num_deposits'],
                        'num_withdrawals' => $app_trans['num_withdrawals'],
                    ];
                }
            }

            $users = User::query()->whereIntegerInRaw('application_id', $child_ids)->get()->mapWithKeys(function ($item) {
                return [$item->application_id => $item];
            });

            foreach ($child_ids as $child_id) {
                if (!isset($transaction_summary[$child_id])) {
                    $transaction_summary[$child_id] = [
                        'total_deposits' => 0,
                        'first_deposit_date' => null,
                        'last_deposit_date' => null,
                        'total_withdrawals' => 0,
                        'num_deposits' => 0,
                        'num_withdrawals' => 0,
                    ];
                }
            }

            foreach ($transaction_summary as $app_id => $summary) {
                $data[] = [
                    'app_id' => $app_id,
                    'user_name' => $users[$app_id]->first_name . ' ' . $users[$app_id]->last_name,
                    'email' => $users[$app_id]->email,
                    'total_deposits' => $summary['total_deposits'],
                    'first_deposit_date' => $summary['first_deposit_date'],
                    'last_deposit_date' => $summary['last_deposit_date'],
                    'total_withdrawals' => $summary['total_withdrawals'],
                    'num_deposits' => $summary['num_deposits'],
                    'num_withdrawals' => $summary['num_withdrawals'],
                ];
            }
            if ($export) {
                return $data;
            }
            $data = ArrayPaginationHelper::paginate($request, $data);
        }

        return view('templates.crm.admin.report_analytic.leads_details', compact('data', 'request'));
    }

    public function export(Request $request)
    {
        try {
            $collection = $this->index(request: $request, export: true);

            ProcessDataExportJob::dispatch(
                exportType: 'lead_widgets',
                filters: $request->all(),
                user: auth()->user(),
                fileName: 'Leads Data',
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
}
