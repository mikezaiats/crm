<?php

namespace App\Http\Controllers\Admin;

use App\Models\OAuthClient;
use App\Models\ThirdPartyLog;
use Illuminate\Http\Request;

class ThirdPartyLogController
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request)
    {
        $logs = ThirdPartyLog::query();

        if ($oauthClientId = $request->get('oauth_client_id')) {
            $logs->where('oauth_client_id', $oauthClientId);
        }

        if ($createdAt = $request->get('created_at')) {
            $logs->whereDate('created_at', $createdAt);
        }

        if ($ipAddress = $request->get('ip_address')) {
            $logs->where('ip_address', $ipAddress);
        }

        if ($method = $request->get('method')) {
            $logs->where('method', $method);
        }

        if ($responseStatus = $request->get('response_status')) {
            $logs->where('response_code', $responseStatus);
        }

        if ($requestUri = $request->get('url')) {
            $logs->where('url', 'like', "%{$requestUri}%");
        }

        $logs = $logs
            ->with('oauthClient')
            ->latest('id')
            ->paginate();

        $methods = ['post', 'get', 'put', 'delete'];

        $oauthClients = OAuthClient::latest()->get(['id', 'name']);

        return view('templates.crm.admin.third-party-logs.index', compact('logs', 'request', 'methods', 'oauthClients'));
    }

    public function show($id)
    {
        $readonly = null;
        if (!$this->user->can('edit-third_party_log')) {
            $readonly = 'disabled';
        }

        $log = ThirdPartyLog::query()
            ->with('oauthClient')
            ->findOrFail($id);

        return $this->edit($log, $readonly);
    }

    public function edit(ThirdPartyLog $log, $readonly = null)
    {
        return view('templates.crm.admin.third-party-logs.edit', compact('log', 'readonly'));
    }
}
