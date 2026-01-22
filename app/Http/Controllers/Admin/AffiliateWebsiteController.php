<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Rules\ValidDomainName;
use App\Models\AffiliateWebsite;
use App\Models\RegulationEntity;
use App\Http\Controllers\Controller;

class AffiliateWebsiteController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request)
    {
        $affiliateWebsite = AffiliateWebsite::query();

        if ($request->has('name')) {
            $affiliateWebsite->name($request->get('name'));
        }

        $affiliateWebsite = $affiliateWebsite
        ->with([
            'regulationEntity:id,name'
        ])->latest('id')->paginate();

        return view('templates.crm.admin.affiliate_website.index', compact('affiliateWebsite', 'request'));
    }

    public function create()
    {
        $regulationEntities = RegulationEntity::query()->pluck('name', 'id')->toArray();

        return view('templates.crm.admin.affiliate_website.create', compact('regulationEntities'));
    }

    public function store(Request $request)
    {
        $affiliateWebsite = $this->validate(request(), [
            'name' => [
                'required',
                'string',
                'max:191',
                new ValidDomainName(),
            ],
            'crm_name' => [
                'required',
                'string',
                'max:191',
                'unique:affiliate_websites,crm_name,NULL,id,deleted_at,NULL',
                new ValidDomainName(),
            ],
            'site_name' => [
                'required',
                'string',
                'max:191',
                'unique:affiliate_websites,site_name,NULL,id,deleted_at,NULL',
                new ValidDomainName(),
            ],
            'regulation_entity_id' => 'nullable|exists:regulation_entities,id',
            'iso' => 'required|string|max:191',
            'aliases' => 'nullable',
        ]);

        if ($request->get('aliases')) {
            $affiliateWebsite['aliases'] = explode(',', str_replace(' ', '', $affiliateWebsite['aliases']));
        } else {
            $affiliateWebsite['aliases'] = [];
        }

        AffiliateWebsite::query()->create($affiliateWebsite);

        $request->session()->flash('success', trans('content.added_successfully'));

        return redirect()->route('affiliate-websites.index');
    }

    public function show($id)
    {
        $readonly = null;
        if (!$this->user->can('edit-affiliate_website')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $readonly);
    }

    public function edit($id, $readonly = null)
    {
        $affiliateWebsite = AffiliateWebsite::findOrFail($id);

        $regulationEntities = RegulationEntity::query()->pluck('name', 'id')->toArray();

        return view('templates.crm.admin.affiliate_website.edit', compact('affiliateWebsite', 'regulationEntities', 'readonly'));
    }

    public function update(Request $request, $id)
    {
        $affiliateWebsite = AffiliateWebsite::findOrFail($id);

        $this->validate(request(), [
            'name' => [
                'required',
                'string',
                'max:191',
                new ValidDomainName(),
            ],
            'crm_name' => [
                'required',
                'string',
                'max:191',
                'unique:affiliate_websites,crm_name,' . $id . ',id,deleted_at,NULL',
                new ValidDomainName(),
            ],
            'site_name' => [
                'required',
                'string',
                'max:191',
                'unique:affiliate_websites,site_name,' . $id . ',id,deleted_at,NULL',
                new ValidDomainName(),
            ],
            'regulation_entity_id' => 'nullable|exists:regulation_entities,id',
            'iso' => 'required|string|max:191',
            'aliases' => 'nullable',
        ]);

        if ($request->get('aliases')) {
            $affiliateWebsite->aliases = explode(',', str_replace(' ', '', $request->get('aliases')));
        } else {
            $affiliateWebsite->aliases = [];
        }

        $affiliateWebsite->name = $request->get('name');
        $affiliateWebsite->crm_name = $request->get('crm_name');
        $affiliateWebsite->site_name = $request->get('site_name');
        $affiliateWebsite->regulation_entity_id = $request->get('regulation_entity_id');
        $affiliateWebsite->iso = $request->get('iso');
        $affiliateWebsite->save();

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->route('affiliate-websites.index');
    }

    public function destroy(Request $request, $id)
    {
        $affiliateWebsite = AffiliateWebsite::findOrFail($id);
        $affiliateWebsite->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }
}
