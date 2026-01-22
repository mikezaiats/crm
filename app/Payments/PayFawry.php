<?php

namespace App\Payments;

use App\Models\Currency;
use Exception;
use Illuminate\Http\JsonResponse;

class PayFawry
{
    private mixed $merchantCode;

    private mixed $secureKey;

    public const PAYMENT_METHODS = [
        //        'card_payment',
        //        '3d_secure_card_payment',
        //        'authorize_and_capture_payment',
        'e_wallet_payment',
        'payment_request_using_reference_number',
    ];

    public const PAYMENT_METHODS_MAP = [
        'e_wallet_payment' => 'MWALLET',
        'payment_request_using_reference_number' => 'PayAtFawry',
    ];

    public function __construct($payment_config)
    {
        $this->merchantCode = $payment_config['MERCHANT_CODE'];
        $this->secureKey = $payment_config['SECURITY_KEY'];
    }

    /**
     * Initiate a FawryPay Payment.
     *
     * @throws Exception
     */
    public function initiatePayment($data): JsonResponse
    {
        $merchantRefNum = $this->generateMerchantRefNumber();

        $paymentMethod = array_key_exists($data['payment_method'], self::PAYMENT_METHODS_MAP)
            ? self::PAYMENT_METHODS_MAP[$data['payment_method']]
            : null;

        $currencyCode = Currency::query()->where('id', $data['currency'])->first()->code;

        $signature = $this->generateSignature(
            merchantCode: $this->merchantCode,
            merchantRefNum: $merchantRefNum,
            returnUrl: route('client-wallet-summary'),
            price: $data['amount'],
            secureHashKey: $this->secureKey,
        );

        $payload = [
            'merchantCode' => $this->merchantCode,
            'merchantRefNum' => $merchantRefNum,
            'customerName' => $data['full_name'],
            'customerMobile' => $data['phone_number'],
            'customerEmail' => $data['email'],
            'amount' => $data['amount'],
            'signature' => $signature,
            'paymentMethod' => $paymentMethod,
            'currencyCode' => $currencyCode,
            'language' => 'en-gb',
            'chargeItems' => [
                [
                    'itemId' => '1',
                    'description' => '1',
                    'price' => $data['amount'],
                    'quantity' => '1',
                ],
            ],
            'returnUrl' => route('client-wallet-summary'),
            'orderWebHookUrl' => route('fawry-transaction'),
            'description' => 'INGOT Brokers Online Funding',
        ];

        return response()->json([
            'success' => true,
            'data' => $payload,
        ]);
    }

    /**
     * Generate Signature for Payment Request.
     */
    private function generateSignature($merchantCode, $merchantRefNum, $returnUrl, $price, $secureHashKey): string
    {
        $customerProfileId = '';
        $quantity = $itemId = 1;

        $formattedPrice = number_format((float) $price, 2, '.', '');

        $concatenatedString = $merchantCode
            .$merchantRefNum
            .$customerProfileId
            .$returnUrl
            .$itemId
            .$quantity
            .$formattedPrice
            .$secureHashKey;

        return hash('sha256', $concatenatedString);
    }

    /**
     * Generate unique merchant ref number.
     */
    private function generateMerchantRefNumber(): string
    {
        $prefix = date('Ymd-his-');
        $randomString = bin2hex(random_bytes(10));

        return $prefix.$randomString;
    }
}
