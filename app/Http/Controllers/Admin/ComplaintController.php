<?php

namespace App\Http\Controllers\Admin;

use Exception;
use App\Models\Role;
use App\Models\Comment;
use App\Models\ErrorLog;
use App\Models\Complaint;
use App\Models\Application;
use App\Models\ComplaintTag;
use Illuminate\Http\Request;
use App\Models\ComplaintRate;
use App\Jobs\ProcessDataExportJob;
use App\Http\Controllers\Controller;
use App\Models\ComplaintConversations;
use App\Models\ComplaintConversationAttachment;
use App\Repositories\Interfaces\ContactRequestSubjectRepositoryInterface;
use App\Repositories\Interfaces\RegulationEntityRepositoryInterface;
use App\Repositories\Interfaces\TicketTagRepositoryInterface;

class ComplaintController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request, $export = 0)
    {
        $user = $this->user;

        $statuses = Complaint::$statuses;
        $rates = ComplaintRate::$rates;
        $rates[] = 'no-feedback';

        $complaints = Complaint::query();

        $complaints->whereHas('user', function ($u) {
            $u->whereHas('application', function ($a) {
                $a->userApplications();
            });
        });

        if ($request->has('number')) {
            $complaints->number($request->get('number'));
        }

        if ($request->has('user_name')) {
            $user_name = $request->get('user_name');
            $complaints->whereHas('user', function ($u) use ($user_name) {
                $u->name($user_name);
            });
        }

        if ($request->has('rate')) {
            $complaints->rate($request->get('rate'));
        }

        if ($request->has('application_id')) {
            $application_id = $request->get('application_id');

            $complaints->whereHas('user', function ($u) use ($application_id) {
                $u->whereHas('application', function ($a) use ($application_id) {
                    $a->identifierId($application_id);
                });
            });
        }

        if ($request->has('category')) {
            $complaints->category($request->get('category'));
        }

        if ($request->has('status')) {
            $complaints->status($request->get('status'));
        }

        if ($request->has('re_opened')) {
            $complaints->reOpened($request->get('re_opened'));
        }

        if ($request->has('first_reply_by')) {
            $first_reply_by_selected = $request->get('first_reply_by');
            $complaints->whereHas('firstComplaintConversation', function ($u) use ($first_reply_by_selected) {
                $u->whereHas('user', function ($s) use ($first_reply_by_selected) {
                    $s->name($first_reply_by_selected);
                });
            });
        }

        if ($request->has('regulation_entity')) {
            $regulation_entity_selected = $request->get('regulation_entity');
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

        if ($request->has('tag')) {
            $complaints->tag($request->get('tag'));
        }

        if ($request->has('from_date') && is_valid_date($request->get('from_date'))) {
            $complaints->fromDate($request->get('from_date'));
        }

        if ($request->has('to_date') && is_valid_date($request->get('to_date'))) {
            $complaints->toDate($request->get('to_date'));
        }

        if ($request->hasAny(['sort_by', 'direction'])) {
            $complaints->sortBy($request->get('sort_by') ?? 'id', $request->get('direction') ?? 'desc');
        }

        if ($request->has('country')) {
            $country = $request->get('country');
            $complaints->whereHas('user', function ($u) use ($country) {
                $u->whereHas('country', function ($c) use ($country) {
                    $c->where('name', $country);
                });
            });
        }

        $complaints->latest('id')->with([
            'user.application.appType',
            'latestComplaintConversation.user.application.appType',
            'firstAgentComplaintConversation.user.application.appType',
            'complaintRate',
            'complaintLogs',
            'userComplaintTags',
            'closedBy.user',
            'user.country',
            'complaintConversations',
        ])->withCount('complaintConversations')
            ->withAggregate('subject', 'subject')
            ->withAggregate('role', 'display_name')
            ->withAggregate('complaintRate', 'rate');

        if ($export) {
            return $complaints;
        }

        $complaints = $complaints->paginate();

        $categories = resolve(ContactRequestSubjectRepositoryInterface::class)->getPerTypePluckSubjectAndId('complaint');

        $regulation_entities = resolve(RegulationEntityRepositoryInterface::class)->getAllActivePluckNameAndId();

        $complaint_tags = resolve(TicketTagRepositoryInterface::class)->getAll();

        return view('templates.crm.admin.complaint.index', compact(
            'complaints',
            'statuses',
            'request',
            'rates',
            'categories',
            'regulation_entities',
            'complaint_tags',
        ));
    }

    public function create(Request $request)
    {
        abort(404);
    }

    public function store(Request $request)
    {
        abort(404);
    }

    public function show($id)
    {
        $complaint = Complaint::findOrFail($id);

        $readonly = null;
        if (!$this->user->can('edit-complaint') || !$complaint->checkRoleAccess()) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $readonly);
    }

    public function edit($id, $readonly = null)
    {
        $complaint = Complaint::with([
            'subject:id,subject',
            'role:id,name,display_name',
            'user',
            'comments',
            'complaintRate', 'complaintConversations.user',
            'complaintConversations.user.role', 'complaintConversations.complaintConversationAttachments'
        ])->findOrFail($id);

        abort_if(!Application::isMyApplication($complaint->user->application_id), 403);

        $statuses = Complaint::$statuses;

        $departments = Role::departmentsBasedWorkflow(
            category: 'complaint',
            affiliate_website_id: $complaint->user->application->affiliate_website_id,
        );

        $comments = $complaint->comments()->with(['commenter', 'commentLog']);
        if (in_array(auth()->user()?->role?->name, Comment::$following_roles)) {
            $comments = $comments->withTrashed();
        }

        $client_roles = Role::$client_roles;

        $complaint_tags = ComplaintTag::pluck('name', 'id');

        return view('templates.crm.admin.complaint.edit', compact(
            'complaint',
            'statuses',
            'readonly',
            'departments',
            'comments',
            'client_roles',
            'complaint_tags',
        ));
    }

    public function update(Request $request, $complaint_id)
    {
        $auth_user = $this->user;

        $complaint = Complaint::findOrFail($complaint_id);

        $check_app_auth = Application::isMyApplication($complaint->user->application_id);
        $check_has_access = $complaint->checkRoleAccess() || in_array($auth_user->role->name, Complaint::$following_roles);
        if (!$check_app_auth && $check_has_access) {
            abort(403);
        }

        $complaint_statuses = Complaint::$statuses;

        $rules = [
            'role_id' => 'required|exists:roles,id,deleted_at,NULL',
            'status' => 'required|in:' . implode(',', array_keys($complaint_statuses)),
            'description' => 'nullable|string|max:2000',
            'attachment.*' => 'nullable|file|mimes:jpeg,bmp,png,pdf|max:8192',
        ];

        $custom_messages = [
            'required_if' => 'The :attribute field is required.',
        ];
        $validatedData = $this->validate(request(), $rules, $custom_messages);

        if ($validatedData['description']) {
            $conversation_data['description'] = $validatedData['description'];
            $conversation_data['user_id'] = $this->user->id;
            $conversation_data['complaint_id'] = $complaint_id;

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
            $complaint->touch();
        }

        $complaint->status = strval($validatedData['status']);
        $complaint->role_id = $validatedData['role_id'];
        $complaint->save();

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->back();
    }

    public function destroy(Request $request, $ticket_id)
    {
        $complaint = Complaint::findOrFail($ticket_id);

        abort_if(!Application::isMyApplication($complaint->user->application_id), 403);

        $complaint->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }

    public function export(Request $request)
    {
        try {
            $query = $this->index(request: $request, export: true);

            ProcessDataExportJob::dispatch(
                exportType: 'complaint_histories',
                baseQuery: $query->toSql(),
                bindings: $query->getBindings(),
                filters: $request->all(),
                user: auth()->user(),
                fileName: 'Complaint History'
            );

            session()->flash('info', __('content.export_send_by_mail'));
        } catch (Exception $e) {
            session()->flash('info', __('content.request_failed'));

            ErrorLog::query()->create([
                'user_id' => auth()->user()?->id,
                'application_id' => auth()->user()?->application_id,
                'table_name' => 'export',
                'error' => $e->getMessage(),
                'ip_address' => ip_address(),
                'request' => json_encode($request->request->all()),
            ]);
        }

        return redirect()->back();
    }
}
