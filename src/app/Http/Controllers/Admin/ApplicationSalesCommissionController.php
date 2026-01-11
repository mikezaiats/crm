<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\ApplicationSalesCommission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ApplicationSalesCommissionController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index()
    {
        $sales_commission = ApplicationSalesCommission::with(['application.mainUser'])->paginate();

        return view('templates.crm.admin.application-sales-commission.index', compact('sales_commission'));
    }

    public function create()
    {
        $applications = Application::getAllAccountManagerApplications()
            ->select(DB::raw("CONCAT(first_name,' ',last_name) AS name"), 'application_id')
            ->get();

        return view('templates.crm.admin.application-sales-commission.create', compact('applications'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'application_id' => 'required',
            'sales_commissions' => 'required|numeric',
        ]);

        ApplicationSalesCommission::updateOrCreate(
            ['application_id' => $request->application_id],
            ['sales_commissions' => $request->sales_commissions]
        );

        session()->flash('success', trans('content.added_successfully'));

        return redirect(route('application-sales-commissions.index'));
    }

    public function show($id)
    {
        $readonly = null;
        if (!$this->user->can('edit-application_sales_commission')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $readonly);
    }

    public function edit($id, $readonly = null)
    {
        $sales = ApplicationSalesCommission::findOrFail($id);

        return view('templates.crm.admin.application-sales-commission.edit', compact('readonly', 'sales'));
    }

    public function update(Request $request, $id)
    {
        $sales = ApplicationSalesCommission::findOrFail($id);

        $request->validate([
            'application_id' => 'required',
            'sales_commissions' => 'required|numeric',
        ]);

        $sales->update(['sales_commissions' => $request->sales_commissions]);

        return redirect()->back()->with('success', trans('content.updated_successfully'));
    }

    public function destroy($id)
    {
        $sales = ApplicationSalesCommission::findOrFail($id);
        $sales->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }
}
