<?php

namespace App\Traits;

use App\Enums\DatabaseConnectionsEnum;
use App\Models\MTSync\Demo\MTDemoAccount;
use App\Models\MTSync\Real\MTRealAccount;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

trait MetaTraderRelations
{
    public function metaTraderRealAccount(): BelongsTo
    {
        return $this->setConnection(DatabaseConnectionsEnum::META_TRADER_REAL->value)
            ->belongsTo(MTRealAccount::class, 'id', 'mt_account_id');
    }

    public function metaTraderDemoAccount(): BelongsTo
    {
        return $this->setConnection(DatabaseConnectionsEnum::META_TRADER_DEMO->value)
            ->belongsTo(MTDemoAccount::class, 'id', 'mt_account_id');
    }

    public function isReal(): bool
    {
        return $this->mtGroup?->account_type != 'demo';
    }

    public function isDemo(): bool
    {
        return $this->mtGroup?->account_type == 'demo';
    }

    public function isMt5(): bool
    {
        $this->loadMissing('mtGroup');

        return $this->mtGroup?->trading_platform_id == 2;
    }

    public function isMt4(): bool
    {
        return $this->mtGroup?->trading_platform_id == 1;
    }
}
