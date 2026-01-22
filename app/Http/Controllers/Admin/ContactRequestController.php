<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\ContactReminder;
use App\Models\ContactRequest;
use App\Models\ContactRequestSubject;
use App\Models\Role;
use Illuminate\Http\Request;

class ContactRequestController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request)
    {
        $contact_request = ContactRequest::query();

        if ($request->has('subject')) {
            $contact_request->contactRequestSubjectId($request->get('subject'));
        }

        if ($request->has('status')) {
            $contact_request->status($request->get('status'));
        }

        if ($request->has('name')) {
            $contact_request->name($request->get('name'));
        }

        if ($request->has('email')) {
            $contact_request->email($request->get('email'));
        }

        if ($request->has('phone')) {
            $contact_request->phone($request->get('phone'));
        }

        if ($request->has('city')) {
            $contact_request->city($request->get('city'));
        }

        if (!$this->user->can('view-assign-contact_request')) {
            $contact_request->where(function ($q) {
                $q->where('assigned_user_id', $this->user->id);
            });
        }

        $contact_app_ids = [];
        if ($this->user->can('save-contact-reminder-manage_application')) {
            $logged_in_app_id = $this->user->application_id;
            $contact_app_ids = ContactReminder::query()->where([
                'model' => 'ContactRequest',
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

        $contact_request = $contact_request->latest('id')->with(['contactRequestSubject', 'inCharge'])->paginate();
        $subjects = array_unique(ContactRequestSubject::pluck('subject', 'id')->toArray());

        return view('templates.crm.admin.contact_request.index', compact('contact_request', 'subjects', 'request', 'contact_app_ids'));
    }

    public function create()
    {
        $subjects = ContactRequestSubject::getTranslatedContent(ContactRequestSubject::all('id', 'subject'), session('locale'));

        return view('templates.crm.admin.contact_request.create', compact('subjects'));
    }

    public function store(Request $request)
    {
        $contact_request = $this->validate(request(), [
            'name' => 'required|string|max:191',
            'contact_request_subject_id' => 'required|numeric|exists:contact_request_subjects,id,deleted_at,NULL',
            'email' => 'required|email|max:191',
            'phone' => 'required|string|max:191',
            'contact_time' => 'nullable|string|max:191',
            'assigned_user_id' => 'nullable',
        ]);

        if (!$this->user->can('view-assign-contact_request')) {
            $contact_request['assigned_user_id'] = $this->user->id;
        }

        $contact_request['ip_address'] = $request->ip();
        $contact_request['status'] = '0';
        ContactRequest::query()->create($contact_request);

        $request->session()->flash('success', trans('content.added_successfully'));

        return redirect()->route('contact-requests.index');
    }

    public function show($id)
    {
        $readonly = null;
        if (!$this->user->can('edit-contact_request')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $readonly);
    }

    public function edit($id, $readonly = null)
    {
        $contact_request = ContactRequest::query()->where('id', $id);

        if (!$this->user->can('view-assign-contact_request')) {
            $contact_request->where(function ($q) {
                $q->where('assigned_user_id', $this->user->id);
            });
        }

        $contact_request = $contact_request->first();

        abort_if(!$contact_request, 401);

        $subjects = ContactRequestSubject::getTranslatedContent(ContactRequestSubject::all('id', 'subject'), session('locale'));

        $comments = $contact_request->comments();

        return view('templates.crm.admin.contact_request.edit', compact('contact_request', 'subjects', 'readonly', 'comments'));
    }

    public function update(Request $request, $id)
    {
        $contact_request = ContactRequest::findOrFail($id);

        $contact_request = $contact_request->where('id', $id);
        if (!$this->user->can('view-assign-contact_request')) {
            $contact_request->where(function ($q) {
                $q->where('assigned_user_id', $this->user->id);
            });
        }

        $contact_request = $contact_request->first();

        if (!$contact_request) {
            abort(401);
        }

        $this->validate(request(), [
            'status' => 'required',
        ]);

        $contact_request->status = $request->get('status');
        $contact_request->save();

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->route('contact-requests.index');
    }

    public function destroy(Request $request, $id)
    {
        $contact_request = ContactRequest::findOrFail($id);

        $contact_request = $contact_request->where('id', $id);
        if (!$this->user->can('view-assign-contact_request')) {
            $contact_request->where(function ($q) {
                $q->where('assigned_user_id', $this->user->id);
            });
        }

        $contact_request = $contact_request->first();

        if (!$contact_request) {
            abort(401);
        }

        $contact_request->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }

    public function viewAssignContact($id)
    {
        $contact = ContactRequest::findOrFail($id);

        $user_ids = Application::getBasedRoleApplicationsObj()->whereHas('user', function ($u) {
            $u->whereHas('role', function ($q) {
                $q->whereIn('name', Role::$account_manager_roles);
            });
        })->active()->with('user')->get();

        return view('templates.crm.admin.contact_request.view-assign-contact', compact('contact', 'id', 'user_ids'));
    }

    public function assignContact(Request $request, $id)
    {
        $contact = $this->validate(request(), [
            'assigned_user_id' => 'required|exists:users,id,deleted_at,NULL',
        ]);
        ContactRequest::query()->where('id', $id)->update(['assigned_user_id' => $contact['assigned_user_id']]);

        return redirect()->route('contact-requests.index');
    }
}
