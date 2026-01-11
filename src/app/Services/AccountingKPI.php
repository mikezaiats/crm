<?php

namespace App\Services;

use App\Models\Role;
use App\Models\Transaction;

class AccountingKPI
{
    public static function getAllTransactions($aff_ids)
    {
        $all_pending_transactions = Transaction::with(['paymentGateway', 'role'])
            ->whereHas('application', function ($a) use ($aff_ids) {
                $a->whereIn('affiliate_website_id', $aff_ids);
            })
            ->whereHas('role', function ($q) {
                $q->whereIn('name', Role::$accounting_roles);
            })
            ->fromDate(now()->subWeek());

        return $all_pending_transactions;
    }

    public static function getDepositTransactions($all_pending_trans, $aff_ids)
    {
        $all_deposit_transactions = $all_pending_trans->whereHas('transactionType', function ($t) {
            $t->keys(['deposit','deposit_correction']);
        })->get()->filter(function ($q) use ($aff_ids) {
            if (in_array('2', $aff_ids)) {
                return in_array($q->paymentGateway->slug, ['wire-transfer-jo']);
            } else {
                return in_array($q->paymentGateway->slug, ['wire-transfer']);
            }
        });

        return $all_deposit_transactions;
    }

    public static function getTransLogs($aff_ids)
    {
        // Logs of transaction in accounting department
        $transactions = Transaction::with(['transactionLogs.role', 'transactionLogs', 'paymentGateway'])
            ->where(function ($query) use ($aff_ids) {
                $query->whereHas('transactionType', function ($t) {
                    $t->keys(['deposit','deposit_correction']);
                })
                    ->whereHas('paymentGateway', function ($g) use ($aff_ids) {
                        if (in_array('2', $aff_ids)) {
                            $g->whereIn('slug', ['wire-transfer-jo']);
                        } else {
                            $g->whereIn('slug', ['wire-transfer']);
                        }
                    })
                    ->orWhereHas('transactionType', function ($t) {
                        $t->whereNotIn('key', ['deposit_from_wallet', 'deposit','deposit_correction']);
                    });
            })
            ->has('transactionLogs', '>', '1')
            ->fromDate(now()->subWeek())
            ->get();

        return $transactions;
    }
}
