<?php

namespace App\Http\Controllers\Admin;

use Exception;
use App\Models\Role;
use App\Models\User;
use App\Models\Ticket;
use App\Mail\ReOpenTicket;
use App\Helpers\MailHelper;
use Illuminate\Http\Request;
use App\Mail\MemberCreateTicket;
use App\Models\TicketConversation;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;
use App\Models\ContactRequestSubject;
use App\Models\TicketConversationAttachment;
use App\Mail\MemberCreateTicketConversations;

class UserTicketsController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index()
    {
        $user = $this->user;

        $app_id = $this->user->application_id;

        $user_ids = User::query()->where('application_id', $app_id)->pluck('id')->toArray();

        $tickets = Ticket::query()
            ->whereIn('user_id', $user_ids)
            ->orderBy('created_at', 'desc')
            ->with([
                'ticketRate',
                'subject' => function ($query) {
                    $query->translated();
                }
            ])
            ->paginate();

        $statuses = Ticket::$statuses;

        return view('templates.crm.members.user-tickets', compact('tickets', 'statuses', 'user'));
    }

    public function create()
    {
        $user = $this->user;

        $max_ticket_number = Ticket::MAX_TICKETS_NUMBER;

        $tickets = Ticket::query()->where('user_id', $user->id)->where('status', '!=', '1')->count();

        $subjects = ContactRequestSubject::getTranslatedContent(ContactRequestSubject::query()->whereJsonContains('types', 'ticket')->get(), session('locale'))->toArray();

        return view('templates.crm.members.create-ticket', compact('subjects', 'user', 'tickets', 'max_ticket_number'));
    }

    public function show($ticket_id)
    {
        $user = $this->user;

        $user_ids = User::query()->where('application_id', $user->application_id)->pluck('id')->toArray();

        $ticket = Ticket::query()->where('id', $ticket_id)->whereIn('user_id', $user_ids)->with([
            'ticketConversations.user',
            'ticketConversations.ticketConversationAttachments'
        ])->first();
        if (empty($ticket)) {
            abort(404);
        }

        $ticket_rate = $ticket->ticketRate;

        $statuses = Ticket::$statuses;

        $ticket_cats = ContactRequestSubject::getTranslatedContent(ContactRequestSubject::all(), session('locale'))->pluck('subject', 'id')->toArray();

        return view('templates.crm.members.show-ticket', compact('ticket', 'statuses', 'user', 'ticket_cats', 'ticket_rate'));
    }

    public function destroy(Request $request, $ticket_id)
    {
        $user = $this->user;

        $application_id = $user->application_id;
        $user_ids = User::query()->where('application_id', $application_id)->pluck('id')->toArray();

        $ticket = Ticket::query()->where('id', $ticket_id)->whereIn('user_id', $user_ids);
        if ($ticket) {
            $ticket->delete();
            $request->session()->flash('success', 'The ticket has been deleted successfully');
        } else {
            $request->session()->flash('fail', 'You cannot delete this ticket');
        }
    }

    public function storeTicket(Request $request)
    {
        $user = $this->user;

        $lock = Cache::lock('user_ticket_creation_' . $user->id, 10);

        if (!$lock->get()) {
            $request->session()->flash('success', trans('content.ticket_creation_in_progress'));

            return back();
        }

        $validatedData = $request->validate([
            'subject_id' => 'required|exists:contact_request_subjects,id,deleted_at,NULL',
            'description' => 'required|string|max:10000',
            'attachment' => 'nullable|file|mimes:jpeg,jpg,bmp,png,pdf|max:8192',
        ]);

        $validatedData['number'] = time();
        $validatedData['user_id'] = $this->user->id;

        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');

            $file_name = file_upload('/storage/tickets/', $file);

            $validatedData['attachment'] = $file_name;
        }

        $role = Role::assigneeBasedWorkflow(
            category: 'ticket',
            affiliate_website_id: $user->application->affiliate_website_id,
        );
        $validatedData['role_id'] = $role->id;

        $ticket = Ticket::query()->create($validatedData);

        try {
            Mail::to($user->email)->send(new MemberCreateTicket($ticket));

            MailHelper::sendTicketNotification($ticket);
        } catch (Exception $e) {
            report_error(['table_name' => 'tickets'], $e);
        }

        $lock->release();

        $request->session()->flash('success', trans('content.ticket_created_successfully'));

        return redirect()->route('show-ticket', $ticket->id);
    }

    public function storeTicketConversation(Request $request, $ticket_id)
    {
        $ticket = Ticket::query()->where('id', $ticket_id)->where('user_id', $this->user->id)->firstOrFail();

        $rules = [
            'description' => 'max:10000|required_without:solved',
            'attachment.*' => 'nullable|file|mimes:jpeg,jpg,bmp,png,pdf|max:8192',
            'solved' => 'nullable|boolean',
        ];

        $validatedData = $this->validate(request(), $rules, [
            'description.required_without' => trans('validation.required'),
        ]);

        // update the ticket conversation
        if ($validatedData['description']) {
            $conversation_data['description'] = $validatedData['description'];
            $conversation_data['user_id'] = $this->user->id;
            $conversation_data['ticket_id'] = $ticket_id;
            $ticket_attachment = TicketConversation::query()->create($conversation_data);

            $attachments = $request->file('attachment');
            if ($attachments) {
                foreach ($attachments as $attachment) {
                    $file_name = file_upload('/storage/tickets/', $attachment);

                    $ticket_conv_attachment = [
                        'ticket_conversation_id' => $ticket_attachment->id,
                        'path' => $file_name,
                    ];

                    TicketConversationAttachment::query()->create($ticket_conv_attachment);
                }
            }
        }

        try {
            if ($request->has('solved')) {
                $ticket->status = Ticket::CLOSED_STATUS;
            } else {
                $locale = 'en';

                if (in_array($ticket->status, ['1', '6'])) {
                    $destinations = [];
                    $support_email = site_config('site_support_email');
                    if ($support_email) {
                        $destinations[] = $support_email;
                    }

                    // account manager
                    $user_app_id = $ticket->user->application_id;
                    $client_name = $ticket->user->full_name;
                    $ticket_id = $ticket->id;
                    $ticket_category = $ticket->subject->subject;

                    $account_manager = User::getAccountManager($user_app_id);
                    if ($account_manager) {
                        $account_manager_email = $account_manager->email;
                        $destinations[] = $account_manager_email;
                    }

                    $destinations = array_unique($destinations);
                    if (count($destinations)) {
                        Mail::to($destinations)
                            ->locale($locale)
                            ->send(new ReOpenTicket($ticket->number, $ticket->description, $client_name, $ticket_id, $ticket_category));
                    }

                    $ticket->status = '5';
                } else {
                    // send notification to department
                    $department = Role::query()->where('id', $ticket->role_id)->first();
                    if ($department && $department->department_email) {
                        Mail::to($department->department_email)->locale($locale)->send(new MemberCreateTicketConversations($ticket, $locale));
                    }
                }
            }
        } catch (Exception $e) {
            report_error(['table_name' => 'tickets'], $e);
        }

        $ticket->save();

        $request->session()->flash('success', trans('content.ticket_reply_created_successfully'));

        return redirect()->back();
    }

    public function rateTicket(Request $request, $ticket_id, $rate_id)
    {
        $user = auth()->user();

        $ticket = Ticket::query()->where('id', $ticket_id)->where('user_id', $user->id)->first();

        abort_if(!$ticket, 404);

        $is_rated = $ticket->ticketRate()->exists();
        if (!$is_rated) {
            $ticket->ticketRate()->create([
                'user_id' => $user->id,
                'rate' => $rate_id,
            ]);
            $request->session()->flash('success', trans('content.rated_successfully'));
        }

        return redirect()->route('show-ticket', $ticket_id);
    }
}
