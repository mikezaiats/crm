<?php

namespace App\Payments;

use Exception;
use SimpleXMLElement;
use App\Models\Currency;
use App\Models\ErrorLog;
use App\Models\PaymentGatewayConfig;
use Illuminate\Support\Facades\Http;

class Help2Pay
{
    // 000 Success Deposit process is successful.
    // 002 Error happens on the time of transfer.
    // 001 Failed Transfer process is incomplete. Possible reasons: The Bank or the user terminates the process before it is completed.
    // 006 Approved The transfer approve by Gateway after verified that the transfer was completed.
    // 007 Rejected The transfer reject by Gateway after verifying the transfer was not completed or failed.
    // 008 Canceled The transfer has been canceled.
    // 009 Pending The transfer still in pending status.

    public static $approvedStatues = ['000', '006'];

    public static $rejectedStatues = ['001', '007', '008'];

    public const CURRENCIES = [
        'IDR' => [
            'currency' => 'Indonesian Rupiah',
            'code' => 'IDR',
            'min' => 200000.00,
            'max' => 200000000.00,
        ],
        'MYR' => [
            'currency' => 'Malaysia Ringgit',
            'code' => 'MYR',
            'min' => 50.00,
            'max' => 50000.00,
        ],
        'THB' => [
            'currency' => 'Thai Baht',
            'code' => 'THB',
            'min' => 500.00,
            'max' => 500000.00,
        ],
        'VND' => [
            'currency' => 'Vietnamese Dong',
            'code' => 'VND',
            'min' => 300000.00,
            'max' => 300000000.00,
        ],
    ];

    public const DEPOSIT_BANKS = [
        'IDR' => [
            'BCA' => 'Bank Central Asia',
            'BNI' => 'Bank Negara Indonesia',
            'BRI' => 'Bank Rakyat Indonesia',
            'CIMBN' => 'CIMB Niaga',
            'MBBI' => 'Bank Maybank Indonesia',
        ],
        'MYR' => [
            'MBB' => 'Maybank Berhad',
            'PBB' => 'Public Bank Berhad',
            'CIMB' => 'CIMB Bank Berhad',
            'HLB' => 'Hong Leong Bank Berhad',
            'RHB' => 'RHB Banking Group',
            'AMB' => 'AmBank Group',
            'BIMB' => 'Bank Islam Malaysia',
        ],
        'THB' => [
            'KKR' => 'Karsikorn Bank (K-Bank)',
            'BBL' => 'Bangkok Bank',
            'SCB' => 'Siam Commercial Bank',
            'KTB' => 'Krung Thai Bank',
            'BOA' => 'Bank of Ayudhya (Krungsri)',
        ],
        'VND' => [
            'TCB' => 'Techcombank',
            'SACOM' => 'Sacombank',
            'VCB' => 'Vietcombank',
            'ACB' => 'Asia Commercial Bank',
            'DAB' => 'DongA Bank',
            'VTB' => 'Vietinbank',
            'BIDV' => 'Bank for Investment and Development of Vietnam',
            'EXIM' => 'Eximbank Vietnam',
        ],
    ];

    public $merchantCode;

    public $authenticationCode;

    public $transactionMerchentRef;

    public $transactionBackUrl;

    public $transactionFrontUrl;

    public $transactionCurrency;

    public $transactionBank;

    public $transactionAmount;

    public static function getMessages($messageCode)
    {
        $messages = [
            'AccountPassword' => 'User key in wrong account password',
            'AccountSetting' => 'User’s bank account not able to login/bank account setup not complete',
            'ATMApproveRequired' => 'ATM approve is required',
            'Blacklisted' => 'User is blacklisted',
            'Insufficient Fund' => 'User’s bank account is insufficient fund',
            'InvalidTAC' => 'User key in invalid TAC in any transfer step',
            'Maintenance' => 'User’s bank is under maintenance',
            'Session' => 'Session time out',
            'TimeOutTAC' => 'TAC time out in any transfer step',
            'TransactionDeclined' => 'User’s transaction is declined by bank',
            'TransactionLimit' => 'User’s bank account hit transaction limit per transaction/daily',
            'InsufficientFund' => 'Insufficient Funds',
        ];

        if ($messageCode && array_key_exists($messageCode, $messages)) {
            return $messages[$messageCode];
        }

        return $messageCode;
    }

    public function setApiCredentials($merchantCode, $authenticationCode)
    {
        $this->merchantCode = $merchantCode;
        $this->authenticationCode = $authenticationCode;
    }

    public function initiateDeposit(array $deposit_details)
    {
        $this->setTransactionAmount($deposit_details['amount']);
        $this->setTransactionBank($deposit_details['bank_name']);
        $this->setTransactionCurrency($deposit_details['currency']);
        $this->setTransactionFrontUrl($deposit_details['front_url']);
        $this->setTransactioBackUrl($deposit_details['back_url']);
        $this->setTransactionMerchentRef($deposit_details['merchent_ref']);

        return $this->initiateTransaction();
    }

