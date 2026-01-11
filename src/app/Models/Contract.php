<?php

namespace App\Models;

use App\Models\Scopes\ContractScopes;

use App\Traits\IngotTrait;
use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Contract extends TranslationModel
{
    use SoftDeletes;
    use ContractScopes;
    use IngotTrait;
    use TimezoneAware;
    use ActivityLog;

    public const SPREADS = ['floating', 'fixed'];

    public const TYPES = ['spot', 'future', 'shares'];

    public const HAS_SPOT_OR_FUTURE_TYPES = [
        'metals',
        'energies',
        'currencies',
        'indices',
        'grain-commodities',
        'soft-commodities',
    ];

    protected $guarded = ['id'];

    protected $translatable = [
        'trading_days',
        'trading_months',
        'sector',
    ];

    protected $perPage = 50;

    public function accountType(): BelongsTo
    {
        return $this->belongsTo(AccountType::class);
    }

    public function instrument()
    {
        return $this->belongsTo(Instrument::class);
    }

    public function country()
    {
        return $this->belongsTo(Country::class);
    }
}
