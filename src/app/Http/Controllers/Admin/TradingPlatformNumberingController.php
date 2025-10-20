<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RegulationEntity;
use App\Models\TradingPlatformNumbering;
use Illuminate\Http\Request;

class TradingPlatformNumberingController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request)
    {
        $numbering = TradingPlatformNumbering::query();

        if ($request->has('entity')) {
            $entity_selected = $request->get('entity');
            $numbering->whereHas('regulationEntity', function ($e) use ($entity_selected) {
                $e->name($entity_selected);
            });
        }

        $numbering = $numbering->with(['regulationEntity'])->latest('id')->paginate();

        return view('templates.crm.admin.trading_platform_numbering.index', compact('numbering', 'request'));
    }

    public function create()
    {
        $entities = RegulationEntity::query()->pluck('name', 'id')->toArray();

        return view('templates.crm.admin.trading_platform_numbering.create', compact('entities'));
    }

    public function store(Request $request)
    {
        $numbering = $this->validate(request(), [
            'minimum' => 'required|numeric|min:0',
            'maximum' => 'required|numeric|min:0',
            'regulation_entity_id' => 'required|numeric|unique:trading_platform_numberings,regulation_entity_id,NULL,id,deleted_at,NULL',
        ]);

        TradingPlatformNumbering::query()->create($numbering);

        $request->session()->flash('success', trans('content.added_successfully'));

        return redirect()->route('trading-platform-numberings.index');
    }

    public function show($id)
    {
        $readonly = null;
        if (!$this->user->can('edit-trading_platform_numbering')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $readonly);
    }

    public function edit($id, $readonly = null)
    {
        $numbering = TradingPlatformNumbering::findOrFail($id);

        $entities = RegulationEntity::query()->pluck('name', 'id')->toArray();

        return view('templates.crm.admin.trading_platform_numbering.edit', compact('numbering', 'entities', 'readonly'));
    }

    public function update(Request $request, $id)
    {
        $numbering = TradingPlatformNumbering::findOrFail($id);

        $this->validate(request(), [
            'minimum' => 'required|numeric|min:0',
            'maximum' => 'required|numeric|min:0',
            'regulation_entity_id' => 'required|numeric|unique:trading_platform_numberings,regulation_entity_id,'.$id.',id,deleted_at,NULL',
        ]);

        $numbering->minimum = $request->get('minimum');
        $numbering->maximum = $request->get('maximum');
        $numbering->regulation_entity_id = $request->get('regulation_entity_id');
        $numbering->save();

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->route('trading-platform-numberings.index');
    }

    public function destroy(Request $request, $id)
    {
        $numbering = TradingPlatformNumbering::findOrFail($id);
        $numbering->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }
}
