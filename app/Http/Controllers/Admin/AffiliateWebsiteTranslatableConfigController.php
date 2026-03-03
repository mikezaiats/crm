<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\CacheHelper;
use App\Http\Controllers\Controller;
use App\Models\AffiliateWebsite;
use App\Models\AffiliateWebsiteTranslatableConfig;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AffiliateWebsiteTranslatableConfigController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request)
    {
        $affiliateWebsiteConfig = AffiliateWebsiteTranslatableConfig::query();

        if ($request->has('website')) {
            $affiliateWebsiteConfig->affiliateWebsiteId($request->get('website'));
        }

        if ($request->has('type')) {
            $affiliateWebsiteConfig->configType($request->get('type'));
        }

        if ($request->has('key')) {
            $affiliateWebsiteConfig->configKey($request->get('key'));
        }

        if ($request->has('value')) {
            $affiliateWebsiteConfig->configValue($request->get('value'));
        }

        $affiliateWebsiteConfig = $affiliateWebsiteConfig->with(['affiliateWebsite'])->latest('id')->paginate();

        $websites = AffiliateWebsite::query()->pluck('name', 'id');

        $input_types = AffiliateWebsiteTranslatableConfig::INPUT_TYPES;

        return view('templates.crm.admin.affiliate_website_translatable_config.index', compact('affiliateWebsiteConfig', 'request', 'websites', 'input_types'));
    }

    public function create()
    {
        $affiliate_websites = AffiliateWebsite::all();
        $input_types = AffiliateWebsiteTranslatableConfig::INPUT_TYPES;

        return view('templates.crm.admin.affiliate_website_translatable_config.create', compact('affiliate_websites', 'input_types'));
    }

    public function store(Request $request)
    {
        $key = $request->get('key');
        $affiliate_website_id = $request->get('affiliate_website_id');
        $input_types = AffiliateWebsiteTranslatableConfig::INPUT_TYPES;

        $affiliateWebsiteConfig = $this->validate(request(), [
            'affiliate_website_id' => 'required|exists:affiliate_websites,id,deleted_at,NULL',
            'type' => 'required|string|max:191|in:'.implode(',', (array) $input_types),
            'key' => [
                'required',
                'string',
                'max:191',
                Rule::unique('affiliate_website_translatable_configs')->where(function ($q) use ($key, $affiliate_website_id) {
                    return $q
                        ->where('key', $key)
                        ->where('affiliate_website_id', $affiliate_website_id)
                        ->whereNull('deleted_at');
                }),
            ],
        ]);
        AffiliateWebsiteTranslatableConfig::query()->create($affiliateWebsiteConfig);

        $request->session()->flash('success', trans('content.added_successfully'));

        return redirect()->route('affiliate-website-translatable-configs.index');
    }

    public function show($id, $locale = null)
    {
        if (!$locale) {
            $locale = locale();
        }

        $readonly = null;
        if (!$this->user->can('edit-affiliate_website_translatable_config')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $locale, $readonly);
    }

    public function edit($id, $locale = 'en', $readonly = null)
    {
        $affiliateWebsiteConfig = AffiliateWebsiteTranslatableConfig::findOrFail($id);
        $affiliateWebsiteConfig->translationObject($locale);
        $translatable_fields = $affiliateWebsiteConfig->getTranslatable();

        $affiliate_websites = AffiliateWebsite::all();

        return view('templates.crm.admin.affiliate_website_translatable_config.edit', compact('affiliateWebsiteConfig', 'affiliate_websites', 'readonly', 'translatable_fields'));
    }

    public function update(Request $request, $id)
    {
        $affiliateWebsiteConfig = AffiliateWebsiteTranslatableConfig::findOrFail($id);

        $key = $request->get('key');
        $type = $affiliateWebsiteConfig->type;
        $affiliate_website_id = $request->get('affiliate_website_id');

        if ($request->get('locale') == config('app.fallback_locale')) {
            $rules = [
                'affiliate_website_id' => 'required|exists:affiliate_websites,id,deleted_at,NULL',
                'key' => [
                    'required',
                    'string',
                    'max:191',
                    Rule::unique('affiliate_website_translatable_configs')->where(function ($q) use ($id, $key, $affiliate_website_id) {
                        return $q
                            ->where('id', '!=', $id)
                            ->where('key', $key)
                            ->where('affiliate_website_id', $affiliate_website_id)
                            ->whereNull('deleted_at');
                    }),
                ],
            ];
        }

        $rules['value'] = 'required';

        if (in_array($type, ['file'])) {
            $rules['value'] .= '|file|image|mimes:jpeg,png,jpg,gif,ico|max:2048';
        } else {
            $rules['value'] .= '|string|max:50000';
        }

        $this->validate(request(), $rules);

        if ($request->hasFile('value')) {
            $file = $request->file('value');
            $uploaded = file_upload('/storage/uploads', $file);
            $affiliateWebsiteConfig['value'] = $uploaded;
        } else {
            $affiliateWebsiteConfig->value = $request->value;
        }

        $affiliateWebsiteConfig->affiliate_website_id = $request->get('affiliate_website_id');
        $affiliateWebsiteConfig->key = $request->get('key');
        $affiliateWebsiteConfig->locale = $request->get('locale');
        $affiliateWebsiteConfig->save();

        resolve(CacheHelper::class)->flushTags([
            'affiliate_website_translatable_configs'
        ]);

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->back();
    }

    public function destroy(Request $request, $id)
    {
        $affiliateWebsiteConfig = AffiliateWebsiteTranslatableConfig::findOrFail($id);
        $affiliateWebsiteConfig->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }
}
