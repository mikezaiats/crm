<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Mail\LeadAssign;
use App\Mail\NotifyNewCampaignLead;
use App\Mail\NotifyWebinarOnRegister;
use App\Models\AffiliateWebsite;
use App\Models\AppRelationCountryAssign;
use App\Models\Campaign;
use App\Models\CampaignView;
use App\Models\Role;
use App\Models\User;
use App\Models\Webinar;
use App\Models\WebinarGuestUser;
use App\Models\WebinarUser;
use Exception;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class CampaignController extends Controller
{
    private $siteUrl;

    public function __construct()
    {
        $this->siteUrl = 'www.ingotbrokers.com';
        if (is_local_env()) {
            $this->siteUrl .= '.local';
        }
    }

    public function getByName(Request $request)
    {
        $name = $request->query('name');
        $with = $request->query('with') ?? [];
        $where = $request->query('where') ?? [];
        $host = $request->host();

        $affiliateWebsite = AffiliateWebsite::query()
            ->where('name', $host)
            ->first();

        $campaign = Campaign::query()
            ->where('name', $name)
            ->where($where)
            ->whereNotNull('websites')
            ->with($with)
            ->where(function (Builder $query) use ($affiliateWebsite) {
                $query->whereJsonContains('websites', (string) $affiliateWebsite?->id)
                    ->orWhereJsonContains('websites', $affiliateWebsite?->id);
            })
            ->first();

        $response = [
            'success' => true,
            'message' => 'success',
            'data' => $campaign,
            'host' => $host,
        ];

        return response()->json($response);
    }

    public function addCampaignView(Request $request, Campaign $campaign)
    {
        $ip = $request->ip;
        $referral_id = $request->referral_id;
        $referral_value = $request->referral_value;
        $extention = $request->extention;

        $cam = CampaignView::firstOrNew([
            'ip' => $ip,
            'campaign_id' => $campaign->id,
            'referral_id' => $referral_id,
            'referral_value' => $referral_value,
            'extention' => $extention,
        ]);

        $cam->count++;
        $cam->save();

        $response = [
            'success' => true,
            'message' => 'success',
            'data' => $cam,
        ];

        return response()->json($response);
    }

    public function notifyNewCampaignLead(Request $request)
    {
        $notificationEmail = Role::query()->where('name', 'marketing')->pluck('department_email')->first();
        if ($notificationEmail) {
            Mail::to($notificationEmail)->send(new NotifyNewCampaignLead($request));
        }

        $response = [
            'success' => true,
            'message' => 'success',
        ];

        return response()->json($response);
    }

    public function createWebinarsUser(Request $request)
    {
        $user_email = $request->get('email');
        $webinar_ids = $request->get('webinars') ?? [];
        $first_name = $request->get('first_name');
        $last_name = $request->get('last_name');
        $mobile = $request->get('mobile');
        $country_id = $request->get('country_id');
        $source = $request->get('source');
        $locale = $request->get('lang');
        $host = $request->get('host') ?? AffiliateWebsite::getDefaultAffiliateWebsiteName();

        try {
            $user_id = $guest_id = null;

            $webinars = Webinar::query()->whereIn('id', (array) $webinar_ids)->get();
            $webinars = Webinar::getTranslatedContent($webinars, $locale);

            // get registered user affiliate website id
            $affiliate_website = AffiliateWebsite::query()->where(function ($query) use ($host) {
                $query->where('name', $host)
                    ->orWhereJsonContains('aliases', $host);
            })->first();

            $affiliate_website_id = $affiliate_website->id;

            $entity_id = $affiliate_website->regulation_entity_id;

            // check if user already registered
            $user = User::query()->where('email', $user_email)->first();

            foreach ($webinars as $webinar) {
                if (!isset($webinar->limit) || $webinar->webinar_users_count < $webinar->limit) {
                    if (!$user) {
                        $guest = WebinarGuestUser::query()->updateOrCreate([
                            'email' => $user_email,
                            'first_name' => $first_name,
                            'last_name' => $last_name,
                            'mobile' => $mobile,
                            'country_id' => $country_id,
                        ]);
                        $guest_id = $guest->id;
                    } else {
                        $user_id = $user->id;
                    }

                    WebinarUser::query()->updateOrCreate([
                        'webinar_id' => $webinar->id,
                        'guest_id' => $guest_id,
                        'user_id' => $user_id,
                        'source' => $source,
                        'affiliate_website_id' => $affiliate_website_id,
                    ]);

                    // if email not registered before and the guest not assign to account manager than we assign to account manager
                    if (!$user && $guest_id && !$guest->account_manager) {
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
                                $guest->account_manager = $nextUserAssigned;
                                $guest->save();
                                $manager_email = User::query()->where('application_id', $nextUserAssigned)->value('email');
                                $user = User::query()->where('application_id', $nextUserAssigned)->first();
                                Mail::to($manager_email)->locale('en')->send(new LeadAssign($user, $first_name, $last_name, $user_email, 'en'));
                            }
                        }
                    }
                }
            }

            Mail::to($user_email)->locale($locale)->send(new NotifyWebinarOnRegister($webinars, $first_name, $host, $locale));

            $response = [
                'success' => true,
                'message' => 'success',
                'data' => [
                    'message' => 'success',
                ],

            ];
        } catch (Exception $e) {
            $response = [
                'success' => false,
                'message' => $e->getMessage(),
                'data' => [
                    'message' => 'failed',
                ],
            ];
        }

        return response()->json($response);
    }
}
