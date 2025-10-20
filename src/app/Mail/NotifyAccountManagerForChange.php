<?php

namespace App\Mail;

use App\Models\AffiliateWebsite;
use App\Models\Country;
use App\Models\Currency;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NotifyAccountManagerForChange extends Mailable
{
    use Queueable;
    use SerializesModels;

    public $user;

    public $type;

    public $new_data;

    public $old_data;

    public $new_countries_withdraw;

    public $old_countries_withdraw;

    public $new_site_currency;

    public $old_site_currency;

    public $source;

    public function __construct($user, $type, $new_data, $old_data)
    {
        $this->user = $user->getUserHolderName();
        $this->type = $type;
        $this->old_data = $old_data;

        $this->source = source_host($user->application->getLeadSource());

        $this->metadata = [
            'source' => $this->source,
        ];

        $countries = Country::query()->pluck('country_code', 'id')->toArray();
        $currencies = Currency::query()->pluck('code', 'id')->toArray();
        $websites = AffiliateWebsite::query()->pluck('name', 'id')->toArray();

        if (array_key_exists('icon', $new_data)) {
            unset($new_data['icon']);
        }

        if ($type == 'Payment Gateways') {
            if (isset($new_data['countries_withdraw'])) {
                $old_countries_withdraw_names = [];
                $new_countries_withdraw_names = [];

                $new_countries_withdraw_ids = json_decode($new_data['countries_withdraw']);
                $old_countries_withdraw_ids = json_decode($old_data['countries_withdraw']);

                foreach ($new_countries_withdraw_ids ?? [] as $countries_withdraw_id) {
                    $n_value = null;
                    if (is_numeric($countries_withdraw_id) && array_key_exists($countries_withdraw_id, $countries)) {
                        $n_value = $countries[$countries_withdraw_id];
                    } elseif ($countries_withdraw_id == 'all') {
                        $n_value = $countries_withdraw_id;
                    }
                    $new_countries_withdraw_names[] = $n_value;
                }

                foreach ($old_countries_withdraw_ids ?? [] as $old_countries_withdraw_id) {
                    $o_value = null;
                    if (is_numeric($old_countries_withdraw_id) && array_key_exists($old_countries_withdraw_id, $countries)) {
                        $o_value = $countries[$old_countries_withdraw_id];
                    } elseif ($old_countries_withdraw_id == 'all') {
                        $o_value = $old_countries_withdraw_id;
                    }
                    $old_countries_withdraw_names[] = $o_value;
                }

                $new_data['countries_withdraw'] = $new_countries_withdraw_names;
                $old_data['countries_withdraw'] = $old_countries_withdraw_names;
            }

            if (isset($new_data['countries']) && ($new_data['countries'] != 'null')) {
                $old_countries_names = [];
                $new_countries_names = [];
                $new_countries_ids = json_decode($new_data['countries']);
                $old_countries_ids = json_decode($old_data['countries']);

                foreach ($new_countries_ids ?? [] as $new_countries_id) {
                    $n_value = null;
                    if (is_numeric($new_countries_id) && array_key_exists($new_countries_id, $countries)) {
                        $n_value = $countries[$new_countries_id];
                    } elseif ($new_countries_id == 'all') {
                        $n_value = $new_countries_id;
                    }
                    $new_countries_names[] = $n_value;
                }

                foreach ($old_countries_ids ?? [] as $old_countries_id) {
                    $o_value = null;
                    if (is_numeric($old_countries_id) && array_key_exists($old_countries_id, $countries)) {
                        $o_value = $countries[$old_countries_id];
                    } elseif ($old_countries_id == 'all') {
                        $o_value = $old_countries_id;
                    }
                    $old_countries_names[] = $o_value;
                }

                $new_data['countries'] = $new_countries_names;
                $old_data['countries'] = $old_countries_names;
            }

            if (isset($new_data['currencies']) && ($new_data['currencies'] != 'null')) {
                $old_currencies_names = [];
                $new_currencies_names = [];
                $new_currencies_ids = json_decode($new_data['currencies']);
                $old_currencies_ids = json_decode($old_data['currencies']);

                foreach ($new_currencies_ids ?? [] as $new_currencies_id) {
                    $n_value = null;
                    if (is_numeric($new_currencies_id) && array_key_exists($new_currencies_id, $countries)) {
                        $n_value = $countries[$new_currencies_id];
                    } elseif ($new_currencies_id == 'all') {
                        $n_value = $new_currencies_id;
                    }
                    $new_currencies_names[] = $n_value;
                }

                foreach ($old_currencies_ids ?? [] as $old_currencies_id) {
                    $o_value = null;
                    if (is_numeric($old_currencies_id) && array_key_exists($old_currencies_id, $countries)) {
                        $o_value = $countries[$old_currencies_id];
                    }
                    $old_currencies_names[] = $o_value;
                }

                $new_data['currencies'] = $new_currencies_names;
                $old_data['currencies'] = $old_currencies_names;
            }

            if (isset($new_data['websites']) && ($new_data['websites'] != 'null')) {
                $old_websites_names = [];
                $new_websites_names = [];
                $new_websites_ids = json_decode($new_data['websites']);
                $old_websites_ids = json_decode($old_data['websites']);

                foreach ($new_websites_ids ?? [] as $new_websites_id) {
                    $n_value = null;
                    if (is_numeric($new_websites_id) && array_key_exists($new_websites_id, $websites)) {
                        $n_value = $websites[$new_websites_id];
                        $new_websites_names[] = $n_value;
                    }
                }

                foreach ($old_websites_ids ?? [] as $old_websites_id) {
                    $o_value = null;
                    if (is_numeric($old_websites_id) && array_key_exists($old_websites_id, $websites)) {
                        $o_value = $websites[$old_websites_id];
                        $old_websites_names[] = $o_value;
                    }
                }
                $new_data['websites'] = $new_websites_names;
                $old_data['websites'] = $old_websites_names;
            }
        } elseif ($type == 'Site Banking Detail') {
            if (isset($new_data['currency_id'])) {
                if (array_key_exists($new_data['currency_id'], $currencies)) {
                    $new_data['currency_id'] = $currencies[$new_data['currency_id']];
                    $old_data['currency_id'] = $currencies[$old_data['currency_id']];
                }
            }

            if (array_key_exists('websites', $new_data)) {
                $old_websites_names = [];
                $new_websites_names = [];
                $new_websites_ids = json_decode($new_data['websites']);
                $old_websites_ids = $old_data['websites'] ?? [];

                foreach ($new_websites_ids ?? [] as $new_websites_id) {
                    if (is_numeric($new_websites_id) && array_key_exists($new_websites_id, $websites)) {
                        $n_value = $websites[$new_websites_id];
                        $new_websites_names[] = $n_value;
                    }
                }

                foreach ($old_websites_ids as $old_websites_id) {
                    if (is_numeric($old_websites_id) && array_key_exists($old_websites_id, $websites)) {
                        $o_value = $websites[$old_websites_id];
                        $old_websites_names[] = $o_value;
                    }
                }

                $new_data['websites'] = $new_websites_names;
                $old_data['websites'] = $old_websites_names;
            }

            if (array_key_exists('countries', $new_data)) {
                $old_countries_names = [];
                $new_countries_names = [];
                $new_countries_ids = json_decode($new_data['countries']);
                $old_countries_ids = $old_data['countries'];

                foreach ($new_countries_ids ?? [] as $new_countries_id) {
                    $n_value = null;
                    if (is_numeric($new_countries_id) && array_key_exists($new_countries_id, $countries)) {
                        $n_value = $countries[$new_countries_id];
                    } elseif ($new_countries_id == 'all') {
                        $n_value = $new_countries_id;
                    }
                    $new_countries_names[] = $n_value;
                }

                foreach ($old_countries_ids ?? [] as $old_countries_id) {
                    $o_value = null;
                    if (is_numeric($old_countries_id) && array_key_exists($old_countries_id, $countries)) {
                        $o_value = $countries[$old_countries_id];
                    } elseif ($old_countries_id == 'all') {
                        $o_value = $old_countries_id;
                    }
                    $old_countries_names[] = $o_value;
                }
                $new_data['countries'] = $new_countries_names;
                $old_data['countries'] = $old_countries_names;
            }
        }

        $this->old_data = $old_data;
        $this->new_data = $new_data;
    }

    public function build()
    {
        return $this->view('emails.notifications.notify_account_manager_for_changes');
    }
}
