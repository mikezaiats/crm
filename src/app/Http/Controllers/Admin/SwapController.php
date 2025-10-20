<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AffiliateWebsite;
use App\Models\ProductCategory;
use App\Models\Swap;
use App\Models\SwapCategory;
use Illuminate\Http\Request;

class SwapController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request)
    {
        $swapData = Swap::query();

        $category_selected = $request->get('category');

        if ($request->has('category')) {
            $swapData->whereHas('swapCategory', function ($c) use ($category_selected) {
                $c->name($category_selected);
            });
        }

        $instrument_selected = $request->get('instrument');
        if ($request->has('instrument')) {
            $swapData->instrument($instrument_selected);
        }

        $swapData = $swapData->with([
            'SwapCategory:id,name'
        ])->latest('id')->paginate();

        $preview = 0;

        $affiliateWebsiteArr = AffiliateWebsite::query()->pluck('site_name', 'id')->toArray();

        return view('templates.crm.admin.swap_data.index', compact('swapData', 'preview', 'category_selected', 'instrument_selected', 'affiliateWebsiteArr'));
    }

    public function create()
    {
        $all_websites = AffiliateWebsite::all();

        $swap_categories = SwapCategory::query()->with('productCategory')->get();

        return view('templates.crm.admin.swap_data.create', compact('all_websites', 'swap_categories'));
    }

    public function store(Request $request)
    {
        $file_name = $request['file_name'];

        if (!$request->hasFile('file') && empty($file_name)) {
            $rules = [
                'swap_category_id' => 'required|exists:swap_categories,id,deleted_at,NULL',
                'symbol' => 'required|string|max:191',
                'websites' => 'nullable',
                'volume' => 'nullable',
                'grace_period' => 'nullable',
                'short_admin_fee' => 'nullable',
                'long_admin_fee' => 'nullable',
            ];
        } else {
            $rules = [
                'swap_category_id' => 'required|exists:swap_categories,id,deleted_at,NULL',
                'websites' => 'nullable',
                'volume' => 'nullable',
                'grace_period' => 'nullable',
                'short_admin_fee' => 'nullable',
                'long_admin_fee' => 'nullable',
            ];
            if (empty($file_name)) {
                $rules['file'] = 'required|file|mimes:csv,txt';
            }
        }

        if (count($rules) > 0) {
            $swap_data = $this->validate($request, $rules);
        }

        $swap_data['websites'] = (is_array($request['websites']) ? json_encode($request['websites']) : $request['websites']);

        if ($request->hasFile('file') || !empty($file_name)) {
            $preview = $request['preview'];

            if ($request->hasFile('file')) {
                $file = $request->file('file');
                $file_name = file_upload('/storage/swaps/', $file);
            }

            $file_n = asset('/storage/swaps/'.$file_name);

            $file = fopen($file_n, 'r', false, stream_context_create([
                'ssl' => [
                    'verify_peer' => !is_local_env(),
                    'verify_peer_name' => !is_local_env(),
                ],
            ]));

            $symbols = [];
            while (($data = fgetcsv($file, 200, ',')) !== false) {
                $symbols[] = $data[0];
            }
            fclose($file);

            $swapPreview = [];

            foreach ($symbols as $symbol) {
                $swap_data['symbol'] = $symbol;
                $swapPreview[] = $symbol;

                if (!$preview) {
                    Swap::query()->updateOrCreate(['symbol' => $symbol], $swap_data);
                }
            }

            if ($preview) {
                $swap_categories = SwapCategory::pluck('product_category_id', 'id')->toArray();
                $product_categories = ProductCategory::pluck('name', 'id');
                $swap_category_id = $swap_data['swap_category_id'];
                $websites = $swap_data['websites'];

                return view('templates.crm.admin.swap_data.index', compact('swapPreview', 'preview', 'file_name', 'swap_categories', 'product_categories', 'swap_category_id', 'websites'));
            }
        } else {
            Swap::query()->create($swap_data);
        }

        $request->session()->flash('success', trans('content.added_successfully'));

        return redirect()->route('swaps.index');
    }

    public function show($id)
    {
        $readonly = null;
        if (!$this->user->can('edit-swap')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $readonly);
    }

    public function edit($id, $readonly = null)
    {
        $swapData = Swap::findOrFail($id);

        $all_websites = AffiliateWebsite::all();

        $enabled_websites = json_decode($swapData->websites);

        $swap_categories = SwapCategory::query()->with('productCategory')->get();

        return view('templates.crm.admin.swap_data.edit', compact('swapData', 'all_websites', 'enabled_websites', 'swap_categories', 'readonly'));
    }

    public function update(Request $request, $id)
    {
        $swapData = Swap::findOrFail($id);

        $this->validate(request(), [
            'swap_category_id' => 'required|exists:swap_categories,id,deleted_at,NULL',
            'symbol' => 'required|string|max:191',
            'grace_period' => 'nullable',
            'short_admin_fee' => 'nullable',
            'long_admin_fee' => 'nullable',
            'volume' => 'nullable',
        ]);

        $swapData->swap_category_id = $request->get('swap_category_id');
        $swapData->symbol = $request->get('symbol');
        $swapData->websites = ($request['websites'] ? json_encode($request['websites']) : json_encode([]));
        $swapData->grace_period = $request->get('grace_period');
        $swapData->short_admin_fee = $request->get('short_admin_fee');
        $swapData->long_admin_fee = $request->get('long_admin_fee');
        $swapData->volume = $request->get('volume');
        $swapData->save();

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->route('swaps.index');
    }

    public function destroy(Request $request, $id)
    {
        $swapData = Swap::findOrFail($id);

        $swapData->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }
}
