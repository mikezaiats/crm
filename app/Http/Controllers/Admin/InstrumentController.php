<?php

namespace App\Http\Controllers\Admin;

use App\Models\ErrorLog;
use App\Models\Instrument;
use App\Jobs\ProcessDataExportJob;
use App\Models\InstrumentCategory;
use Illuminate\Http\Request;
use App\Models\ProductCategory;
use App\Http\Controllers\Controller;
use Exception;

class InstrumentController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request, $export = 0)
    {
        $instruments = Instrument::query();

        if ($request->has('name')) {
            $instruments->name($request->get('name'));
        }

        if ($request->has('symbol')) {
            $instruments->symbol($request->get('symbol'));
        }

        if ($request->has('category')) {
            $instruments->productCategoryId($request->get('category'));
        }
        if ($export) {
            return $instruments;
        }

        $instruments = $instruments->with([
            'productCategory:id,name',
            'instrumentCategory:id,name',
        ])->latest('id')->paginate();

        $all_symbols = Instrument::select('symbol')->distinct()->get();

        $product_categories = ProductCategory::pluck('name', 'id')->toArray();

        return view('templates.crm.admin.instrument.index', compact('instruments', 'all_symbols', 'product_categories', 'request'));
    }

    public function create()
    {
        $categories = ProductCategory::getCategories();
        $dynamicLeverageCategories = InstrumentCategory::query()
            ->pluck('name', 'id')
            ->toArray();

        return view('templates.crm.admin.instrument.create', compact('categories', 'dynamicLeverageCategories'));
    }

    public function store(Request $request)
    {
        $instrument = $this->validate(request(), [
            'instrument_category_id' => 'required|exists:instrument_categories,id,deleted_at,NULL',
            'product_category_id' => 'required|exists:product_categories,id,deleted_at,NULL',
            'symbol' => 'required|string|max:191',
            'name' => 'nullable|string|max:191|unique:instruments,name,NULL,id,deleted_at,NULL',
            'stop_level' => 'required|numeric',
            'digits' => 'required|integer',
            'description' => 'nullable|string',
            'icon' => 'nullable|file|image|mimes:jpeg,png,jpg,gif|max:1024',
        ]);

        if ($request->hasFile('icon')) {
            $file = $request->file('icon');
            $file_name = file_upload('/storage/instruments', $file);
            $instrument['icon'] = $file_name;
        }

        Instrument::query()->create($instrument);

        $request->session()->flash('success', trans('content.added_successfully'));

        return redirect()->route('instruments.index');
    }

    public function show($id, $locale = null)
    {
        if (!$locale) {
            $locale = locale();
        }

        $readonly = null;
        if (!$this->user->can('edit-instrument')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $locale, $readonly);
    }

    public function edit($id, $locale = 'en', $readonly = null)
    {
        $instrument = Instrument::findOrFail($id);

        $instrument->translationObject($locale);

        $categories = ProductCategory::getCategories();

        $dynamicLeverageCategories = InstrumentCategory::query()
            ->pluck('name', 'id')
            ->toArray();

        $obj = new Instrument();
        $translatable_fields = $obj->getTranslatable();

        return view('templates.crm.admin.instrument.edit', compact('instrument', 'categories', 'translatable_fields', 'readonly', 'dynamicLeverageCategories'));
    }

    public function update(Request $request, $id)
    {
        $instrument = Instrument::findOrFail($id);

        $rules = [
            'name' => 'nullable|string|max:191|unique:instruments,name,'.$id.',id,deleted_at,NULL',
            'description' => 'nullable|string',
        ];
        if ($request->get('locale') == config('app.fallback_locale')) {
            $rules['product_category_id'] = 'required|exists:product_categories,id,deleted_at,NULL';
            $rules['instrument_category_id'] = 'required|exists:instrument_categories,id,deleted_at,NULL';
            $rules['stop_level'] = 'required|numeric';
            $rules['digits'] = 'required|integer';
            $rules['icon'] = 'nullable|file|image|mimes:jpeg,png,jpg,gif|max:1024';
        }
        $this->validate(request(), $rules);

        if ($request->hasFile('icon')) {
            $file = $request->file('icon');
            $file_name = file_upload('/storage/instruments', $file);

            $instrument['icon'] = $file_name;
        }

        $instrument->symbol = $request->get('symbol');
        $instrument->product_category_id = $request->get('product_category_id');
        $instrument->instrument_category_id = $request->get('instrument_category_id');
        $instrument->name = $request->get('name');
        $instrument->description = $request->get('description');
        $instrument->digits = $request->get('digits');
        $instrument->stop_level = $request->get('stop_level');
        $instrument->locale = $request->get('locale');
        $instrument->save();

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->back();
    }

    public function destroy(Request $request, $id)
    {
        $instrument = Instrument::findOrFail($id);
        $instrument->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }

    public function export(Request $request)
    {
        try {
            $query = $this->index(request: $request, export: true);

            ProcessDataExportJob::dispatch(
                exportType: 'instruments',
                baseQuery: $query->toSql(),
                bindings: $query->getBindings(),
                filters: $request->all(),
                user: auth()->user(),
                fileName: 'Instruments',
            );

            session()->flash('info', __('content.export_send_by_mail'));
        } catch (Exception $e) {
            session()->flash('info', __('content.request_failed'));

            ErrorLog::query()->create([
                'user_id' => auth()->user()?->id,
                'application_id' => auth()->user()?->application_id,
                'table_name' => 'export',
                'error' => $e->getMessage(),
                'ip_address' => ip_address(),
                'request' => json_encode($request->request->all()),
            ]);
        }

        return redirect()->back();
    }

    public function getInstruments(Request $request)
    {
        $category_id = $request->input('cat_id');
        $prod_cat_instruments = Instrument::query()->where('product_category_id', $category_id)->get()->toArray();

        return response()->json([
            'data' => json_encode($prod_cat_instruments),
            'status' => !empty($prod_cat_instruments),
        ]);
    }

    public function getInstrumentsHavingCategories()
    {
        return Instrument::query()
            ->select(['id' , 'name', 'symbol'])
            ->whereHas('instrumentCategory.tiers')
            ->orderBy('symbol')
            ->get();
    }
}
