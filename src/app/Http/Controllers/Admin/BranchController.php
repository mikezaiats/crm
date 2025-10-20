<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AffiliateWebsite;
use App\Models\Branch;
use App\Models\SubBranch;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BranchController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $branches = Branch::with('subBranches')->latest()->paginate();

        $affiliateWebsiteArr = AffiliateWebsite::query()->pluck('site_name', 'id')->toArray();

        foreach ($branches->items() as $branch) {
            $coordinates = [];
            foreach ($branch->subBranches as $subBranch) {
                $coordinates[] = [
                    'label' => $subBranch->name,
                    'latitude' => $subBranch->coordinates->latitude,
                    'longitude' => $subBranch->coordinates->longitude,
                ];
            }

            $branch->map_data = $coordinates;
            $branch->websites = implode('</br>', array_intersect_key($affiliateWebsiteArr, array_flip($branch->websites ?? [])));
        }

        return view('templates.crm.admin.branch.index', compact('branches'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $websites = AffiliateWebsite::all();

        return view('templates.crm.admin.branch.create', compact('websites'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return RedirectResponse
     *
     * @throws Exception
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required'],
            'websites' => ['nullable', 'array', 'exists:affiliate_websites,id,deleted_at,NULL'],
            'sub_branch_name' => ['required'],
            'lat' => ['required'],
            'lng' => ['required'],
        ]);

        try {
            DB::beginTransaction();
            $branch = Branch::query()->create([
                'name' => $validated['name'],
                'websites' => array_map('intval', $validated['websites'] ?? [])
            ]);

            SubBranch::query()->create([
                'name' => $validated['sub_branch_name'],
                'coordinates' => ['latitude' => $validated['lat'], 'longitude' => $validated['lng']],
                'branch_id' => $branch->id,
            ]);

            $request->session()->flash('success', trans('content.created_successfully'));

            DB::commit();

            return redirect()->route('branches.index');
        } catch (Exception $exception) {
            DB::rollBack();

            throw $exception;
        }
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
        $branch = Branch::findOrFail($id);
        $branch->translationObject($locale);
        $translatable_fields = $branch->getTranslatable();
        $websites = AffiliateWebsite::all();

        return view('templates.crm.admin.branch.edit', compact(
            'branch',
            'websites',
            'readonly',
            'translatable_fields'
        ));
    }

    /**
     * @param  Request  $request
     * @param $id
     * @return RedirectResponse
     *
     * @throws Exception
     */
    public function update(Request $request, $id)
    {
        $branch = Branch::findOrFail($id);

        $rules = [
            'name' => ['required', 'string', 'max:191'],
        ];

        if ($request->get('locale') == config('app.default_locale')) {
            $rules['websites'] = ['nullable', 'array', 'exists:affiliate_websites,id,deleted_at,NULL'];
        }

        $request->validate($rules);

        $branch->name = $request->get('name');
        $branch->websites = array_map('intval', $request->get('websites') ?? []);
        $branch->locale = $request->get('locale');
        $branch->save();
        $request->session()->flash('success', trans('content.updated_successfully'));

        return back();
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return void
     */
    public function destroy($id)
    {
        Branch::findOrFail($id)->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }
}
