<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\NotifyAccountManagerForChange;
use App\Mail\NotifyAccountManagerForCreation;
use App\Models\AffiliateWebsite;
use App\Models\Currency;
use App\Models\SiteBankingDetail;
use App\Models\User;
use App\Repositories\Interfaces\CountryRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;

class SiteBankingDetailController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request)
    {
        $siteBankingDetails = SiteBankingDetail::query();

        if ($request->has('beneficiary_bank')) {
            $siteBankingDetails->beneficiaryBank($request->get('beneficiary_bank'));
        }

        if ($request->has('beneficiary_name')) {
            $siteBankingDetails->beneficiaryName($request->get('beneficiary_name'));
        }

        if ($request->has('beneficiary_account_number')) {
            $siteBankingDetails->beneficiaryAccountNumber($request->get('beneficiary_account_number'));
        }

        if ($request->has('currency')) {
            $currency = ($request->get('currency'));
            $siteBankingDetails->whereHas('currency', function ($c) use ($currency) {
                $c->code($currency);
            })->orWhereHas('currency', function ($n) use ($currency) {
                $n->name($currency);
            });
        }
        if ($request->has('type')) {
            $siteBankingDetails->beneficiaryBank($request->get('type'));
        }
        $siteBankingDetails = $siteBankingDetails->with(['currency'])->latest('id')->paginate();

        return view('templates.crm.admin.site_banking_detail.index', compact('request', 'siteBankingDetails'));
    }

    public function create()
    {
        $allWebsites = AffiliateWebsite::all();

        $allCurrencies = Currency::getCurrencies();

        $allCountries = resolve(CountryRepositoryInterface::class)->getAllCountriesGroupedByRegion();

        $types = SiteBankingDetail::$type;

        return view('templates.crm.admin.site_banking_detail.create', compact('allWebsites', 'allCurrencies', 'allCountries', 'types'));
    }

    public function store(Request $request)
    {
        $types = SiteBankingDetail::$type;

        $siteBankingDetail = $this->validate(request(), [
            'type' => 'required|in:' . implode(',', array_keys($types)),
            'beneficiary_bank' => 'required_if:type,bank|nullable|string|max:191',
            'beneficiary_name' => 'nullable|string|max:191',
            'beneficiary_account_number' => [
                'nullable',
                'string',
                'max:191',
                Rule::requiredIf(in_array($request->get('type'), ['bank', 'exchange', 'cliq'])),
            ],
            'bank_address' => 'required_if:type,bank|nullable|string|max:191',
            'swift_code' => 'nullable|required_if:type,bank|string|max:191',
            'trading_account_bsb' => 'nullable|string|max:191',
            'currency_id' => 'required|exists:currencies,id,deleted_at,NULL',
            'websites' => 'nullable',
            'countries' => 'nullable',
            'bank_code' => 'nullable',
            'qr_code' => 'nullable|file|image|mimes:jpeg,png,jpg,gif|max:2048',
            'cliq_type' => [
                'nullable',
                Rule::requiredIf(in_array($request->get('type'), ['cliq'])),
                'in:phone_number,alias',
            ],
        ]);

        if ($request->hasFile('qr_code')) {
            $file = $request->file('qr_code');
            $file_name = file_upload('storage/qr-codes', $file);
            $siteBankingDetail['qr_code'] = $file_name;
        }

        SiteBankingDetail::create($siteBankingDetail);

        // notify payment managers for adding a new site banking detail
        $recipients = User::query()
        ->whereHas('application', function ($a) {
            $a->active();
        })
        ->whereHas('role', function ($u) {
            $u->where('name', 'mg-payment-analyst');
        })->pluck('email')->toArray()   ;

        if ($recipients) {
            Mail::to($this->user->email)
                ->cc($recipients)
                ->send(new NotifyAccountManagerForCreation($this->user, 'Site Banking Detail', $siteBankingDetail));
        }

        $request->session()->flash('success', trans('content.added_successfully'));

        return redirect()->route('site-banking-details.index');
    }

    public function show($id, $locale = null)
    {
        if (!$locale) {
            $locale = locale();
        }

        $readonly = null;
        if (!$this->user->can('edit-site_banking_detail')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $locale, $readonly);
    }

    public function edit($id, $locale = 'en', $readonly = null)
    {
        $siteBankingDetail = SiteBankingDetail::findOrFail($id);

        $siteBankingDetail->translationObject($locale);
        $obj = new SiteBankingDetail();
        $translatableFields = $obj->getTranslatable();

        $allWebsites = AffiliateWebsite::all();

        $allCurrencies = Currency::getCurrencies();

        $allCountries = resolve(CountryRepositoryInterface::class)->getAllCountriesGroupedByRegion();

        return view('templates.crm.admin.site_banking_detail.edit', compact('siteBankingDetail', 'translatableFields', 'allWebsites', 'allCurrencies', 'readonly', 'allCountries'));
    }

    public function update(Request $request, $id)
    {
        $siteBankingDetail = SiteBankingDetail::findOrFail($id);

        $rules = [
            'bank_address' => 'nullable|required_if:type,bank|string|max:191',
            'beneficiary_name' => 'nullable|required_if:type,bank|string|max:191',
            'beneficiary_bank' => 'nullable|required_if:type,bank|string|max:191',
        ];

        if ($request->get('locale') == config('app.fallback_locale')) {
            $rules['type'] = 'required|in:' . implode(',', array_keys($siteBankingDetail::$type));
            $rules['beneficiary_account_number'] = [
                'nullable',
                'string',
                'max:191',
                Rule::requiredIf(in_array($request->get('type'), ['bank', 'exchange', 'cliq'])),
            ];
            $rules['currency_id'] = 'required|exists:currencies,id,deleted_at,NULL';
            $rules['swift_code'] = 'nullable|required_if:type,bank|string|max:191';
            $rules['trading_account_bsb'] = 'nullable|string|max:191';
            $rules['websites'] = 'nullable';
            $rules['countries'] = 'nullable';
            $rules['bank_code'] = 'nullable';
            $rules['qr_code'] = 'nullable|file|image|mimes:jpeg,png,jpg,gif|max:2048';
            $rules['cliq_type'] = [
                'nullable',
                Rule::requiredIf(in_array($request->get('type'), ['cliq'])),
                'in:phone_number,alias',
            ];
        }

        $this->validate(request(), $rules);

        $old_data = $siteBankingDetail->getOriginal();

        $siteBankingDetail->beneficiary_bank = $request->get('beneficiary_bank');
        $siteBankingDetail->beneficiary_account_number = $request->get('beneficiary_account_number');
        $siteBankingDetail->bank_address = $request->get('bank_address');
        $siteBankingDetail->beneficiary_name = $request->get('beneficiary_name');
        $siteBankingDetail->swift_code = $request->get('swift_code');
        $siteBankingDetail->trading_account_bsb = $request->get('trading_account_bsb');
        $siteBankingDetail->currency_id = $request->get('currency_id');
        $siteBankingDetail->websites = $request->get('websites');
        $siteBankingDetail->countries = $request->get('countries');
        $siteBankingDetail->type = $request->get('type');
        $siteBankingDetail->cliq_type = $request->get('cliq_type');

        if ($request->hasFile('qr_code')) {
            $file = $request->file('qr_code');
            $file_name = file_upload('storage/qr-codes', $file);
            $siteBankingDetail['qr_code'] = $file_name;
        }

        $new_data = $siteBankingDetail->getDirty();
        $siteBankingDetail->bank_code = $request->get('bank_code');
        $siteBankingDetail->locale = $request->get('locale');
        $siteBankingDetail->save();

        // notify payment managers for updating a site banking detail
        $recipients = User::query()
        ->whereHas('application', function ($a) {
            $a->active();
        })
        ->whereHas('role', function ($u) {
            $u->where('name', 'mg-payment-analyst');
        })->pluck('email')->toArray()   ;

        if ($recipients) {
            Mail::to($this->user->email)
            ->cc($recipients)
            ->send(new NotifyAccountManagerForChange($this->user, 'Site Banking Detail', $new_data, $old_data));
        }

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->back();
    }

    public function destroy(Request $request, $id)
    {
        SiteBankingDetail::findOrFail($id)->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }
}
