<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Company;
use App\Models\CompanyHoldersOwners;
use App\Models\Country;
use App\Models\Gender;
use App\Providers\AppServiceProvider;
use Illuminate\Http\Request;

class CompanyHoldersOwnerController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request)
    {
        $user = $this->user;

        $company_holders = CompanyHoldersOwners::query();

        $company_holders->whereHas('company', function ($c) {
            $c->whereHas('application', function ($a) {
                $a->userApplications();
            });
        });

        if ($request->has('name')) {
            $company_holders->name($request->get('name'));
        }

        if ($request->has('company')) {
            $company = $request->get('company');
            $company_holders->whereHas('company', function ($q) use ($company) {
                $q->where('company_name', 'like', '%'.$company.'%');
            });
        }

        if ($request->has('country')) {
            $country = $request->get('country');
            $company_holders->whereHas('country', function ($q) use ($country) {
                $q->where('name', 'like', '%'.$country.'%');
            });
        }

        if ($request->has('email')) {
            $company_holders->email($request->get('email'));
        }

        $company_holders = $company_holders->latest('id')->with(['country', 'company'])->paginate();

        return view('templates.crm.admin.company_holder.index', compact('company_holders', 'request'));
    }

    public function create(Request $request)
    {
        $companies = Company::query()->whereHas('application', function ($a) {
            $a->userApplications();
        })->get();

        $countries = Country::getCountries();
        $referrer = AppServiceProvider::getRefererUrl($request);
        $selected_company_id = $request->get('company_id');
        $genders = Gender::getGenders();

        return view('templates.crm.admin.company_holder.create', compact('countries', 'companies', 'referrer', 'selected_company_id', 'genders'));
    }

    public function store(Request $request)
    {
        $company_ids = Company::query()->whereHas('application', function ($a) {
            $a->userApplications();
        })->pluck('id')->toArray();

        $companyHolder = $this->validate(request(), [
            'name' => 'required|string|max:191',
            'gender_id' => 'required|string|max:191',
            'birthdate' => 'required|date|max:191',
            'country_id' => 'required|numeric|exists:countries,id,deleted_at,NULL',
            'address' => 'required|string|max:191',
            'citizenship_id' => 'required|numeric|exists:countries,id,deleted_at,NULL',
            'post_code' => 'required|numeric',
            'phone_number' => 'required|numeric|min:12',
            'percentage_shareholding' => 'nullable|numeric',
            'email' => 'required|unique:company_holders_owners,email,NULL,id,deleted_at,NULL',
            'company_id' => 'required|numeric|in:'.implode(',', (array) $company_ids),
            'user_documents.id_card_1' => 'required|file|mimes:jpeg,png,jpg,gif,pdf|max:8192',
            'user_documents.id_card_2' => 'required|file|mimes:jpeg,png,jpg,gif,pdf|max:8192',
            'user_documents.utility_bill' => 'required|file|mimes:jpeg,png,jpg,gif,pdf|max:8192',
        ]);

        $companyHolder['phone'] = $companyHolder['post_code'].'-'.$companyHolder['phone_number'];

        unset($companyHolder['post_code'], $companyHolder['phone_number']);

        $user_holder = CompanyHoldersOwners::query()->create($companyHolder);

        // prepare documents to insert into database
        foreach ($request->user_documents ?? [] as $type => $uploaded_file) {
            $file_name = file_upload('/storage/user-documents/', $uploaded_file);

            $user_documents[] = [
                'type' => $type,
                'path' => $file_name,
            ];
        }

        // insert documnents
        $user_holder->userDocument()->createMany($user_documents);

        $user = Company::find($companyHolder['company_id'])->application->user->first();
        Application::updateApplicationStrength('company_holders', $user);

        $request->session()->flash('success', trans('content.added_successfully'));

        return $request->referrer ? redirect()->to($request->referrer.'#company-holders') : redirect()->route('company-holders.index');
    }

    public function show($id)
    {
        $readonly = null;
        if (!$this->user->can('edit-company_holder')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $readonly);
    }

    public function edit($id, $readonly = null)
    {
        $companyHolder = CompanyHoldersOwners::with('userDocument')->findOrFail($id);

        abort_if(!Application::isMyApplication($companyHolder->company->application_id), 403);

        $companies = Company::query()->whereHas('application', function ($a) {
            $a->userApplications();
        })->get();

        $countries = Country::getCountries();
        $genders = Gender::getGenders();
        $user_documents = $companyHolder->userDocument->pluck('path', 'type')->toArray();

        $referrer = AppServiceProvider::getRefererUrl(request());

        return view('templates.crm.admin.company_holder.edit', compact('companyHolder', 'companies', 'countries', 'referrer', 'readonly', 'genders', 'user_documents'));
    }

    public function update(Request $request, $id)
    {
        $companyHolder = CompanyHoldersOwners::findOrFail($id);

        abort_if(!Application::isMyApplication($companyHolder->company->application_id), 403);

        $this->validate(request(), [
            'name' => 'required|string|max:191',
            'gender' => 'required|string|max:191',
            'birthdate' => 'required|date|max:191',
            'country_id' => 'required|numeric|exists:countries,id,deleted_at,NULL',
            'address' => 'required|string|max:191',
            'citizenship_id' => 'required|numeric|exists:countries,id,deleted_at,NULL',
            'post_code' => 'required|numeric',
            'phone_number' => 'required|numeric|min:12',
            'email' => 'required|unique:company_holders_owners,email,'.$id.',id,deleted_at,NULL',
            'company_id' => 'required|numeric',
            'percentage_shareholding' => 'nullable|numeric',
            'user_documents.id_card_1' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:8192',
            'user_documents.id_card_2' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:8192',
            'user_documents.utility_bill' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:8192',
        ]);

        $companyHolder->name = $request->get('name');
        $companyHolder->gender_id = $request->get('gender');
        $companyHolder->birthdate = $request->get('birthdate');
        $companyHolder->country_id = $request->get('country_id');
        $companyHolder->address = $request->get('address');
        $companyHolder->citizenship_id = $request->get('citizenship_id');
        $companyHolder->phone = $request->get('post_code').'-'.$request->get('phone_number');
        $companyHolder->email = $request->get('email');
        $companyHolder->company_id = $request->get('company_id');
        $companyHolder->percentage_shareholding = $request->get('percentage_shareholding');
        $companyHolder->save();

        foreach ($request->user_documents ?? [] as $type => $uploaded_file) {
            $file_name = file_upload('/storage/user-documents/', $uploaded_file);

            $user_documents[] = [
                'type' => $type,
                'path' => $file_name,
            ];
        }

        foreach ($user_documents ?? [] as $uploaded_file) {
            $companyHolder->userDocument()
                ->where('type', $uploaded_file['type'])
                ->updateOrCreate(['type' => $uploaded_file['type']], ['path' => $uploaded_file['path']]);
        }

        $request->session()->flash('success', trans('content.updated_successfully'));

        return $request->referrer ? redirect()->to($request->referrer.'#company-holders') : redirect()->route('company-holders.index');
    }

    public function destroy(Request $request, $id)
    {
        $companyHolder = CompanyHoldersOwners::findOrFail($id);

        abort_if(!Application::isMyApplication($companyHolder->company->application_id), 403);

        $companyHolder->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }
}
