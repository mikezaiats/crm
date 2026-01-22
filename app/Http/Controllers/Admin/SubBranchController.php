<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\SubBranch;
use Exception;
use Illuminate\Http\Request;

class SubBranchController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $branches = SubBranch::query();
        if (\request()->branch_id) {
            $branches->where('branch_id', \request()->branch_id);
        }
        $subBranches = $branches->paginate();

        return view('templates.crm.admin.sub_branch.index', compact('subBranches'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $branches = Branch::all();

        return view('templates.crm.admin.sub_branch.create', compact('branches'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:191'],
            'branch_id' => ['required', 'numeric', 'exists:branches,id,deleted_at,NULL'],
            'lat' => ['required'],
            'lng' => ['required'],
        ]);

        SubBranch::query()->create([
            'name' => $validated['name'],
            'coordinates' => ['latitude' => $validated['lat'], 'longitude' => $validated['lng']],
            'branch_id' => $validated['branch_id'],
        ]);

        $request->session()->flash('success', trans('content.created_successfully'));

        return redirect()->route('sub-branches.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id, $locale = null)
    {
        if (!$locale) {
            $locale = locale();
        }

        $readonly = null;
        if (!auth()->user()?->can('edit-branch')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $locale, $readonly);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id, $locale = 'en', $readonly = null)
    {
        $subBranch = SubBranch::findOrFail($id);

        $subBranch->translationObject($locale);
        $translatable_fields = $subBranch->getTranslatable();

        $branches = Branch::all();

        return view('templates.crm.admin.sub_branch.edit', compact('branches', 'subBranch', 'readonly', 'translatable_fields'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     *
     * @throws Exception
     */
    public function update(Request $request, $id)
    {
        $subBranch = SubBranch::findOrFail($id);

        $rules = [
            'name' => ['required', 'string', 'max:191'],
        ];

        if ($request->get('locale') == config('app.fallback_locale')) {
            $rules['branch_id'] = ['required', 'numeric', 'exists:branches,id,deleted_at,NULL'];
            $rules['lat'] = ['required'];
            $rules['lng'] = ['required'];
        }

        $request->validate($rules);
        $subBranch->name = $request->get('name');
        $subBranch->branch_id = $request->get('branch_id') ?? [];
        $subBranch->coordinates = ['latitude' => $request->get('lat'), 'longitude' => $request->get('lng')];
        $subBranch->locale = $request->get('locale');
        $subBranch->save();
        $request->session()->flash('success', trans('content.updated_successfully'));

        return back();
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return void
     */
    public function destroy(Request $request, $id)
    {
        $subBranch = SubBranch::findOrFail($id);

        if (SubBranch::query()->where('branch_id', $subBranch->branch_id)->count() <= 1) {
            $request->session()->flash('error', trans('content.cannot_delete'));

            return;
        }

        $subBranch->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }
}
