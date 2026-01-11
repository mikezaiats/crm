<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\University;
use App\Models\UniversityCollege;
use Illuminate\Http\Request;

class UniversityCollegeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request  $request)
    {
        $university_college = UniversityCollege::query();

        if ($request->has('name')) {
            $university_college->name($request->get('name'));
        }

        if ($request->has('university')) {
            $university_college->universityName($request->get('university'));
        }

        $university_college = $university_college
            ->withAggregate('university', 'name')
            ->latest('id')
            ->paginate();

        return view('templates.crm.admin.university_college.index', compact('university_college', 'request'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $universities = University::pluck('name', 'id')->toArray();

        return view('templates.crm.admin.university_college.create', compact('universities'));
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
            'name' => ['required', 'string', 'max:191'],
            'university_id' => ['required', 'integer', 'exists:universities,id'],
        ]);

        UniversityCollege::query()->create($university);

        $request->session()->flash('success', trans('content.added_successfully'));

        return redirect()->route('university-colleges.index');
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
        $university_college = UniversityCollege::findOrFail($id);

        $university_college->translationObject($locale);
        $translatable_fields = $university_college->getTranslatable();

        $universities = University::pluck('name', 'id')->toArray();

        return view('templates.crm.admin.university_college.edit', compact('universities', 'university_college', 'readonly', 'translatable_fields'));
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
        $university_college = UniversityCollege::findOrFail($id);

        $rules = [
            'name' => ['required', 'string', 'max:191'],
        ];

        if ($request->get('locale') == config('app.fallback_locale')) {
            $rules['university_id'] = ['required', 'integer', 'exists:universities,id'];
        }

        $this->validate(request(), $rules);

        $university_college->name = $request->get('name');
        $university_college->university_id = $request->get('university_id');
        $university_college->locale = $request->get('locale');
        $university_college->save();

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
        $university = UniversityCollege::findOrFail($id);
        $university->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }
}
