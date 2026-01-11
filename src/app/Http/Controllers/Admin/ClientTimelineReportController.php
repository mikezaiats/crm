<?php

namespace App\Http\Controllers\Admin;

use Exception;
use App\Models\Comment;
use App\Models\ErrorLog;
use App\Models\CallHistory;
use App\Jobs\ProcessDataExportJob;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class ClientTimelineReportController extends Controller
{
    public function index(Request $request, $export = 0)
    {
        $agents_list = CallHistory::join('users', 'agent_user_id', '=', 'users.id')
            ->selectRaw('DISTINCT(agent_user_id) as id , CONCAT(first_name, " " , last_name) as name')
            ->pluck('name', 'id')
            ->toArray();

        $comments_employees_list = Comment::join('users', 'admin_user_id', '=', 'users.id')
            ->selectRaw('DISTINCT(admin_user_id) as id , CONCAT(first_name, " " , last_name) as name')
            ->pluck('name', 'id')
            ->toArray();

        $comments = DB::table('comments')
            ->select([
                'comments.created_at',
                'comments.deleted_at',
                DB::raw("CASE
                    WHEN model_type = 'App\\\Models\\\Transaction' THEN CONCAT(transaction_user.first_name, ' ', transaction_user.last_name)
                    WHEN model_type = 'App\\\Models\\\Ticket' THEN CONCAT(ticket_user.first_name, ' ', ticket_user.last_name)
                    WHEN model_type = 'App\\\Models\\\Application' THEN CONCAT(application_user.first_name, ' ', application_user.last_name)
                    WHEN model_type = 'App\\\Models\\\Order' THEN CONCAT(order_user.first_name, ' ', order_user.last_name)
                    WHEN model_type = 'App\\\Models\\\PartnershipLead' THEN CONCAT(partnership_user.first_name, ' ', partnership_user.last_name)
                    WHEN model_type = 'App\\\Models\\\ContactRequest' THEN contact_requests.name
                    ELSE 'client'
                    END AS 'client'"),
                DB::raw("'comments' AS source"),
                DB::raw("CONCAT(employee.first_name ,' ', employee.last_name) AS employee"),
                'action_type',
                'comments.comment',
            ])
            ->leftJoin('users AS employee', 'admin_user_id', '=', 'employee.id')
            ->leftJoin('tickets', function ($t) {
                $t->on('model_id', '=', 'tickets.id')
                    ->where('model_type', '=', 'App\\Models\\Ticket')
                    ->leftJoin('users as ticket_user', 'tickets.user_id', '=', 'ticket_user.id');
            })
            ->leftJoin('users AS application_user', function ($a) {
                $a->on('model_id', '=', 'application_user.application_id')
                    ->where('model_type', '=', 'App\\Models\\Application');
            })
            ->leftJoin('transactions', function ($trans) {
                $trans->on('model_id', '=', 'transactions.id')
                    ->where('model_type', '=', 'App\\Models\\Transaction')
                    ->leftJoin('users as transaction_user', 'transactions.user_id', '=', 'transaction_user.id');
            })
            ->leftJoin('orders', function ($o) {
                $o->on('model_id', '=', 'orders.id')
                    ->where('model_type', '=', 'App\\Models\\Order')
                    ->leftJoin('users as order_user', 'orders.user_id', '=', 'order_user.id');
            })
            ->leftJoin('partnership_leads', function ($p) {
                $p->on('model_id', '=', 'partnership_leads.id')
                    ->where('model_type', '=', 'App\\Models\\PartnershipLead')
                    ->leftJoin('users as partnership_user', 'partnership_leads.user_id', '=', 'partnership_user.id');
            })
            ->leftJoin('contact_requests', function ($c) {
                $c->on('model_id', '=', 'contact_requests.id')
                    ->where('model_type', '=', 'App\\Models\\ContactRequest');
            });

        $calls = DB::table('calls_history')
            ->select([
                'calls_history.created_at',
                'calls_history.deleted_at',
                DB::raw("CONCAT(client.first_name ,' ', client.last_name) AS client"),
                DB::raw("'calls_history' AS source"),
                DB::raw("CONCAT(employee.first_name ,' ', employee.last_name) AS employee"),
                DB::raw("'Call' AS action_type"),
                DB::raw("'' AS comment"),
            ])
            ->leftJoin('users AS employee', 'agent_user_id', '=', 'employee.id')
            ->leftJoin('users AS client', 'client_user_id', '=', 'client.id');

        if ($request->has('employees')) {
            $comments->whereIn('admin_user_id', $request->get('employees'));
            $calls->whereIn('client_user_id', $request->get('employees'));
        }

        if ($request->has('actions')) {
            $comments->whereIn('action_type', $request->get('actions'));
        }

        if ($request->has('actions')) {
            $comments->whereIn('action_type', $request->get('actions'));
        }

        if ($request->has('from_date') && is_valid_date($request->get('from_date'))) {
            $calls->whereDate('calls_history.created_at', '>=', $request->get('from_date'));
            $comments->whereDate('comments.created_at', '>=', $request->get('from_date'));
        }

        if ($request->has('to_date') && is_valid_date($request->get('to_date'))) {
            $calls->whereDate('calls_history.created_at', '<=', $request->get('to_date'));
            $comments->whereDate('comments.created_at', '<=', $request->get('to_date'));
        }

        $calls_and_comments = $comments->unionAll($calls);

        $result = DB::table(DB::raw("({$calls_and_comments->toSql()}) AS calls_and_comments"))
            ->mergeBindings($calls_and_comments)
            ->select('created_at', 'source', 'action_type', 'comment', 'client', 'employee')
            ->orderBy('created_at', 'desc');

        if ($export) {
            return $result;
        }

        $result = $result->paginate();

        $employees = $agents_list + $comments_employees_list;
        $actions = Comment::$comments_action_types_list;

        return view('templates.crm.admin.client_timeline_report.index', compact('result', 'request', 'employees', 'actions'));
    }

    public function export(Request $request)
    {
        try {
            $query = $this->index(request: $request, export: true);

            ProcessDataExportJob::dispatch(
                exportType: 'client_timelines',
                baseQuery: $query->toSql(),
                bindings: $query->getBindings(),
                filters: $request->all(),
                user: auth()->user(),
                fileName: 'Client Timeline Report'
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
