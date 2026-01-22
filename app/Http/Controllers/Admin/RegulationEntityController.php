<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AffiliateWebsite;
use App\Models\Country;
use App\Models\RegulationEntity;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RegulationEntityController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request)
    {
        $regulationEntities = RegulationEntity::query();

        if ($request->has('name')) {
            $regulationEntities->name($request->get('name'));
        }

        $regulationEntities = $regulationEntities->latest('id')->paginate();

        $countries = Country::query()->pluck('country_code', 'id')->toArray();

        return view('templates.crm.admin.regulation_entity.index', compact(
            'regulationEntities',
            'request',
            'countries'
        ));
    }

    public function create()
    {
        $countries = Country::query()->pluck('name', 'id')->toArray();

        return view('templates.crm.admin.regulation_entity.create', compact('countries'));
    }

    public function store(Request $request)
    {
        $regulationEntity = $this->validate(request(), [
            'name' => 'required|string|max:191|unique:regulation_entities,name,NULL,id,deleted_at,NULL',
            'country_ids' => 'nullable|array',
            'description' => 'nullable|string',
        ]);

        RegulationEntity::query()->create($regulationEntity);

        $request->session()->flash('success', trans('content.added_successfully'));

        return redirect()->route('regulation-entities.index');
    }

    public function show($id, $locale = null)
    {
        if (!$locale) {
            $locale = locale();
        }

        $readonly = null;
        if (!$this->user->can('edit-regulation_entity')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $locale, $readonly);
    }

    public function edit($id, $locale = 'en', $readonly = null)
    {
        $regulationEntity = RegulationEntity::findOrFail($id);
        $regulationEntity->translationObject($locale);
        $translatable_fields = $regulationEntity->getTranslatable();

        $countries = Country::query()->pluck('name', 'id')->toArray();

        $regulationEntities = RegulationEntity::query()
            ->whereHas('affiliateWebsite')
            ->withAggregate('affiliateWebsite as iso', 'iso')
            ->pluck('name', 'iso')
            ->toArray();

        return view('templates.crm.admin.regulation_entity.edit', compact(
            'regulationEntity',
            'countries',
            'readonly',
            'translatable_fields',
            'regulationEntities'
        ));
    }

    public function update(Request $request, $id)
    {
        $regulationEntity = RegulationEntity::findOrFail($id);

        $rules = [
            'name' => 'required|string|max:191|unique:regulation_entities,name,' . $id . ',id,deleted_at,NULL',
            'description' => 'nullable|string',
            'allowed_entities' => [
                'nullable',
                'array',
                Rule::exists(AffiliateWebsite::class, 'iso')->withoutTrashed()
            ],
        ];

        if ($request->get('locale') == config('app.fallback_locale')) {
            $rules['country_ids'] = 'nullable|array';
        }

        $this->validate(request(), $rules);

        $regulationEntity->name = $request->get('name');
        $regulationEntity->country_ids = $request->get('country_ids');
        $regulationEntity->locale = $request->get('locale');
        $regulationEntity->description = $request->get('description');
        $regulationEntity->allowed_entities = $request->get('allowed_entities', []);
        $regulationEntity->save();

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->back();
    }

    public function destroy(Request $request, $id)
    {
        $regulationEntity = RegulationEntity::findOrFail($id);
        $regulationEntity->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }
}
