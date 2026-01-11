<?php

namespace App\Models;

use App\Models\Scopes\SiteBankingDetailScopes;

use App\Traits\Cacheable;
use App\Traits\IngotTrait;
use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\SoftDeletes;

class SiteBankingDetail extends TranslationModel
{
    use SoftDeletes;
    use SiteBankingDetailScopes;
    use IngotTrait;
    use TimezoneAware;
    use ActivityLog;
    use Cacheable;

    public static $type = [
        'bank' => 'bank',
        'exchange' => 'exchange',
        'payid' => 'payid',
        'cliq' => 'cliq',
        'business_bank' => 'business_bank',
    ];

    protected $guarded = ['id'];

    protected $translatable = [
        'beneficiary_bank',
        'bank_address',
        'beneficiary_name',
    ];

    protected $casts = [
        'websites' => 'array',
        'countries' => 'array',
    ];

    protected $perPage = 50;

    public function currency()
    {
        return $this->belongsTo(Currency::class);
    }

    public function getFormattedLabelForPayment(): string
    {
        $type = match ($this->type) {
            'business_bank' => 'Business',
            default => null,
        };

        return implode(' - ', array_filter([
            $this->beneficiary_bank,
            $type,
            $this->beneficiary_account_number . " ({$this->currency_code})"
        ]));
    }
}
