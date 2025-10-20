<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OAuthClient;
use App\Models\OAuthClientConfigKey;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Validation\Rule;

class OAuthClientConfigKeyController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request)
    {
        $keys = OAuthClientConfigKey::query();

        if ($request->has('type')) {
            $keys->where('type', $request->get('type'));
        }

        if ($request->has('slug')) {
            $keys->where('slug', $request->get('slug'));
        }

        if ($request->has('name')) {
            $keys->where('name', $request->get('name'));
        }

        $keys = $keys->with(['clients'])->latest('id')->paginate();

        $clients = OAuthClient::pluck('name', 'id');

        $input_types = OAuthClientConfigKey::NEW_INPUT_TYPES;

        return view(
            'templates.crm.admin.oauth_client_config_key.index',
            compact('keys', 'request', 'clients', 'input_types')
        );
    }

    public function create()
    {
        $input_types = OAuthClientConfigKey::NEW_INPUT_TYPES;

        $groups = OAuthClientConfigKey::GROUPS;

        return view(
            'templates.crm.admin.oauth_client_config_key.create',
            compact('input_types', 'groups')
        );
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:191'],
            'slug' => ['required',
                'string',
                Rule::unique(OAuthClientConfigKey::class, 'slug')
                    ->where('type', $request->get('type'))
                    ->where('group', $request->get('group'))
            ],
            'type' => ['required', Rule::in(array_keys(OAuthClientConfigKey::NEW_INPUT_TYPES))],
            'group' => ['required', Rule::in(array_keys(OAuthClientConfigKey::GROUPS))],
        ]);

        OAuthClientConfigKey::query()->create($validated);

        $request->session()->flash('success', trans('content.added_successfully'));

        return redirect()->route('oauth-client-config-keys.index');
    }

    public function show($id)
    {
        $readonly = null;

        if (!$this->user->can('edit-oauth_client_config_key')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $readonly);
    }

    public function edit($id, $readonly = null)
    {
        $key = OAuthClientConfigKey::findOrFail($id);

        $input_types = OAuthClientConfigKey::NEW_INPUT_TYPES;

        $groups = OAuthClientConfigKey::GROUPS;

        return view(
            'templates.crm.admin.oauth_client_config_key.edit',
            compact('key', 'groups', 'readonly', 'input_types')
        );
    }

    public function update(Request $request, $id)
    {
        $key = OAuthClientConfigKey::query()->findOrFail($id);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:191'],
            'slug' => [
                'required',
                'string',
                Rule::unique(OAuthClientConfigKey::class, 'slug')->ignoreModel($key)
            ],
            'type' => ['required', Rule::in(array_keys(OAuthClientConfigKey::NEW_INPUT_TYPES))],
            'group' => ['required', Rule::in(array_keys(OAuthClientConfigKey::GROUPS))],
        ]);

        $key->update($validated);

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->route('oauth-client-config-keys.index');
    }

    public function destroy(Request $request, $id)
    {
        $client = OAuthClientConfigKey::findOrFail($id);
        $client->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }

    public function editClientKeys(Request $request)
    {
        $input_types = OAuthClientConfigKey::NEW_INPUT_TYPES;
        $groups = OAuthClientConfigKey::GROUPS;
        $clients = OAuthClient::all();

        $configKeys = [];
        if ($request->has('client_id')) {
            $configKeys = OAuthClientConfigKey::query()
                ->with(['clients'])
                ->when($request->has('type'), fn ($query) => $query->where('type', $request->get('type')))
                ->get()
                ->groupBy(['group']);
        }

        return view(
            'templates.crm.admin.oauth_client_config_key.client_configs',
            compact('clients', 'input_types', 'groups', 'configKeys')
        );
    }

    public function updateClientKeys(Request $request, $id)
    {
        $client = OAuthClient::query()->findOrFail($id);

        $validated = $request->validate([
            'values' => ['required', 'array']
        ]);

        $values = [];
        foreach ($validated['values'] as $keyId => $value) {
            if ($value) {
                if ($value instanceof UploadedFile) {
                    $value = file_upload('/storage/uploads', $value);
                }
                $values[$keyId] = [
                    'value' => $value
                ];
            }
        }

        $client->configs()->sync($values);

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->route('oauth-client-config-keys.edit-client-keys', ['client_id' => $id]);
    }
}
