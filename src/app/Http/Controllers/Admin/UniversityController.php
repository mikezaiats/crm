<?php

namespace App\Http\Controllers\Admin;

use App\Models\Country;
use App\Models\University;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class UniversityController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request  $request)
    {
        $universities = University::query();

        if ($request->has('name')) {
            $universities->name($request->get('name'));
        }

        $universities = $universities
        ->withAggregate('country', 'name')
        ->latest('id')
        ->paginate();

        return view('templates.crm.admin.university.index', compact('universities', 'request'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $countries = Country::getCountries()->pluck('name', 'id')->toArray();

        return view('templates.crm.admin.university.create', compact('countries'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $university = $this->validate(request(), [
            'name' => 'required|string|max:191',
            'country_id' => 'required|integer|exists:countries,id',
        ]);

        University::query()->create($university);

        $request->session()->flash('success', trans('content.added_successfully'));

        return redirect()->route('universities.index');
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
        if (!auth()->user()->can('edit-account_form')) {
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
        $university = University::findOrFail($id);

        $university->translationObject($locale);
        $translatable_fields = $university->getTranslatable();

        $countries = Country::getCountries()->pluck('name', 'id')->toArray();

        return view('templates.crm.admin.university.edit', compact('countries', 'university', 'readonly', 'translatable_fields'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $university = University::findOrFail($id);

        $rules = [
            'name' => 'required|string|max:191',
        ];

        if ($request->get('locale') == config('app.fallback_locale')) {
            $rules['country_id'] = 'required|integer|exists:countries,id';
        }

        $this->validate(request(), $rules);

        $university->name = $request->get('name');
        $university->country_id = $request->get('country_id');
        $university->locale = $request->get('locale');
        $university->save();

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->back();
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     */
    public function destroy($id)
    {
        $university = University::findOrFail($id);
        $university->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }
}
