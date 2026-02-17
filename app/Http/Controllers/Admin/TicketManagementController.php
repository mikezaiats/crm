<?php

namespace App\Http\Controllers\Admin;

use Exception;
use App\Models\Role;
use App\Models\User;
use App\Models\Ticket;
use App\Models\Comment;
use App\Models\PageView;
use App\Mail\OrderTicket;
use App\Models\TicketTag;
use App\Mail\AddNewTicket;
use App\Models\Application;
use App\Models\Transaction;
use Illuminate\Http\Request;
use App\Models\EmailTagSubType;
use App\Models\TicketConversation;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Mail;
use App\Models\ContactRequestSubject;
use App\Providers\AppServiceProvider;
use App\Mail\AddNewTicketConversation;
use App\Models\TicketConversationAttachment;
use App\Repositories\Interfaces\TicketTagRepositoryInterface;
use App\Repositories\Interfaces\RegulationEntityRepositoryInterface;
use App\Repositories\Interfaces\ContactRequestSubjectRepositoryInterface;

class TicketManagementController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request)
    {
        $user = $this->user;

        $statuses = Ticket::$statuses;

        $tickets = Ticket::query();

        $tickets->whereHas('user', function ($u) {
            $u->whereHas('application', function ($a) {
                $a->userApplications();
            });
        });

        $tickets->whereNotIn('status', ['1', '6']);

        if ($request->has('number')) {
            $number = $request->get('number');
            $tickets->where('number', $number);
        }

        $name_selected = $request->get('user_name');
        if (!empty($name_selected)) {
            $tickets->whereHas('user', function ($u) use ($name_selected) {
                $u->name($name_selected);
            });
        }

        if ($request->has('last_reply')) {
            $reply_by = $request->get('last_reply');
            $tickets->whereHas('latestTicketConversation', function ($t) use ($reply_by) {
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
            $tickets->whereHas('firstTicketConversation', function ($u) use ($first_reply_by_selected) {
                $u->whereHas('user', function ($s) use ($first_reply_by_selected) {
                    $s->name($first_reply_by_selected);
                });
            });
        }

        $regulation_entity_selected = $request->get('regulation_entity');
        if (!empty($regulation_entity_selected)) {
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

        $category_selected = $request->get('category');
        if ($category_selected != '' && isset($categories[$category_selected])) {
            $tickets->where('subject_id', $category_selected);
        }

        if (!in_array($user->role->name, Ticket::$following_roles)) {
            $tickets->whereHas('role', function ($r) use ($user) {
                $r->where('name', $user->role->name);
            });
        }

        if ($request->has('application_id')) {
            $application_id = $request->get('application_id');

            $tickets->whereHas('user', function ($u) use ($application_id) {
                $u->whereHas('application', function ($a) use ($application_id) {
                    $a->identifierId($application_id);
                });
            });
        }

        if ($request->has('status')) {
            $tickets->status($request->get('status'));
        }

        if ($request->has('tag')) {
            $tickets->tag($request->get('tag'));
        }

        $tickets = $tickets->with([
            'user.application.appType',
            'user.country.riskLevels',
            'user.application.affiliateWebsite.regulationEntity',
            'latestTicketConversation.user.application.appType',
            'firstAgentTicketConversation.user.application.appType',
            'lastViewer.user.application.appType',
        ])->withAggregate('role', 'display_name')
            ->withAggregate('subject', 'subject')
            ->withCount('ticketConversations')
            ->orderBy($request->sort_by ?? 'updated_at', $request->direction ?? 'DESC')
            ->paginate();

        $regulation_entities = resolve(RegulationEntityRepositoryInterface::class)->getAllActivePluckNameAndId();

        $ticket_tags = resolve(TicketTagRepositoryInterface::class)->getAll();

        $categories = resolve(ContactRequestSubjectRepositoryInterface::class)->getAllPluckSubjectAndId();

        return view('templates.crm.admin.ticket_managnment.index', compact(
            'tickets',
            'statuses',
            'regulation_entities',
            'request',
            'categories',
            'ticket_tags',
        ));
    }

    public function show($id)
    {
        $readonly = null;

        $ticket = Ticket::with([
            'user',
            'ticketConversations.user.role:id,name,display_name',
            'ticketConversations.ticketConversationAttachments',
            'ticketConversations.user.application.appType',
            'user.country:id,name',
            'user.userCitizenship:id,name',
            'userTicketTags',
        ])->findOrFail($id);

        PageView::createView($ticket);

        $auth_user = $this->user;

        $check_ticket_auth = $ticket->checkRoleAccess($auth_user);

        if (!$auth_user->can('edit-manage_ticket') || !$check_ticket_auth) {
            $readonly = 'disabled';
        }

        return $this->edit($ticket, $readonly);
    }

    public function edit(Ticket $ticket, $readonly = null)
    {
        if (request()->route()->getActionMethod() == 'edit') {
            return redirect()->route('manage-tickets.show', $ticket->id);
        }

        $auth_user = $this->user;

        $check_app_auth = Application::isMyApplication($ticket->user->application_id);
        $check_has_access = $ticket->checkRoleAccess() || in_array($auth_user->role->name, Ticket::$following_roles);
        if (!$check_app_auth && $check_has_access || $ticket->status == '1') {
            abort(403);
        }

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

        $ticket_tags = TicketTag::pluck('name', 'id')->toArray();

        $latest_transactions = Transaction::query()->where('application_id', $ticket->user->application_id)
            ->with(['reqCurrency', 'recCurrency', 'transactionType', 'paymentGateway'])
            ->latest('id')
            ->take(5)
            ->get();

        $latest_tickets = Ticket::query()->where('user_id', $ticket->user_id)
            ->where('id', '!=', $ticket->id)
            ->with(['subject'])
            ->latest('id')
            ->take(5)
            ->get();

        $client_roles = Role::$client_roles;

        return view('templates.crm.admin.ticket_managnment.edit', compact(
            'ticket',
            'statuses',
            'departments',
            'readonly',
            'comments',
            'latest_transactions',
            'latest_tickets',
            'client_roles',
            'ticket_tags',
            'old_tags',
        ));
    }

    public function update(Request $request, $id)
    {
        $ticket = Ticket::findOrFail($id);

        $auth_user = $this->user;

        $check_app_auth = Application::isMyApplication($ticket->user->application_id);
        $check_has_access = $ticket->checkRoleAccess() || in_array($auth_user->role->name, Ticket::$following_roles);
        if (!$check_app_auth && $check_has_access || $ticket->status == '1') {
            abort(403);
        }

        if ($request->has('accept') && $ticket->role_id == $request->role_id) {
            $ticket->status = '4';
            $ticket->save();

            $request->session()->flash('success', trans('content.updated_successfully'));

            return redirect(route('manage-tickets.show', $ticket->id));
        }

        $ticket_statuses = Ticket::$statuses;
        $rules = [
            'role_id' => 'required|exists:roles,id,deleted_at,NULL',
            'status' => 'required|in:' . implode(',', array_keys($ticket_statuses)),
            'comment' => ['nullable', 'required_if:role_id,' . $ticket->role_id, 'string', 'max:50000'],
            'attachment.*' => 'nullable|file|mimes:jpeg,bmp,png,pdf|max:8192',
            'key' => 'required',
        ];

        $custom_messages = [
            'required_if' => 'The :attribute field is required.',
        ];

        $validatedData = $this->validate(request(), $rules, $custom_messages);

        // update the ticket conversation
        if ($validatedData['comment']) {
            $conversation_data['description'] = $validatedData['comment'];
            $conversation_data['user_id'] = $auth_user->id;
            $conversation_data['ticket_id'] = $ticket->id;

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
        }

        $user = $ticket->user;

        if ($ticket->role_id != $request->role_id) {
            try {
                $notification_emails = Role::query()
                    ->where('id', $request->role_id)
                    ->whereNotNull('department_email')
                    ->pluck('department_email')
                    ->first();

                if ($notification_emails) {
                    Mail::to($notification_emails)->send(new OrderTicket($ticket));
                }
            } catch (Exception $e) {
                report_error(['table_name' => 'tickets'], $e);
            }
        }

        // update the status
        $ticket->status = strval($validatedData['status']);
        $ticket->role_id = $validatedData['role_id'];
        $ticket->touch();
        $ticket->save();

        if ($validatedData['comment']) {
            try {
                $user_locale = $user->language->abbreviation ?? 'en';
                Mail::to($user->email)->locale($user_locale)->send(new AddNewTicketConversation($user, $ticket, $validatedData['comment'], $user_locale));
            } catch (Exception $e) {
                report_error(['table_name' => 'tickets'], $e);
            }
        }

        $request->session()->flash('success', trans('content.updated_successfully'));

        if (in_array($ticket->status, ['1', '6'])) {
            return redirect()->route('manage-tickets.index');
        } else {
            return redirect()->back();
        }
    }

    public function create(Request $request)
    {
        $subjects = ContactRequestSubject::getTranslatedContent(ContactRequestSubject::query()->whereJsonContains('types', 'ticket')->get(), session('locale'))->toArray();
        usort($subjects, function ($item1, $item2) {
            return $item1['id'] <=> $item2['id'];
        });

        $users = Application::geActiveClientApplications()->get();

        $departments = Role::departmentsBasedWorkflow(
            category: 'ticket',
        );

        $referrer = AppServiceProvider::getRefererUrl($request);

        return view('templates.crm.admin.ticket_managnment.create', compact('subjects', 'users', 'departments', 'referrer'));
    }

    public function store(Request $request)
    {
        $user_ids = User::userRoleSettings()->whereHas('role', function ($r) {
            $r->whereIn('name', Role::$client_roles);
        })->pluck('id')->toArray();

        $ticket = $request->validate([
            'user_id' => 'required|in:' . implode(',', (array) $user_ids),
            'role_id' => 'required|exists:roles,id,deleted_at,NULL',
            'subject_id' => 'required|exists:contact_request_subjects,id,deleted_at,NULL',
            'description' => 'required|string|max:50000',
            'attachment' => 'nullable|file|mimes:jpeg,bmp,png|max:8192',
        ]);

        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $file_name = file_upload('/storage/tickets/', $file);
            $ticket['attachment'] = $file_name;
        }

        $ticket['number'] = time();
        $ticket['status'] = (string) array_search('pending', Ticket::$statuses);
        $new_ticket = Ticket::query()->create($ticket);

        $user = $new_ticket->user;

        // send an email to client
        $user_locale = $user->language->abbreviation ?? 'en';

        $ticket_category = ContactRequestSubject::getTranslatedContent(ContactRequestSubject::query()->where('id', $ticket['subject_id']), session('locale'))->pluck('subject')->first();

        try {
            Mail::to($user->email)->locale($user_locale)->send(new AddNewTicket($user, $ticket['number'], $ticket_category, $ticket['description'], $user_locale));
        } catch (Exception $e) {
            report_error(['table_name' => 'tickets'], $e);
        }

        $request->session()->flash('success', trans('content.ticket_created_successfully'));

        return $request->referrer ? redirect()->to($request->referrer) : redirect()->route('manage-tickets.index');
    }

    public function destroy(Request $request, $ticket_id)
    {
        $ticket = Ticket::findOrFail($ticket_id);

        $auth_user = $this->user;

        $check_app_auth = Application::isMyApplication($ticket->user->application_id);
        $check_has_access = $ticket->checkRoleAccess() || in_array($auth_user->role->name, Ticket::$following_roles);
        if (!$check_app_auth && $check_has_access) {
            abort(403);
        }

        $ticket->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }

    public function getEmailTicketSubject(Request $request)
    {
        $types = ContactRequestSubject::query()->pluck('subject', 'id')->toArray();
        $email_sub_order = EmailTagSubType::query()->where('email_tag_id', $request->email_id)->first();

        return response()->json(['types' => $types, 'email_sub_order' => $email_sub_order]);
    }
}
