<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\CellxpertSalesRule;
use App\Models\Role;
use Illuminate\Http\Request;

class CellxpertSalesRuleController extends Controller
{
    public function index(Request $request)
    {
        $cellxpertSalesRules = CellxpertSalesRule::query()
            ->with([
                'application.mainUser'
            ])
            ->latest('id')
            ->paginate();

        return view('templates.crm.admin.cellxpert_sales_rule.index', compact(
            'cellxpertSalesRules',
        ));
    }

    public function create()
    {
        $applications = Application::query()->whereHas('user', function ($u) {
            $u->whereHas('role', function ($q) {
                $q->whereIn('name', Role::$account_manager_roles);
            });
        })->active()->with('mainUser')->get();

        return view('templates.crm.admin.cellxpert_sales_rule.create', compact(
            'applications'
        ));
    }

    public function store(Request $request)
    {
        $cellxpertRule = $request->validate([
            'application_id' => 'required|numeric|exists:applications,id,deleted_at,NULL',
            'affiliate_id' => 'required|numeric'
        ]);

        CellxpertSalesRule::query()->create($cellxpertRule);

        $request->session()->flash('success', trans('content.added_successfully'));

        return redirect()->route('cellxpert-sales-rules.index');
    }

    public function edit($id)
    {
        $cellxpertRule = CellxpertSalesRule::findOrFail($id);

        $applications = Application::query()->whereHas('user', function ($u) {
            $u->whereHas('role', function ($q) {
                $q->whereIn('name', Role::$account_manager_roles);
            });
        })->active()->with('mainUser')->get();

        return view('templates.crm.admin.cellxpert_sales_rule.edit', compact(
            'cellxpertRule',
            'applications'
        ));
    }

    public function update(Request $request, $id)
    {
        $cellxpertRule = CellxpertSalesRule::findOrFail($id);

        $validation = $request->validate([
            'application_id' => 'numeric|exists:applications,id,deleted_at,NULL',
            'affiliate_id' => 'required|numeric'
        ]);

        $cellxpertRule->application_id = $validation['application_id'];
        $cellxpertRule->affiliate_id = $validation['affiliate_id'];
        $cellxpertRule->save();

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->route('cellxpert-sales-rules.index');
    }

    public function destroy(Request $request, $id)
    {
        $cellxpertRule = CellxpertSalesRule::findOrFail($id);
        $cellxpertRule->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }
}
