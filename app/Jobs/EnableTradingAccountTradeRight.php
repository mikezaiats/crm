<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use App\MetaTrader\MetaTrader5;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use App\Libraries\Mt5Api\MTEnUsersRights;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use App\Traits\TracksJobMemory;

class EnableTradingAccountTradeRight implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;
    use TracksJobMemory;

    public $tries = 3;

    public $backoff = [60, 120, 180];

    /**
     * Create a new job instance.
     */
    public function __construct(public $user)
    {
        $this->onQueue((string) config('queue.queues_names.web.metatrader'));
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $this->startMemoryTracking();

        $tradingAccount = $this->user->application->realMtAccount()->with([
            'mtGroup.tradingPlatform:id,name',
        ])->get();

        foreach ($tradingAccount as $account) {
            $tradingPlatform = strtolower($account->mtGroup->tradingPlatform->name);
            $mtGroup = $account->mtGroup;

            // allow user to trade
            $rights = MTEnUsersRights::USER_RIGHT_ENABLED | MTEnUsersRights::USER_RIGHT_PASSWORD | MTEnUsersRights::USER_RIGHT_TRAILING | MTEnUsersRights::USER_RIGHT_EXPERT | MTEnUsersRights::USER_RIGHT_REPORTS;

            switch ($tradingPlatform) {
                case 'mt5':
                    $meta = new MetaTrader5();
                    $enableRights = $meta->updateAccountRights([
                        'login' => $account->login,
                        'rights' => $rights,
                    ], $mtGroup);
                    $enableRights = json_decode($enableRights, true);
                    if ($enableRights && $enableRights['status'] === 'success') {
                    }

                    break;

                default:
                    continue 2;
            }
        }

        $this->stopMemoryTracking();
    }
}
