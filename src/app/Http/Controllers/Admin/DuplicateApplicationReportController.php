<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\ArrayPaginationHelper;
use App\Http\Controllers\Controller;
use App\Models\ApplicationStatusTag;
use App\Models\ArchivedApplication;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DuplicateApplicationReportController extends Controller
{
    public function index(Request $request)
    {
        $users = User::query();

        $users = $users->with(['application', 'application.archivedApplication', 'application.disabledApplication'])
            ->join(
                DB::raw('(SELECT first_name , last_name FROM users GROUP BY first_name , last_name HAVING count(*) > 1 ) b'),
                function ($j) {
                    $j->on('users.first_name', '=', 'b.first_name')->on('users.last_name', '=', 'b.last_name');
                }
            );

        if ($request->has('name')) {
            $name = $request->get('name');
            $users->where('users.first_name', $name)
                ->orWhere('users.last_name', $name)
                ->orWhere(DB::raw("CONCAT(users.first_name, ' ', users.last_name)"), $name);
        }

        if ($request->has('email')) {
            $email = $request->get('email');
            $users->where('users.email', 'like', '%'.$email.'%');
        }

        if ($request->has('from_date') && is_valid_date($request->get('from_date'))) {
            $from_date = $request->get('from_date');
            $users->whereDate('users.created_at', '>=', $from_date);
        }

        if ($request->has('to_date') && is_valid_date($request->get('to_date'))) {
            $from_date = $request->get('from_date');
            $users->whereDate('users.created_at', '<=', $from_date);
        }

        if ($request->has('sort_by') && $request->get('sort_by') == 'name') {
            $users->orderByRaw("CONCAT(users.first_name, ' ' , users.last_name)");
        }

        $users = $users
            ->orderBy('created_at', 'desc')
            ->get();

        $arrr = [];
        foreach ($users as $item) {
            $arrr[mb_strtolower($item->first_name.' '.$item->last_name, 'UTF-8')][] = $item;
        }

        $users = ArrayPaginationHelper::paginate($request, $arrr);

        $archive_reasons = ArchivedApplication::$reasons;

        $archive_retainable = ArchivedApplication::$retainable;

        $disable_tags = ApplicationStatusTag::whereIn('type', ['disabled', 'other'])->pluck('comment', 'id')->toArray();

        return view('templates.crm.admin.report_analytic.duplicate_app', compact(
            'users',
            'request',
            'archive_reasons',
            'archive_retainable',
            'disable_tags'
        ));
    }
}
