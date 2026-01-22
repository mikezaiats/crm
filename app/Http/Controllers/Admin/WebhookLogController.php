<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WebhookLog;
use Illuminate\Http\Request;

class WebhookLogController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request)
    {
        $webhookLogs = WebhookLog::query();

        if ($request->has('webhook_name')) {
            $webhookLogs->webhookLog($request->get('webhook_name'));
        }

        if ($request->has('from_date') && is_valid_date($request->get('from_date'))) {
            $webhookLogs->createdAtFrom($request->get('from_date'));
        }

        if ($request->has('to_date') && is_valid_date($request->get('to_date'))) {
            $webhookLogs->createdAtTo($request->get('to_date'));
        }

        if ($request->has('webhook_url')) {
            $webhookLogs->url($request->get('webhook_url'));
        }

        if ($request->has('response')) {
            $webhookLogs->response($request->get('response'));
        }

        $webhookLogs = $webhookLogs->latest('id')->paginate();

        return view('templates.crm.admin.webhook_logs.index', compact('webhookLogs', 'request'));
    }

    public function show($id)
    {
        $webhookLog = WebhookLog::findOrFail($id);

        return view('templates.crm.admin.webhook_logs.show', compact('webhookLog'));
    }

    public function destroy($id)
    {
        WebhookLog::findOrFail($id)->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }
}
