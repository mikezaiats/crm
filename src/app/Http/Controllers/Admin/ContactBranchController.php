<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\ContactBranchDetail;
use App\Models\SubBranch;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class ContactBranchController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $contactDetails = ContactBranchDetail::query();

        if ($branch = $request->get('branch')) {
            $branch = json_decode($branch);

            $contactDetails->whereMorphRelation(
                'branch',
                $branch->type,
                'id',
                $branch->id
            );
        }

        if ($key = $request->get('key')) {
            $contactDetails->where('key', $key);
        }

        $contactDetails = $contactDetails->with('branch')->latest('id')->paginate();

        $branches = $this->getBranchesWithSubBranches();

        return view(
            'templates.crm.admin.contact_branch_detail.index',
            compact('contactDetails', 'request', 'branches')
        );
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $branches = $this->getBranchesWithSubBranches();

        return view('templates.crm.admin.contact_branch_detail.create', compact('branches'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'key' => ['required', 'string', 'max:191'],
            'value' => ['required', 'string', 'max:191'],
            'branch_id' => [
                'required',
                function ($attribute, $value, $fail) {
                    $value = json_decode($value);
                    if (!Branch::query()->where('id', $value->id)?->exists() && !SubBranch::query()->where('id', $value->id)?->exists()) {
                        return $fail("The provided $attribute is not valid.");
                    }
                },
            ],
        ]);

        $branchId = json_decode($request->get('branch_id'));

        $validated['branch_id'] = $branchId?->id;
        $validated['branch_type'] = $branchId?->type;

        ContactBranchDetail::query()->create($validated);

        $request->session()->flash('success', trans('content.created_successfully'));

        return redirect()->route('contact-branch-details.index');
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id, $locale = null)
    {
        if (!$locale) {
            $locale = locale();
        }

        $readonly = null;
        if (!auth()->user()?->can('edit-contact_branch_detail')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $locale, $readonly);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id, $locale = 'en', $readonly = null)
    {
        $contactDetail = ContactBranchDetail::with(['branch'])->findOrFail($id);

        $contactDetail->translationObject($locale);

        $branches = $this->getBranchesWithSubBranches();

        $translatable_fields = $contactDetail->getTranslatable();

        return view(
            'templates.crm.admin.contact_branch_detail.edit',
            compact(
                'contactDetail',
                'translatable_fields',
                'readonly',
                'branches',
            )
        );
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, $id)
    {
        $contactDetail = ContactBranchDetail::findOrFail($id);

        $rules = [
            'value' => ['required', 'string', 'max:191'],
        ];

        if ($request->get('locale') == config('app.fallback_locale')) {
            $rules['branch_id'] = [
                'required',
                function ($attribute, $value, $fail) {
                    $value = json_decode($value);
                    if (!Branch::query()->where('id', $value->id)?->exists() && !SubBranch::query()->where('id', $value->id)?->exists()) {
                        return $fail("The provided $attribute is not valid.");
                    }
                },
            ];

            $rules['key'] = ['required', 'string', 'max:191'];
        }

        $this->validate($request, $rules);

        if ($request->get('branch_id')) {
            $contactDetail->branch_id = json_decode($request->get('branch_id'))->id;
            $contactDetail->branch_type = json_decode($request->get('branch_id'))->type;
        }

        $contactDetail->key = $request->get('key');
        $contactDetail->value = $request->get('value');
        $contactDetail->locale = $request->get('locale');
        $contactDetail->save();

        $request->session()->flash('success', trans('content.updated_successfully'));

        return back();
    }

    /**
     * @param $id
     * @return void
     */
    public function destroy($id)
    {
        $contactDetail = ContactBranchDetail::findOrFail($id);
        $contactDetail->delete();
        session()->flash('success', trans('content.deleted_successfully'));
    }

    private function getBranchesWithSubBranches(): Collection
    {
        $branches = Branch::with('contactDetails')->get();

        $subBranches = SubBranch::with('contactDetails')->get();

        return $branches->toBase()->merge($subBranches);
    }
}
