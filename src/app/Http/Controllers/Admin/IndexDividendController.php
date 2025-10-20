<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AffiliateWebsite;
use App\Models\IndexDividend;
use App\Models\Instrument;
use Illuminate\Http\Request;

class IndexDividendController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request)
    {
        $instruments = Instrument::query()->whereHas('productCategory', function ($q) {
            $q->name('indices');
        })->get();

        $index_dividends = IndexDividend::query();

        if ($request->has('instrument')) {
            $index_dividends->instrumentId($request->get('instrument'));
        }

        if ($request->has('distribution_date_from')) {
            $index_dividends->distributionDateFrom($request->get('distribution_date_from'));
        }

        if ($request->has('distribution_date_to')) {
            $index_dividends->distributionDateTo($request->get('distribution_date_to'));
        }

        $index_dividends = $index_dividends->latest('id')->with(['instrument'])->paginate();

        $affiliateWebsiteArr = AffiliateWebsite::query()->pluck('site_name', 'id')->toArray();

        return view('templates.crm.admin.index_dividend.index', compact('index_dividends', 'instruments', 'request', 'affiliateWebsiteArr'));
    }

    public function create()
    {
        $all_websites = AffiliateWebsite::all();

        $instruments = Instrument::query()->whereHas('productCategory', function ($q) {
            $q->where('name', 'indices');
        })->get();

        return view('templates.crm.admin.index_dividend.create', compact('all_websites', 'instruments'));
    }

    public function store(Request $request)
    {
        $index_dividend = $this->validate(request(), [
            'instrument_id' => 'required|numeric|exists:instruments,id,deleted_at,NULL',
            'amount' => 'required|numeric',
            'distribution_date' => 'required|date',
        ]);
        $index_dividend['websites'] = ($request['websites'] ? json_encode($request['websites']) : json_encode([]));
        IndexDividend::query()->create($index_dividend);

        $request->session()->flash('success', trans('content.added_successfully'));

        return redirect()->route('index-dividends.index');
    }

    public function show($id)
    {
        $readonly = null;
        if (!$this->user->can('edit-index_dividend')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $readonly);
    }

    public function edit($id, $readonly = null)
    {
        $index_dividend = IndexDividend::findOrFail($id);

        $all_websites = AffiliateWebsite::all();
        $enabled_websites = json_decode($index_dividend->websites);

        $instruments = Instrument::query()->whereHas('productCategory', function ($q) {
            $q->where('name', 'indices');
        })->get();

        return view('templates.crm.admin.index_dividend.edit', compact('index_dividend', 'all_websites', 'enabled_websites', 'instruments', 'readonly'));
    }

    public function update(Request $request, $id)
    {
        $index_dividend = IndexDividend::findOrFail($id);

        $this->validate(request(), [
            'instrument_id' => 'required|numeric|exists:instruments,id,deleted_at,NULL',
            'amount' => 'required|numeric',
            'distribution_date' => 'required|date',
        ]);
        $index_dividend->instrument_id = $request->get('instrument_id');
        $index_dividend->amount = $request->get('amount');
        $index_dividend->distribution_date = $request->get('distribution_date');
        $index_dividend->websites = ($request['websites'] ? json_encode($request['websites']) : json_encode([]));
        $index_dividend->save();

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->route('index-dividends.index');
    }

    public function destroy(Request $request, $id)
    {
        $index_dividend = IndexDividend::findOrFail($id);
        $index_dividend->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }
}
