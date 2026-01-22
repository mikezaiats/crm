<?php

/**
 * Description of TransferDepositions
 *
 * @author a.aleasha & m.alqum
 */

namespace App\Libraries\Manaf;

use App\Models\ErrorLog;
use App\Models\ManafBankAccountLookup;
use App\Models\Transaction;

class TransferDepositions extends Manaf
{
    public const JOD_TO_USD_RATE = 0.708;

    public function transferDeposition(array $params): array
    {
        return $this->execute('api/Transactions/TransfersDeposition', 'POST', $params);
    }

    public function transferDepositionByTradeNumber(array $params): array
    {
        return $this->execute('api/Transactions/TransfersDepositionByTradeNumber', 'POST', $params);
    }

    public function transferDepositionByAccountType(array $params): array
    {
        return $this->execute('api/Transactions/TransfersDepositionByAccountType', 'POST', $params);
    }

    public function executeTransferDeposition(array $params): array
    {
        return $this->execute('api/Transactions/ExecuteTransfersDeposition', 'POST', $params);
    }

    public function getParametersFromObject(Transaction $transaction): array
    {
        $this->processApplication($transaction);

        $bankAccountDetails = $this->getBankAccountDetails($transaction);
        $acc_bank = $this->getBank($bankAccountDetails);

        if (!$acc_bank) {
            ErrorLog::query()->create([
                'user_id' => $transaction?->application?->mainUser?->id,
                'application_id' => $transaction?->application_id,
                'table_name' => 'TransferDepositions > getParametersFromObject',
                'error' => 'Bank not found with source: ' . $transaction->source .
                            ' and app payment: ' . $transaction->app_payment_id .
                            ' and site bank: ' . $transaction->site_bank_id,
            ]);
        }

        $recAmount = $this->calculateRecAmount($transaction);
        $bankAmount = $this->calculateBankAmount($acc_bank, $transaction);

        return $this->prepareResponse($transaction, $acc_bank, $bankAmount, $recAmount);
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
        return ($transaction->reqCurrency->code == 'JOD')
            ? $transaction->req_amount / self::JOD_TO_USD_RATE
            : $transaction->req_amount;
    }

    private function calculateBankAmount($acc_bank, Transaction $transaction): float
    {
        if ($acc_bank?->currency == 'USD' && $transaction->reqCurrency->code == 'JOD') {
            return $transaction->req_amount / self::JOD_TO_USD_RATE;
        }

        if ($acc_bank?->currency == 'JOD' && $transaction->reqCurrency->code == 'USD') {
            return $transaction->req_amount * self::JOD_TO_USD_RATE;
        }

        return $transaction->req_amount;
    }

    private function prepareResponse(Transaction $transaction, $acc_bank, float $bankAmount, float $recAmount): array
    {
        // refresh the transaction to get the latest data
        $transaction->refresh();

        $extra_ta_id = $transaction->extra_transaction_id ?? 'N/A';

        $description = implode(' - ', [
            $transaction->application->mainUser->full_name,
            "App ID: {$transaction->application_id}",
            $acc_bank->bankLookup->bank_code,
            $acc_bank->currency,
            'Deposit',
            "Ref: {$transaction->id}",
            "Trans. ID: $extra_ta_id",
            "Comment: {$transaction->comment}"
        ]);

        return [
            'tradeNumber' => $transaction->recMtAccount?->login ?? null,
            'bankAmount' => $this->formatAmountValue($bankAmount, $acc_bank->currency),
            'transferAmount' => $this->formatAmountValue($recAmount, $transaction->recCurrency?->code),
            'settlementDays' => 1,
            'transferNo' => $transaction->id,
            'description' => $description,
            'descriptionEn' => $description,
            'depositionBankID' => $acc_bank->manaf_bank_account_id,
            'bankID' => $acc_bank->bankLookup->manaf_bank_id,
        ];
    }
}
