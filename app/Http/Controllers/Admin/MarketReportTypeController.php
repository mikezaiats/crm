<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MarketReportType;
use Cviebrock\EloquentSluggable\Services\SlugService;
use Illuminate\Http\Request;

class MarketReportTypeController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request)
    {
        $makeRebortsTypes = MarketReportType::query();

        if ($request->has('type')) {
            $makeRebortsTypes->type($request->get('type'));
        }

        if ($request->has('display_name')) {
            $makeRebortsTypes->displayName($request->get('display_name'));
        }

        $makeRebortsTypes = $makeRebortsTypes->latest('id')->paginate();

        $statuses = MarketReportType::$statuses;

        return view('templates.crm.admin.market_reports_type.index', compact('makeRebortsTypes', 'request', 'statuses'));
    }

    public function create()
    {
        $statuses = MarketReportType::$statuses;

        return view('templates.crm.admin.market_reports_type.create', compact('statuses'));
    }

    public function store(Request $request)
    {
        $makeRebortsType = $this->validate(request(), [
            'type' => 'required|string|max:191|alpha_dash|unique:market_report_types,type,NULL,id,deleted_at,NULL',
            'display_name' => 'required|string|max:191',
            'mailable' => 'required|in:0,1',
            'multi_section' => 'required|in:0,1',
            'status' => 'required|in:0,1',
            'thumbnail' => 'required|file|image|mimes:jpeg,png,jpg,gif|max:1024',
        ]);

        if ($request->hasFile('thumbnail')) {
            $file = $request->file('thumbnail');
            $file_name = file_upload('/storage/uploads', $file);
            $makeRebortsType['thumbnail'] = $file_name;
        }

        $makeRebortsType['type'] = SlugService::createSlug(MarketReportType::class, 'type', $makeRebortsType['type']);

        MarketReportType::query()->create($makeRebortsType);

        $request->session()->flash('success', trans('content.added_successfully'));

        return redirect()->route('market-report-types.index');
    }

    public function show($id, $locale = null)
    {
        if (!$locale) {
            $locale = locale();
        }

        $readonly = null;
        if (!$this->user->can('edit-market_report_type')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $locale, $readonly);
    }

    public function edit($id, $locale = 'en', $readonly = null)
    {
        $makeRebortsType = MarketReportType::findOrFail($id);
        $statuses = MarketReportType::$statuses;

        $makeRebortsType->translationObject($locale);
        $obj = new MarketReportType();
        $translatable_fields = $obj->getTranslatable();

        return view('templates.crm.admin.market_reports_type.edit', compact('makeRebortsType', 'translatable_fields', 'readonly', 'statuses'));
    }

    public function update(Request $request, $id)
    {
        $makeRebortsType = MarketReportType::findOrFail($id);
        $rules = [
            'display_name' => 'required|string|max:191',
        ];
        if ($request->get('locale') == config('app.fallback_locale')) {
            $rules['type'] = 'required|string|max:191|alpha_dash|unique:market_report_types,type,'.$id.',id,deleted_at,NULL';
            $rules['mailable'] = 'required|in:0,1';
            $rules['multi_section'] = 'required|in:0,1';
            $rules['status'] = 'required|in:0,1';
            $rules['thumbnail'] = 'nullable|file|image|mimes:jpeg,png,jpg,gif|max:1024';
        }
        $this->validate(request(), $rules);

        if ($request->hasFile('thumbnail')) {
            $file = $request->file('thumbnail');
            $file_name = file_upload('/storage/uploads', $file);
            $makeRebortsType['thumbnail'] = $file_name;
        }

        $makeRebortsType->type = $request->get('type');
        $makeRebortsType->display_name = $request->get('display_name');
        $makeRebortsType->mailable = $request->get('mailable') ?? 0;
        $makeRebortsType->multi_section = $request->get('multi_section') ?? 0;
        $makeRebortsType->status = $request->get('status') ?? 0;
        $makeRebortsType->locale = $request->get('locale');
        $makeRebortsType->save();

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->back();
    }

    public function destroy(Request $request, $id)
    {
        $makeRebortsType = MarketReportType::findOrFail($id);
        $makeRebortsType->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }
}
