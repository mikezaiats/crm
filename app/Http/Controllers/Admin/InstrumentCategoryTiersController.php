<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InstrumentCategory;
use App\Models\InstrumentCategoryTier;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class InstrumentCategoryTiersController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request)
    {
        $instrumentCategoryTiers = InstrumentCategoryTier::query()
            ->with('instrumentCategory')
            ->when($request->has('instrument_category_id'), function ($query) use ($request) {
                $query->where('instrument_category_id', $request->get('instrument_category_id'));
            })
            ->paginate();

        $instrumentCategories = InstrumentCategory::query()->pluck('name', 'id')->toArray();

        return view('templates.crm.admin.instrument_category_tiers.index', compact('instrumentCategoryTiers', 'instrumentCategories', 'request'));
    }

    public function create()
    {
        $instrumentCategories = InstrumentCategory::query()->pluck('name', 'id')->toArray();

        return view('templates.crm.admin.instrument_category_tiers.create', compact('instrumentCategories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'instrument_category_id' => [
                'required',
                Rule::exists(InstrumentCategory::class, 'id')->withoutTrashed(),
            ],
            'max_leverage' => [
                'required',
                'numeric',
                'max:5000',
            ],
            'volume_from' => [
                'required',
                'numeric',
                function ($attribute, $value, $fail) use ($request) {
                    $existing = InstrumentCategoryTier::query()
                        ->where(function ($query) use ($value, $request) {
                            $query
                                ->where('instrument_category_id', $request->get('instrument_category_id'))
                                ->where('volume_from', '<', $value)
                                ->where('volume_to', '>=', $value);
                        })
                        ->exists();
                    if ($existing) {
                        $fail('The '.$attribute.' value overlaps with an existing range.');
                    }
                },
            ],
            'volume_to' => [
                'required',
                'numeric',
                function ($attribute, $value, $fail) use ($request) {
                    $existing = InstrumentCategoryTier::query()
                        ->where(function ($query) use ($value, $request) {
                            $query
                                ->where('instrument_category_id', $request->get('instrument_category_id'))
                                ->where('volume_from', '<=', $value)
                                ->where('volume_to', '>', $value);
                        })
                        ->exists();
                    if ($existing) {
                        $fail('The '.$attribute.' value overlaps with an existing range.');
                    }
                },
            ],
        ]);

        InstrumentCategoryTier::query()->create([
            'instrument_category_id' => $validated['instrument_category_id'],
            'volume_from' => $validated['volume_from'],
            'volume_to' => $validated['volume_to'],
            'max_leverage' => $validated['max_leverage'],
        ]);

        $request->session()->flash('success', trans('content.added_successfully'));

        return redirect()->back();
    }

    public function show($id)
    {
        $readonly = null;

        if (!$this->user->can('edit-instrument_category_tiers')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $readonly);
    }

    public function edit($id, $readonly)
    {
        $instrumentCategoryTier = InstrumentCategoryTier::query()->findOrFail($id);
        $instrumentCategories = InstrumentCategory::query()->pluck('name', 'id')->toArray();

        return view('templates.crm.admin.instrument_category_tiers.edit', compact('instrumentCategoryTier', 'readonly', 'instrumentCategories'));
    }

    public function update(Request $request, $id)
    {
        $instrumentCategoryTier = InstrumentCategoryTier::query()->findOrFail($id);
        $instrumentCategoryId = $request->instrument_category_id;

        $rules = [
            'volume_from' => [
                'required',
                'numeric',
                function ($attribute, $value, $fail) use ($id, $instrumentCategoryId) {
                    $existing = InstrumentCategoryTier::query()->where('id', '!=', $id)
                        ->where(function ($query) use ($value, $instrumentCategoryId) {
                            $query
                                ->where('instrument_category_id', $instrumentCategoryId)
                                ->where('volume_from', '<=', $value)
                                ->where('volume_to', '>', $value);
                        })
                        ->exists();
                    if ($existing) {
                        $fail('The '.$attribute.' value overlaps with an existing range.');
                    }
                },
            ],
            'volume_to' => [
                'required',
                'numeric',
                function ($attribute, $value, $fail) use ($id, $instrumentCategoryId) {
                    $existing = InstrumentCategoryTier::query()->where('id', '!=', $id)
                        ->where(function ($query) use ($value, $instrumentCategoryId) {
                            $query
                                ->where('instrument_category_id', $instrumentCategoryId)
                                ->where('volume_from', '<', $value)
                                ->where('volume_to', '>=', $value);
                        })
                        ->exists();
                    if ($existing) {
                        $fail('The '.$attribute.' value overlaps with an existing range.');
                    }
                },
            ],
            'max_leverage' => 'required|numeric|max:5000',
            'instrument_category_id' => 'required',
        ];

        $this->validate($request, $rules);

        $instrumentCategoryTier->volume_from = $request->get('volume_from');
        $instrumentCategoryTier->volume_to = $request->get('volume_to');
        $instrumentCategoryTier->max_leverage = $request->get('max_leverage');
        $instrumentCategoryTier->instrument_category_id = $request->get('instrument_category_id');
        $instrumentCategoryTier->save();

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->route('instrument-category-tiers.index', ['instrument_category_id' => $instrumentCategoryId]);
    }

    public function destroy(Request $request, $id)
    {
        $instrumentCategoryTier = InstrumentCategoryTier::findOrFail($id);

        $instrumentCategoryTier->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }
}
