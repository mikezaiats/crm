<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\MailHelper;
use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\CompanyHoldersOwners;
use App\Models\CompanyHoldersOwnersDocument;
use App\Models\CompanyType;
use App\Models\Country;
use App\Models\Gender;
use App\Models\Order;
use App\Models\OrderType;
use App\Models\Role;
use App\Models\TemporaryData;
use App\Models\User;
use App\Models\UserDocument;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserCompanyController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function storeCorporateDocuments(Request $request, $user_id = null)
    {
        $user = $user_id ? User::find($user_id) : $this->user;
        $isAdmin = false;

        if ($user->can('access-user-account') || $this->user->can('edit-manage_application')) {
            if ($this->user->can('edit-manage_application')) {
                $isAdmin = true;
                abort_if(!Application::isMyApplication($user->application_id), 403);
            }
        }

        $user_id = $user->id;
        $old = $new = [];
        $change = false;

        $this->validate(request(), [
            'certificate_of_incorporation' => 'file|mimes:jpeg,png,jpg,gif,pdf|max:12288',
            'company_proof_address' => 'file|mimes:jpeg,png,jpg,gif,pdf|max:12288',
            'company_operational_document' => 'file|mimes:jpeg,png,jpg,gif,pdf|max:12288',
            'company_authorization' => 'file|mimes:jpeg,png,jpg,gif,pdf|max:12288',
            'id_card_1' => 'file|mimes:jpeg,png,jpg,gif,pdf|max:12288',
            'id_card_2' => 'file|mimes:jpeg,png,jpg,gif,pdf|max:12288',
            'utility_bill' => 'file|mimes:jpeg,png,jpg,gif,pdf|max:12288',
            'holder_documents.*.*' => 'file|mimes:jpeg,png,jpg,gif,pdf|max:12288',
        ]);

        if ($request->hasFile('id_card_1')) {
            $file = $request->file('id_card_1');

            $file_name = file_upload('/storage/user-documents/', $file);

            $uploaded_id_card_1 = UserDocument::query()->where(['user_id' => $user_id, 'type' => 'id_card_1'])->firstOrNew();
            $old['main_contact_documents']['id_card_1'] = $uploaded_id_card_1->path;
            $new['main_contact_documents']['id_card_1'] = $file_name;
        }

        if ($request->hasFile('id_card_2')) {
            $file = $request->file('id_card_2');

            $file_name = file_upload('/storage/user-documents/', $file);

            $uploaded_id_card_2 = UserDocument::query()->where(['user_id' => $user_id, 'type' => 'id_card_2'])->firstOrNew();
            $old['main_contact_documents']['id_card_2'] = $uploaded_id_card_2->path;
            $new['main_contact_documents']['id_card_2'] = $file_name;
        }

        if ($request->hasFile('utility_bill')) {
            $file = $request->file('utility_bill');

            $file_name = file_upload('/storage/user-documents/', $file);

            $uploaded_utility_bill = UserDocument::query()->where(['user_id' => $user_id, 'type' => 'utility_bill'])->firstOrNew();
            $old['main_contact_documents']['utility_bill'] = $uploaded_utility_bill->path;
            $new['main_contact_documents']['utility_bill'] = $file_name;
        }

        if ($request->hasFile('certificate_of_incorporation')) {
            $file = $request->file('certificate_of_incorporation');
            $file_name = file_upload('/storage/user-documents/', $file);
            $certificate_of_incorporation = UserDocument::query()->where('type', 'certificate_of_incorporation')->firstOrNew(['user_id' => $user_id]);
            if (!$isAdmin && $user->can('approved-account')) {
                $old['company_document']['certificate_of_incorporation'] = $certificate_of_incorporation->path;
                $new['company_document']['certificate_of_incorporation'] = $file_name;
            } else {
                $certificate_of_incorporation->path = $file_name;
                $certificate_of_incorporation->user_id = $user_id;
                $certificate_of_incorporation->type = 'certificate_of_incorporation';
                $certificate_of_incorporation->save();
                $change = true;
            }
        }

        if ($request->hasFile('company_operational_document')) {
            $file = $request->file('company_operational_document');

            $file_name = file_upload('/storage/user-documents/', $file);

            $company_operational_document = UserDocument::query()->where('type', 'company_operational_document')->firstOrNew(['user_id' => $user_id]);
            if (!$isAdmin && $user->can('approved-account')) {
                $old['company_document']['company_operational_document'] = $company_operational_document->path;
                $new['company_document']['company_operational_document'] = $file_name;
            } else {
                $company_operational_document->path = $file_name;
                $company_operational_document->user_id = $user_id;
                $company_operational_document->type = 'company_operational_document';
                $company_operational_document->save();
                $change = true;
            }
        }

        if ($request->hasFile('company_proof_address')) {
            $file = $request->file('company_proof_address');
            $file_name = file_upload('/storage/user-documents/', $file);

            $company_proof_address = UserDocument::query()->where('type', 'company_proof_address')->firstOrNew(['user_id' => $user_id]);
            if (!$isAdmin && $user->can('approved-account')) {
                $old['company_document']['company_proof_address'] = $company_proof_address->path;
                $new['company_document']['company_proof_address'] = $file_name;
            } else {
                $company_proof_address->path = $file_name;
                $company_proof_address->user_id = $user_id;
                $company_proof_address->type = 'company_proof_address';
                $company_proof_address->save();
                $change = true;
            }
        }

        if ($request->hasFile('company_authorization')) {
            $file = $request->file('company_authorization');
            $file_name = file_upload('/storage/user-documents/', $file);

            $company_authorization = UserDocument::query()->where('type', 'company_authorization')->firstOrNew(['user_id' => $user_id]);
            if (!$isAdmin && $user->can('approved-account')) {
                $old['company_document']['company_authorization'] = $company_authorization->path;
                $new['company_document']['company_authorization'] = $file_name;
            } else {
                $company_authorization->path = $file_name;
                $company_authorization->user_id = $user_id;
                $company_authorization->type = 'company_authorization';
                $company_authorization->save();
                $change = true;
            }
        }

        //update holders documents and create new order
        if ($request->has('holder_documents')) {
            foreach ($request->holder_documents ?? [] as $id => $docs) {
                $holder = CompanyHoldersOwners::find($id);
                foreach ($docs as $type => $doc) {
                    $file = $doc;
                    $file_name = file_upload('/storage/user-documents/', $file);
                    $company_uploaded_doc = CompanyHoldersOwnersDocument::query()->where(['company_holders_owners_id' => $id, 'type' => $type])->first();
                    $old['holder_' . $holder->id][$type] = $company_uploaded_doc->path;
                    $new['holder_' . $holder->id][$type] = $file_name;
                }
            }
        }

        if (!empty($new)) {
            $role_id = Role::roleAffiliateBasedWorkflow('order', 'update_profile_documents', $user->application->affiliate_website_id);

            $order = Order::query()->updateOrCreate([
                'user_id' => $user->id,
                'application_id' => $user->application_id,
                'order_type_id' => OrderType::query()->where('key', 'update_profile_documents')->value('id'),
                'status' => Order::STATUS_PENDING,
                'role_id' => $role_id->id,
                'executed_by' => auth()->user()?->id,
            ], ['ip_address' => $request->ip()]);

            $table_name = 'user_documents';
            $temp_data = TemporaryData::firstOrNew(['user_id' => $user->id, 'table_name' => $table_name]);
            $temp_data->user_id = $user->id;
            $temp_data->application_id = $user->application_id;
            $temp_data->table_name = $table_name;
            $temp_data->ip_address = $request->ip();
            $temp_data->order_id = $order->id;

            foreach ($old as $key => $value) {
                $old_diff[$key] = json_encode(array_diff_assoc($value, $new[$key]));
                $new_diff[$key] = json_encode(array_diff_assoc($new[$key], $value));
            }

            $temp_data->old = json_encode($old_diff);
            $temp_data->new = json_encode($new_diff);
            $temp_data->save();

            MailHelper::sendOrderNotification($order);

            $request->session()->flash('info', trans('content.request_was_sent_for_review'));

            return redirect()->back();
        }

        // update profile strength
        $documents = UserDocument::query()->where('user_id', $user_id)->get();
        if ((count($documents) >= 3 && count($user->application->company->companyHoldersOwners) == 1) || (count($documents) >= 4 && count($user->application->company->companyHoldersOwners) > 1)) {
            Application::updateApplicationStrength('documents->' . $user_id, $user);
        }

        if ($change) {
            $request->session()->flash('success', trans('content.documents_updated_successfully'));
        } else {
            $request->session()->flash('success', trans('content.no_changes'));
        }

        return redirect()->back();
    }

    public function storeCompanyProfile(Request $request)
    {
        $user = $this->user;

        if ($user->can('access-corporate-account') && !$user->can('approved-account')) {
            $company_details = $user->application->company()->first();
            abort_if(!$company_details, 403);

            $rules = [
                'company_name' => 'required|string',
                'company_type' => 'nullable',
                'company_type_id' => 'required|string',
                'company_number' => 'required|string',
                'country_id' => 'required|numeric|exists:countries,id,deleted_at,NULL',
                'registered_address' => 'required|string',
                'phone_post_code' => 'required|numeric',
                'business_phone' => 'required|numeric',

                'lei_number' => 'nullable|alpha_num|size:20|' . Rule::requiredIf(function () use ($user) {
                    return $user->can('access-asic-regulation');
                }),
            ];

            $selected_company_type = CompanyType::findOrFail($request->get('company_type_id'));
            if ($selected_company_type->key == 'other') {
                $rules['company_type'] .= '|required|string|max:191';
            }

            $this->validate(request(), $rules);

            $company_details->company_name = $request->get('company_name');
            $company_details->company_type_id = $request->get('company_type_id');
            $company_details->company_type = $selected_company_type->key == 'other' ? $request->company_type : null;
            $company_details->company_number = $request->get('company_number');
            $company_details->registered_address = $request->get('registered_address');
            $company_details->business_phone = $request->get('phone_post_code') . '-' . $request->get('business_phone');
            $company_details->country_id = $request->get('country_id');
            $company_details->lei_number = $request->get('lei_number');
            $company_details->save();

            // update profile strength
            Application::updateApplicationStrength('company_profile', $user);

            $request->session()->flash('success', trans('content.profile_settings_updated_successfully'));

            return redirect()->back();
        } else {
            abort(403);
        }
    }

    public function updateCompanyHolderDocuments($request)
    {
        $old = $new = [];

        foreach ($request->holder_documents ?? [] as $id => $docs) {
            foreach ($docs as $type => $doc) {
                $file = $doc;
                $file_name = file_upload('/storage/user-documents/', $file);
                $company_uploaded_doc = CompanyHoldersOwnersDocument::query()->where(['company_holders_owners_id' => $id, 'type' => $type])->first();

                $old[$type] = $company_uploaded_doc->path;
                $company_uploaded_doc->update(['path' => $file_name]);
                $new[$type] = $file_name;
            }
        }

        if (!empty($new)) {
            $role_id = Role::roleAffiliateBasedWorkflow('order', 'update_profile_documents', $this->user->application->affiliate_website_id);

            $order = Order::query()->updateOrCreate([
                'user_id' => $this->user->id,
                'application_id' => $this->user->application_id,
                'order_type_id' => OrderType::query()->where('key', 'update_profile_documents')->value('id'),
                'status' => Order::STATUS_PENDING,
                'role_id' => $role_id->id,
                'executed_by' => auth()->user()?->id,
            ], ['ip_address' => $request->ip()]);

            $table_name = 'user_documents';
            $temp_data = TemporaryData::firstOrNew(['user_id' => $this->user->id, 'table_name' => $table_name]);
            $temp_data->user_id = $this->user->id;
            $temp_data->application_id = $this->user->application_id;
            $temp_data->table_name = $table_name;
            $temp_data->ip_address = $request->ip();
            $temp_data->order_id = $order->id;
            $temp_data->old = json_encode(array_diff_assoc($old, $new));
            $temp_data->new = json_encode(array_diff_assoc($new, $old));
            $temp_data->save();

            MailHelper::sendOrderNotification($order);

            $request->session()->flash('info', trans('content.request_was_sent_for_review'));

            return redirect()->back();
        }
    }

    public function showCompanyHolder(Request $request, $id)
    {
        $user = auth()->user();

        $company_id = $user->application->company->id;
        $holder = CompanyHoldersOwners::with('userDocument')->where('company_id', $company_id)->where('id', $id)->first();
        abort_if((!$holder || $user->can('approved-account')), 404);

        $genders = Gender::getGenders();
        $countries = Country::getCountries();
        $user_documents = $holder->userDocument->pluck('path', 'type')->toArray();

        return view('templates.crm.members.edit-company-holders', compact('holder', 'genders', 'countries', 'user_documents'));
    }

    public function createCompanyHolder(Request $request)
    {
        $user = auth()->user();

        $genders = Gender::getGenders();

        $countries = Country::getCountries();

        return view('templates.crm.members.create-company-holders', compact('genders', 'countries'));
    }

    public function storeCompanyHolders(Request $request)
    {
        $user = $this->user;

        if ($user->can('access-corporate-account') && !$user->can('approved-account')) {
            $company = $user->application->company()->first();
            $company_id = $company->id;
            $user_documents = $holder_doc = [];

            if ($request->has('holder_id')) {
                $holder = CompanyHoldersOwners::query()->where([
                    'id' => $request->holder_id,
                    'company_id' => $company_id,
                ])->firstOrFail();
                $holder_doc = $holder->userDocument->pluck('path', 'type')->toArray();
            }

            $valid_request = $this->validate(request(), [
                'name' => 'required|string',
                'email' => 'required|string|email',
                'gender_id' => 'required|string',
                'birthdate' => 'required|string',
                'citizenship_id' => 'required|numeric',
                'country_id' => 'required|numeric',
                'address' => 'required|string',
                'post_code' => 'required|numeric',
                'phone' => 'required|numeric|min:12',
                'percentage_shareholding' => 'nullable|numeric',
                'user_documents.id_card_1' => !array_key_exists('id_card_1', $holder_doc) ? 'required|' : 'nullable|' . 'file|mimes:jpeg,png,jpg,gif,pdf|max:12288',
                'user_documents.id_card_2' => !array_key_exists('id_card_2', $holder_doc) ? 'required|' : 'nullable|' . 'file|mimes:jpeg,png,jpg,gif,pdf|max:12288',
                'user_documents.utility_bill' => !array_key_exists('utility_bill', $holder_doc) ? 'required|' : 'nullable|' . 'file|mimes:jpeg,png,jpg,gif,pdf|max:12288',
            ]);

            $valid_request['phone'] = $valid_request['post_code'] . '-' . $valid_request['phone'];
            unset($valid_request['post_code']);

            foreach ($request->user_documents ?? [] as $type => $uploaded_file) {
                $file_name = file_upload('/storage/user-documents/', $uploaded_file);

                $user_documents[] = [
                    'type' => $type,
                    'path' => $file_name,
                ];
            }

            if (isset($holder)) {
                $holder->update($valid_request);
                foreach ($user_documents as $uploaded_file) {
                    $holder->userDocument()
                        ->where('type', $uploaded_file['type'])
                        ->updateOrCreate(['type' => $uploaded_file['type']], ['path' => $uploaded_file['path']]);
                }
            } else {
                $valid_request['company_id'] = $company_id;
                $user_holder = CompanyHoldersOwners::query()->create($valid_request);
                $user_holder->userDocument()->createMany($user_documents);
            }

            // update profile strength
            Application::updateApplicationStrength('company_holders', $user);

            $request->session()->flash('success', trans('content.updated_successfully'));

            return redirect(route('verification', 'company-holders'));
        } else {
            abort(403);
        }
    }

    public function destroy(Request $request, $id)
    {
        $companyHolder = CompanyHoldersOwners::query()->where('id', $id)->where('company_id', auth()->user()?->application->company->id)->first();

        abort_if(!$companyHolder, 403, auth()->user()?->application->company_id);

        $companyHolder->delete();

        if (count(auth()->user()?->application->company->companyHoldersOwners) == 0) {
            Application::updateApplicationStrength('company_holders', auth()->user(), 0);
        }

        session()->flash('success', trans('content.deleted_successfully'));
    }

    public function destroyDocuments(Request $request, $path)
    {
        $user_document = CompanyHoldersOwnersDocument::query()->where('path', $path)->firstOrFail();

        abort_if(!Application::isMyApplication($user_document->companyHoldersOwners->company->application_id), 403);

        $user_document->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }
}
