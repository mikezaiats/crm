<?php

namespace App\Models;

use App\Models\Scopes\AppPaymentGatewayScopes;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AppPaymentGateway extends Model
{
    use SoftDeletes;
    use AppPaymentGatewayScopes;
    use TimezoneAware;
    use ActivityLog;

    protected $fillable = [
        'account_number',
        'payment_gateway_id',
        'verified',
        'extra_data',
        'application_id',
        'qr_code',
    ];

    protected $perPage = 50;

    protected $casts = [
        'extra_data' => 'array',
    ];

    public function paymentGateway()
    {
        return $this->belongsTo(PaymentGateway::class);
    }

    public function Application()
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
