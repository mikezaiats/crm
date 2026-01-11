<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OAuthClient;
use Closure;
use Illuminate\Http\Request;

class OAuthClientController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request)
    {
        $clients = OAuthClient::query()
            ->when($request->has('name'), function ($q) use ($request) {
                $q->where('name', 'like', "%{$request->get('name')}%");
            })
            ->latest('id')
            ->paginate();

        return view('templates.crm.admin.oauth_client.index', compact('clients', 'request'));
    }

    public function create()
    {
        abort(404);
    }

    public function store(Request $request)
    {
        abort(404);
    }

    public function show($id)
    {
        $readonly = null;

        if (!$this->user->can('edit-oauth_client')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $readonly);
    }

    public function edit($id, $readonly = null)
    {
        $client = OAuthClient::query()->findOrFail($id);

        return view('templates.crm.admin.oauth_client.edit', compact('client', 'readonly'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'whitelisted_ips' => 'nullable|string',
            'public_key' => [
                'nullable',
                'string',
                function (string $attribute, mixed $value, Closure $fail) {
                    $publicKey = openssl_pkey_get_public($value);
                    if ($publicKey === false) {
                        return $fail('The public key is invalid.');
                    }

                    $publicKeyDetails = openssl_pkey_get_details($publicKey);

                    if ($publicKeyDetails['type'] !== OPENSSL_KEYTYPE_RSA) {
                        return $fail('The public key is invalid.');
                    }

                    return true;
                },
            ],
            'private_key' => [
                'nullable',
                'string',
                function (string $attribute, mixed $value, Closure $fail) {
                    $privateKey = openssl_pkey_get_private($value);

                    if ($privateKey === false) {
                        return $fail('The private key is invalid.');
                    }

                    $privateKeyDetails = openssl_pkey_get_details($privateKey);

                    if ($privateKeyDetails['type'] !== OPENSSL_KEYTYPE_RSA) {
                        return $fail('The private key is invalid.');
                    }

                    return true;
                },
            ],
        ]);

        $client = OAuthClient::query()->findOrFail($id);

        $client->update([
            'name' => $request->get('name'),
            'whitelisted_ips' => $request->str('whitelisted_ips')->explode(',')->toArray(),
            'public_key' => $request->str('public_key')->trim()->toString(),
            'private_key' => $request->str('private_key')->trim()->toString(),
        ]);

        session()->flash('success', trans('content.updated_successfully'));

        return redirect()->route('oauth-clients.index');
    }

    public function destroy($id)
    {
        $client = OAuthClient::query()->findOrFail($id);

        $client->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }
}