    public function initiateWithdrawal(array $withdrawal_details): array
    {
        $this
            ->setTransactionAmount($withdrawal_details['amount'])
            ->setTransactionCurrency($withdrawal_details['currency']);

        $data = [
            'MerchantCode' => (string) $this->merchantCode,
            'CurrencyCode' => (string) $this->transactionCurrency,
            'Amount' => (string) $this->transactionAmount,
            'TransactionID' => $withdrawal_details['merchent_ref'],
            'ReturnURI' => route('help2pay-transaction-withdraw-status'),
            'MemberCode' => (string) $withdrawal_details['client_user_id'],
            'TransactionDateTime' => date('Y-m-d h:i:sA', $withdrawal_details['createdAt']),
            'ClientIP' => ip_address(),
            'BankCode' => $withdrawal_details['bank_code'],
            'toBankAccountName' => $withdrawal_details['beneficiary_name'],
            'toBankAccountNumber' => (string) $withdrawal_details['account_number'],
        ];
        $data['Key'] = md5(
            $data['MerchantCode'].$data['TransactionID'].$data['MemberCode'].$data['Amount'].
                $data['CurrencyCode'].date('YmdHis', $withdrawal_details['createdAt']).$data['toBankAccountNumber'].$this->authenticationCode
        );

        return $data;
    }

    private function setTransactionAmount($transactionAmount)
    {
        $this->transactionAmount = $transactionAmount;

        return $this;
    }

    private function setTransactionBank($transactionBank)
    {
        $this->transactionBank = $transactionBank;

        return $this;
    }

    private function setTransactionCurrency($transactionCurrency)
    {
        $this->transactionCurrency = $transactionCurrency;

        return $this;
    }

    private function setTransactionFrontUrl($transactionFrontUrl)
    {
        $this->transactionFrontUrl = $transactionFrontUrl;

        return $this;
    }

    private function setTransactioBackUrl($transactionBackUrl)
    {
        $this->transactionBackUrl = $transactionBackUrl;

        return $this;
    }

    private function setTransactionMerchentRef($transactionMerchentRef)
    {
        $this->transactionMerchentRef = $transactionMerchentRef;

        return $this;
    }

    private function initiateTransaction()
    {
        $now = time() - date('Z') + (8 * 60 * 60);
        $data = [
            'Merchant' => $this->merchantCode,
            'Currency' => $this->transactionCurrency,
            'Reference' => $this->transactionMerchentRef,
            'Amount' => $this->transactionAmount,
            'FrontURI' => $this->transactionFrontUrl,
            'BackURI' => $this->transactionBackUrl,
            'Bank' => $this->transactionBank,
            'Note' => 'INGOT Brokers Online Funding',
            'Customer' => auth()->id(),
            'Datetime' => date('Y-m-d h:i:sA', $now),
            'Language' => 'en-us',
            'ClientIP' => ip_address(),
        ];

        $key_string = (
            $data['Merchant'].$data['Reference'].$data['Customer'].$data['Amount'].
            $data['Currency'].date('YmdHis', $now).$this->authenticationCode.$data['ClientIP']
        );

        $data['Key'] = md5($key_string);

        return $data;
    }

    public static function handleHelp2payPayment($request, $user, $transaction)
    {
        $status = 'failed';
        $slug = 'help2pay';

        $currency = Currency::id($transaction->rec_currency)->first();
        $beneficiary_name = $request->get('beneficiary_name');

        $aff_website_name = $user->application->affiliateWebsite->name;
        $payment_config = PaymentGatewayConfig::getPaymentGatewayConfig($slug, null, $aff_website_name);

        if ($payment_config
            && array_key_exists('MERCHANT_ID', $payment_config)
            && array_key_exists('SECURITY_CODE', $payment_config)
            && array_key_exists('WITHDRAW_BASE_URL', $payment_config)
        ) {
            $body = null;

            try {
                $merchantId = $payment_config['MERCHANT_ID'];
                $securityCode = $payment_config['SECURITY_CODE'];
                $redirectUrl = $payment_config['WITHDRAW_BASE_URL'];

                $amount = (int) $request->get('rec_amount');
                $amount = number_format($amount, 4, '.', '');
                $transaction_id = $transaction->extra_transaction_id;

                $api = new Help2Pay();
                $api->setApiCredentials($merchantId, $securityCode);

                $data = $api->initiateWithdrawal([
                    'amount' => $amount,
                    'currency' => $currency->code,
                    'merchent_ref' => $transaction_id,
                    'bank_code' => $transaction->appPaymentBank->bank_name,
                    'account_number' => $transaction->appPaymentBank->account_number,
                    'client_user_id' => $user->id,
                    'createdAt' => $transaction->created_at->timestamp,
                    'beneficiary_name' => $beneficiary_name,
                ]);

                $response = Http::asForm()
                ->when(is_local_env(), function ($v) {
                    return $v->withoutVerifying();
                })->post($redirectUrl, $data);
                if ($response->getStatusCode() <= 201) {
                    $body = $response->body();
                    $xml = new SimpleXMLElement($body);
                    if (isset($xml->statusCode) && $xml->statusCode == '000') {
                        $status = 'success';
                    }
                } else {
                    ErrorLog::query()->create([
                        'user_id' => $user->id,
                        'application_id' => $user->application_id,
                        'table_name' => 'help2pay',
                        'ip_address' => ip_address(),
                        'request' => json_encode($request->request->all()),
                        'debug' => $response,
                    ]);
                }
            } catch (Exception $e) {
                ErrorLog::query()->create([
                    'user_id' => $user->id,
                    'application_id' => $user->application_id,
                    'table_name' => 'help2pay',
                    'error' => $e,
                    'ip_address' => ip_address(),
                    'request' => json_encode($request->request->all()),
                    'debug' => $body,
                ]);
            }
        }

        return $status;
    }
}
