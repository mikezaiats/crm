<?php

namespace App\Http\Components;

use App\Models\User;
use App\Models\Country;
use App\Models\Webinar;
use Livewire\Component;
use App\Models\WebinarUser;
use App\Models\AffiliateWebsite;
use App\Models\WebinarGuestUser;

class WebinarGuestRegister extends Component
{
    public $first_name;

    public $last_name;

    public $email;

    public $post_code;

    public $phone;

    public $country_id;

    public $countries;

    public $webinar_id;

    public $auth_employee_role;

    public $host;

    public $source;

    public function mount()
    {
        $this->host = request()->getHost();
        $this->source = implode('/', array_filter([request()->utm_source, request()->utm_term]));
        $this->countries = Country::getCountries();
    }

    public function render()
    {
        return view('components.webinar-guest-register');
    }

    public function submit()
    {
        $webinar = Webinar::query()->where('id', $this->webinar_id)->withCount('webinarUsers')->first();
        $affiliate_website = AffiliateWebsite::query()->where(function ($query) {
            $query->where('name', $this->host)->orWhereJsonContains('aliases', $this->host);
        })->first();

        $this->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email:dns,rfc',
            'post_code' => 'required|numeric',
            'phone' => 'required|numeric',
            'country_id' => 'required|integer|exists:countries,id,deleted_at,NULL',
        ]);
        if (!isset($webinar->limit) || $webinar->webinar_users_count < $webinar->limit) {
            // if registered user + logged out
            $user = User::query()->where('email', $this->email)->first();

            if ($user) {
                WebinarUser::query()->create([
                    'webinar_id' => $this->webinar_id,
                    'user_id' => $user->id,
                    'affiliate_website_id' => $affiliate_website->id ?? null,
                    'source' => $this->source ?? null,
                ]);
                $this->resetExcept('countries', 'webinar_id');

                return back()->with('status', trans('content.registered_successfully'));
            } else {
                // check guest email
                $exist_guest = WebinarGuestUser::query()->where('email', $this->email)->first();
                if ($exist_guest) {
                    // check if guest register in webinar
                    $register_in_webinar = WebinarUser::query()->where('guest_id', $exist_guest->id)->where('webinar_id', $this->webinar_id)->exists();

                    if ($register_in_webinar) {
                        return back()->with('status', trans('content.email_registered_in_webinar'));
                    } else {
                        // if guest email exists but not registered in webinar
                        WebinarUser::query()->create([
                            'webinar_id' => $this->webinar_id,
                            'guest_id' => $exist_guest->id,
                            'affiliate_website_id' => $affiliate_website->id ?? null,
                            'source' => $this->source ?? null,
                        ]);
                        $this->resetExcept('countries', 'webinar_id');

                        return back()->with('status', trans('content.registered_successfully'));
                    }
                } else {
                    $guest = WebinarGuestUser::query()->create([
                        'first_name' => $this->first_name,
                        'last_name' => $this->last_name,
                        'email' => $this->email,
                        'mobile' => $this->post_code . '-' . $this->phone,
                        'country_id' => $this->country_id,
                    ]);

                    WebinarUser::query()->create([
                        'webinar_id' => $this->webinar_id,
                        'guest_id' => $guest->id,
                        'affiliate_website_id' => $affiliate_website->id ?? null,
                        'source' => $this->source ?? null,
                    ]);
                    $this->resetExcept('countries', 'webinar_id');

                    return back()->with('status', trans('content.registered_successfully'));
                }
            }
        } else {
            return back()->with('fail', trans('content.webinar_registered_failed'));
        }
    }
}
