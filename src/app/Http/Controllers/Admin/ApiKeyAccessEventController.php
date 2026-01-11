<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ApiKeyAccessEvent;
use Illuminate\Http\Request;

class ApiKeyAccessEventController extends Controller
{
    public function index(Request $request)
    {
        $api_access_events = ApiKeyAccessEvent::query();

        if ($request->has('ip_address')) {
            $api_access_events->ipAddress($request->get('ip_address'));
        }

        if ($request->has('url')) {
            $api_access_events->url($request->get('url'));
        }

        if ($request->has('request')) {
            $api_access_events->request($request->get('request'));
        }

        if ($request->has('api_key_id')) {
            $api_key_id_selected = $request->get('api_key_id');
            $api_access_events->whereHas('apiKey', function ($c) use ($api_key_id_selected) {
                $c->name($api_key_id_selected);
            });
        }

        $api_access_events = $api_access_events->with(['apiKey'])->latest('id')->paginate();

        return view('templates.crm.admin.api_key_access_event.index', compact('api_access_events', 'request'));
    }

    public function show($id)
    {
        $api_access_event = ApiKeyAccessEvent::with(['apiKey'])->findOrFail($id);

        $readonly = null;
        if (!auth()->user()?->can('edit-api_key_access_event')) {
            $readonly = 'disabled';
        }

        return $this->edit($api_access_event, $readonly);
    }

    public function edit(ApiKeyAccessEvent $api_access_event, $readonly = null)
    {
        return view('templates.crm.admin.api_key_access_event.edit', compact('api_access_event', 'readonly'));
    }

    public function destroy(Request $request, $id)
    {
        $api_access_event = ApiKeyAccessEvent::findOrFail($id);

        $api_access_event->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }
}
