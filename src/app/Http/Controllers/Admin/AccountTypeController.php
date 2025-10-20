<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AccountType;
use App\Models\AffiliateWebsite;
use App\Models\Contract;
use Illuminate\Http\Request;

class AccountTypeController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request)
    {
        $accountTypes = AccountType::query();

        if ($request->has('name')) {
            $accountTypes->name($request->get('name'));
        }

        if ($request->has('site_id')) {
            $accountTypes->websiteId($request->get('site_id'));
        }

        $accountTypes = $accountTypes->with('affiliateWebsite')->latest('id')->paginate();

        $affiliate_websites = AffiliateWebsite::query()->pluck('name', 'id')->toArray();

        return view(
            'templates.crm.admin.account_type.index',
            compact(
                'accountTypes',
                'request',
                'affiliate_websites',
            )
        );
    }

    public function create()
    {
        $all_websites = AffiliateWebsite::query()->pluck('name', 'id')->toArray();

        $account_types = AccountType::withAggregate('affiliateWebsite', 'name')->get();

        return view(
            'templates.crm.admin.account_type.create',
            compact(
                'all_websites',
                'account_types',
            )
        );
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:191',
            'affiliate_website_id' => 'required',
            'duplicate_from_id' => 'nullable|integer|exists:account_types,id,deleted_at,NULL',
        ]);

        unset($validated['duplicate_from_id']);

        $createdAccount = AccountType::query()->create($validated);

        if ($duplicate_from_id = $request->get('duplicate_from_id')) {
            $contracts = Contract::query()->where('account_type_id', $duplicate_from_id);

            $duplicatedContracts = [];
            foreach ($contracts->cursor() as $contract) {
                $duplicatedContracts[] = $contract->replicate()->fill([
                    'account_type_id' => $createdAccount->id,
                ])->toArray();
            }

            if (count($duplicatedContracts)) {
                $createdAccount->contracts()->createMany($duplicatedContracts);
            }
        }

        $request->session()->flash('success', trans('content.added_successfully'));

        return redirect()->route('account-types.index');
    }

    public function show($id, $locale = null)
    {
        if (!$locale) {
            $locale = locale();
        }

        $readonly = null;
        if (!$this->user->can('edit-account_type')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $locale, $readonly);
    }

    public function edit($id, $locale = 'en', $readonly = null)
    {
        $accountType = AccountType::findOrFail($id);

        $all_websites = AffiliateWebsite::query()->pluck('name', 'id')->toArray();

        return view(
            'templates.crm.admin.account_type.edit',
            compact(
                'accountType',
                'readonly',
                'all_websites',
            )
        );
    }

    public function update(Request $request, $id)
    {
        $accountType = AccountType::query()->findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:191',
            'affiliate_website_id' => 'nullable|exists:affiliate_websites,id,deleted_at,NULL',
        ]);

        $accountType->update($validated);

        $request->session()->flash('success', trans('content.updated_successfully'));

        return back();
    }

    public function destroy(Request $request, $id)
    {
        $accountType = AccountType::findOrFail($id);
        $accountType->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }
}
