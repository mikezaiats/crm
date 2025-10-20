<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ApiKey;
use Illuminate\Http\Request;

class ApiKeyController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request)
    {
        $api_keys = ApiKey::query();

        if ($request->has('name')) {
            $api_keys->name($request->get('name'));
        }

        if ($request->has('key')) {
            $api_keys->key($request->get('key'));
        }

        $api_keys = $api_keys
        ->withCount('accessEvents')
        ->withAggregate('latestEvent', 'created_at')
        ->latest('id')
        ->paginate();

        return view('templates.crm.admin.api_key.index', compact('api_keys', 'request'));
    }

    public function create()
    {
        $statuses = ApiKey::$statuses;

        return view('templates.crm.admin.api_key.create', compact('statuses'));
    }

    public function store(Request $request)
    {
        $statuses = ApiKey::$statuses;
        $api_key = $this->validate(request(), [
            'name' => 'required|string|max:191',
            'status' => 'required|integer|in:'.implode(',', array_keys($statuses)),
        ]);

        $api_key['key'] = ApiKey::generate();

        ApiKey::query()->create($api_key);

        $request->session()->flash('success', trans('content.added_successfully'));

        return redirect()->route('api-keys.index');
    }

    public function show($id, $locale = null)
    {
        if (!$locale) {
            $locale = locale();
        }

        $readonly = null;
        if (!$this->user->can('edit-api_key')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $locale, $readonly);
    }

    public function edit($id, $locale = 'en', $readonly = null)
    {
        $api_key = ApiKey::findOrFail($id);

        return view('templates.crm.admin.api_key.edit', compact('api_key', 'readonly'));
    }

    public function update(Request $request, $id)
    {
        $api_key = ApiKey::findOrFail($id);
        $statuses = ApiKey::$statuses;

        $rules = [
            'name' => 'required|string|max:191',
            'status' => 'required|integer|in:'.implode(',', array_keys($statuses)),
            'key' => 'required|string|size:64',
        ];

        $this->validate(request(), $rules);

        $api_key->name = $request->get('name');
        $api_key->status = $request->get('status');
        $api_key->key = $request->get('key');
        $api_key->save();

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->route('api-keys.index');
    }

    public function destroy(Request $request, $id)
    {
        $api_key = ApiKey::findOrFail($id);
        $api_key->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }
}
