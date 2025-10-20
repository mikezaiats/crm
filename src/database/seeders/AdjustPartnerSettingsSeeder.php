<?php

namespace Database\Seeders;

use App\Models\MtAgentRestriction;
use App\Models\MtGroup;
use Illuminate\Database\Seeder;

class AdjustPartnerSettingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = MtAgentRestriction::query()
        ->whereJsonLength('ib_permissions', '>', 0)
        ->get();

        foreach ($settings as $setting) {
            $ib_permissions = $setting->ib_permissions;
            if (in_array('fund_transfer_to_client_mt', $ib_permissions)) {
                $ib_permissions = array_diff($ib_permissions, ['fund_transfer_to_client_mt']);
                $ib_permissions[] = 'fund_transfer_from_agent_to_client_mt';
            }

            if (in_array('fund_transfer_to_client_wallet', $ib_permissions)) {
                $ib_permissions = array_diff($ib_permissions, ['fund_transfer_to_client_wallet']);
                $ib_permissions[] = 'fund_transfer_from_agent_to_client_wallet';
            }

            $setting->ib_permissions = array_values($ib_permissions);
            $setting->save();
            $this->command->info('Updated settings for application ID: ' . $setting->application_id);
        }

        // switch the real groups with mam in the account type if the display name contains mam
        $mam_groups = MtGroup::query()
            ->where('display_name', 'like', '%mam%')
            ->whereNotIn('account_type', MtGroup::MAM_ACCOUNT_TYPES)
            ->get();

        foreach ($mam_groups as $group) {
            $group->account_type = 'mam';
            $group->save();
            $this->command->info('Updated account type to MAM for group ID: ' . $group->id);
        }
    }
}
