<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Instrument;
use App\Models\MarketReport;
use App\Models\MarketReportInstrument;
use App\Models\MarketReportType;
use App\Models\ProductCategory;
use Illuminate\Http\Request;

class MarketReportInstrumentController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request)
    {
        $market_report_instruments = MarketReportInstrument::query();

        $report = MarketReport::find($request->get('report_id'));

        $report_type = $report->marketReportType->type ?? '';

        if ($request->has('report_id')) {
            $market_report_instruments->reportId($request->get('report_id'));
        }

        if ($request->has('instrument')) {
            $instrument = $request->get('instrument');
            $market_report_instruments->whereHas('instrument', function ($q) use ($instrument) {
                $q->symbol($instrument);
            });
        }

        $market_report_instruments = $market_report_instruments->latest('id')->with(['marketReport', 'instrument'])->paginate();

        return view('templates.crm.admin.market_report_instrument.index', compact('market_report_instruments', 'report_type', 'request'));
    }

    public function create(Request $request)
    {
        $technical_extra_sections = $report = $report_type = false;
        $product_categories = $no_columns = $reports = [];

        $report_id = $request->get('report_id');
        if ($report_id) {
            $report = MarketReport::with(['marketReportType'])->findOrFail($report_id);
            $report_type = $report->marketReportType->type;

            if (in_array($report_type, MarketReportType::$market_report_routes['market-analysis'])) {
                $technical_extra_sections = true;
                $product_categories = ProductCategory::getCategories();
            }
        } else {
            $reports = MarketReport::select('id', 'title', 'report_date')->whereHas('marketReportType', function ($r) {
                $r->where('multi_section', '1');
            })->get();
        }

        if (!$technical_extra_sections) {
            $no_columns = MarketReportInstrument::$columns;
        }

        return view('templates.crm.admin.market_report_instrument.create', compact(
            'reports',
            'product_categories',
            'report_id',
            'report_type',
            'no_columns',
            'technical_extra_sections'
        ));
    }

    public function store(Request $request)
    {
        $technical_extra_sections = MarketReportType::$market_report_routes['market-analysis'];
        $technical_extra_sections = implode(',', (array) $technical_extra_sections);

        $report_instrument = $this->validate(request(), [
            'report_type' => 'nullable|string',
            'title' => 'nullable|string|max:191',
            'description' => 'required|string|max:50000',
            'columns' => 'nullable|numeric|in:0,1|required_unless:report_type,'.$technical_extra_sections,
            'image' => 'nullable|file|image|mimes:jpeg,png,jpg,gif|max:3072|required_if:report_type,'.$technical_extra_sections,
            'product_category_id' => 'nullable|exists:product_categories,id,deleted_at,NULL|required_if:report_type,'.$technical_extra_sections,
            'market_report_id' => 'nullable|exists:market_reports,id,deleted_at,NULL|required_if:report_type,'.$technical_extra_sections,
            'instrument_id' => 'nullable|exists:instruments,id,deleted_at,NULL|required_if:report_type,'.$technical_extra_sections,
            'fundamental' => 'nullable|string|max:50000|required_if:report_type,'.$technical_extra_sections,
            'outlook' => 'nullable|string|max:50000|required_if:report_type,'.$technical_extra_sections,
            'technical_analysis.r_group.*' => 'nullable|numeric|required_if:report_type,'.$technical_extra_sections,
            'technical_analysis.s_group.*' => 'nullable|numeric|required_if:report_type,'.$technical_extra_sections,
            'outlook_analysis.*.title' => 'nullable|string|required_if:report_type,'.$technical_extra_sections,
            'outlook_analysis.*.value' => 'nullable|string|required_if:report_type,'.$technical_extra_sections,
        ]);

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $file_name = file_upload('/storage/market-reports', $file);
            $report_instrument['image'] = $file_name;
        }

        if (!empty($request->outlook_analysis)) {
            $report_instrument['outlook_analysis'] = $request->outlook_analysis;
        }

        if (!empty($request->technical_analysis)) {
            $report_instrument['technical_analysis'] = $request->technical_analysis;
        }

        MarketReportInstrument::query()->create($report_instrument);

        $request->session()->flash('success', trans('content.added_successfully'));

        return redirect()->route('market-report-instruments.index', ['report_id' => $report_instrument['market_report_id']]);
    }

    public function show($id, $locale = null)
    {
        if (!$locale) {
            $locale = locale();
        }

        $report_instrument = MarketReportInstrument::with(['marketReport.marketReportType'])->findOrFail($id);

        $readonly = null;
        if (!$this->user->can('edit-market_report_instrument')) {
            $readonly = 'disabled';
        }

        return $this->edit($report_instrument, $locale, $readonly);
    }

    public function edit(MarketReportInstrument $report_instrument, $locale = 'en', $readonly = null)
    {
        $technical_extra_sections = $report = $report_type = false;
        $product_categories = $no_columns = $reports = $group = [];

        $report_instrument->translationObject($locale);
        $translatable_fields = $report_instrument->getTranslatable();

        if (!is_array($report_instrument->outlook_analysis)) {
            $report_instrument->outlook_analysis = json_decode($report_instrument->outlook_analysis, true);
        }

        $report_type = $report_instrument->marketReport->marketReportType->type ?? '';
        if (in_array($report_type, MarketReportType::$market_report_routes['market-analysis'])) {
            $technical_extra_sections = true;
            $product_categories = ProductCategory::getCategories();
            $group = Instrument::getCategory($report_instrument->instrument_id);
        } else {
            $no_columns = MarketReportInstrument::$columns;
        }

        $reports = MarketReport::select('id', 'title', 'report_date')->whereHas('marketReportType', function ($r) {
            $r->where('multi_section', '1');
        })->get();

        return view('templates.crm.admin.market_report_instrument.edit', compact(
            'report_instrument',
            'reports',
            'product_categories',
            'translatable_fields',
            'report_type',
            'readonly',
            'no_columns',
            'technical_extra_sections',
            'group'
        ));
    }

    public function update(Request $request, $id)
    {
        $report_instrument = MarketReportInstrument::findOrFail($id);

        $technical_extra_sections = MarketReportType::$market_report_routes['market-analysis'];
        $technical_extra_sections = implode(',', (array) $technical_extra_sections);

        $rules = [
            'report_type' => 'nullable|string',
            'title' => 'nullable|string|max:191',
            'description' => 'required|string|max:50000',
            'image' => 'nullable|file|image|mimes:jpeg,png,jpg,gif|max:3072',
            'columns' => 'nullable|numeric|in:0,1',
            'product_category_id' => 'nullable|exists:product_categories,id,deleted_at,NULL',
            'market_report_id' => 'nullable|exists:market_reports,id,deleted_at,NULL',
            'instrument_id' => 'nullable|exists:instruments,id,deleted_at,NULL',
            'fundamental' => 'nullable|string|max:50000|required_if:report_type,'.$technical_extra_sections,
            'outlook' => 'nullable|string|max:50000|required_if:report_type,'.$technical_extra_sections,
            'technical_analysis.r_group.*' => 'nullable|numeric|required_if:report_type,'.$technical_extra_sections,
            'technical_analysis.s_group.*' => 'nullable|numeric|required_if:report_type,'.$technical_extra_sections,
            'outlook_analysis.*.title' => 'nullable|string|required_if:report_type,'.$technical_extra_sections,
            'outlook_analysis.*.value' => 'nullable|string|required_if:report_type,'.$technical_extra_sections,
        ];

        if ($request->get('locale') == config('app.fallback_locale')) {
            $rules += [
                'product_category_id' => '|required_if:report_type,'.$technical_extra_sections,
                'market_report_id' => '|required_if:report_type,'.$technical_extra_sections,
                'instrument_id' => '|required_if:report_type,'.$technical_extra_sections,
                'columns' => '|required_unless:report_type,'.$technical_extra_sections,
            ];
        }

        $this->validate(request(), $rules);

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $file_name = file_upload('/storage/market-reports', $file);
            $report_instrument->image = $file_name;
        }

        $report_instrument->market_report_id = $request->market_report_id;
        $report_instrument->instrument_id = $request->instrument_id;
        $report_instrument->description = $request->description;
        $report_instrument->fundamental = $request->fundamental;
        $report_instrument->outlook = $request->outlook;
        $report_instrument->technical_analysis = $request->technical_analysis;
        $report_instrument->outlook_analysis = $request->outlook_analysis;
        $report_instrument->title = $request->title;
        $report_instrument->columns = $request->columns ?? 0;
        $report_instrument->locale = $request->get('locale');
        $report_instrument->save();

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->back();
    }

    public function destroy(Request $request, $id)
    {
        $report_instrument = MarketReportInstrument::findOrFail($id);
        $report_instrument->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }
}
