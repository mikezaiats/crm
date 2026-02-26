<?php

namespace App\Models;

use App\Traits\ActivityLog;
use App\Traits\TimezoneAware;
use Illuminate\Database\Eloquent\Model;

class MtCampaignParticipant extends Model
{
    use ActivityLog;
    use TimezoneAware;

    public const KURDISTAN_RAMADAN_2026_CAMPAIGN_NAME = 'Kurdistan Ramadan Campaign 2026';
    public const GLOBAL_RAMADAN_2026_CAMPAIGN_NAME = 'Global Ramadan Campaign 2026';

    protected $perPage = 50;

    protected $guarded = ['id'];

    protected $casts = [
        'winner_level' => 'array',
    ];

    public function mtAccount()
    {
        return $this->belongsTo(MtAccount::class);
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class , 'updated_by' , 'id');
    }

    public function participantAlreadyWonPrizeType(string $prizeType ,string $campaignName): bool
    {
        return self::query()
            ->where('campaign_name', $campaignName)
            ->where('mt_account_id', $this->mt_account_id)
            ->where('is_winner', true)
            ->whereJsonContains('winner_level', $prizeType)
            ->exists();
    }

    public static function NotEligibleCountriesForGlobalRamadanCampaign()
    {
        return [
            101   => 'Iran',
        ];
    }

}
