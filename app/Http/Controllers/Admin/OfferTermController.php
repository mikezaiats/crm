<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OfferTerm;
use Illuminate\Http\Request;

class OfferTermController extends Controller
{
    public function index(Request $request)
    {
        $offer_terms = OfferTerm::query();

        if ($request->has('name')) {
            $offer_terms->name($request->get('name'));
        }

        $offer_terms = $offer_terms->latest('id')->paginate();

        $statuses = OfferTerm::$statuses;

        return view('templates.crm.admin.offer_term.index', compact('statuses', 'offer_terms', 'request'));
    }

    public function create()
    {
        $statuses = OfferTerm::$statuses;

        return view('templates.crm.admin.offer_term.create', compact('statuses'));
    }

    public function store(Request $request)
    {
        $offer_term = $this->validate($request, [
            'name' => 'required|string|max:191|unique:offer_terms,name,NULL,id,deleted_at,NULL',
            'text' => 'required|string|max:50000',
            'status' => 'required|in:0,1',
        ]);

        $terms = OfferTerm::query()->create($offer_term);
        # when adding new terms and condition with status (active) , other terms and conditions with be disabled
        if ($offer_term['status']) {
            OfferTerm::query()->whereNot('id', $terms->id)->update(['status' => 0]);
        }

        return redirect()->route('offer-terms.index')->with('success', trans('content.added_successfully'));
    }

    public function show($id, $locale = null)
    {
        if (!$locale) {
            $locale = locale();
        }

        $readonly = null;
        $offer_term = OfferTerm::findOrFail($id);

        if (!auth()->user()?->can('edit-offer_term')) {
            $readonly = 'disabled';
        }

        return $this->edit($offer_term, $readonly, $locale);
    }

    public function edit($offer_term, $readonly, $locale = 'en')
    {
        $statuses = OfferTerm::$statuses;

        $translatable_fields = $offer_term->getTranslatable();
        $offer_term->translationObject($locale);

        return view('templates.crm.admin.offer_term.edit', compact('statuses', 'offer_term', 'translatable_fields', 'readonly'));
    }

    public function update(Request $request, $id)
    {
        $offer_term = OfferTerm::findOrFail($id);

        $rules = [
            'name' => "required|string|max:191|unique:offer_terms,name,$id,id,deleted_at,NULL",
            'text' => 'required|string|max:50000',
            'status' => 'required|in:0,1',
        ];

        if ($request->get('locale') == config('app.fallback_locale')) {
            $rules['name'] .= '|required';
        }

        $this->validate($request, $rules);

        $offer_term->name = $request->name;
        $offer_term->text = $request->text;
        $offer_term->locale = $request->get('locale');
        $offer_term->status = $request->get('status');
        $offer_term->save();

        # when adding new terms and condition with status (active) , other terms and conditions with be disabled
        if ($offer_term->status) {
            OfferTerm::query()->whereNot('id', $id)->update(['status' => 0]);
        }

        return redirect()->back()->with('success', trans('content.updated_successfully'));
    }

    public function destroy($id)
    {
        $offer_term = OfferTerm::findOrFail($id);
        if ($offer_term->status) {
            return session()->flash('fail', trans('content.delete_active_terms'));
        }
        $offer_term->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }
}
