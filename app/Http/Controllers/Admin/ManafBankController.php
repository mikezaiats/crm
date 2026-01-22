<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ManafBankLookup;
use Illuminate\Http\Request;

class ManafBankController extends Controller
{
    public function index(Request $request)
    {
        $manaf_banks = ManafBankLookup::query();

        if ($request->has('bank_name_en')) {
            $manaf_banks->BankNameEn($request->get('bank_name_en'));
        }

        if ($request->has('bank_name_ar')) {
            $manaf_banks->BankNameAr($request->get('bank_name_ar'));
        }

        if ($request->has('bank_code')) {
            $manaf_banks->BankCode($request->get('bank_code'));
        }

        $manaf_banks = $manaf_banks->latest('id')->paginate();

        return view('templates.crm.admin.manaf_bank.index', compact('manaf_banks', 'request'));
    }

    public function create()
    {
        return view('templates.crm.admin.manaf_bank.create');
    }

    public function store(Request $request)
    {
        $manaf_bank = $request->validate([
            'manaf_bank_id' => 'required|integer',
            'bank_name_en' => 'required|string|max:191',
            'bank_name_ar' => 'required|string|max:191',
            'bank_code' => 'required|string|max:191',
        ]);

        ManafBankLookup::query()->create($manaf_bank);

        $request->session()->flash('success', trans('content.created_successfully'));

        return redirect()->route('manaf-banks.index');
    }

    public function show($id)
    {
        $manaf_bank = ManafBankLookup::findOrFail($id);

        return $this->edit($manaf_bank);
    }

    public function edit($manaf_bank)
    {
        return view('templates.crm.admin.manaf_bank.edit', compact('manaf_bank'));
    }

    public function update(Request $request, $id)
    {
        $manaf_bank = ManafBankLookup::findOrFail($id);

        $rules = [
            'manaf_bank_id' => 'required|integer',
            'bank_name_en' => 'required|string|max:191',
            'bank_name_ar' => 'required|string|max:191',
            'bank_code' => 'required|string|max:191',
        ];

        $this->validate($request, $rules);

        $manaf_bank->manaf_bank_id = $request->manaf_bank_id;
        $manaf_bank->bank_name_en = $request->bank_name_en;
        $manaf_bank->bank_name_ar = $request->bank_name_ar;
        $manaf_bank->bank_code = $request->bank_code;
        $manaf_bank->save();

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->route('manaf-banks.index');
    }

    public function destroy($id)
    {
        $manaf_bank = ManafBankLookup::findOrFail($id);

        $manaf_bank->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }
}
