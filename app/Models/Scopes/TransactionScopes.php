<?php

namespace App\Models\Scopes;

use App\Models\Transaction;

trait TransactionScopes
{
    public function scopeHasFlagged($query)
    {
        return $query->whereHas('flagType', function ($query) {
            $query->latest();
        });
    }

    public function scopeReqCurrencyCode($query, $code)
    {
        return $query->whereHas('reqCurrency', function ($query) use ($code) {
            $query->where('code', $code);
        });
    }

    public function scopeRecCurrencyCode($query, $code)
    {
        return $query->whereHas('recCurrency', function ($query) use ($code) {
            $query->where('code', $code);
        });
    }

    public function scopeExtraTransactionId($query, $id)
    {
        return $query->where('extra_transaction_id', $id);
    }

    public function scopeReferenceId($query, $id)
    {
        return $query->where('id', $id);
    }

    public function scopeFromDate($query, $date)
    {
        return $query->whereHas('oldestTransactionLog', function ($fd) use ($date) {
            $fd->whereDate('created_at', '>=', $date);
        });
    }

    public function scopeToDate($query, $date)
    {
        return $query->whereHas('oldestTransactionLog', function ($fd) use ($date) {
            $fd->whereDate('created_at', '<=', $date);
        });
    }

    public function scopeExecutedFromDate($query, $date)
    {
        return $query->whereDate('executed_at', '>=', $date);
    }

    public function scopeExecutedToDate($query, $date)
    {
        return $query->whereDate('executed_at', '<=', $date);
    }

    public function scopeGraterThanRecAmount($query, $amount)
    {
        return $query->where('rec_amount', '>', (int) $amount);
    }

    public function scopeLessThanRecAmount($query, $amount)
    {
        return $query->where('rec_amount', '<', (int) $amount);
    }

    public function scopeTransactionType($query, $id)
    {
        return $query->where('transaction_type_id', $id);
    }

    public function scopeSource($query, $source)
    {
        return $query->where('source', $source);
    }

    public function scopeStatus($query, $status)
    {
        return $query->where('status', (string) $status);
    }

    public function scopeDepartment($query, $department)
    {
        return $query->where('role_id', $department);
    }

    public function scopeBank($query, $bank)
    {
        return $query->where('site_bank_id', $bank);
    }

    public function scopeExchange($query, $exchange)
    {
        return $query->where('site_bank_id', $exchange);
    }

    public function scopeId($query, $id)
    {
        return $query->where('id', $id);
    }

    public function scopeEntity($query, $entity)
    {
        return $query->whereHas('application.affiliateWebsite.regulationEntity', function ($a) use ($entity) {
            $a->where('id', $entity);
        });
    }

    public function scopeApplicationsManagers($query, $key, $values)
    {
        return $query->whereHas('application.appRelation', function ($a) use ($key, $values) {
            $a->whereIn($key, (array) $values);
        });
    }

    public function scopeAmount($query, $amount)
    {
        return $query->where(function ($q) use ($amount) {
            $q->where('rec_amount', $amount)->orWhere('req_amount', $amount);
        });
    }

    public function scopeRetrievedAfterExecution($query, $value = true)
    {
        if (!$value) {
            return $query;
        }

        return $query
            ->where('status', Transaction::STATUS_PENDING)
            ->whereHas('transactionLogs', function ($q) {
                $q->whereIn('status', [Transaction::STATUS_APPROVED, Transaction::STATUS_REJECTED]);
            });
    }
}
