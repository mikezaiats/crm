<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\MailHelper;
use App\Http\Controllers\Controller;
use App\Models\IbOffer;
use App\Models\Order;
use App\Models\OrderType;
use App\Models\PartnershipLead;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PartnershipLeadController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request)
    {
        $user = $this->user;

        $partnership_leads = PartnershipLead::query();

        $partnership_leads->whereHas('user', function ($u) {
            $u->whereHas('application', function ($a) {
                $a->userApplications();
            });
        });

        if ($request->has('status')) {
            $partnership_leads->status($request->get('status'));
        }

        if ($request->has('name')) {
            $name_selected = $request->get('name');
            $partnership_leads->whereHas('user', function ($u) use ($name_selected) {
                $u->name($name_selected);
            });
        }

        if ($request->has('email')) {
            $email_selected = $request->get('email');
            $partnership_leads->whereHas('user', function ($e) use ($email_selected) {
                $e->email($email_selected);
            });
        }

        if ($request->has('phone')) {
            $phone_selected = $request->get('phone');
            $partnership_leads->whereHas('user', function ($e) use ($phone_selected) {
                $e->phone($phone_selected);
            });
        }

        $partnership_leads = $partnership_leads->latest('id')->with([
            'user.application.appType',
            'user.application.appRelation.followerApplication.user',
        ])->paginate();

        $display_account_manager = false;
        if (!in_array($user->role->name, Role::$account_manager_roles)) {
            $display_account_manager = true;
        }

        return view('templates.crm.admin.partnership_lead.index', compact(
            'partnership_leads',
            'request',
            'display_account_manager'
        ));
    }

    public function create()
    {
        abort(404);
    }

    public function store(Request $request)
    {
        abort(404);
    }

    public function show($id)
    {
        $partnership_lead = PartnershipLead::with(['user'])->findOrFail($id);

        $readonly = null;
        if (!$this->user->can('edit-partnership_lead') || $partnership_lead->status != '0') {
            $readonly = 'disabled';
        }

        return $this->edit($partnership_lead, $readonly);
    }

    public function edit(PartnershipLead $partnership_lead, $readonly = null)
    {
        $comments = $partnership_lead->comments();

        return view('templates.crm.admin.partnership_lead.edit', compact('partnership_lead', 'readonly', 'comments'));
    }

    public function update(Request $request, $id)
    {
        $partnership_lead = PartnershipLead::findOrFail($id);

        $statuses = PartnershipLead::$statuses;

        $status = $request->get('status');

        $this->validate(request(), [
            'status' => 'required|in:'.implode(',', (array) array_keys($statuses)),
            'offer' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|'.Rule::requiredIf(
                $status == 1 && !$partnership_lead->attachment
            ),
        ]);

        $file_name = null;

        if ($request->hasFile('offer')) {
            $file = $request->file('offer');
            $file_name = file_upload('/storage/ib-offers', $file);
            $partnership_lead['attachment'] = $file_name;
        }

        $partnership_lead->status = $status;
        $partnership_lead->save();
        // create order & send a notification
        if ($status == '1') {
            if ($file_name) {
                IbOffer::query()->create([
                    'application_id' => $partnership_lead->user->application_id,
                    'mt_account_id' => null,
                    'offer_document' => $file_name,
                    'accounts_limit' => IbOffer::$max_limit,
                ]);
            }

            $role_id = Role::assigneeBasedWorkflow('order', 'join_partnership_program', $partnership_lead->user->application->affiliate_website_id);

            $extra_data['offer'] = $partnership_lead->attachment;

            $order = Order::query()->create([
                'user_id' => $partnership_lead->user_id,
                'application_id' => $partnership_lead->user->application_id,
                'role_id' => $role_id->id,
                'order_type_id' => OrderType::query()->where('key', 'join_partnership_program')->value('id'),
                'status' => Order::STATUS_PENDING,
                'extra_data' => $extra_data,
                'executed_by' => auth()->user()?->id,
                'ip_address' => ip_address(),
            ]);

            MailHelper::sendOrderNotification($order);
        }

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->route('partnership-leads.index');
    }

    public function destroy(Request $request, $id)
    {
        $partnership_lead = PartnershipLead::findOrFail($id);
        $partnership_lead->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }
}
