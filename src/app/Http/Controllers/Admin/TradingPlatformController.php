<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AffiliateWebsite;
use App\Models\TradingPlatform;
use Illuminate\Http\Request;

class TradingPlatformController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request)
    {
        $trading_platforms = TradingPlatform::query();

        if ($request->has('name')) {
            $trading_platforms->name($request->get('name'));
        }

        $trading_platforms = $trading_platforms->latest('id')->paginate();

        return view('templates.crm.admin.trading_platform.index', compact('trading_platforms', 'request'));
    }

    public function create()
    {
        $all_websites = AffiliateWebsite::all();

        return view('templates.crm.admin.trading_platform.create', compact('all_websites'));
    }

    public function store(Request $request)
    {
        $trading_platform = $this->validate(request(), [
            'name' => 'required|string|max:191|unique:trading_platforms,name,NULL,id,deleted_at,NULL',
        ]);

        $trading_platform['websites'] = ($request['websites'] ? json_encode($request['websites']) : json_encode([]));

        TradingPlatform::query()->create($trading_platform);

        $request->session()->flash('success', trans('content.added_successfully'));

        return redirect()->route('trading-platforms.index');
    }

    public function show($id)
    {
        $readonly = null;
        if (!$this->user->can('edit-trading_platform')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $readonly);
    }

    public function edit($id, $readonly = null)
    {
        $trading_platform = TradingPlatform::findOrFail($id);

        $all_websites = AffiliateWebsite::all();
        $enabled_websites = json_decode($trading_platform->websites);

        return view('templates.crm.admin.trading_platform.edit', compact('trading_platform', 'all_websites', 'enabled_websites', 'readonly'));
    }

    public function update(Request $request, $id)
    {
        $trading_platform = TradingPlatform::findOrFail($id);

        $this->validate(request(), [
            'name' => 'required|string|max:191|unique:trading_platforms,name,'.$id.',id,deleted_at,NULL',
        ]);

        $trading_platform->name = $request->get('name');
        $trading_platform->websites = ($request['websites'] ? json_encode($request['websites']) : json_encode([]));
        $trading_platform->save();

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->route('trading-platforms.index');
    }

    public function destroy(Request $request, $id)
    {
        $trading_platform = TradingPlatform::findOrFail($id);
        $trading_platform->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }
}
