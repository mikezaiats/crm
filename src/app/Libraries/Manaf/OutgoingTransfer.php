<?php

/**
 * Description of Outgoing Transfer
 *
 * @author a.aleasha & m.alqum
 */

namespace App\Libraries\Manaf;

use App\Models\ErrorLog;
use App\Models\ManafBankAccountLookup;
use App\Models\Transaction;

class OutgoingTransfer extends Manaf
{
    public const JOD_TO_USD_RATE = 0.708;

    public function outgoingTransferByTradeNumber(array $params): array
    {
        return $this->execute('api/Transactions/OutgoingTransferByTradeNumber', 'POST', $params);
    }

    public function outgoingTransferByAccountType(array $params): array
    {
        return $this->execute('api/Transactions/OutgoingTransferByAccountType', 'POST', $params);
    }

    public function getParametersFromObject(Transaction $transaction): array
    {
        $this->processApplication($transaction);

        $bankAccountDetails = $this->getBankAccountDetails($transaction);
        $accBank = $this->getBank($bankAccountDetails);

        if (!$accBank) {
            ErrorLog::query()->create([
                'user_id' => $transaction?->application?->mainUser?->id,
                'application_id' => $transaction?->application_id,
                'table_name' => 'OutgoingTransfer > getParametersFromObject',
                'error' => 'Bank not found with source: ' . $transaction->source .
                    ' and app payment: ' . $transaction->app_payment_id .
                    ' and site bank: ' . $transaction->site_bank_id,
            ]);
        }

        $recAmount = $this->calculateRecAmount($transaction);

        $bankAmount = $this->calculateBankAmount($transaction, $accBank);

        return $this->prepareResponse($transaction, $accBank, $recAmount, $bankAmount);
    }

    private function processApplication(Transaction $transaction): void
    {
        if (!$this->getManafApplicationId($transaction->application)) {
            $this->insertApplicationToManaf($transaction->application);
        }
    }

    private function getBankAccountDetails(Transaction $transaction): array
    {
        if (isset($transaction->siteBank)) {
            return ['iban' => $transaction->siteBank->beneficiary_account_number];
        }

        return ['bank_code' => $transaction->paymentGateway?->slug];
    }

    private function getBank(array $bankAccountDetails): object
    {
        if (isset($bankAccountDetails['iban']) && !blank($bankAccountDetails['iban'])) {
            return ManafBankAccountLookup::query()->where('iban', $bankAccountDetails['iban'])->first();
        }

        return ManafBankAccountLookup::query()
            ->whereHas('bankLookup', function ($q) use ($bankAccountDetails) {
                $q->where('bank_code', $bankAccountDetails['bank_code']);
            })->first();
    }

    private function calculateRecAmount(Transaction $transaction): float
    {
        return ($transaction->reqCurrency->code === 'JOD')
            ? $transaction->req_amount / self::JOD_TO_USD_RATE
            : $transaction->req_amount;
    }

    private function calculateBankAmount(Transaction $transaction, $accBank): float
    {
        if ($accBank->currency == 'USD' && $transaction->reqCurrency->code == 'JOD') {
            return $transaction->req_amount / self::JOD_TO_USD_RATE;
        }

        if ($accBank->currency == 'JOD' && $transaction->reqCurrency->code == 'USD') {
            return $transaction->req_amount * self::JOD_TO_USD_RATE;
        }

        return $transaction->req_amount;
    }

    private function prepareResponse(Transaction $transaction, $accBank, float $recAmount, float $bankAmount): array
    {
        // refresh the transaction to get the latest data
        $transaction->refresh();

        $extra_ta_id = $transaction->extra_transaction_id ?? 'N/A';

        $description = implode(' - ', [
            $transaction->application->mainUser->full_name,
            "App ID: {$transaction->application_id}",
            $accBank->bankLookup->bank_code,
            $accBank->currency,
            'Withdrawal',
            "Ref: {$transaction->id}",
            "Trans. ID: $extra_ta_id",
            "Comment: {$transaction->comment}"
        ]);

        return [
            'tradeNumber' => $transaction->senderMtAccount?->login ?? null,
            'transferBankID' => $accBank->manaf_bank_account_id,
            'bankID' => $accBank->bankLookup?->manaf_bank_id,
            'transferNo' => $transaction->id,
            'transferAmountInCustomerAccountCurrency' => $this->formatAmountValue($recAmount, $transaction->recCurrency?->code),
            'transferAmountInBankCurrency' => $this->formatAmountValue($bankAmount, $accBank->currency),
            'description' => $description,
            'descriptionEn' => $description,
            'transferDate' => $transaction->executed_at,
            'noFees' => true,
            'transferReason' => 1
        ];
    }
}
