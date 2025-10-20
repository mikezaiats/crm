<?php

namespace App\Http\Controllers\Admin;

use Exception;
use App\Models\Role;
use App\Models\Ticket;
use App\Models\Comment;
use App\Models\ErrorLog;
use App\Models\TicketTag;
use App\Models\TicketRate;
use App\Models\Application;
use Illuminate\Http\Request;
use App\Jobs\ExportDataToExcelJob;
use App\Models\TicketConversation;
use App\Exports\TicketHistoryExport;
use App\Http\Controllers\Controller;
use App\Models\TicketConversationAttachment;
use App\Repositories\Interfaces\TicketTagRepositoryInterface;
use App\Repositories\Interfaces\RegulationEntityRepositoryInterface;
use App\Repositories\Interfaces\ContactRequestSubjectRepositoryInterface;

class TicketController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request, $export = 0)
    {
        $user = $this->user;

        $statuses = Ticket::$statuses;
        $rates = TicketRate::$rates;
        $rates[] = 'no-feedback';

        $tickets = Ticket::query();

        $tickets->whereHas('user', function ($u) {
            $u->whereHas('application', function ($a) {
                $a->userApplications();
            });
        });

        if ($request->has('number')) {
            $tickets->number($request->get('number'));
        }

        if ($request->has('user_name')) {
            $user_name = $request->get('user_name');
            $tickets->whereHas('user', function ($u) use ($user_name) {
                $u->name($user_name);
            });
        }

        if ($request->has('country')) {
            $country = $request->get('country');
            $tickets->whereHas('user', function ($u) use ($country) {
                $u->whereHas('country', function ($c) use ($country) {
                    $c->where('name', $country);
                });
            });
        }

        if ($request->has('first_reply_by')) {
            $first_reply_by_selected = $request->get('first_reply_by');
            $tickets->whereHas('firstTicketConversation', function ($u) use ($first_reply_by_selected) {
                $u->whereHas('user', function ($s) use ($first_reply_by_selected) {
                    $s->name($first_reply_by_selected);
                });
            });
        }

        if ($request->has('category')) {
            $tickets->category($request->get('category'));
        }

        if ($request->has('rate')) {
            $tickets->rate($request->get('rate'));
        }

        if ($request->has('status')) {
            $tickets->status($request->get('status'));
        }

        if ($request->has('from_date') && is_valid_date($request->get('from_date'))) {
            $tickets->fromDate($request->get('from_date'));
        }

        if ($request->has('to_date') && is_valid_date($request->get('to_date'))) {
            $tickets->toDate($request->get('to_date'));
        }

        if ($request->hasAny(['sort_by', 'direction'])) {
            $tickets->sortBy($request->get('sort_by') ?? 'id', $request->get('direction') ?? 'desc');
        }

        if ($request->has('tag')) {
            $tickets->tag($request->get('tag'));
        }

        if ($request->has('re_opened')) {
            $tickets->reOpened($request->get('re_opened'));
        }

        if ($request->has('application_id')) {
            $application_id = $request->get('application_id');

            $tickets->whereHas('user', function ($u) use ($application_id) {
                $u->whereHas('application', function ($a) use ($application_id) {
                    $a->identifierId($application_id);
                });
            });
        }

        if ($request->has('regulation_entity')) {
            $regulation_entity_selected = $request->get('regulation_entity');
            $tickets->whereHas('user', function ($a) use ($regulation_entity_selected) {
                $a->whereHas('application', function ($e) use ($regulation_entity_selected) {
                    $e->whereHas('affiliateWebsite', function ($s) use ($regulation_entity_selected) {
                        $s->whereHas('regulationEntity', function ($r) use ($regulation_entity_selected) {
                            $r->where('id', $regulation_entity_selected);
                        });
                    });
                });
            });
        }

        $tickets->latest('id')->with([
            'user.application.appType',
            'latestTicketConversation.user.application.appType',
            'firstAgentTicketConversation.user.application.appType',
            'ticketLogs',
            'ticketRate',
            'userTicketTags',
            'user.country',
            'closedBy.user',
            'ticketConversations',
        ])->withCount('ticketConversations')
            ->withAggregate('subject', 'subject')
            ->withAggregate('role', 'display_name')
            ->withAggregate('ticketRate', 'rate');

        if ($export) {
            return $tickets;
        }

        $tickets = $tickets->paginate();

        $ticket_tags = resolve(TicketTagRepositoryInterface::class)->getAll();

        $regulation_entities = resolve(RegulationEntityRepositoryInterface::class)->getAllActivePluckNameAndId();

        $categories = resolve(ContactRequestSubjectRepositoryInterface::class)->getPerTypePluckSubjectAndId('ticket');

        return view('templates.crm.admin.ticket.index', compact(
            'tickets',
            'statuses',
            'request',
            'categories',
            'regulation_entities',
            'rates',
            'ticket_tags'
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
        $ticket = Ticket::findOrFail($id);

        $readonly = null;
        if (!$this->user->can('edit-ticket') || !$ticket->checkRoleAccess()) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $readonly);
    }

    public function edit($id, $readonly = null)
    {
        $ticket = Ticket::with([
            'subject:id,subject',
            'role:id,name,display_name',
            'user', 'comments',
            'ticketRate', 'ticketConversations.user',
            'ticketConversations.user.role', 'ticketConversations.ticketConversationAttachments'
        ])->findOrFail($id);

        abort_if(!Application::isMyApplication($ticket->user->application_id), 403);

        $statuses = Ticket::$statuses;

        $departments = Role::departmentsBasedWorkflow(
            category: 'ticket',
            affiliate_website_id: $ticket->user->application->affiliate_website_id,
        );

        $comments = $ticket->comments()->with(['commenter', 'commentLog']);
        if (in_array(auth()->user()?->role?->name, Comment::$following_roles)) {
            $comments = $comments->withTrashed();
        }

        $old_tags = $ticket->userTicketTags->pluck('ticket_tag_id')->toArray();

        $ticket_tags = TicketTag::pluck('name', 'id');

        $client_roles = Role::$client_roles;

        return view('templates.crm.admin.ticket.edit', compact(
            'ticket',
            'statuses',
            'departments',
            'readonly',
            'comments',
            'client_roles',
            'ticket_tags',
            'old_tags'
        ));
    }

    public function update(Request $request, $ticket_id)
    {
        $auth_user = $this->user;

        $ticket = Ticket::findOrFail($ticket_id);

        $check_app_auth = Application::isMyApplication($ticket->user->application_id);
        $check_has_access = $ticket->checkRoleAccess() || in_array($auth_user->role->name, Ticket::$following_roles);
        if (!$check_app_auth && $check_has_access) {
            abort(403);
        }

        $ticket_statuses = Ticket::$statuses;

        $rules = [
            'role_id' => 'required|exists:roles,id,deleted_at,NULL',
            'status' => 'required|in:' . implode(',', array_keys($ticket_statuses)),
            'description' => 'nullable|string|max:5000',
            'attachment.*' => 'nullable|file|mimes:jpeg,bmp,png,pdf|max:8192',
        ];

        $custom_messages = [
            'required_if' => 'The :attribute field is required.',
        ];
        $validatedData = $this->validate(request(), $rules, $custom_messages);

        // update the ticket conversation
        if ($validatedData['description']) {
            $conversation_data['description'] = $validatedData['description'];
            $conversation_data['user_id'] = $this->user->id;
            $conversation_data['ticket_id'] = $ticket_id;

            $ticket_conv = TicketConversation::query()->create($conversation_data);

            if ($request->hasFile('attachment')) {
                $attachments = $request->file('attachment');
                foreach ($attachments as $attachment) {
                    $file_name = file_upload('/storage/tickets/', $attachment);

                    $conv_attachment_data = [
                        'ticket_conversation_id' => $ticket_conv->id,
                        'path' => $file_name,
                    ];
                    TicketConversationAttachment::query()->create($conv_attachment_data);
                }
            }
            $ticket->touch();
        }

        // update the status
        $ticket->status = strval($validatedData['status']);
        $ticket->role_id = $validatedData['role_id'];
        $ticket->save();

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->back();
    }

    public function destroy(Request $request, $ticket_id)
    {
        $ticket = Ticket::findOrFail($ticket_id);

        abort_if(!Application::isMyApplication($ticket->user->application_id), 403);

        $ticket->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }

    public function export(Request $request)
    {
        try {
            ExportDataToExcelJob::dispatch(
                TicketHistoryExport::class,
                get_class($this),
                'index',
                $request->all(),
                fileName: 'User Tickets History'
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
