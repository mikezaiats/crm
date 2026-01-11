<?php

namespace App\Models;

use App\Models\Scopes\PaymentGatewayExceptionScopes;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PaymentGatewayException extends Model
{
    use SoftDeletes;
    use PaymentGatewayExceptionScopes;
    use TimezoneAware;
    use ActivityLog;

    protected $guarded = ['id'];

    protected $perPage = 50;

    public function country()
    {
        return $this->belongsTo(Country::class);
    }

    public function paymentGateway()
    {
        return $this->belongsTo(PaymentGateway::class);
    }

    public function alternativePaymentGateway()
    {
        return $this->belongsTo(PaymentGateway::class, 'alternative_payment_id', 'id');
    }
}
