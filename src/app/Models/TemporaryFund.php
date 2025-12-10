<?php

namespace App\Models;

use App\Models\Scopes\TemporaryFundScopes;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TemporaryFund extends Model
{
    use SoftDeletes;
    use TemporaryFundScopes;
    use TimezoneAware;
    use ActivityLog;

    public static $statuses = [
        '0' => 'Pending',
        '1' => 'Approved',
        '-1' => 'Rejected',
    ];

    public static $types = [
        'deposit',
        'withdrawal'
    ];

    protected $guarded = ['id'];

    protected $perPage = 50;

    protected $casts = [
        'extra_data' => 'array',
    ];

    public function application()
    {
        return $this->belongsTo(Application::class);
    }

    public function transaction()
    {
        return $this->belongsTo(Transaction::class);
    }

    public function paymentGateway()
    {
        return $this->belongsTo(PaymentGateway::class);
    }

    public function recCurrency()
    {
        return $this->belongsTo(Currency::class, 'rec_currency');
    }

    public function reqCurrency()
    {
        return $this->belongsTo(Currency::class, 'req_currency');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function senderMtAccount()
    {
        return $this->belongsTo(MtAccount::class, 'sender_mt_account_id');
    }

    public function recMtAccount()
    {
        return $this->belongsTo(MtAccount::class, 'rec_mt_account_id');
    }

    public function getPaymentAccountNumber()
    {
        $account_number = null;

        if ($this->app_payment_id) {
            if (in_array($this->paymentGateway->slug, PaymentGateway::$required_bank_gateways)) {
                $account_number = $this->appPaymentBank?->account_number;
            } else {
                $account_number = $this->appPaymentGateway?->account_number;
            }
        } elseif ($this->extra_data) {
            $payment_data = $this->extra_data;
            if (array_key_exists('account_number', $payment_data)) {
                $account_number = $payment_data['account_number'];
            }
        }

        return $account_number;
    }
}
