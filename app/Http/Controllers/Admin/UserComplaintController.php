<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\MailHelper;
use App\Http\Controllers\Controller;
use App\Mail\MemberCreateComplaint;
use App\Mail\MemberCreateComplaintConversations;
use App\Mail\MemberCreateComplaintJO;
use App\Mail\ReOpenComplaint;
use App\Models\AffiliateWebsite;
use App\Models\Complaint;
use App\Models\ComplaintConversationAttachment;
use App\Models\ComplaintConversations;
use App\Models\ContactRequestSubject;
use App\Models\Role;
use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class UserComplaintController extends Controller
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

        $complaints = Complaint::query()
            ->whereIn('user_id', $user_ids)
            ->orderBy('created_at', 'desc')
            ->with([
                'complaintRate',
                'subject' => function ($query) {
                    $query->translated();
                }
            ])
            ->paginate();

        $statuses = Complaint::$statuses;

        return view('templates.crm.members.user-complaint', compact('complaints', 'statuses', 'user'));
    }

    public function create()
    {
        $user = $this->user;

        $max_complaint_number = Complaint::MAX_COMPLAINTS_NUMBER;

        $complaints = Complaint::query()->where('user_id', $user->id)->where('status', '!=', '1')->count();

        $subjects = ContactRequestSubject::getTranslatedContent(ContactRequestSubject::query()->whereJsonContains('types', 'complaint')->get(), session('locale'))->toArray();

        return view('templates.crm.members.create-complaint', compact('subjects', 'user', 'complaints', 'max_complaint_number'));
    }

    public function show($complaint_id)
    {
        $user = $this->user;

        $user_ids = User::query()->where('application_id', $user->application_id)->pluck('id')->toArray();

        $complaint = Complaint::query()
            ->where('id', $complaint_id)
            ->whereIn('user_id', $user_ids)
            ->with(['complaintConversations.user', 'complaintConversations.complaintConversationAttachments'])
            ->first();

        if (empty($complaint)) {
            abort(404);
        }

        $complaint_rate = $complaint->complaintRate;

        $statuses = Complaint::$statuses;

        $complaint_cats = ContactRequestSubject::getTranslatedContent(ContactRequestSubject::all(), session('locale'))->pluck('subject', 'id')->toArray();

        return view('templates.crm.members.show-complaint', compact('complaint', 'statuses', 'user', 'complaint_cats', 'complaint_rate'));
    }

    public function destroy(Request $request, $complaint_id)
    {
        $user = $this->user;

        $application_id = $user->application_id;
        $user_ids = User::query()->where('application_id', $application_id)->pluck('id')->toArray();
        $complaint = Complaint::query()->where('id', $complaint_id)->whereIn('user_id', $user_ids);
        if ($complaint) {
            $complaint->delete();
            $request->session()->flash('success', 'The complaint has been deleted successfully');
        } else {
            $request->session()->flash('fail', 'You cannot delete this complaint');
        }
    }

    public function storeComplaint(Request $request)
    {
        $user = $this->user;

        $validatedData = $request->validate([
            'subject_id' => 'required|exists:contact_request_subjects,id,deleted_at,NULL',
            'description' => 'required|string|max:10000',
            'attachment' => 'nullable|file|mimes:jpeg,jpg,bmp,png,pdf|max:8192',
            'date_issue' => 'required|date|date_format:Y-m-d|before_or_equal:today',
        ]);

        $validatedData['number'] = time();

        $validatedData['user_id'] = $this->user->id;

        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $file_name = file_upload('/storage/complaints/', $file);
            $validatedData['attachment'] = $file_name;
        }

        $role = Role::assigneeBasedWorkflow(
            category: 'complaint',
            affiliate_website_id: $user->application->affiliate_website_id,
        );

        $validatedData['role_id'] = $role->id;

        $complaint = Complaint::query()->create($validatedData);

        try {
            $email = Mail::to($user->email);
            $host = request()->getHost();
            $affiliates = AffiliateWebsite::query()->where(function ($s) use ($host) {
                $s->where('name', $host)->orWhereJsonContains('aliases', $host);
            })->pluck('iso')->first();

            if ($affiliates == 'jo') {
                $email->send(new MemberCreateComplaintJO($complaint));
            } else {
                $email->send(new MemberCreateComplaint($complaint));
            }

            MailHelper::sendComplaintNotification($complaint);
        } catch (Exception $e) {
            report_error(['table_name' => 'complaints'], $e);
        }

        $request->session()->flash('success', trans('content.complaint_created_successfully'));

        return redirect()->route('show-complaint', $complaint->id);
    }

    public function storeComplaintConversation(Request $request, $complaint_id)
    {
        $complaint = Complaint::query()->where('id', $complaint_id)->where('user_id', $this->user->id)->firstOrFail();

        $rules = [
            'description' => 'max:10000|required_without:solved',
            'attachment.*' => 'nullable|file|mimes:jpeg,jpg,bmp,png,pdf|max:8192',
            'solved' => 'nullable|boolean',
        ];

        $validatedData = $this->validate(request(), $rules, [
            'description.required_without' => trans('validation.required'),
        ]);

        // update the complaint conversation
        if ($validatedData['description']) {
            $conversation_data['description'] = $validatedData['description'];
            $conversation_data['user_id'] = $this->user->id;
            $conversation_data['complaint_id'] = $complaint_id;
            $complaint_attachment = ComplaintConversations::query()->create($conversation_data);

            $attachments = $request->file('attachment');
            if ($attachments) {
                foreach ($attachments as $attachment) {
                    $file_name = file_upload('/storage/complaints/', $attachment);

                    $complaint_conv_attachment = [
                        'complaint_conversation_id' => $complaint_attachment->id,
                        'path' => $file_name,
                    ];

                    ComplaintConversationAttachment::query()->create($complaint_conv_attachment);
                }
            }
        }

        try {
            if ($request->has('solved')) {
                $complaint->status = Complaint::CLOSED_STATUS;
            } else {
                $locale = 'en';

                if (in_array($complaint->status, ['1', '6'])) {
                    $destinations = [];
                    $support_email = site_config('site_support_email');
                    if ($support_email) {
                        $destinations[] = $support_email;
                    }

                    // account manager
                    $user_app_id = $complaint->user->application_id;
                    $client_name = $complaint->user->full_name;
                    $complaint_id = $complaint->id;
                    $complaint_category = $complaint->subject->subject;

                    $account_manager = User::getAccountManager($user_app_id);
                    if ($account_manager) {
                        $account_manager_email = $account_manager->email;
                        $destinations[] = $account_manager_email;
                    }

                    $destinations = array_unique($destinations);
                    if (count($destinations)) {
                        Mail::to($destinations)
                            ->locale($locale)
                            ->send(new ReOpenComplaint($complaint->number, $complaint->description, $client_name, $complaint_id, $complaint_category));
                    }

                    $complaint->status = '5';
                } else {
                    // send notification to department
                    $department = Role::query()->where('id', $complaint->role_id)->first();
                    if ($department && $department->department_email) {
                        Mail::to($department->department_email)->locale($locale)->send(new MemberCreateComplaintConversations($complaint));
                    }
                }
            }
        } catch (Exception $e) {
            report_error(['table_name' => 'complaints'], $e);
        }

        $complaint->save();

        $request->session()->flash('success', trans('content.complaint_reply_created_successfully'));

        return redirect()->back();
    }

    public function rateComplaint(Request $request, $complaint_id)
    {
        $user = auth()->user();

        $complaint = Complaint::query()->where('id', $complaint_id)->where('user_id', $user->id)->first();

        abort_if(!$complaint, 404);

        $is_rated = $complaint->complaintRate()->exists();

        $rate_id = $request->rate_id;

        if (!$is_rated && $rate_id) {
            $complaint->complaintRate()->create([
                'user_id' => $user->id,
                'rate' => $rate_id,
                'notes' => $request->comment,
            ]);
        }

        $request->session()->flash('success', trans('content.rated_successfully'));

        return redirect()->route('show-complaint', $complaint_id);
    }
}
