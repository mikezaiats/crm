<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Exchanger;
use Illuminate\Http\Request;

class ExchangerController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request)
    {
        $exchangers = Exchanger::query()
            ->with(['application.mainUser'])
            ->latest('id')
            ->paginate();

        return view('templates.crm.admin.exchanger.index', compact('exchangers', 'request'));
    }

    public function create()
    {
        $applications = Application::agentsList();

        return view('templates.crm.admin.exchanger.create', compact('applications'));
    }

    public function store(Request $request)
    {
        $exchanger = $this->validate(request(), [
            'alias' => 'required|string|max:191|unique:exchangers,alias,NULL,id,deleted_at,NULL',
            'application_id' => 'required|numeric|exists:applications,id,deleted_at,NULL|unique:exchangers,application_id,NULL,id,deleted_at,NULL',
            'contact_details' => 'nullable',
        ]);

        Exchanger::query()->create($exchanger);

        $request->session()->flash('success', trans('content.added_successfully'));

        return redirect()->route('exchanger.index');
    }

    public function show($id)
    {
        $readonly = null;
        if (!$this->user->can('edit-exchanger')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $readonly);
    }

    public function edit($id, $readonly = null)
    {
        $exchanger = Exchanger::findOrFail($id);

        $applications = Application::agentsList();

        return view('templates.crm.admin.exchanger.edit', compact('applications', 'exchanger', 'readonly'));
    }

    public function update(Request $request, $id)
    {
        $exchanger = Exchanger::findOrFail($id);

        $this->validate(request(), [
            'alias' => 'required|string|max:191|unique:exchangers,alias,' . $id . ',id,deleted_at,NULL',
            'application_id' => 'required|numeric|exists:applications,id,deleted_at,NULL|unique:exchangers,application_id,' . $id . ',id,deleted_at,NULL',
            'contact_details' => 'nullable',
        ]);

        $exchanger->application_id = $request->get('application_id');
        $exchanger->alias = $request->get('alias');
        $exchanger->contact_details = $request->get('contact_details');
        $exchanger->save();

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->route('exchanger.index');
    }

    public function destroy(Request $request, $id)
    {
        $exchanger = Exchanger::findOrFail($id);
        $exchanger->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }
}
