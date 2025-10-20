<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactReminder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ContactReminderController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        abort(404);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        abort(404);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        abort(404);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\ContactReminder  $contactReminder
     * @return \Illuminate\Http\Response
     */
    public function show(ContactReminder $contactReminder)
    {
        abort(404);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\ContactReminder  $contactReminder
     * @return \Illuminate\Http\Response
     */
    public function edit(ContactReminder $contactReminder)
    {
        abort(404);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\ContactReminder  $contactReminder
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, ContactReminder $contactReminder)
    {
        abort(404);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\ContactReminder  $contactReminder
     * @return \Illuminate\Http\Response
     */
    public function destroy(ContactReminder $contactReminder)
    {
        abort(404);
    }

    public function getReminderDetails(Request $request)
    {
        $model_id = $request->get('model_id');
        $model = $request->get('model');

        $reminder_details = ContactReminder::select(
            'admin_application_id',
            DB::raw('DATE_FORMAT(contact_time,"%Y-%m-%d %H:%i") as contact_time'),
            'notes',
            'model',
            'model_id',
            'recipient_application_id'
        )->where([
            'model_id' => $model_id,
            'model' => $model,
        ])->where(function ($q) {
            $q->where([
                'admin_application_id' => $this->user->application_id,
                'recipient_application_id' => null,
            ])->orWhere([
                'recipient_application_id' => $this->user->application_id,
            ]);
        })
            ->where('contact_time', '>=', date('Y-m-d H:i', strtotime('now')))->first();

        $reminder_details = $reminder_details ? $reminder_details->toArray() : [];
        $recipients = ContactReminder::getRecipient($model, $model_id);
        $reminder_details['recipients'] = $recipients;

        return response(['reminder_details' => $reminder_details]);
    }

    public function getOthersReminderDetails(Request $request)
    {
        $reminders = ContactReminder::select(
            'admin_application_id',
            DB::raw('DATE_FORMAT(contact_time,"%Y-%m-%d %H:%i") as contact_time'),
            'notes',
            'model',
            'model_id',
            'recipient_application_id'
        )
            ->where([
                'model' => $request->get('model'),
                'model_id' => $request->get('model_id'),
                'admin_application_id' => $this->user->application_id,
                'recipient_application_id' => $request->get('recipient_application_id'),
            ])->first();
        $reminders = $reminders ? $reminders->toArray() : [];

        return response(['reminder_details' => $reminders]);
    }

    public function fullCalender()
    {
        $view_data = $reminder_admin_name = $reminder_contact_names = $reminder_contact_urls = [];

        $reminders = ContactReminder::query()
            ->where(function ($c) {
                $c->whereHas('adminApplication', function ($a) {
                    $a->userApplications();
                })->orWhereHas('recipientApplication', function ($r) {
                    $r->userApplications();
                });
            })
          ->with([
              'adminApplication.mainUser',
          ])
          ->latest()
          ->limit(1000)
          ->get();

        foreach ($reminders as $reminder) {
            $reminder_admin_name[$reminder->id] = $reminder->getAdminName();
            $reminder_contact_names[$reminder->id] = $reminder->getContactName();
            $reminder_contact_urls[$reminder->id] = $reminder->getContactUrl();
        }

        $view_data['reminder_admin_name'] = $reminder_admin_name;
        $view_data['reminder_contact_names'] = $reminder_contact_names;
        $view_data['reminder_contact_urls'] = $reminder_contact_urls;
        $view_data['reminders'] = $reminders;

        return view('templates.crm.admin.contact_reminder.index', $view_data);
    }
}
