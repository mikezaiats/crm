<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TradingPlatform;
use App\Models\Whitelabel;
use App\Models\WhitelabelUser;
use Illuminate\Http\Request;

class WhitelabelController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request)
    {
        $whitelabels = Whitelabel::query()
            ->when($name = $request->get('name'), fn ($query) => $query->whereName($name))
            ->paginate();

        return view('templates.crm.admin.whitelabel.index', compact('request', 'whitelabels'));
    }

    public function create()
    {
        $trading_platforms = TradingPlatform::all();

        return view('templates.crm.admin.whitelabel.create', compact('trading_platforms'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'user_id' => 'required',
            'user_id.*' => 'exists:users,id',
        ]);

        $whitelabel = Whitelabel::query()->create([
            'name' => $request->get('name'),
        ]);

        foreach ($request->get('user_id') as $user) {
            WhitelabelUser::query()->updateOrCreate([
                'user_id' => $user,
                'whitelabel_id' => $whitelabel->id,
            ]);
        }

        $request->session()->flash('success', trans('content.added_successfully'));

        return redirect()->route('whitelabels.index');
    }

    public function show($id)
    {
        $readonly = null;
        if (!$this->user->can('edit-whitelabel_crud')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $readonly);
    }

    public function edit($id, $readonly = null)
    {
        $whitelabel = Whitelabel::with('users.user')->find($id);

        $trading_platforms = TradingPlatform::all();

        return view('templates.crm.admin.whitelabel.edit', compact('whitelabel', 'readonly', 'trading_platforms'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string',
            'user_id' => 'required',
            'user_id.*' => 'exists:users,id',
        ]);

        $whitelabel = Whitelabel::query()->find($id);

        $whitelabel->update([
            'name' => $request->get('name'),
        ]);

        $whitelabel->users()->delete();

        foreach ($request->get('user_id') as $user) {
            WhitelabelUser::query()->updateOrCreate([
                'user_id' => $user,
                'whitelabel_id' => $whitelabel->id,
            ]);
        }

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->route('whitelabels.index');
    }

    public function destroy(Request $request, $id)
    {
        $whitelabel = Whitelabel::findOrFail($id);
        $whitelabel->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }
}
