<?php

namespace App\Http\Controllers\Api;

use App\Models\TemporaryFund;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class Help2payAPIController
{
    public function transaction(Request $request, $transaction_id, $key): bool
    {
        $fund = TemporaryFund::query()
            ->where(['extra_transaction_id' => $key, 'transaction_id' => $transaction_id])
            ->firstOrFail();

        $response = Http::when(is_local_env(), function ($v) {
            return $v->withoutVerifying();
        })
        ->get($fund['config']['BASE_URL'], $fund['help2pay_transaction']);

        if ($response->successful()) {
            return true;
        }

        return false;
    }
}
