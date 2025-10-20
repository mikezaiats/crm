<?php

namespace App\Models;

use App\Models\Scopes\CryptoInternalTransactionScopes;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CryptoInternalTransaction extends Model
{
    use HasFactory;
    use CryptoInternalTransactionScopes;
    use SoftDeletes;

    public static $types = [
        [
            'value' => 'funding',
            'label' => 'Funding'
        ],[
            'value' => 'internal-transfer',
            'label' => 'Internal Transfer'
        ],[
            'value' => 'swaps',
            'label' => 'Swaps'
        ],[
            'value' => 'settlements',
            'label' => 'Settlements'
        ]
    ];

    protected $guarded = ['id'];

    protected $perPage = 50;

    public function user()
    {
        return $this->belongsTo(User::class, 'executed_by');
    }

    public function paymentGateway()
    {
        return $this->belongsTo(PaymentGateway::class);
    }
}
