<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AffiliateWebsite;
use App\Models\AffiliateWebsiteException;
use App\Models\Country;
use Illuminate\Http\Request;

class AffiliateWebsiteExceptionController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request)
    {
        $affiliateWebsiteExceptions = AffiliateWebsiteException::query();

        if ($request->has('affiliate_website_id')) {
            $affiliateWebsiteExceptions->affiliateWebsiteId($request->get('affiliate_website_id'));
        }

        $affiliateWebsiteExceptions = $affiliateWebsiteExceptions->with(['affiliateWebsite:id,name', 'redirectAffiliateWebsite:id,name'])->latest('id')->paginate();

        $affiliateWebsites = AffiliateWebsite::query()->pluck('name', 'id')->toArray();

        $countries = Country::query()->pluck('country_code', 'id')->toArray();

        $sources = AffiliateWebsiteException::$sources;

        return view('templates.crm.admin.affiliate_website_exception.index', compact(
            'affiliateWebsiteExceptions',
            'affiliateWebsites',
            'countries',
            'sources',
            'request'
        ));
    }

    public function create()
    {
        $affiliateWebsites = AffiliateWebsite::query()->pluck('name', 'id')->toArray();

        $countries = Country::query()->pluck('name', 'id')->toArray();

        $sources = AffiliateWebsiteException::$sources;

        return view('templates.crm.admin.affiliate_website_exception.create', compact('affiliateWebsites', 'countries', 'sources'));
    }

    public function store(Request $request)
    {
        $affiliateWebsiteException = $this->validate(request(), [
            'affiliate_website_id' => 'required|exists:affiliate_websites,id,deleted_at,NULL',
            'redirect_affiliate_website_id' => 'nullable|exists:affiliate_websites,id,deleted_at,NULL',
            'country_ids' => 'required',
            'source' => 'required|in:' . implode(',', array_keys(AffiliateWebsiteException::$sources)),
        ]);

        AffiliateWebsiteException::query()->create($affiliateWebsiteException);

        $request->session()->flash('success', trans('content.added_successfully'));

        return redirect()->route('affiliate-website-exceptions.index');
    }

    public function show($id)
    {
        $readonly = null;
        if (!$this->user->can('edit-affiliate_website_exception')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $readonly);
    }

    public function edit($id, $readonly = null)
    {
        $affiliateWebsiteException = AffiliateWebsiteException::findOrFail($id);

        $affiliateWebsites = AffiliateWebsite::query()->pluck('name', 'id')->toArray();

        $countries = Country::query()->pluck('name', 'id')->toArray();

        $sources = AffiliateWebsiteException::$sources;

        return view('templates.crm.admin.affiliate_website_exception.edit', compact(
            'affiliateWebsiteException',
            'affiliateWebsites',
            'countries',
            'readonly',
            'sources'
        ));
    }

    public function update(Request $request, $id)
    {
        $affiliateWebsiteException = AffiliateWebsiteException::findOrFail($id);

        $this->validate(request(), [
            'affiliate_website_id' => 'required|exists:affiliate_websites,id,deleted_at,NULL',
            'redirect_affiliate_website_id' => 'nullable|exists:affiliate_websites,id,deleted_at,NULL',
            'country_ids' => 'required',
            'source' => 'required|in:' . implode(',', array_keys(AffiliateWebsiteException::$sources)),
        ]);

        $affiliateWebsiteException->affiliate_website_id = $request->get('affiliate_website_id');
        $affiliateWebsiteException->redirect_affiliate_website_id = $request->get('redirect_affiliate_website_id');
        $affiliateWebsiteException->country_ids = $request->get('country_ids');
        $affiliateWebsiteException->source = $request->get('source');
        $affiliateWebsiteException->save();

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->route('affiliate-website-exceptions.index');
    }

    public function destroy(Request $request, $id)
    {
        $affiliateWebsiteException = AffiliateWebsiteException::findOrFail($id);
        $affiliateWebsiteException->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }
}
