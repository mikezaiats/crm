<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\BulkSMSRequest;
use App\Jobs\SendBulkSMS;

class BulkSMSController extends Controller
{
    public function index()
    {
        return view('templates.crm.admin.sms.index');
    }

    public function sendSMS(BulkSMSRequest $request)
    {
        # dispatch the job to send the sms
        $this->dispatch(new SendBulkSMS($request->validated()));

        activity()
            ->inLog('SMS Notifier')
            ->causedBy(auth()->user())
            ->performedOn(auth()->user())
            ->withProperties([
                'attributes' => $request->validated(),
            ])
            ->log('Sent SMS Notifier');

        return redirect()->back()->with('success', 'SMS sent successfully');
    }
}
