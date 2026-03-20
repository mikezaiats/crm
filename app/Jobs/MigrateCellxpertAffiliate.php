<?php

namespace App\Jobs;

use App\Models\MtGroup;
use App\Models\ErrorLog;
use App\Models\UserExtra;
use App\Models\Application;
use App\Models\AppRelation;
use App\Models\MtGroupShared;
use Illuminate\Bus\Queueable;
use App\Models\AppAvailableGroup;
use App\Models\CellxpertSalesRule;
use App\Models\ReferralLinksConfig;
use App\Models\CellxpertApplication;
use App\Models\CellxpertDefaultRule;
use Illuminate\Support\Facades\Mail;
use Illuminate\Queue\SerializesModels;
use App\Mail\RegisterCellxpertMigration;
use Illuminate\Queue\InteractsWithQueue;
use App\Libraries\CellxpertApi\Cellxpert;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use App\Models\Cellxpert\Account as CellxpertAccount;
use App\Models\Cellxpert\Affiliate as CellxpertAffiliate;
use App\Models\Cellxpert\Registration as CellxpertRegistration;
use App\Traits\TracksJobMemory;

class MigrateCellxpertAffiliate implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;
    use TracksJobMemory;

    protected $application_id;

    protected $mt_group_ids;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($request)
    {
        $this->application_id = $request->application_id;

        $this->mt_group_ids = $request->group_id;

        $this->onQueue(config('queue.queues_names.web.third_party'));
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $this->startMemoryTracking();
        $cellxpert = Application::query()
            ->whereIn('id', (array) $this->application_id)
            ->with([
                'mainUser.country',
                'mainUser.userExtra',
                'mainUser.language',
                'appRelation.closerApplication',
            ])
            ->withAggregate('affiliateWebsite', 'name')
            ->get();
        $this->logMemoryCheckpoint('after loading applications', $cellxpert->count());

        foreach ($cellxpert as $agent) {
            // create a cellxpert user
            $celxpert_password = random_password();

            $celxpert_username = $agent->mainUser->generateUniqueUsernameByEmail();

            $affiliate_manager_id = null;
            $accout_manager_app_id = $agent->appRelation?->closerApplication->id ?? null;
            if ($accout_manager_app_id) {
                $affiliate_manager_id = CellxpertSalesRule::getAffiliateManagerId($accout_manager_app_id);
            }

            if ($agent->mainUser->userExtra) {
                $user_extra = $agent->mainUser->userExtra;
            } else {
                $user_extra = new UserExtra();
            }

            // create a cellxpert user
            $affiliate_group_id = CellxpertDefaultRule::getAffiliateGroup($agent->app_type_id, $agent->mainUser->country_id);
            $create_aff = Cellxpert::register([
                'Username' => $celxpert_username,
                'Password' => $celxpert_password,
                'FirstName' => $agent->mainUser->first_name,
                'LastName' => $agent->mainUser->last_name,
                'Email' => $agent->mainUser->email,
                'Phone' => $agent->mainUser->phone,
                'Country' => $agent->mainUser->country->country_code,
                'City' => $agent->mainUser->city ?? null,
                'Website' => $agent->mainUser->userExtra->website ?? null,
                'Company' => $agent->mainUser->userExtra->company ?? null,
                'AM' => $affiliate_manager_id,
                'ImportFromAffiliate' => $affiliate_group_id,
            ]);

            if ($create_aff['status'] == true && $create_aff['message']) {
                $affiliate_id = $create_aff['message'];

                $user_extra->user_id = $agent->mainUser->id;
                $user_extra->username = $celxpert_username;
                $user_extra->save();

                // add to the portal
                CellxpertApplication::query()->updateOrCreate([
                    'application_id' => $agent->id,
                ], [
                    'affiliate_id' => $affiliate_id,
                ]);

                // create a new affiliate
                CellxpertAffiliate::query()->updateOrCreate([
                    'user_id' => $agent->id,
                ], [
                    'affiliate_id' => $affiliate_id,
                ]);

                // switch referral links config to single
                ReferralLinksConfig::query()->updateOrCreate([
                    'application_id' => $agent->id,
                ], [
                    'type' => '1',
                ]);

                // reset agent mt groups
                MtGroup::query()->whereHas('mtAccount', function ($g) use ($agent) {
                    $g->where('application_id', $agent->id);
                })->update([
                    'mt_account_id' => null,
                ]);

                // add the a new groups to the agent
                $new_group_ids = $this->mt_group_ids;
                foreach ($new_group_ids as $new_group_id) {
                    MtGroupShared::query()->create([
                        'application_id' => $agent->id,
                        'mt_group_id' => $new_group_id,
                    ]);
                }

                $user_locale = $agent->mainUser->language->abbreviation ?? 'en';

                Mail::to($agent->mainUser->email)
                    ->locale($user_locale)
                    ->send(new RegisterCellxpertMigration($agent->mainUser, $celxpert_username, $celxpert_password, $user_locale));

                // get partner relations
                $relations = AppRelation::query()
                    ->where('parent_app_id', $agent->id)
                    ->with([
                        'childApplication.mainUser',
                        'childApplication.mtAccount.mtGroup.tradingPlatform',
                    ])
                    ->get();
                $this->logMemoryCheckpoint('after loading partner relations', $relations->count());

                foreach ($relations as $lead) {
                    $userObj = $lead->childApplication->mainUser;
                    $cxd = $affiliate_id . '_0';

                    // create a new register
                    CellxpertRegistration::createNewRegistration($userObj, $cxd);

                    // add mt accounts
                    $mtAccounts = $lead->childApplication->mtAccount;
                    foreach ($mtAccounts as $mtAccount) {
                        CellxpertAccount::createMtAccount($mtAccount);
                    }

                    // delete the old groups
                    AppAvailableGroup::query()->where('application_id', $lead->child_app_id)->delete();

                    // add the new groups
                    foreach ($new_group_ids as $new_group_id) {
                        AppAvailableGroup::query()->create([
                            'application_id' => $lead->child_app_id,
                            'mt_group_id' => $new_group_id,
                        ]);
                    }
                }
            } else {
                ErrorLog::query()->create([
                    'user_id' => $this->application_id,
                    'application_id' => $this->application_id,
                    'table_name' => 'MigrationCellxpertController',
                    'error' => $create_aff['message'] ?? null,
                    'ip_address' => ip_address(),
                    'request' => json_encode(request()->request->all() ?? []),
                ]);
            }
        }
        $this->stopMemoryTracking();
    }
}
