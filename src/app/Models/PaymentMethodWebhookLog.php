<?php

namespace App\Models;

use App\Models\Scopes\PaymentMethodWebhookLogScopes;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class PaymentMethodWebhookLog extends Model
{
    use HasFactory ;
    use PaymentMethodWebhookLogScopes;
    use SoftDeletes;
    use TimezoneAware;
    use ActivityLog;

    protected $guarded = ['id'];

    protected $casts = [
        'response' => 'array',
    ];

    protected $perPage = 50;

    public function paymentGateway(): BelongsTo
    {
        return $this->belongsTo(PaymentGateway::class, 'payment_gateway_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getTypeAttribute()
    {
        return $this->response['type'] ?? null;
    }

    public function getMethodAttribute()
    {
        return $this->response['method'] ?? null;
    }
}
