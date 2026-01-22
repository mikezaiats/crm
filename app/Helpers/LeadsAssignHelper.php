<?php

namespace App\Helpers;

use App\Models\Application;
use App\Models\ApplicationUtmData;
use App\Models\AppRelation;
use App\Models\AppRelationCountryAssign;
use App\Models\CampaignLead;
use App\Models\Referral;
use App\Models\Role;
use App\Models\User;

class LeadsAssignHelper
{
    public static function assignAcquisitionAndRetention($referral_value, $app_data, $user): void
    {
        if (!$user) {
            return;
        }

        $closer_app_id = $parent_app_id = $follower_app_id = null;

        $app = $user->application;
        $client_county = $user->country_id ?? null;
        $client_citizenship = $user->citizenship_id ?? null;
        $entity = $app->affiliateWebsite?->regulation_entity_id;
        $lang = $user->pref_lang;
        $app_type_id = $app->app_type_id;
        $lead_source = $app->referral_id;

        // decrypt referral value
        $referral_data = IngotHelper::detectReferralSource($referral_value, request()->get('source'));

        // flag the campaign lead as registered user
        $lead = CampaignLead::query();
        if ($referral_data && array_key_exists('lead_id', $referral_data)) {
            $lead->where('id', $referral_data['lead_id']);
        } else {
            $lead->where('email', $user->email);
        }
        $lead = $lead->first();

        if ($lead && !$lead->user_id) {
            $lead->update([
                'user_id' => $user->id,
                'status' => CampaignLead::STATUS_DEAL_CLOSED,
            ]);

            $appUtmData = $user->application->applicationUtmData;
            if (!$appUtmData && $lead->utm_data) {
                ApplicationUtmData::query()->create([
                    'application_id' => $user->application_id,
                    'utm_data' => $lead->utm_data,
                ]);
            }
        }

        // if the lead has parent_app_id
        if ($referral_data && array_key_exists('parent_app_id', $referral_data)) {
            $referral_type = $referral_data['referral_type'];

            // if the referral is agent/referral
            if (in_array($referral_type, Referral::$partnership_referrals)) {
                $parent_app_id = $referral_data['parent_app_id'];

                $referral = User::query()
                    ->where('application_id', $parent_app_id)
                    ->with([
                        'application.appRelation.parentApplication.mainUser.role:id,name',
                        'application.appRelation.closerApplication.mainUser.role:id,name',
                        'role:id,name',
                    ])
                    ->first();

                // check if the referral role is sales then assign the lead to the parent of the agent.
                if (in_array($referral?->role?->name, Role::$account_manager_roles)) {
                    $closer_app_id = $parent_app_id;
                } elseif (in_array($referral?->role?->name, Role::$client_roles)) {
                    // check if the client has a rule for round-robin
                    $referral_data = AppRelationCountryAssign::autoAssignUserByCountry(
                        $client_county,
                        $entity,
                        $app_type_id,
                        $client_citizenship,
                        $parent_app_id,
                        $lang,
                        $lead_source
                    );

                    if ($referral_data && array_key_exists('referral_app_id', $referral_data) && !is_null($referral_data['referral_app_id'])) {
                        $parent_app_id = $referral_data['referral_app_id'] ?? null;
                    }

                    if (!empty($referral_data['acquisition']['parent_app_id'])) {
                        $closer_app_id = $referral_data['acquisition']['parent_app_id'];
                    } else {
                        // Get the role of the closer from the parent referral
                        $referral_closer_role = $referral?->application?->appRelation?->closerApplication?->mainUser?->role?->name;

                        // If the closer role is one of these (sales manager, sales, telesales, acquisition), assign the lead to him
                        if (in_array($referral_closer_role, Role::$account_manager_roles, true)) {
                            $closer_app_id = $referral->application?->appRelation?->closer_app_id;
                        }
                    }

                    if (!empty($referral_data['retention']['parent_app_id'])) {
                        $follower_app_id = $referral_data['retention']['parent_app_id'];
                    } else {
                        // Get the role of the follower from the parent referral
                        $referral_follower_role = $referral?->application?->appRelation?->followerApplication?->mainUser?->role?->name;

                        // If the follower role is one of these (sales manager, sales, telesales, acquisition), assign the lead to him
                        if (in_array($referral_follower_role, Role::$account_manager_roles, true)) {
                            $follower_app_id = $referral->application?->appRelation?->follower_app_id;
                        }
                    }
                }
            }
        }

        // check if force assign to sales app
        $sales_app_id = null;
        if (session()->has('sales_app_id')) {
            $sales_app_id = session()->get('sales_app_id');
        } elseif (array_key_exists('sales_app_id', $app_data) && !is_null($app_data['sales_app_id'])) {
            $sales_app_id = $app_data['sales_app_id'];
        }

        if ($sales_app_id) {
            $sales_app = Application::query()->active()
                ->where('id', $sales_app_id)
                ->whereHas('mainUser.role', function ($r) {
                    $r->whereIn('name', Role::$account_manager_roles);
                })
                ->exists();

            if ($sales_app) {
                $closer_app_id = $sales_app_id;
            }
        }
        // if referral not agent OR referral is agent but his parent not from these roles : (sales manager, sales, telesales, acquisition) THEN call auto assign by country
        if (!$closer_app_id) {
            // if referral is campaign lead assign to same account manager
            if (!is_null($lead)) {
                $closer_app_id = $lead->account_manager ?? null;
                $parent_app_id = null;
            }

            // there no no account manager matched with the rules
            if (!$closer_app_id) {
                $referral_data = AppRelationCountryAssign::autoAssignUserByCountry(
                    $client_county,
                    $entity,
                    $app_type_id,
                    $client_citizenship,
                    $parent_app_id,
                    $lang,
                    $lead_source
                );
            }

            if ($referral_data) {
                $parent_app_id ??= $referral_data['referral_app_id'] ?? null;
                $closer_app_id ??= $referral_data['acquisition']['parent_app_id'] ?? null;
                $follower_app_id ??= $referral_data['retention']['parent_app_id'] ?? null;
            }
        }

        if (!$parent_app_id && $app_data && array_key_exists('referral_app_id', $app_data)) {
            $parent_app_id = $app_data['referral_app_id'];
        }

        if ($closer_app_id || $parent_app_id || $follower_app_id) {
            AppRelation::query()->updateOrCreate([
                'child_app_id' => $user->application_id,
            ], [
                'closer_app_id' => $closer_app_id ?? null,
                'follower_app_id' => $follower_app_id ?? null,
                'parent_app_id' => $parent_app_id ?? null,
                'comment' => 'First time assigned to acquisition',
            ]);
        }
    }
}
