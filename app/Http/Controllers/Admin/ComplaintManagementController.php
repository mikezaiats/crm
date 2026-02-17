<?php

namespace App\Http\Controllers\Admin;

use Exception;
use App\Models\Role;
use App\Models\User;
use App\Models\Comment;
use App\Models\EmailTag;
use App\Models\PageView;
use App\Models\Complaint;
use App\Models\Application;
use App\Models\Transaction;
use App\Mail\OrderComplaint;
use Illuminate\Http\Request;
use App\Mail\AddNewComplaint;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Mail;
use App\Models\ContactRequestSubject;
use App\Providers\AppServiceProvider;
use App\Models\ComplaintConversations;
use App\Mail\AddNewComplaintConversation;
use App\Models\ComplaintConversationAttachment;
use App\Repositories\Interfaces\RegulationEntityRepositoryInterface;
use App\Repositories\Interfaces\ContactRequestSubjectRepositoryInterface;

class ComplaintManagementController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request)
    {
        $user = $this->user;

        $statuses = Complaint::$statuses;

        $complaints = Complaint::query();

        $complaints->whereHas('user', function ($u) {
            $u->whereHas('application', function ($a) {
                $a->userApplications()->active();
            });
        });

        $complaints->whereNotIn('status', ['1', '6']);

        if ($request->has('number')) {
            $number = $request->get('number');
            $complaints->where('number', $number);
        }

        $name_selected = $request->get('user_name');
        if (!empty($name_selected)) {
            $complaints->whereHas('user', function ($u) use ($name_selected) {
                $u->name($name_selected);
            });
        }

        if ($request->has('last_reply')) {
            $reply_by = $request->get('last_reply');
            $complaints->whereHas('latestComplaintConversation', function ($t) use ($reply_by) {
                $t->whereHas('user', function ($u) use ($reply_by) {
                    $u->whereHas('role', function ($r) use ($reply_by) {
                        if ($reply_by == 'client') {
                            $r->whereIn('name', Role::$client_roles);
                        } else {
                            $r->whereNotIn('name', Role::$client_roles);
                        }
                    });
                });
            });
        }

        if ($request->has('first_reply_by')) {
            $first_reply_by_selected = $request->get('first_reply_by');
            $complaints->whereHas('firstAgentComplaintConversation', function ($u) use ($first_reply_by_selected) {
                $u->whereHas('user', function ($s) use ($first_reply_by_selected) {
                    $s->name($first_reply_by_selected);
                });
            });
        }

        $regulation_entity_selected = $request->get('regulation_entity');
        if (!empty($regulation_entity_selected)) {
            $complaints->whereHas('user', function ($a) use ($regulation_entity_selected) {
                $a->whereHas('application', function ($e) use ($regulation_entity_selected) {
                    $e->whereHas('affiliateWebsite', function ($s) use ($regulation_entity_selected) {
                        $s->whereHas('regulationEntity', function ($r) use ($regulation_entity_selected) {
                            $r->where('id', $regulation_entity_selected);
                        });
                    });
                });
            });
        }

        $category_selected = $request->get('category');
        if ($category_selected != '' && isset($categories[$category_selected])) {
            $complaints->where('subject_id', $category_selected);
        }

        if (!in_array($user->role->name, Complaint::$following_roles)) {
            $complaints->whereHas('role', function ($r) use ($user) {
                $r->where('name', $user->role->name);
            });
        }

        if ($request->has('application_id')) {
            $application_id = $request->get('application_id');

            $complaints->whereHas('user', function ($u) use ($application_id) {
                $u->whereHas('application', function ($a) use ($application_id) {
                    $a->identifierId($application_id);
                });
            });
        }

        if ($request->has('status')) {
            $complaints->status($request->get('status'));
        }

        $complaints = $complaints->with([
            'user.application.appType',
            'user.country.riskLevels',
            'user.application.affiliateWebsite.regulationEntity',
            'latestComplaintConversation.user.application.appType',
            'firstAgentComplaintConversation.user.application.appType',
            'lastViewer.user.application.appType',
        ])->withAggregate('role', 'display_name')
            ->withAggregate('subject', 'subject')
            ->withCount('complaintConversations')
            ->orderBy($request->sort_by ?? 'updated_at', $request->direction ?? 'DESC')
            ->paginate();

        $regulation_entities = resolve(RegulationEntityRepositoryInterface::class)->getAllActivePluckNameAndId();

        $categories = resolve(ContactRequestSubjectRepositoryInterface::class)->getAllPluckSubjectAndId();

        return view('templates.crm.admin.complaint_managnment.index', compact(
            'complaints',
            'statuses',
            'regulation_entities',
            'request',
            'categories',
        ));
    }

    public function create(Request $request)
    {
        $subjects = ContactRequestSubject::getTranslatedContent(ContactRequestSubject::query()->whereJsonContains('types', 'complaint')->get(), session('locale'))->toArray();
        usort($subjects, function ($item1, $item2) {
            return $item1['id'] <=> $item2['id'];
        });

        $users = Application::geActiveClientApplications()->get();

        $departments = Role::departmentsBasedWorkflow(
            category: 'complaint',
        );

        $referrer = AppServiceProvider::getRefererUrl($request);

        return view('templates.crm.admin.complaint_managnment.create', compact('subjects', 'users', 'departments', 'referrer'));
    }

    public function store(Request $request)
    {
        $user_ids = User::userRoleSettings()->whereHas('role', function ($r) {
            $r->whereIn('name', Role::$client_roles);
        })->pluck('id')->toArray();

        $complaint = $request->validate([
            'user_id' => 'required|in:' . implode(',', (array) $user_ids),
            'role_id' => 'required|exists:roles,id,deleted_at,NULL',
            'subject_id' => 'required|exists:contact_request_subjects,id,deleted_at,NULL',
            'description' => 'required|string|max:50000',
            'attachment' => 'nullable|file|mimes:jpeg,bmp,png|max:8192',
            'date_issue' => 'required|date|date_format:Y-m-d|before_or_equal:today',
        ]);

        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $file_name = file_upload('/storage/complaints/', $file);
            $complaint['attachment'] = $file_name;
        }

        $complaint['number'] = time();
        $complaint['status'] = (string) array_search('pending', Complaint::$statuses);
        $new_complaint = Complaint::query()->create($complaint);

        $user = $new_complaint->user;

        // send an email to client
        $user_locale = $user->language->abbreviation ?? 'en';

        $complaint_category = ContactRequestSubject::getTranslatedContent(ContactRequestSubject::query()->where('id', $complaint['subject_id']), session('locale'))->pluck('subject')->first();

        try {
            Mail::to($user->email)->locale($user_locale)->send(new AddNewComplaint($user, $complaint['number'], $complaint_category, $complaint['description'], $user_locale));
        } catch (Exception $e) {
            report_error(['table_name' => 'complaints'], $e);
        }

        $request->session()->flash('success', trans('content.complaint_created_successfully'));

        return $request->referrer ? redirect()->to($request->referrer) : redirect()->route('manage-complaints.index');
    }

    public function show($id)
    {
        $readonly = null;

        $complaint = Complaint::with([
            'user',
            'complaintConversations.user.role:id,name,display_name',
            'complaintConversations.complaintConversationAttachments',
            'complaintConversations.user.application.appType',
            'user.country:id,name',
            'user.userCitizenship:id,name',
            'userComplaintTags',
        ])->findOrFail($id);

        PageView::createView($complaint);

        $auth_user = $this->user;

        $check_complaint_auth = $complaint->checkRoleAccess($auth_user);

        if (!$auth_user->can('edit-manage_complaint') || !$check_complaint_auth) {
            $readonly = 'disabled';
        }

        return $this->edit($complaint, $readonly);
    }

    public function edit(Complaint $complaint, $readonly = null)
    {
        if (request()->route()->getActionMethod() == 'edit') {
            return redirect()->route('manage-complaints.show', $complaint->id);
        }

        $auth_user = $this->user;

        $check_app_auth = Application::isMyApplication($complaint->user->application_id);
        $check_has_access = $complaint->checkRoleAccess() || in_array($auth_user->role->name, Complaint::$following_roles);
        if (!$check_app_auth && $check_has_access || $complaint->status == '1') {
            abort(403);
        }

        $statuses = Complaint::$statuses;

        $departments = Role::departmentsBasedWorkflow(
            category: 'complaint',
            affiliate_website_id: $complaint->user->application->affiliate_website_id,
        );

        $comments = $complaint->comments()->with(['commenter', 'commentLog']);
        if (in_array(auth()->user()?->role?->name, Comment::$following_roles)) {
            $comments = $comments->withTrashed();
        }

        $email_keys = EmailTag::query()->where('type', 'complaint')->pluck('key', 'id')->toArray();

        $latest_transactions = Transaction::query()->where('application_id', $complaint->user->application_id)
            ->with(['reqCurrency', 'recCurrency', 'transactionType', 'paymentGateway'])
            ->latest('id')
            ->take(5)
            ->get();

        $latest_complaints = Complaint::query()->where('user_id', $complaint->user_id)
            ->where('id', '!=', $complaint->id)
            ->with(['subject'])
            ->latest('id')
            ->take(5)
            ->get();

        $client_roles = Role::$client_roles;

        return view('templates.crm.admin.complaint_managnment.edit', compact(
            'complaint',
            'statuses',
            'departments',
            'readonly',
            'comments',
            'email_keys',
            'latest_transactions',
            'latest_complaints',
            'client_roles',
        ));
    }

    public function update(Request $request, $id)
    {
        $complaint = Complaint::findOrFail($id);

        $auth_user = $this->user;

        $check_app_auth = Application::isMyApplication($complaint->user->application_id);
        $check_has_access = $complaint->checkRoleAccess() || in_array($auth_user->role->name, Complaint::$following_roles);
        if (!$check_app_auth && $check_has_access || $complaint->status == '1') {
            abort(403);
        }

        if ($request->has('accept') && $complaint->role_id == $request->role_id) {
            $complaint->status = '4';
            $complaint->save();

            $request->session()->flash('success', trans('content.updated_successfully'));

            return redirect(route('manage-complaints.show', $complaint->id));
        }

        $complaint_statuses = Complaint::$statuses;
        $rules = [
            'role_id' => 'required|exists:roles,id,deleted_at,NULL',
            'status' => 'required|in:' . implode(',', array_keys($complaint_statuses)),
            'comment' => ['nullable', 'required_if:role_id,' . $complaint->role_id, 'string', 'max:50000'],
            'attachment.*' => 'nullable|file|mimes:jpeg,bmp,png,pdf|max:8192',
        ];

        $custom_messages = [
            'required_if' => 'The :attribute field is required.',
        ];
        $validatedData = $this->validate(request(), $rules, $custom_messages);

        // update the complaint conversation
        if ($validatedData['comment']) {
            $conversation_data['description'] = $validatedData['comment'];
            $conversation_data['user_id'] = $auth_user->id;
            $conversation_data['complaint_id'] = $complaint->id;

            $complaint_conv = ComplaintConversations::query()->create($conversation_data);

            if ($request->hasFile('attachment')) {
                $attachments = $request->file('attachment');
                foreach ($attachments as $attachment) {
                    $file_name = file_upload('/storage/complaints/', $attachment);

                    $conv_attachment_data = [
                        'complaint_conversation_id' => $complaint_conv->id,
                        'path' => $file_name,
                    ];
                    ComplaintConversationAttachment::query()->create($conv_attachment_data);
                }
            }
        }

        $user = $complaint->user;

        if ($complaint->role_id != $request->role_id) {
            try {
                $notification_emails = Role::query()
                    ->where('id', $request->role_id)
                    ->whereNotNull('department_email')
                    ->pluck('department_email')
                    ->first();

                if ($notification_emails) {
                    Mail::to($notification_emails)->send(new OrderComplaint($complaint));
                }
            } catch (Exception $e) {
                report_error(['table_name' => 'complaints'], $e);
            }
        }

        // update the status
        $complaint->status = strval($validatedData['status']);
        $complaint->role_id = $validatedData['role_id'];
        $complaint->touch();
        $complaint->save();

        if ($validatedData['comment']) {
            try {
                $user_locale = $user->language->abbreviation ?? 'en';
                Mail::to($user->email)->locale($user_locale)->send(new AddNewComplaintConversation($user, $complaint, $validatedData['comment'], $user_locale));
            } catch (Exception $e) {
                report_error(['table_name' => 'complaints'], $e);
            }
        }

        $request->session()->flash('success', trans('content.updated_successfully'));

        if (in_array($complaint->status, ['1', '6'])) {
            return redirect()->route('manage-complaints.index');
        } else {
            return redirect()->back();
        }
    }

    public function destroy(Request $request, $complaint_id)
    {
        $complaint = Complaint::findOrFail($complaint_id);

        $auth_user = $this->user;

        $check_app_auth = Application::isMyApplication($complaint->user->application_id);
        $check_has_access = $complaint->checkRoleAccess() || in_array($auth_user->role->name, Complaint::$following_roles);
        if (!$check_app_auth && $check_has_access) {
            abort(403);
        }

        $complaint->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }
}
