<?php

namespace App\Models;

use App\Models\Scopes\WhitelabelTransactionScopes;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class WhitelabelTransaction extends Model
{
    use HasFactory;
    use WhitelabelTransactionScopes;
    use SoftDeletes;
    use TimezoneAware;
    use ActivityLog;

    public const PENDING_STATUS = 0;

    public const APPROVED_STATUS = 1;

    public const REJECTED_STATUS = -1;

    public const CANCELED_STATUS = -2;

    public const NEED_CHECK_STATUS = 2;

    protected $perPage = 50;

    protected $guarded = ['id'];

    public static function getStatuses(): array
    {
        return [
            self::PENDING_STATUS => __('content.pending'),
            self::APPROVED_STATUS => __('content.approved'),
            self::REJECTED_STATUS => __('content.rejected'),
            self::NEED_CHECK_STATUS => __('content.need_check'),
        ];
    }

    public function whitelabel(): BelongsTo
    {
        return $this->belongsTo(Whitelabel::class);
    }

    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    public function transaction(): BelongsTo
    {
        return $this->belongsTo(Transaction::class);
    }

    public function type(): BelongsTo
    {
        return $this->belongsTo(TransactionType::class, 'transaction_type_id');
    }

    public function tradingPlatform(): BelongsTo
    {
        return $this->belongsTo(TradingPlatform::class, 'trading_platform_id');
    }

    public function statusBadge(): Attribute
    {
        return new Attribute(get:function () {
            return match ((int) $this->status) {
                self::PENDING_STATUS => '<span class="badge bg-warning">'.__('content.pending').'</span>',
                self::APPROVED_STATUS => '<span class="badge bg-success">'.__('content.approved').'</span>',
                self::REJECTED_STATUS => '<span class="badge bg-danger">'.__('content.rejected').'</span>',
                default => '<span class="badge bg-primary">'.__('content.need_check').'</span>',
            };
        });
    }
}
