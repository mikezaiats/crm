<?php

/**
 * Description of ChequeDepositions
 *
 * @author a.aleasha
 */

namespace App\Libraries\Manaf;

use App\Helpers\ExchangeRateHelper;
use App\Models\AppPaymentBank;
use App\Models\ManafBankAccountLookup;

class ChequeDepositions extends Manaf
{
    public function depositionByTradeNumber(array $params): array
    {
        return $this->execute('api/Transactions/ChequeDepositionByTradeNumber', 'POST', $params);
    }

    public function depositionByAccountType(array $params): array
    {
        return $this->execute('api/Transactions/ChequeDepositionByAccountType', 'POST', $params);
    }

    public function getParametersFromObject($object): array
    {
        $payment_type = $object->appPayment;

        # if payment_type is instance of AppPaymentBank then get bank details from AppPaymentBank
        if ($payment_type instanceof AppPaymentBank) {
            $account_number = $payment_type->account_number;
        } else {
            $account_number = $payment_type->slug;
        }

        $account = ManafBankAccountLookup::query()->where('account_number', $account_number)->first();

        if ($account->currency == 'jod') {
            $bank_amount = ExchangeRateHelper::getExchangeRate([
                'from_currency' => $object->recCurrency->currency_name,
                'to_currency' => 'jod',
                'transfer_amount' => $object->rec_amount,
            ]);

            if ($bank_amount['status'] == 'success') {
                $recAmount = $bank_amount['data']['net_amount'];
            }
        } else {
            $recAmount = $object->rec_amount;
        }

        return [
            'tradeNumber' => $object->senderMtAccount->login,
            'transferBankID' => $account->bankLookup->id,
            'depositionBankID' => 2,
            'bankAccountNo' => $account->account_number,
            'bankID' => $account->bankLookup->id,
            'description' => '',
            'descriptionEn' => '',
            'settlementDays' => 9,
            'chequeNo' => 10,
            'chequeDate' => $object->created_at,
            'customerAccountAmount' => $object->req_amount,
            'bankAmount' => $recAmount,
            'depositorIsNotAccountOwner' => false,
            'directToBank' => true,
        ];
    }
}
