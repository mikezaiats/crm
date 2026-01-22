<?php

namespace App\Models;

use App\Traits\ActivityLog;
use App\Traits\IngotTrait;
use App\Traits\TimezoneAware;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Scopes\PaymentGatewayWithdrawalLimitScopes;

class PaymentGatewayWithdrawalLimit extends Model
{
    use SoftDeletes;
    use IngotTrait;
    use TimezoneAware;
    use ActivityLog;
    use PaymentGatewayWithdrawalLimitScopes;

    protected $guarded = ['id'];

    protected $casts = [
        'enabled' => 'boolean',
        'notify_on_limit_reached' => 'boolean',
        'limit_value' => 'decimal:5',
        'countries' => 'array',
    ];

    public const LIMIT_TYPES = [
        'amount' => 'Amount',
        'count' => 'Count',
    ];

    public const LIMIT_INTERVALS = [
        'daily' => 'Daily',
        'weekly' => 'Weekly',
        'monthly' => 'Monthly',
    ];

    public function paymentGateway(): BelongsTo
    {
        return $this->belongsTo(PaymentGateway::class);
    }
}
