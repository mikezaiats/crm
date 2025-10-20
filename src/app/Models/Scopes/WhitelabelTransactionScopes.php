<?php

namespace App\Models\Scopes;

use Illuminate\Http\Request;

trait WhitelabelTransactionScopes
{
    public function scopeFilters($query, Request $request)
    {
        $reference_id = $request->get('reference_id');
        $type = $request->get('transaction_type');
        $status = $request->get('status');

        return $query->when($reference_id, fn ($q) => $q->whereKey($reference_id))
            ->when($type, fn ($q) => $q->where('transaction_type_id', $type))
            ->when($status, fn ($q) => $q->where('status', $status));
    }
}
