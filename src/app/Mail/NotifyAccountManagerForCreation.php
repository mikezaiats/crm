<?php

namespace App\Mail;

use App\Models\AffiliateWebsite;
use App\Models\Country;
use App\Models\Currency;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NotifyAccountManagerForCreation extends Mailable
{
    use Queueable;
    use SerializesModels;

    public $user;

    public $type;

    public $object;

    public $countries_withdraw;

    public $payment_currencies;

    public $payment_websites;

    public $payment_countries;

    public $site_websites;

    public $site_countries;

    public $site_currency;

    public $source;

    public function __construct($user, $type, $object)
    {
        $this->user = $user->getUserHolderName();
        $this->type = $type;

        $this->source = source_host($user->application->getLeadSource());

        $this->metadata = [
            'source' => $this->source,
        ];

        $countries = Country::query()->pluck('country_code', 'id')->toArray();
        $currencies = Currency::query()->pluck('code', 'id')->toArray();
        $websites = AffiliateWebsite::query()->pluck('name', 'id')->toArray();

        if (array_key_exists('icon', $object)) {
            unset($object['icon']);
        }

        if ($type == 'Payment Gateways') {
            if (isset($object['countries_withdraw']) && ($object['countries_withdraw'] != 'null')) {
                $countries_withdraw = [];
                $countries_withdraw_ids = json_decode($object['countries_withdraw']);
                foreach ($countries_withdraw_ids as $countries_withdraw_id) {
                    if (array_intersect(json_decode($object['countries_withdraw']), array_keys($countries))) {
                        $countries_withdraw[] = $countries[$countries_withdraw_id];
                    }
                }
                $object['countries_withdraw'] = $countries_withdraw;
            }

            if ($object['currencies'] && ($object['currencies'] != 'null')) {
                $payment_currencies = [];
                $currencies_id = json_decode($object['currencies']);
                foreach ($currencies_id as $currency_id) {
                    if (array_intersect(json_decode($object['currencies']), array_keys($currencies))) {
                        $payment_currencies[] = $currencies[$currency_id];
                    }
                }
                $object['currencies'] = $payment_currencies;
            }

            if (isset($object['websites']) && ($object['websites'] != 'null')) {
                $payment_websites = [];
                $payment_websites_id = json_decode($object['websites']);
                foreach ($payment_websites_id as $website_id) {
                    if (array_intersect(json_decode($object['websites']), array_keys($websites))) {
                        $payment_websites[] = $websites[$website_id];
                    }
                }

                $object['websites'] = $websites;
            }

            if (isset($object['countries']) && ($object['countries'] != 'null')) {
                $payment_countries = [];
                $payment_countries_id = json_decode($object['countries']);
                foreach ($payment_countries_id as $country_id) {
                    if (array_intersect(json_decode($object['countries']), array_keys($countries))) {
                        $payment_countries[] = $countries[$country_id];
                    }
                }
                $object['countries'] = $payment_countries;
            }
        } elseif ($type == 'Site Banking Detail') {
            if ($object['currency_id']) {
                $object['currency_id'] = $currencies[$object['currency_id']];
            }

            if (isset($object['websites']) && ($object['websites'] != 'null')) {
                $site_websites = [];
                $site_websites_id = $object['websites'];
                foreach ($site_websites_id as $website_id) {
                    if (array_intersect($object['websites'], array_keys($websites))) {
                        $site_websites[] = $websites[$website_id];
                    }
                }
                $object['websites'] = $site_websites;
            }

            if (isset($object['countries']) && ($object['countries'] != 'null')) {
                $site_countries = [];
                $site_countries_id = $object['countries'];
                foreach ($site_countries_id as $country_id) {
                    if (array_intersect($object['countries'], array_keys($countries))) {
                        $site_countries[] = $countries[$country_id];
                    }
                }
                $object['countries'] = $site_countries;
            }
        }
        $this->object = $object;
    }

    public function build()
    {
        return $this->view('emails.notifications.notify_account_manager_for_creation');
    }
}
