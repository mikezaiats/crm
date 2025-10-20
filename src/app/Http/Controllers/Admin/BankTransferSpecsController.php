<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BankTransferSpecs;
use App\Models\Country;
use Illuminate\Http\Request;

class BankTransferSpecsController extends Controller
{
    public function index(Request $request)
    {
        $countries_specs = BankTransferSpecs::query();

        if ($request->has('country')) {
            $countries_specs->country($request->get('country'));
        }

        if ($request->has('account_number')) {
            $countries_specs->accountNumber($request->get('account_number'));
        }

        if ($request->has('swift_code')) {
            $countries_specs->swiftCode($request->get('swift_code'));
        }

        if ($request->has('iban')) {
            $countries_specs->iban($request->get('iban'));
        }

        if ($request->has('routing')) {
            $countries_specs->routing($request->get('routing'));
        }

        $countries_specs = $countries_specs->with(['country:id,name'])->latest('id')->paginate();

        $countries = Country::getCountries(true);

        $statuses = BankTransferSpecs::$statuses;

        return view('templates.crm.admin.bank_transfer_specs.index', compact('countries_specs', 'request', 'countries', 'statuses'));
    }

    public function create(Request $request)
    {
        $countries = Country::getCountries(true);

        $statuses = BankTransferSpecs::$statuses;

        return view('templates.crm.admin.bank_transfer_specs.create', compact('countries', 'statuses'));
    }

    public function store(Request $request)
    {
        $bank_trans = $this->validate($request, [
            'country_id' => 'required|exists:countries,id,deleted_at,NULL|unique:bank_transfer_specs,country_id,NULL,id,deleted_at,NULL',
            'account_number' => 'required|in:0,1',
            'swift_code' => 'required|in:0,1',
            'bsb_code' => 'required|in:0,1',
            'iban' => 'required|in:0,1',
            'routing' => 'required|in:0,1',
        ]);

        BankTransferSpecs::query()->create($bank_trans);

        return redirect()->route('bank-trans-specs.index')->with('success', trans('content.added_successfully'));
    }

    public function show($id)
    {
        $readonly = null;
        $bank_specs = BankTransferSpecs::findOrFail($id);
        if (!auth()->user()?->can('edit-bank_trans_specs')) {
            $readonly = 'disabled';
        }

        return $this->edit($bank_specs, $readonly);
    }

    public function edit(BankTransferSpecs $bank_specs, $readonly = null)
    {
        $countries = Country::getCountries(true);

        $statuses = BankTransferSpecs::$statuses;

        return view('templates.crm.admin.bank_transfer_specs.edit', compact('countries', 'statuses', 'readonly', 'bank_specs'));
    }

    public function update(Request $request, $id)
    {
        $bank_specs = BankTransferSpecs::findOrFail($id);

        $this->validate($request, [
            'country_id' => 'required|exists:countries,id,deleted_at,NULL|unique:bank_transfer_specs,country_id,'.$id.',id,deleted_at,NULL',
            'account_number' => 'required|in:0,1',
            'swift_code' => 'required|in:0,1',
            'bsb_code' => 'required|in:0,1',
            'iban' => 'required|in:0,1',
            'routing' => 'required|in:0,1',
        ]);

        $bank_specs->country_id = $request->country_id;
        $bank_specs->account_number = $request->account_number;
        $bank_specs->swift_code = $request->swift_code;
        $bank_specs->bsb_code = $request->bsb_code;
        $bank_specs->iban = $request->iban;
        $bank_specs->routing = $request->routing;
        $bank_specs->save();

        return redirect()->route('bank-trans-specs.index')->with('success', trans('content.updated_successfully'));
    }

    public function destroy(Request $request, $id)
    {
        $bank = BankTransferSpecs::findOrFail($id);
        $bank->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }
}
