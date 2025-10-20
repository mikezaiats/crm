<?php

namespace App\Models;

use App\Models\Scopes\AppPaymentBankScopes;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AppPaymentBank extends Model
{
    use SoftDeletes;
    use AppPaymentBankScopes;
    use TimezoneAware;
    use ActivityLog;

    protected $guarded = ['id'];

    protected $perPage = 50;

    public function currency()
    {
        return $this->belongsTo(Currency::class);
    }

    public function country()
    {
        return $this->belongsTo(Country::class);
    }

    public function paymentGateway()
    {
        return $this->belongsTo(PaymentGateway::class);
    }

    public function application()
    {
        return $this->belongsTo(Application::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class, 'app_payment_id')->where('source', $this->payment_gateway_id);
    }

    public function transactionLogs()
    {
        return $this->hasMany(TransactionLog::class, 'app_payment_id')->where('source', $this->payment_gateway_id);
    }

    public function temporaryFunds()
    {
        return $this->hasMany(TemporaryFund::class, 'app_payment_id')->where('payment_gateway_id', $this->payment_gateway_id);
    }
}
