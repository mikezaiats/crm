<?php

namespace App\Http\Components;

use App\Helpers\ThirdPartyApis\MicrosoftGraph\OutlookMail\Content\HTML;
use App\Helpers\ThirdPartyApis\MicrosoftGraph\OutlookMail\MailSender;
use App\Models\Application;
use App\Models\AppOpportunityOption;
use App\Models\AppRelation;
use App\Models\AppType;
use App\Models\Comment;
use App\Models\ContactReminder;
use App\Models\MailTemplate;
use App\Models\OpportunityOption;
use App\Models\Role;
use App\Models\User;
use App\Services\ActionToClientLog;
use Exception;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class RecentlyAssignedApps extends Component
{
    use WithPagination;

    public $user;

    public $app_id;

    public $app_types;

    public $name;

    public $email;

    public $country;

    public $phone;

    public $from_date;

    public $to_date;

    public $mt_accounts;

    public $opportunity_status;

    public $referral;

    public $completed_application;

    public $has_deposited;

    public $has_not_deposited;

    public $has_withdrawal;

    public $has_not_withdrawal;

    public $has_demo;

    public $has_not_demo;

    public $has_trading_account;

    public $has_not_real;

    public $has_mam_pamm;

    public $min_deposit_amount;

    public $max_deposit_amount;

    public $min_withdraw_amount;

    public $max_withdraw_amount;

    public $closed_transaction;

    public $lastComment;

    public $opportunityOptions;

    public $comment;

    public $model_id;

    public $reminder_model_id;

    public $contact_time;

    public $notes;

    public $user_id;

    public $email_text;

    public $email_title;

    public $emailTemplates = [];

    public $email_template_id;

    public $templates_types;

    public $show_retention_manager;

    public function mount()
    {
        $this->user = auth()->user();
        $this->app_types = AppType::query()->whereIn('name', ['individual', 'joint', 'corporate', 'demo', 'agent'])->pluck('display_name', 'id')->toArray();

        if (in_array($this->user->role->name, Role::$acquisition_roles)) {
            $this->show_retention_manager = true;
        }

        $opportunityOptions = OpportunityOption::getOpportunityOptions();
        $opportunityOptions['not_contacted'] = trans('content.not_contacted');
        $this->opportunityOptions = $opportunityOptions;

        $this->emailTemplates = $this->user->getAvailableMailTemplates();
    }

    public function render()
    {
        $applications = $this->requestBuilder()->paginate();

        return view('components.recently-assigned-apps', compact('applications'));
    }

    public function showAppComment($appId)
    {
        $comments = false;
        $lastComments = Comment::query()->where(['model_type' => Application::class, 'model_id' => $appId])->with(['commenter'])->latest('id')->take(2)->get();
        if ($lastComments) {
            $comments = $lastComments;
        }

        $this->model_id = $appId;
        $this->lastComment = $comments;
    }

    public function addAppComment()
    {
        $validatedDate = $this->validate([
            'model_id' => 'required|numeric',
            'comment' => 'required|string|max:1000',
        ]);
        $validatedDate['model_type'] = Application::class;
        $validatedDate['admin_user_id'] = $this->user->id;

        Comment::query()->create($validatedDate);

        $this->comment = null;
        $this->showAppComment($validatedDate['model_id']);
    }

    public function updateAppOpportunityOption($appId, $oppId)
    {
        AppOpportunityOption::updateOrCreate([
            'application_id' => $appId,
        ], [
            'opportunity_option_id' => $oppId,
        ]);
    }

    public function showAppReminder($appId)
    {
        $reminderDetails = ContactReminder::select(DB::raw('DATE_FORMAT(contact_time,"%Y-%m-%d %H:%i") as contact_time'), 'notes', 'model_id')->where([
            'model_id' => $appId, 'model' => 'Application',
        ])->where(function ($q) {
            $q->where([
                'admin_application_id' => $this->user->application_id,
            ]);
        })->where('contact_time', '>=', date('Y-m-d H:i', strtotime('now')))->first();

        if ($reminderDetails) {
            $this->contact_time = date('Y-m-d\TH:i:s', strtotime($reminderDetails->contact_time));
            $this->notes = $reminderDetails->notes;
        }

        $this->reminder_model_id = $appId;
    }

    public function showAppSendEmail($userId)
    {
        $this->user_id = $userId;
    }

    public function sendAppEmail(): void
    {
        $validData = $this->validate($this->mailRules());

        $userTo = User::findOrFail($this->user_id);

        $logData['userId'] = auth()->user()?->id;
        $logData['clientId'] = $userTo->id;
        $logData['model'] = MailTemplate::class;

        $userFrom = auth()->user();
        $source = $userTo->application?->affiliateWebsite?->name;

        if ($this->templates_types != 'other') {
            $template = MailTemplate::find($this->email_template_id);
            $validData['email_title'] = $template->title;
            $validData['email_text'] = $template->text;
            $logData['modelId'] = $template->id;
        } else {
            $logData['comment'] = 'without template';
        }

        $content = new HTML(render_view_as_html('emails.microsoft_graph_mail.sales_mail', [
            'user_name' => $userTo->getUserHolderName(),
            'content' => $validData['email_text'],
            'userFrom' => $userFrom,
            'source' => $source,
        ]));

        $mail = new MailSender(auth()->user()?->email, $userTo->email, $validData['email_title'], $content);

        try {
            if (!preg_match("/.*@ingotbrokers\.com/m", auth()->user()?->email)) {
                throw new Exception(code:400);
            }
            $mail->send();
            session()->flash('success', trans('content.email_has_been_sent'));
            (new ActionToClientLog())->createLog(...$logData);
            $this->dispatchBrowserEvent('closeModal');
        } catch (Exception | GuzzleException $e) {
            if (in_array((int) $e->getCode(), [400, 404])) {
                $this->addError('send-mail', trans('content.email_is_invalid_msg'));
            }
        }
    }

    public function addAppReminder()
    {
        $validatedDate = $this->validate([
            'reminder_model_id' => 'required|numeric',
            'contact_time' => 'required|date|after:1 hour',
            'notes' => 'nullable|string|max:500',
        ]);

        $model = 'Application';

        $reminder = ContactReminder::query()
            ->where([
                'model' => $model,
                'admin_application_id' => $this->user->application_id,
                'model_id' => $this->reminder_model_id,
                'recipient_application_id' => $this->reminder_model_id,
            ])
            ->where('contact_time', '>=', date('Y-m-d H:i', strtotime('now')))
            ->firstOrNew();

        $reminder->admin_application_id = $this->user->application_id;
        $reminder->recipient_application_id = $this->reminder_model_id;
        $reminder->model_id = $this->reminder_model_id;
        $reminder->model = $model;
        $reminder->contact_time = $validatedDate['contact_time'];
        $reminder->notes = $validatedDate['notes'];
        $reminder->save();

        $this->dispatchBrowserEvent('closeModal');

        $this->reminder_model_id = null;
        $this->contact_time = null;
        $this->notes = null;
    }

    public function updatedTemplatesTypes()
    {
        if ($this->templates_types == 'other') {
            $this->dispatchBrowserEvent('generateTextEditor');
        }
    }

    protected function mailRules(): array
    {
        return $this->templates_types == 'other' ? [
            'email_title' => ['required', 'max:255'],
            'email_text' => ['required', 'max:2000'],
        ] : [
            'email_template_id' => ['required', 'exists:mail_templates,id'],
        ];
    }

    private function requestBuilder()
    {
        $applications = AppRelation::query();

        $applications->where(function ($a) {
            $a->whereHas('childApplication', function ($query) {
                if (!empty($this->name)) {
                    $query->name($this->name);
                }

                if (!empty($this->app_id)) {
                    $query->identifierId($this->app_id);
                }

                if (!empty($this->email)) {
                    $query->email($this->email);
                }

                if (!empty($this->referral)) {
                    $query->where('referral_value_id', 'like', '%' . $this->referral . '%');
                }

                if (!empty($this->phone)) {
                    $query->phone($this->phone);
                }

                if (!empty($this->country)) {
                    $query->country($this->country);
                }

                if (!empty($this->mt_accounts)) {
                    $query->mtAccount($this->mt_accounts);
                }

                if (!empty($this->has_deposited)) {
                    $query->hasDeposit();
                } else {
                    $this->min_deposit_amount = null;
                    $this->max_deposit_amount = null;
                }

                if (!empty($this->has_not_deposited)) {
                    $query->hasNotDeposit();
                }

                if (!empty($this->has_withdrawal)) {
                    $query->hasWithdrawn();
                } else {
                    $this->min_withdraw_amount = null;
                    $this->max_withdraw_amount = null;
                }

                if (!empty($this->has_not_withdrawal)) {
                    $query->hasNotWithdrawn();
                }

                if (!empty($this->min_deposit_amount)) {
                    $query->depositFrom($this->min_deposit_amount);
                }

                if (!empty($this->max_deposit_amount)) {
                    $query->depositTo($this->max_deposit_amount);
                }

                if (!empty($this->min_withdraw_amount)) {
                    $query->withdrawFrom($this->min_withdraw_amount);
                }

                if (!empty($this->max_withdraw_amount)) {
                    $query->withdrawTo($this->max_withdraw_amount);
                }

                if (!empty($this->closed_transaction)) {
                    $query->WhereNotNull('closer_app_id');
                }

                if (!empty($this->has_demo)) {
                    $query->hasDemo();
                }

                if (!empty($this->has_not_demo)) {
                    $query->hasNotDemo();
                }

                if ($this->has_trading_account) {
                    $query->hasReal();
                }

                if (!empty($this->has_not_real)) {
                    $query->hasNotReal();
                }

                if (!empty($this->has_mam_pamm)) {
                    $query->hasMamPamm();
                }

                if (!empty($this->completed_application)) {
                    $query->completed();
                }

                $query->active();

                $opportunity_status_selected = trim($this->opportunity_status);
                if (!empty($opportunity_status_selected)) {
                    if ($opportunity_status_selected == 'not_contacted') {
                        $query->doesntHave('appOpportunityOption');
                    } else {
                        $query->whereHas('appOpportunityOption', function ($option) use ($opportunity_status_selected) {
                            $option->where('opportunity_option_id', $opportunity_status_selected);
                        });
                    }
                }
            });
        });

        $from_date_selected = trim($this->from_date);
        if (!empty($from_date_selected) && is_valid_date($from_date_selected)) {
            $applications->whereDate('created_at', '>=', $from_date_selected);
        }

        $to_date_selected = trim($this->to_date);
        if (!empty($to_date_selected) && is_valid_date($from_date_selected)) {
            $applications->whereDate('created_at', '<=', $to_date_selected);
        }

        $applications->where(function ($r) {
            $r->where('parent_app_id', $this->user->application_id)
                ->orWhere('closer_app_id', $this->user->application_id)
                ->orWhere('follower_app_id', $this->user->application_id);
        });

        return $applications->latest('updated_at')->with([
            'parentApplication.mainUser',
            'childApplication.referral',
            'childApplication.hasReminder',
            'childApplication.user.country',
            'childApplication.AppType',
            'childApplication.affiliateWebsite.affiliateWebsiteConfig',
            'childApplication.comments',
            'childApplication.mainUser.clientCalls',
            'childApplication.appOpportunityOption.opportunityOption',
            'followerApplication.mainUser',
            'closerApplication.mainUser',
        ]);
    }
}
