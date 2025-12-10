<?php

namespace App\Http\Controllers\Admin;

use Exception;
use App\Models\Role;
use App\Models\ErrorLog;
use App\Models\Transaction;
use App\Models\UserLoginLog;
use Illuminate\Http\Request;
use App\Jobs\ProcessDataExportJob;
use App\Http\Controllers\Controller;

class UserLoginLogController extends Controller
{
    public function index(Request $request, $export = 0)
    {
        $login_log = UserLoginLog::query();

        $login_log->whereHas('application', function ($a) {
            $a->userApplications();
        });

        if ($request->has('user')) {
            $name = $request->get('user');
            $login_log->whereHas('application', function ($q) use ($name) {
                $q->whereHas('user', function ($u) use ($name) {
                    $u->name($name);
                })->orWhereHas('company', function ($c) use ($name) {
                    $c->name($name);
                });
            });
        }

        if ($request->has('email')) {
            $email = $request->get('email');
            $login_log->whereHas('user', function ($u) use ($email) {
                $u->email($email);
            });
        }

        if ($request->has('role_id')) {
            $role_id = $request->get('role_id');
            $login_log->whereHas('user', function ($u) use ($role_id) {
                $u->roleId($role_id);
            });
        }

        if ($request->has('browser')) {
            $login_log->browser($request->get('browser'));
        }

        if ($request->has('device_type')) {
            $login_log->deviceType($request->get('device_type'));
        }

        if ($request->has('has_deposited')) {
            $login_log->whereHas('application', function ($query) {
                $query->whereHas('transaction', function ($query) {
                    $query->whereHas('transactionType', function ($query) {
                        $query->keys(['deposit','deposit_correction'])->where('status', Transaction::STATUS_APPROVED);
                    });
                });
            });
        }

        if ($request->has('has_trading_account')) {
            $login_log->whereHas('application', function ($query) {
                $query->hasReal();
            });
        }

        if ($request->has('app_ids')) {
            $login_log->appIds($request->get('app_ids'));
        }

        if ($request->has('platform')) {
            $login_log->platform($request->get('platform'));
        }

        if ($request->has('ip_address')) {
            $login_log->ipAddress(explode(',', (string) $request->get('ip_address')));
        }

        if ($request->has('from_date') && is_valid_date($request->get('from_date'))) {
            $login_log->fromDate($request->get('from_date'));
        }

        if ($request->has('to_date') && is_valid_date($request->get('to_date'))) {
            $login_log->toDate($request->get('to_date'));
        }

        $login_log = $login_log->with([
            'user.role:id,display_name',
            'application'
        ])
        ->latest('id');

        if ($export) {
            return $login_log;
        }

        $login_log = $login_log->with('loginsWithSameIp')->paginate();

        $local_ip_address_lookup = UserLoginLog::$local_ip_address_lookup;

        $roles = Role::query()->pluck('display_name', 'id')->toArray();

        return view('templates.crm.admin.user_login_log.index', compact(
            'login_log',
            'request',
            'local_ip_address_lookup',
            'roles'
        ));
    }

    public function export(Request $request)
    {
        try {
            $query = $this->index(request: $request, export: true);

            ProcessDataExportJob::dispatch(
                exportType: 'user_login_logs',
                baseQuery: $query->toSql(),
                bindings: $query->getBindings(),
                filters: $request->all(),
                user: auth()->user(),
                fileName: 'User Login Logs',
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
