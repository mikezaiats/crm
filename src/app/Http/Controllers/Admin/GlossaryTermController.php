<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GlossaryTerm;
use Cviebrock\EloquentSluggable\Services\SlugService;
use Illuminate\Http\Request;

class GlossaryTermController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, $export = 0)
    {
        $terms = GlossaryTerm::query();

        if ($term = $request->get('term')) {
            $terms->term($term);
        }

        if ($definition = $request->get('definition')) {
            $terms->definition($definition);
        }

        if ($export) {
            return $terms;
        }

        $glossaryTerms = $terms->latest('id')->paginate();

        return view('templates.crm.admin.glossary-terms.index', compact('glossaryTerms', 'request'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('templates.crm.admin.glossary-terms.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'term' => 'required|string|max:191',
            'definition' => 'required|string',
        ]);

        GlossaryTerm::create([
            'term' => $request->get('term'),
            'definition' => $request->get('definition'),
            'slug' => SlugService::createSlug(GlossaryTerm::class, 'slug', $request->get('term')),
        ]);

        $request->session()->flash('success', trans('content.added_successfully'));

        return redirect()->route('glossary-terms.index');
    }

    /**
     * Display the specified resource.
     */
    public function show($id, $locale = null)
    {
        if (!$locale) {
            $locale = locale();
        }

        $readonly = null;
        if (!$this->user->can('edit-glossary_term')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $locale, $readonly);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id, $locale = 'en', $readonly = null)
    {
        $glossaryTerm = GlossaryTerm::findOrFail($id);
        $glossaryTerm->translationObject($locale);
        $translatable_fields = (new GlossaryTerm())->getTranslatable();

        return view('templates.crm.admin.glossary-terms.edit', compact('glossaryTerm', 'readonly', 'translatable_fields'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $glossaryTerm = GlossaryTerm::findOrFail($id);

        $request->validate([
            'term' => 'required|string|max:191',
            'definition' => 'required|string',
        ]);

        $glossaryTerm->term = $request->get('term');
        $glossaryTerm->definition = $request->get('definition');
        $glossaryTerm->locale = $request->get('locale');
        $glossaryTerm->save();

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $glossaryTerm = GlossaryTerm::findOrFail($id);
        $glossaryTerm->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }
}
