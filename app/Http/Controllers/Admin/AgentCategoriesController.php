<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AgentCategory;
use Illuminate\Http\Request;

class AgentCategoriesController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index()
    {
        $agent_categories = AgentCategory::query()->paginate();

        return view('templates.crm.admin.agent-categories.index', compact('agent_categories'));
    }

    public function create()
    {
        return view('templates.crm.admin.agent-categories.create');
    }

    public function store(Request $request)
    {
        $data = $this->validate(request(), [
            'name' => 'required|string|max:191',
            'min_accounts' => 'required|integer',
            'max_accounts' => 'required|integer|gt:min_accounts'
        ]);

        AgentCategory::create($data);

        $request->session()->flash('success', trans('content.added_successfully'));

        return redirect()->route('agent-categories.index');
    }

    public function show($id)
    {
        return $this->edit($id);
    }

    public function edit($id)
    {
        $agent_category = AgentCategory::findOrFail($id);

        return view('templates.crm.admin.agent-categories.edit', compact('agent_category', ));
    }

    public function update(Request $request, $id)
    {
        $scenario_group = AgentCategory::findOrFail($id);

        $data = $this->validate(request(), [
            'name' => 'required|string|max:191',
            'min_accounts' => 'required|integer',
            'max_accounts' => 'required|integer|gt:min_accounts'
        ]);

        $scenario_group->update($data);

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->route('agent-categories.index');
    }

    /**
     * Remove the specified resource from storage.
     * @param $id
     */
    public function destroy($id)
    {
        $agent_category = AgentCategory::findOrFail($id);
        $agent_category->delete();

        return session()->flash('success', trans('content.deleted_successfully'));
    }
}
