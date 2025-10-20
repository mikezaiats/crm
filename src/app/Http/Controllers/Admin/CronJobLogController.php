<?php

namespace App\Http\Controllers\Admin;

use App\Models\CronJobLog;
use Illuminate\Http\Request;

class CronJobLogController
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request)
    {
        $logs = CronJobLog::query();

        if ($request->has('command')) {
            $logs->searchByCommand($request->get('command'));
        }

        if ($request->has('status')) {
            $logs->searchByStatus($request->get('status'));
        }

        if ($request->has('payload')) {
            $logs->searchByPayload($request->get('payload'));
        }

        $logs = $logs->latest('id')->paginate();

        $statuses = CronJobLog::$statuses;

        return view('templates.crm.admin.cron-job-log.index', compact('logs', 'request', 'statuses'));
    }

    public function show($id)
    {
        $readonly = null;
        if (!$this->user->can('edit-cron_job_logs')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $readonly);
    }

    public function edit($id, $readonly = null)
    {
        $log = CronJobLog::query()->findOrFail($id);

        return view('templates.crm.admin.cron-job-log.edit', compact('log', 'readonly'));
    }
}
