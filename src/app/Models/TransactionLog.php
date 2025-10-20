<?php

namespace App\Models;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TransactionLog extends Model
{
    use SoftDeletes;
    use TimezoneAware;
    use ActivityLog;

    protected $guarded = ['id'];

    protected $casts = [
        'req_amount' => 'float',
        'rec_amount' => 'float',
    ];

    protected $perPage = 50;

    public static $statuses = [
        '0' => 'pending',
        '1' => 'approved',
        '2' => 'processing',
        '-1' => 'rejected',
        '-2' => 'canceled',
        '-3' => 'suspended',
    ];

    public const STATUS_SUSPENDED = -3;

    public const STATUS_CANCELED = -2;

    public const STATUS_REJECTED = -1;

    public const STATUS_PENDING = 0;

    public const STATUS_APPROVED = 1;

    public const STATUS_PROCESSING = 2;

    public function executedBy()
    {
        return $this->belongsTo(User::class, 'executed_by');
    }

    public function appWallet()
    {
        return $this->belongsTo(AppWallet::class);
    }

    public function transaction()
    {
        return $this->belongsTo(Transaction::class);
    }

    public function paymentGateway()
    {
        return $this->belongsTo(PaymentGateway::class, 'source');
    }

    public function reqCurrency()
    {
        return $this->belongsTo(Currency::class, 'req_currency');
    }

    public function recCurrency()
    {
        return $this->belongsTo(Currency::class, 'rec_currency');
    }

    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function application()
    {
        return $this->belongsTo(Application::class);
    }

    public function senderMtAccount()
    {
        return $this->belongsTo(MtAccount::class, 'sender_mt_account_id');
    }

    public function recMtAccount()
    {
        return $this->belongsTo(MtAccount::class, 'rec_mt_account_id');
    }

    public function trashedSenderMtAccount()
    {
        return $this->belongsTo(MtAccount::class, 'sender_mt_account_id')->withTrashed();
    }

    public function trashedRecMtAccount()
    {
        return $this->belongsTo(MtAccount::class, 'rec_mt_account_id')->withTrashed();
    }

    public function transactionType()
    {
        return $this->belongsTo(TransactionType::class);
    }

    public function appPayment()
    {
        if (in_array($this->paymentGateway->slug, PaymentGateway::$required_bank_gateways)) {
            return $this->belongsTo(AppPaymentBank::class, 'app_payment_id');
        } else {
            return $this->belongsTo(AppPaymentGateway::class, 'app_payment_id');
        }
    }

    public function getStringStatus()
    {
        return match ((int) $this->status) {
            self::STATUS_PENDING => 'Pending',
            self::STATUS_APPROVED => 'Approved',
            self::STATUS_REJECTED => 'Rejected',
            self::STATUS_PROCESSING => 'Under Processing',
            self::STATUS_CANCELED => 'Canceled',
            default => 'Unknown',
        };
    }

    public function getBadgeClass()
    {
        return match ((int) $this->status) {
            self::STATUS_PENDING => 'badge-outline-warning',
            self::STATUS_APPROVED => 'badge-outline-success',
            self::STATUS_REJECTED => 'badge-outline-danger',
            self::STATUS_PROCESSING => 'badge-outline-dark',
            self::STATUS_CANCELED => 'badge-outline-secondary',
            default => 'bg-primary',
        };
    }
}
