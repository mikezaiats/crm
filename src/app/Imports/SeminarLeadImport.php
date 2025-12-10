<?php

namespace App\Imports;

use App\Mail\LeadAssign;
use App\Models\AffiliateWebsite;
use App\Models\AppRelationCountryAssign;
use App\Models\Country;
use App\Models\Seminar;
use App\Models\SeminarUser;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class SeminarLeadImport implements ToModel, WithHeadingRow, WithValidation
{
    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        $seminar_id = Seminar::query()->where('name', $row['seminar_name'])->value('id');

        $country_id = Country::query()->where('name', $row['country'])->value('id');

        $affiliate_website = AffiliateWebsite::query()->where('site_name', $row['affiliate_website'])->first();

        $affiliate_website_id = $affiliate_website->id;

        $entity_id = $affiliate_website->regulation_entity_id;

        $new_lead = new SeminarUser([
            'seminar_id' => $seminar_id,
            'first_name' => $row['first_name'],
            'last_name' => $row['last_name'],
            'email' => $row['email'],
            'mobile' => $row['mobile'],
            'country_id' => $country_id,
            'affiliate_website_id' => $affiliate_website_id,
            'attend' => Seminar::$not_attended,
        ]);

        if ($entity_id || $country_id) {
            $appRelationCountry = AppRelationCountryAssign::query()
                ->when($country_id && $entity_id, function ($q) use ($country_id, $entity_id) {
                    $q->whereJsonContains('country_ids', (string) $country_id)
                    ->whereJsonContains('entities', $entity_id);
                })
                ->when($country_id && !$entity_id, function ($q) use ($country_id) {
                    $q->whereJsonContains('country_ids', (string) $country_id);
                })
                ->when($entity_id && !$country_id, function ($q) use ($entity_id) {
                    $q->whereJsonContains('entities', $entity_id);
                })
                ->whereNotNull('application_ids')
                ->where('application_ids', '!=', '[]')
                ->where('application_ids', '!=', '')
                ->pluck('application_ids')
                ->first();

            if ($appRelationCountry) {
                $lastUserAssigned = SeminarUser::query()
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
                    $new_lead->account_manager = $nextUserAssigned;
                    $new_lead->save();
                }
            }
        }

        return $new_lead;
    }

    public function rules(): array
    {
        return [
            'seminar_name' => 'required|string|max:191|exists:seminars,name,deleted_at,NULL',
            'first_name' => 'required|string|max:191',
            'last_name' => 'required|string|max:191',
            'email' => 'required|max:191|email:rfc,spoof,filter',
            'mobile' => 'required|numeric',
            'country' => 'required|exists:countries,name,deleted_at,NULL',
            'affiliate_website' => 'required|exists:affiliate_websites,site_name,deleted_at,NULL',
        ];
    }

    public function customValidationMessages()
    {
        return [

        ];
    }
}
