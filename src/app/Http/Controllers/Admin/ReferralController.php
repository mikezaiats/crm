<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AffiliateWebsite;
use App\Models\Referral;
use Illuminate\Http\Request;

class ReferralController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request)
    {
        $referrals = Referral::query();

        if ($request->has('name')) {
            $referrals->name($request->get('name'));
        }

        $referrals = $referrals->withCount('applications')->latest('id')->paginate();

        $affiliateWebsiteArr = AffiliateWebsite::query()->pluck('site_name', 'id')->toArray();

        return view('templates.crm.admin.referral.index', compact('referrals', 'request', 'affiliateWebsiteArr'));
    }

    public function create()
    {
        $all_websites = AffiliateWebsite::all();

        return view('templates.crm.admin.referral.create', compact('all_websites'));
    }

    public function store(Request $request)
    {
        $referral = $this->validate(request(), [
            'name' => 'required|string|max:191',
            'ref_code' => 'required|unique:referrals,ref_code,NULL,id,deleted_at,NULL',
            'websites' => 'nullable',
        ]);

        $referral['websites'] = ($referral['websites'] ? json_encode($referral['websites']) : json_encode([]));
        $referral['ref_code'] = strtolower(str_replace(' ', '_', $referral['ref_code']));
        Referral::query()->create($referral);

        $request->session()->flash('success', trans('content.added_successfully'));

        return redirect()->route('referrals.index');
    }

    public function show($id, $locale = null)
    {
        if (!$locale) {
            $locale = locale();
        }

        $readonly = null;
        if (!$this->user->can('edit-referral')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $locale, $readonly);
    }

    public function edit($id, $locale = 'en', $readonly = null)
    {
        $referral = Referral::findOrFail($id);

        $referral->translationObject($locale);

        $all_websites = AffiliateWebsite::all();
        $enabled_websites = json_decode($referral->websites);
        $obj = new Referral();
        $translatable_fields = $obj->getTranslatable();

        return view('templates.crm.admin.referral.edit', compact('referral', 'all_websites', 'enabled_websites', 'translatable_fields', 'readonly'));
    }

    public function update(Request $request, $id)
    {
        $referral = Referral::findOrFail($id);

        $rules = [
            'name' => 'required|string|max:191',
        ];

        if ($request->get('locale') == config('app.default_locale')) {
            $rules = [
                'name' => 'required|string|max:191',
                'ref_code' => 'required|unique:referrals,ref_code,'.$id.',id,deleted_at,NULL',
                'websites' => 'nullable',
            ];
        }
        $this->validate(request(), $rules);

        $referral->name = $request->get('name');
        $referral->ref_code = strtolower(str_replace(' ', '_', $request['ref_code']));
        $referral->websites = ($request['websites'] ? json_encode($request['websites']) : json_encode([]));
        $referral->locale = $request->get('locale');
        $referral->save();

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->back();
    }

    public function destroy(Request $request, $id)
    {
        $referral = Referral::findOrFail($id);
        $referral->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }
}
