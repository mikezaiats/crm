<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AffiliateWebsite;
use App\Models\AffiliateWebsiteConfigKey;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Validation\Rule;

class AffiliateWebsiteConfigKeyController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request)
    {
        $keys = AffiliateWebsiteConfigKey::query();

        if ($request->has('type')) {
            $keys->where('type', $request->get('type'));
        }

        if ($request->has('slug')) {
            $keys->where('slug', $request->get('slug'));
        }

        if ($request->has('name')) {
            $keys->where('name', $request->get('name'));
        }

        if ($request->has('is_public')) {
            $keys->where('is_public', true);
        }

        $keys = $keys->with(['affiliateWebsites'])->latest('id')->paginate();

        $websites = AffiliateWebsite::query()->pluck('name', 'id');

        $input_types = AffiliateWebsiteConfigKey::NEW_INPUT_TYPES;

        return view(
            'templates.crm.admin.affiliate_website_config_keys.index',
            compact('keys', 'request', 'websites', 'input_types')
        );
    }

    public function create()
    {
        $affiliate_websites = AffiliateWebsite::all();
        $input_types = AffiliateWebsiteConfigKey::NEW_INPUT_TYPES;

        return view(
            'templates.crm.admin.affiliate_website_config_keys.create',
            compact('affiliate_websites', 'input_types')
        );
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:191'],
            'slug' => ['required', 'string', Rule::unique(AffiliateWebsiteConfigKey::class, 'slug')->withoutTrashed()],
            'type' => ['required', Rule::in(array_keys(AffiliateWebsiteConfigKey::NEW_INPUT_TYPES))],
            'is_public' => ['nullable', 'boolean'],
            'description' => ['nullable', 'string', 'max:5000'],
        ]);

        $validated['is_public'] = $request->boolean('is_public');

        AffiliateWebsiteConfigKey::query()->create($validated);

        $request->session()->flash('success', trans('content.added_successfully'));

        return redirect()->route('affiliate-website-config-keys.index');
    }

    public function show($id)
    {
        $readonly = null;

        if (!$this->user->can('edit-affiliate_website_config_key')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $readonly);
    }

    public function edit($id, $readonly = null)
    {
        $key = AffiliateWebsiteConfigKey::findOrFail($id);

        $affiliate_websites = AffiliateWebsite::all();
        $input_types = AffiliateWebsiteConfigKey::NEW_INPUT_TYPES;

        return view(
            'templates.crm.admin.affiliate_website_config_keys.edit',
            compact('key', 'affiliate_websites', 'readonly', 'input_types')
        );
    }

    public function update(Request $request, $id)
    {
        $key = AffiliateWebsiteConfigKey::query()->findOrFail($id);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:191'],
            'slug' => [
                'required',
                'string',
                Rule::unique(AffiliateWebsiteConfigKey::class, 'slug')->ignoreModel($key)->withoutTrashed()
            ],
            'type' => ['required', Rule::in(array_keys(AffiliateWebsiteConfigKey::NEW_INPUT_TYPES))],
            'is_public' => ['nullable', 'boolean'],
            'description' => ['nullable', 'string', 'max:5000'],
        ]);

        $validated['is_public'] = $request->boolean('is_public');

        $key->update($validated);

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->route('affiliate-website-config-keys.index');
    }

    public function destroy(Request $request, $id)
    {
        $affiliateWebsiteConfig = AffiliateWebsiteConfigKey::findOrFail($id);
        $affiliateWebsiteConfig->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }

    public function editWebsiteKeys(Request $request)
    {
        $affiliate_websites = AffiliateWebsite::all();
        $input_types = AffiliateWebsiteConfigKey::NEW_INPUT_TYPES;

        $keys = [];
        if ($request->has('website_id')) {
            $keys = AffiliateWebsiteConfigKey::query()
                ->with('affiliateWebsites')
                ->when($request->has('type'), fn ($query) => $query->where('type', $request->get('type')))
                ->get();
        }

        $keyValues = AffiliateWebsiteConfigKey::query()
            ->withWhereHas('affiliateWebsites', fn ($query) => $query->where('affiliate_websites.id', $request->get('website_id')))
            ->get();

        return view(
            'templates.crm.admin.affiliate_website_config_keys.website_configs',
            compact('affiliate_websites', 'input_types', 'keys', 'keyValues')
        );
    }

    public function updateWebsiteKeys(Request $request, $id)
    {
        $key = AffiliateWebsite::query()->findOrFail($id);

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

        $key->configKeys()->sync($values);

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->route('affiliate-website-config-keys.edit-website-keys', ['website_id' => $id]);
    }
}
