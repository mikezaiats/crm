<?php

namespace App\Models\Scopes;

trait CryptoInternalTransactionScopes
{
    public function scopeComment($query, $comment)
    {
        return $query->where('comment', 'LIKE', "%$comment%");
    }

    public function scopeTo($query, $to)
    {
        return $query->where('to', 'LIKE', "%$to%");
    }

    public function scopeFrom($query, $from)
    {
        return $query->where('from', 'LIKE', "%$from%");
    }

    public function scopeTxHash($query, $tx_hash)
    {
        return $query->where('tx_hash', 'LIKE', "%$tx_hash%");
    }

    public function scopeType($query, $type)
    {
        return $query->where('type', $type);
    }

    public function scopePaymentGateway($query, $payment_gateway)
    {
        return $query->where('payment_gateway_id', $payment_gateway);
    }
}
