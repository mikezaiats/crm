<?php

/**
 * Description of AccountsTransfer
 *
 * @author a.aleasha & m.alqum
 */

namespace App\Libraries\Manaf;

class AccountsTransfer extends Manaf
{
    public function transferByTradeNumbers(array $params): array
    {
        return $this->execute('api/Transactions/AccountsTransferByTradeNumbers', 'POST', $params);
    }

    public function transferByAccountTypes(array $params): array
    {
        return $this->execute('api/Transactions/AccountsTransferByAccountTypes', 'POST', $params);
    }

    public function getParametersFromObject($transaction): array
    {
        $transactions_number = $transaction->transactions_number;
        $transaction = $transaction->transaction;

        $fromAccount = $transaction->senderMtAccount?->login;
        $toAccount = $transaction->recMtAccount?->login;

        $description = implode(' - ', [
            $transaction->application->mainUser->full_name,
            "App ID: $transaction->application_id",
            'Internal Transfer',
            "Ref: $transaction->id",
            "Comment: MetaTrader Ticket No: {$transactions_number['withdraw']} - {$transactions_number['deposit']}"
        ]);

        return [
            'tradeNumber' => $fromAccount,
            'toTradeNumber' => $toAccount,
            'fromAccountAmount' => $this->formatAmountValue($transaction->req_amount),
            'toAccountAmount' => $this->formatAmountValue($transaction->rec_amount),
            'description' => $description,
            'descriptionEn' => "{$transaction->application->mainUser->full_name} - App ID: $transaction->application_id - Internal Transfer - Ref: $transaction->id - Comment: MetaTrader Ticket No: {$transactions_number['withdraw']} - {$transactions_number['deposit']}",
            'nationalNumber' => $transaction->application?->mainUser?->userExtra->id_number ?? null,
            'documentNo' => $transaction->application?->mainUser?->userExtra->document_number ?? $transaction->application?->mainUser?->userExtra->passport_id,
            'valueDate' => now()->format('Y-m-d\TH:i:s.uP'),
        ];
    }
}
