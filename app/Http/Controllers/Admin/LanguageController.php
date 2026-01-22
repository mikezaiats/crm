<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\CacheHelper;
use App\Http\Controllers\Controller;
use App\Models\AffiliateWebsite;
use App\Models\Language;
use App\Repositories\Interfaces\CountryRepositoryInterface;
use Illuminate\Http\Request;

class LanguageController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request)
    {
        $languages = Language::query();

        if ($request->has('name')) {
            $languages->name($request->get('name'));
        }

        if ($request->has('abbreviation')) {
            $languages->abbreviation($request->get('abbreviation'));
        }

        $languages = $languages->latest('id')->paginate();

        $affiliateWebsiteArr = AffiliateWebsite::getActiveAffiliateWebsites();

        return view('templates.crm.admin.language.index', compact('languages', 'request', 'affiliateWebsiteArr'));
    }

    public function create()
    {
        $all_websites = AffiliateWebsite::all();

        $lang_directions = Language::DIRECTIONS;

        $all_countries = resolve(CountryRepositoryInterface::class)->getAllCountriesGroupedByRegion();

        return view('templates.crm.admin.language.create', compact('all_websites', 'lang_directions', 'all_countries'));
    }

    public function store(Request $request)
    {
        $language = $this->validate(request(), [
            'name' => 'required',
            'direction' => 'required|string',
            'country_ids' => 'nullable|array',
            'abbreviation' => 'required|unique:languages,abbreviation,NULL,id,deleted_at,NULL',
        ]);
        $language['websites'] = ($request['websites'] ? json_encode($request['websites']) : json_encode([]));
        Language::query()->create($language);

        $request->session()->flash('success', trans('content.added_successfully'));

        return redirect()->route('languages.index');
    }

    public function show($id, $locale = null)
    {
        if (!$locale) {
            $locale = locale();
        }

        $readonly = null;
        if (!$this->user->can('edit-language')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $locale, $readonly);
    }

    public function edit($id, $locale = 'en', $readonly = null)
    {
        $language = Language::findOrFail($id);

        $lang_directions = Language::DIRECTIONS;

        $language->translationObject($locale);

        $all_websites = AffiliateWebsite::all();

        $enabled_websites = json_decode($language->websites);

        $all_countries = resolve(CountryRepositoryInterface::class)->getAllCountriesGroupedByRegion();

        $obj = new Language();

        $translatable_fields = $obj->getTranslatable();

        return view('templates.crm.admin.language.edit', compact(
            'language',
            'all_websites',
            'enabled_websites',
            'readonly',
            'lang_directions',
            'translatable_fields',
            'all_countries'
        ));
    }

    public function update(Request $request, $id)
    {
        $language = Language::findOrFail($id);

        $rules = [
            'name' => 'required|string|max:191',
        ];
        if ($request->get('locale') == config('app.fallback_locale')) {
            $rules = [
                'abbreviation' => 'required|unique:languages,abbreviation,'.$id.',id,deleted_at,NULL',
                'direction' => 'required|string',
                'country_ids' => 'nullable|array',
            ];
        }
        $this->validate(request(), $rules);

        $language->name = $request->get('name');
        $language->abbreviation = $request->get('abbreviation');
        $language->direction = $request->get('direction');
        $language->locale = $request->get('locale');
        $language->country_ids = $request->get('country_ids');
        $language->websites = ($request['websites'] ? json_encode($request['websites']) : json_encode([]));
        $language->save();

        resolve(CacheHelper::class)->flushTags([
            'languages_cache'
        ]);

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->back();
    }

    public function destroy(Request $request, $id)
    {
        $language = Language::findOrFail($id);
        $language->delete();

        resolve(CacheHelper::class)->flushTags([
            'languages_cache'
        ]);

        session()->flash('success', trans('content.deleted_successfully'));
    }
}
