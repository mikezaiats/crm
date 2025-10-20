<?php

namespace App\Mail;

use App\Models\Country;
use App\Models\Referral;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NotifyNewCampaignLead extends Mailable
{
    use Queueable;
    use SerializesModels;

    public $name;

    public $email;

    public $phone;

    public $campaign_name;

    public $city;

    public $referral;

    public $referral_value;

    public $country;

    public $lang;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($request, $lang = 'en')
    {
        $this->subject = trans('emails.ingot_campaign').' | '.$this->campaign_name;
        $this->lang = $lang;

        $this->name = $request->first_name.' '.$request->last_name ?? '';
        $this->email = $request->email;
        $this->phone = $request->phone;
        $this->campaign_name = $request->campaign_name;
        $this->city = $request->city;
        $this->referral_value = $request->referral_value;
        $this->referral = Referral::query()->where('id', $request->referral)->pluck('name')->first();
        $this->country = Country::query()->where('id', $request->country_id)->pluck('name')->first();
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('emails.notifications.new_campaign_lead');
    }
}
