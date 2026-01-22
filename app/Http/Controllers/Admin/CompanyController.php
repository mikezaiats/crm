<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Company;
use App\Models\Country;
use App\Models\User;
use App\Providers\AppServiceProvider;
use Illuminate\Http\Request;

class CompanyController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request)
    {
        $user = $this->user;

        $companies = Company::query();

        $companies->whereHas('application', function ($a) {
            $a->userApplications();
        });

        if ($request->has('company_name')) {
            $companies->name($request->get('company_name'));
        }

        if ($request->has('company_type')) {
            $companies->type($request->get('company_type'));
        }

        if ($request->has('company_number')) {
            $companies->number($request->get('company_number'));
        }

        $companies = $companies->latest('id')->with(['application'])->paginate();

        return view('templates.crm.admin.company.index', compact('companies', 'request'));
    }

    public function create(Request $request)
    {
        $applications = Application::getBasedRoleApplicationsObj()->with('user')->get('id');

        $countries = Country::getCountries();
        $referrer = AppServiceProvider::getRefererUrl($request);
        $selected_app_id = $request->get('app_id');

        return view('templates.crm.admin.company.create', compact('applications', 'countries', 'referrer', 'selected_app_id'));
    }

    public function store(Request $request)
    {
        $application_ids = Application::activeAppIds();
        $company = $this->validate(request(), [
            'application_id' => 'required|numeric|in:'.implode(',', (array) $application_ids),
            'company_name' => 'required|string|max:191',
            'company_type' => 'nullable|string|max:191',
            'company_type_id' => 'required|exists:company_types,id,deleted_at,NULL',
            'company_number' => 'nullable|string|max:191',
            'registered_address' => 'nullable|string|max:191',
            'business_phone' => 'nullable|string|max:191',
            'country_id' => 'nullable|numeric|exists:countries,id,deleted_at,NULL',
            'lei_number' => 'nullable|alpha_num|size:20',
        ]);

        Company::query()->create($company);

        // update the profile strength
        $user = User::query()->where('application_id', $company['application_id'])->first();
        Application::updateApplicationStrength('company_profile', $user);

        $request->session()->flash('success', trans('content.added_successfully'));

        return $request->referrer ? redirect()->to($request->referrer) : redirect()->route('companies.index');
    }

    public function show($id)
    {
        $readonly = null;
        if (!$this->user->can('edit-company')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $readonly);
    }

    public function edit($id, $readonly = null)
    {
        $company = Company::findOrFail($id);

        abort_if(!Application::isMyApplication($company->application_id), 403);

        $applications = Application::getBasedRoleApplicationsObj()->with('user')->get('id');

        $countries = Country::getCountries();

        $referrer = AppServiceProvider::getRefererUrl(request());

        return view('templates.crm.admin.company.edit', compact('company', 'countries', 'applications', 'referrer', 'readonly'));
    }

    public function update(Request $request, $id)
    {
        $company = Company::findOrFail($id);

        abort_if(!Application::isMyApplication($company->application_id), 403);

        $this->validate(request(), [
            'application_id' => 'required|numeric|exists:applications,id,deleted_at,NULL',
            'company_name' => 'required|string|max:191',
            'company_type' => 'nullable|string|max:191',
            'company_number' => 'nullable|string|max:191',
            'registered_address' => 'nullable|string|max:191',
            'business_phone' => 'nullable|string|max:191',
            'country_id' => 'nullable|numeric|exists:countries,id,deleted_at,NULL',
            'lei_number' => 'nullable|alpha_num|size:20',
        ]);

        $company->application_id = $request->get('application_id');
        $company->company_name = $request->get('company_name');
        $company->company_type = $request->get('company_type');
        $company->company_type_id = $request->get('company_type_id');
        $company->company_number = $request->get('company_number');
        $company->registered_address = $request->get('registered_address');
        $company->business_phone = $request->get('business_phone');

        $company->country_id = $request->get('country_id');
        $company->lei_number = $request->get('lei_number');
        $company->save();

        // update the profile strength
        $user = User::query()->where('application_id', $company->application_id)->first();
        Application::updateApplicationStrength('company_profile', $user);

        $request->session()->flash('success', trans('content.updated_successfully'));

        return $request->referrer ? redirect()->to($request->referrer) : redirect()->route('companies.index');
    }

    public function destroy(Request $request, $id)
    {
        $company = Company::findOrFail($id);

        abort_if(!Application::isMyApplication($company->application_id), 403);

        $company->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }
}
