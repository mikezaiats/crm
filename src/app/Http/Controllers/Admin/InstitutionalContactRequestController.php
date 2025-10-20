<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\ContactReminder;
use App\Models\InstitutionalContactRequest;
use App\Models\InstitutionalService;
use App\Models\Role;
use Illuminate\Http\Request;

class InstitutionalContactRequestController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request)
    {
        $institutional = InstitutionalContactRequest::query();

        if ($request->has('email')) {
            $institutional->email($request->get('email'));
        }

        if ($request->has('name')) {
            $institutional->name($request->get('name'));
        }

        if ($request->has('status')) {
            $institutional->status($request->get('status'));
        }

        if ($request->has('country')) {
            $country_selected = $request->get('country');
            $institutional->whereHas('country', function ($c) use ($country_selected) {
                $c->name($country_selected);
            });
        }

        if (!$this->user->can('view-assign-institutional_contact_request')) {
            $institutional->where(function ($q) {
                $q->where('assigned_user_id', $this->user->id);
            });
        }

        $service_types = InstitutionalService::pluck('type', 'id')->toArray();

        $institutional = $institutional->with(['country:id,name', 'inCharge:id,first_name,last_name'])->latest('id')->paginate();

        $contact_app_ids = [];
        if ($this->user->can('save-contact-reminder-manage_application')) {
            $logged_in_app_id = $this->user->application_id;
            $contact_app_ids = ContactReminder::query()->where([
                'model' => 'InstitutionalContactRequest',
            ])
                ->where(function ($q) use ($logged_in_app_id) {
                    $q->where([
                        'admin_application_id' => $logged_in_app_id,
                        'recipient_application_id' => null,
                    ])->orWhere([
                        'recipient_application_id' => $logged_in_app_id,
                    ]);
                })
                ->where('contact_time', '>=', date('Y-m-d H:i', strtotime('now')))
                ->pluck('model_id')->toArray();
        }

        return view('templates.crm.admin.institutional_contact_request.index', compact('institutional', 'request', 'service_types', 'contact_app_ids'));
    }

    public function show($id)
    {
        $readonly = null;
        if (!$this->user->can('edit-institutional_contact_request')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $readonly);
    }

    public function edit($id, $readonly = null)
    {
        $contact_request = InstitutionalContactRequest::findOrFail($id);

        $comments = $contact_request->comments();

        return view('templates.crm.admin.institutional_contact_request.edit', compact('contact_request', 'readonly', 'comments'));
    }

    public function create()
    {
        abort(404);
    }

    public function update(Request $request, $id)
    {
        $contact_request = InstitutionalContactRequest::findOrFail($id);

        $this->validate(request(), [
            'status' => 'required',
        ]);

        $contact_request->status = $request->get('status');
        $contact_request->save();

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->route('institutional-contact-requests.index');
    }

    public function destroy(Request $request, $id)
    {
        $contactRequest = InstitutionalContactRequest::findOrFail($id);
        $contactRequest->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }

    public function viewAssignInstitutionalContact($id)
    {
        $contact = InstitutionalContactRequest::findOrFail($id);

        $user_ids = Application::getBasedRoleApplicationsObj()->whereHas('user', function ($u) {
            $u->whereHas('role', function ($q) {
                $q->whereIn('name', Role::$account_manager_roles);
            });
        })->active()->with('user')->get();

        return view('templates.crm.admin.institutional_contact_request.view-assign-contact', compact('contact', 'id', 'user_ids'));
    }

    public function assignInstitutionalContact(Request $request, $id)
    {
        $contact = $this->validate(request(), [
            'assigned_user_id' => 'required|exists:users,id,deleted_at,NULL',
        ]);
        InstitutionalContactRequest::query()->where('id', $id)->update(['assigned_user_id' => $contact['assigned_user_id']]);

        return redirect()->route('institutional-contact-requests.index');
    }
}
