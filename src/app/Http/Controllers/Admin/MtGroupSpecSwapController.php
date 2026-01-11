<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MtGroupSpecSwap;
use App\Models\OfferAccountType;
use Illuminate\Http\Request;

class MtGroupSpecSwapController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request)
    {
        $mtGroupSpecSwaps = MtGroupSpecSwap::query();

        if ($request->has('mt_group_spec')) {
            $mtGroupSpecSwaps->mtGroupSpecId($request->get('mt_group_spec'));
        }

        if ($request->has('symbol')) {
            $mtGroupSpecSwaps->symbol($request->get('symbol'));
        }

        $mtGroupSpecSwaps = $mtGroupSpecSwaps->with(['offerAccountType:id,account_name'])->latest('id')->paginate();

        $mtGroupSpecs = OfferAccountType::pluck('account_name', 'id')->toArray();

        $preview = 0;

        return view('templates.crm.admin.mt_group_spec_swap.index', compact('mtGroupSpecSwaps', 'mtGroupSpecs', 'preview', 'request'));
    }

    public function create()
    {
        $mtGroupSpecs = OfferAccountType::pluck('account_name', 'id')->toArray();

        return view('templates.crm.admin.mt_group_spec_swap.create', compact('mtGroupSpecs'));
    }

    public function store(Request $request)
    {
        $symbols = $swapPreview = [];

        $file_name = $request['file_name'];

        if (!$request->hasFile('file') && empty($file_name)) {
            $rules = [
                'mt_group_spec_id' => 'required|exists:offer_account_types,id,deleted_at,NULL',
                'symbol' => 'required|string|max:191',
                'grace_period' => 'required|numeric',
                'storage_fee' => 'required|numeric',
            ];
        } else {
            $rules = [
                'mt_group_spec_id' => 'required|exists:offer_account_types,id,deleted_at,NULL',
            ];

            if (empty($file_name)) {
                $rules['file'] = 'required|file|mimes:csv,txt';
            }
        }

        if (count($rules) > 0) {
            $swap_data = $this->validate($request, $rules);
        }

        if ($request->hasFile('file') || !empty($file_name)) {
            $preview = $request['preview'];

            if ($request->hasFile('file')) {
                $file = $request->file('file');
                $file_name = file_upload('/storage/swaps/', $file);
            }

            $file_n = public_path().'/storage/swaps/'.$file_name;
            $file = fopen($file_n, 'r');

            while (($data = fgetcsv($file, 200, ',')) !== false) {
                $symbols[$data[0]] = [
                    $data[1],
                    $data[2],
                ];
            }
            fclose($file);

            foreach ($symbols as $symbol => $values) {
                $grace_period = !empty($values[0]) ? $values[0] : 0;
                $storage_fee = !empty($values[1]) ? $values[1] : 0;

                $swap_data['symbol'] = $symbol;
                $swap_data['grace_period'] = $storage_fee;
                $swap_data['storage_fee'] = $storage_fee;
                if (!$preview) {
                    $swap_details = MtGroupSpecSwap::updateOrCreate([
                        'symbol' => $symbol,
                        'mt_group_spec_id' => $swap_data['mt_group_spec_id'],
                    ], [
                        'grace_period' => $grace_period,
                        'storage_fee' => $storage_fee,
                    ]);
                }

                $swapPreview[] = [
                    'symbol' => $symbol,
                    'grace_period' => $grace_period,
                    'storage_fee' => $storage_fee,
                ];
            }

            if ($preview) {
                $mtGroupSpecs = OfferAccountType::pluck('account_name', 'id')->toArray();
                $mt_group_spec_id = $swap_data['mt_group_spec_id'];

                return view('templates.crm.admin.mt_group_spec_swap.index', compact('swapPreview', 'preview', 'file_name', 'mtGroupSpecs', 'mt_group_spec_id', 'request'));
            }
        } else {
            MtGroupSpecSwap::query()->create($swap_data);
        }

        $request->session()->flash('success', trans('content.added_successfully'));

        return redirect()->route('mt-group-spec-swaps.index');
    }

    public function show($id)
    {
        $readonly = null;
        if (!$this->user->can('edit-mt_group_spec_swap')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $readonly);
    }

    public function edit($id, $readonly = null)
    {
        $mtGroupSpecSwap = MtGroupSpecSwap::findOrFail($id);

        $mtGroupSpecs = OfferAccountType::pluck('account_name', 'id')->toArray();

        return view('templates.crm.admin.mt_group_spec_swap.edit', compact('mtGroupSpecs', 'mtGroupSpecSwap', 'readonly'));
    }

    public function update(Request $request, $id)
    {
        $mtGroupSpecSwap = MtGroupSpecSwap::findOrFail($id);

        $this->validate(request(), [
            'mt_group_spec_id' => 'required|exists:offer_account_types,id,deleted_at,NULL',
            'symbol' => 'required|string|max:191',
            'grace_period' => 'required|numeric',
            'storage_fee' => 'required|numeric',
        ]);

        $mtGroupSpecSwap->mt_group_spec_id = $request->get('mt_group_spec_id');
        $mtGroupSpecSwap->symbol = $request->get('symbol');
        $mtGroupSpecSwap->grace_period = $request->get('grace_period');
        $mtGroupSpecSwap->storage_fee = $request->get('storage_fee');
        $mtGroupSpecSwap->save();

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->route('mt-group-spec-swaps.index');
    }

    public function destroy(Request $request, $id)
    {
        $mtGroupSpecSwap = MtGroupSpecSwap::findOrFail($id);
        $mtGroupSpecSwap->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }
}
