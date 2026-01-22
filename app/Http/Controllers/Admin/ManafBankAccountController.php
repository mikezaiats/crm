<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ManafBankAccountLookup;
use App\Models\ManafBankLookup;
use Illuminate\Http\Request;

class ManafBankAccountController extends Controller
{
    public function index(Request $request, $locale = null)
    {
        if (!$locale) {
            $locale = locale();
        }

        $manaf_bank_accounts = ManafBankAccountLookup::query();

        if ($request->has('account_number')) {
            $manaf_bank_accounts->accountNumber($request->get('account_number'));
        }

        $manaf_bank_accounts = $manaf_bank_accounts->with('bankLookup')->paginate();

        return view('templates.crm.admin.manaf_bank_account.index', compact('manaf_bank_accounts', 'request', 'locale'));
    }

    public function create($locale = null)
    {
        if (!$locale) {
            $locale = locale();
        }

        $manaf_bank_lookups = ManafBankLookup::query()->get();

        return view('templates.crm.admin.manaf_bank_account.create', compact('manaf_bank_lookups', 'locale'));
    }

    public function store(Request $request)
    {
        $manaf_bank_accounts = $request->validate([
            'manaf_bank_lookup_id' => 'required|integer|exists:manaf_bank_lookups,id',
            'account_number' => 'required|string|max:191',
            'iban' => 'nullable|string|max:191',
            'currency' => 'required|string|max:191',
            'manaf_bank_account_id' => 'required|integer'
        ]);

        ManafBankAccountLookup::query()->create($manaf_bank_accounts);

        $request->session()->flash('success', trans('content.created_successfully'));

        return redirect()->route('manaf-bank-accounts.index');
    }

    public function show($id)
    {
        $manaf_bank_accounts = ManafBankAccountLookup::findOrFail($id);

        return $this->edit($manaf_bank_accounts);
    }

    public function edit($manaf_bank_accounts, $locale = null)
    {
        if (!$locale) {
            $locale = locale();
        }

        $manaf_bank_lookups = ManafBankLookup::query()->get();

        return view('templates.crm.admin.manaf_bank_account.edit', compact('manaf_bank_accounts', 'manaf_bank_lookups', 'locale'));
    }

    public function update(Request $request, $id)
    {
        $manaf_bank_account = ManafBankAccountLookup::findOrFail($id);

        $rules = [
            'manaf_bank_lookup_id' => 'required|integer|exists:manaf_bank_lookups,id',
            'account_number' => 'required|string|max:191',
            'iban' => 'nullable|string|max:191',
            'currency' => 'required|string|max:191',
            'manaf_bank_account_id' => 'required|integer'
        ];

        $this->validate($request, $rules);

        $manaf_bank_account->manaf_bank_lookup_id = $request->manaf_bank_lookup_id;
        $manaf_bank_account->account_number = $request->account_number;
        $manaf_bank_account->iban = $request->iban;
        $manaf_bank_account->currency = $request->currency;
        $manaf_bank_account->manaf_bank_account_id = $request->manaf_bank_account_id;
        $manaf_bank_account->save();

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->route('manaf-bank-accounts.index');
    }

    public function destroy($id)
    {
        $manaf_bank_account = ManafBankAccountLookup::findOrFail($id);

        $manaf_bank_account->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }
}
