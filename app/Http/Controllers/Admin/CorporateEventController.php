<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Imports\CorporateEventImport;
use App\Models\CorporateEvent;
use App\Models\ProductCategory;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class CorporateEventController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request)
    {
        $corporate_events = CorporateEvent::query();

        if ($request->has('market')) {
            $market_selected = $request->get('market');
            $corporate_events->whereHas('productCategory', function ($m) use ($market_selected) {
                $m->name($market_selected);
            });
        }

        if ($request->has('instrument')) {
            $instrument_selected = $request->get('instrument');
            $corporate_events->whereHas('Instrument', function ($m) use ($instrument_selected) {
                $m->name($instrument_selected);
            });
        }

        if ($request->has('title')) {
            $corporate_events->title($request->get('title'));
        }

        $corporate_events = $corporate_events->latest('id')->with(['productCategory:id,name', 'instrument:id,name'])->paginate();

        return view('templates.crm.admin.corporate_event.index', compact('corporate_events', 'request'));
    }

    public function create()
    {
        $categories = ProductCategory::getSharesCategories();
        $titles = CorporateEvent::TITLES;

        return view('templates.crm.admin.corporate_event.create', compact('categories', 'titles'));
    }

    public function store(Request $request)
    {
        $corporate_event = $request->validate([
            'product_category_id' => 'required|exists:product_categories,id',
            'instrument_id' => 'required|array',
            'instrument_id.*' => 'exists:instruments,id,deleted_at,NULL',
            'status' => 'required|in:0,1',
            'title' => 'required|string|max:191',
            'distribution_date' => 'required|date',
            'notes' => 'nullable|string|max:500',
        ]);

        // Iterate over instrument IDs and create or update corporate events
        foreach ($corporate_event['instrument_id'] as $instrumentId) {
            CorporateEvent::updateOrCreate([
                'product_category_id' => $corporate_event['product_category_id'],
                'instrument_id' => $instrumentId,
                'distribution_date' => $corporate_event['distribution_date'],
                'title' => $corporate_event['title'],
            ], [
                'status' => $corporate_event['status'],
                'notes' => $corporate_event['notes'],
            ]);
        }

        $request->session()->flash('success', trans('content.added_successfully'));

        return redirect()->route('corporate-events.index');
    }

    public function show($id, $locale = null)
    {
        if (!$locale) {
            $locale = locale();
        }

        $readonly = null;
        if (!$this->user->can('edit-corporate_event')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $locale, $readonly);
    }

    public function edit($id, $locale = 'en', $readonly = null)
    {
        $corporate_event = CorporateEvent::findOrFail($id);

        $corporate_event->translationObject($locale);
        $categories = ProductCategory::getSharesCategories();
        $titles = CorporateEvent::TITLES;
        $obj = new CorporateEvent();
        $translatable_fields = $obj->getTranslatable();

        return view('templates.crm.admin.corporate_event.edit', compact('corporate_event', 'categories', 'titles', 'readonly', 'translatable_fields'));
    }

    public function update(Request $request, $id)
    {
        $corporate_event = CorporateEvent::findOrFail($id);

        $rules = [
            'notes' => 'nullable|string|max:500',
        ];

        if ($request->get('locale') == config('app.fallback_locale')) {
            $rules['product_category_id'] = 'required|exists:product_categories,id,deleted_at,NULL';
            $rules['instrument_id'] = 'required|exists:instruments,id,deleted_at,NULL';
            $rules['status'] = 'required|in:0,1';
            $rules['title'] = 'required|string|max:191';
            $rules['distribution_date'] = 'required|date';
        }

        $this->validate(request(), $rules);

        $corporate_event->product_category_id = $request->get('product_category_id');
        $corporate_event->instrument_id = $request->get('instrument_id');
        $corporate_event->status = $request->get('status');
        $corporate_event->title = $request->get('title');
        $corporate_event->distribution_date = $request->get('distribution_date');
        $corporate_event->notes = $request->get('notes');
        $corporate_event->locale = $request->get('locale');
        $corporate_event->save();

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->back();
    }

    public function destroy(Request $request, $id)
    {
        $corporate_event = CorporateEvent::findOrFail($id);
        $corporate_event->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }

    public function viewImport()
    {
        return view('templates.crm.admin.corporate_event.import');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimeTypes:' .
                'application/vnd.ms-office,' .
                'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,' .
                'application/vnd.ms-excel',
        ]);

        Excel::import(new CorporateEventImport(), $request->file('file'));

        return redirect()->route('corporate-events.index')->with('success', trans('content.created_successfully'));
    }
}
