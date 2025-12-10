<?php

namespace App\Imports;

use App\Mail\LeadAssign;
use App\Models\AffiliateWebsite;
use App\Models\AppRelationCountryAssign;
use App\Models\Country;
use App\Models\User;
use App\Models\Webinar;
use App\Models\WebinarGuestUser;
use App\Models\WebinarUser;
use Illuminate\Support\Facades\Mail;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class WebinarLeadImport implements ToModel, WithHeadingRow, WithValidation
{
    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        $country_id = Country::query()->where('name', $row['country'])->value('id');

        $affiliate_website_id = AffiliateWebsite::query()->where('site_name', $row['affiliate_website'])->value('id');

        $webinar_guest = WebinarGuestUser::query()->create([
            'first_name' => $row['first_name'],
            'last_name' => $row['last_name'],
            'email' => $row['email'],
            'mobile' => $row['mobile'],
            'country_id' => $country_id,
        ]);

        $webinarId = Webinar::query()->where('title', $row['webinar_name'])->value('id');

        $new_lead = new WebinarUser([
            'guest_id' => $webinar_guest->id,
            'webinar_id' => $webinarId,
            'affiliate_website_id' => $affiliate_website_id,
        ]);

        if ($affiliate_website_id || $country_id) {
            $appRelationCountry = AppRelationCountryAssign::query()
                ->when($country_id && $affiliate_website_id, function ($q) use ($country_id, $affiliate_website_id) {
                    $q->whereJsonContains('country_ids', (string) $country_id)
                    ->whereJsonContains('entities', $affiliate_website_id);
                })
                ->when($country_id && !$affiliate_website_id, function ($q) use ($country_id) {
                    $q->whereJsonContains('country_ids', (string) $country_id);
                })
                ->when($affiliate_website_id && !$country_id, function ($q) use ($affiliate_website_id) {
                    $q->whereJsonContains('entities', $affiliate_website_id);
                })
                ->whereNotNull('application_ids')
                ->where('application_ids', '!=', '[]')
                ->where('application_ids', '!=', '')
                ->pluck('application_ids')
                ->first();

            if ($appRelationCountry) {
                $lastUserAssigned = WebinarGuestUser::query()
                    ->whereIn('account_manager', (array) $appRelationCountry)
                    ->latest('id')
                    ->pluck('account_manager')
                    ->first();

                $keyLastUserAssignedIndex = array_search($lastUserAssigned, $appRelationCountry);
                if ($keyLastUserAssignedIndex == count($appRelationCountry) - 1) {
                    $keyLastUserAssignedIndex = 0;
                } else {
                    $keyLastUserAssignedIndex++;
                }
                $nextUserAssigned = $appRelationCountry[$keyLastUserAssignedIndex];

                if ($nextUserAssigned) {
                    $name = $row['first_name'] . ' ' . $row['last_name'];
                    $email = $row['email'];
                    $manager_email = User::query()->where('application_id', $nextUserAssigned)->value('email');
                    $user = User::query()->where('application_id', $nextUserAssigned)->first();
                    Mail::to($manager_email)->locale('en')->send(new LeadAssign($user, $name, null, $email, 'en'));
                    $webinar_guest->account_manager = $nextUserAssigned;
                    $webinar_guest->save();
                }
            }
        }

        return $new_lead;
    }

    public function rules(): array
    {
        return [
            'first_name' => 'required|string|max:191',
            'last_name' => 'required|string|max:191',
            'email' => 'required|max:191|email:rfc,spoof,filter',
            'mobile' => 'required|numeric',
            'country' => 'required|exists:countries,name,deleted_at,NULL',
            'webinar_name' => 'required|string|max:191|exists:webinars,title,deleted_at,NULL',
            'affiliate_website' => 'required|exists:affiliate_websites,site_name,deleted_at,NULL',
        ];
    }

    public function customValidationMessages()
    {
        return [

        ];
    }
}
