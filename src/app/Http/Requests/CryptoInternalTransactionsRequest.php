<?php

namespace App\Http\Requests;

use App\Models\PaymentGateway;
use App\Models\PaymentGatewayConfig;
use Illuminate\Foundation\Http\FormRequest;
use App\Rules\ValidEthereumWalletAddress;
use App\Rules\ValidTronWalletAddress;
use App\Rules\ValidBitcoinWalletAddress;
use App\Libraries\PaymentsApi\Tronscan\Tether;
use App\Libraries\PaymentsApi\Tronscan\Helper\UtilityHelper;
use App\Libraries\PaymentsApi\Blockchain\Blockchain;
use App\Libraries\PaymentsApi\Etherscan\Etherscan;
use App\Helpers\ExchangeRateHelper;

class CryptoInternalTransactionsRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    private function calculateEthereumAmount($value)
    {
        // Convert Wei to Ether
        $valueInEther = bcdiv(hexdec($value), '1000000000000000000', 18); // 1 Ether = 10^18 Wei

        $dataRequest = [
            'transfer_amount' => $valueInEther,
            'from_currency' => 'ETH',
            'to_currency' => 'USD',
        ];
        $pairDetails = ExchangeRateHelper::getExchangeRate($dataRequest);
        if ($pairDetails['status'] == 'success') {
            $usdAmount = $pairDetails['data']['net_amount'];

            return $usdAmount;
        }
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        $rules = [];

        $gateway_slug = null;
        $payment_gateway_id = $this->get('gateway_id');

        if ($payment_gateway_id) {
            $gateway_slug = PaymentGateway::query()->where('id', $payment_gateway_id)->pluck('slug')->first();
        }

        $rules += [
            'gateway_id' => ['required', 'numeric', 'exists:payment_gateways,id,deleted_at,NULL'],
            'type' => 'required|in:funding,internal-transfer,swaps,settlements',
            'comment' => 'nullable',
            'tx_hash' => [
                'required',
                'string',
                'unique:transactions,extra_transaction_id,NULL,id,deleted_at,NULL',
                'unique:crypto_internal_transactions,tx_hash,NULL,id,deleted_at,NULL'
            ],
        ];

        $payment_config = PaymentGatewayConfig::getPaymentGatewayConfig($gateway_slug);

        if (in_array($gateway_slug, ['ethereum', 'tether-usdt'])) {
            $rules['tx_hash'][] = 'regex:/^(0x)?([A-Fa-f0-9]{64})$/';
            $rules['tx_hash'][] = 'size:66';
            $rules['from'][] = new ValidEthereumWalletAddress();
            $rules['to'][] = new ValidEthereumWalletAddress();

            if ($payment_config && array_key_exists('API_KEY', $payment_config)) {
                $apiKey = $payment_config['API_KEY'];
                $etherscan = new Etherscan($apiKey);
                $transaction = $etherscan->api('proxy')->getTransactionByHash($this->get('tx_hash'));
                if ($transaction && array_key_exists('result', $transaction)) {
                    $transaction = $transaction['result'];
                    $this->replace([
                        'to' => strtolower($this->get('to')),
                        'from' => strtolower($this->get('from')),
                        'tx_hash' => strtolower($this->get('tx_hash')),
                        'type' => $this->get('type'),
                        'gateway_id' => $this->get('gateway_id'),
                        'comment' => $this->get('comment'),
                    ]);
                    request()->merge([
                        'amount' => $this->calculateEthereumAmount($transaction['value']),
                    ]);
                    $rules['from'][] = 'in:' . strtolower($transaction['from']);
                    $rules['to'][] = 'in:' . strtolower($transaction['to']);
                }
            }
        } elseif (in_array($gateway_slug, ['bitcoin'])) {
            $rules['tx_hash'][] = 'size:64';
            $rules['from'][] = new ValidBitcoinWalletAddress();
            $rules['to'][] = new ValidBitcoinWalletAddress();

            $blockchain = new Blockchain();

            // Check Bitcoin Transaction using the explorer
            $transaction = $blockchain->Explorer->getTransaction($this->get('tx_hash'));
            $transactionOutputs = $transaction->outputs;
            $transactionInputs = $transaction->inputs;
            $outputs = [];
            $inputs = [];
            foreach ($transactionOutputs as $output) {
                $outputs[] = $output->address;
                if (!$output->spent && strtoupper($output->address) == strtoupper($this->get('to'))) {
                    request()->merge([
                        'amount' => $blockchain->Rates->toUSD($output->int_value, $transaction->time_millis),
                    ]);
                }
            }

            foreach ($transactionInputs as $input) {
                $inputs[] = $input->address;
            }
            $rules['from'][] = 'in:' . implode(',', (array) $inputs);
            $rules['to'][] = 'in:' . implode(',', (array) $outputs);
        } elseif (in_array($gateway_slug, ['tron-usdt'])) {
            $rules['tx_hash'][] = 'size:64';
            $rules['from'][] = new ValidTronWalletAddress();
            $rules['to'][] = new ValidTronWalletAddress();

            // Check Tron Transaction using the explorer
            if ($payment_config && array_key_exists('API_KEY', $payment_config)) {
                $apiKey = $payment_config['API_KEY'];
                $tronScan = new Tether($apiKey);
                $transaction = $tronScan->getTransaction($this->get('tx_hash'));

                if ($transaction
                    && array_key_exists('contractRet', $transaction)
                    && array_key_exists('trc20TransferInfo', $transaction)
                ) {
                    if ($transaction['contractRet'] == 'SUCCESS'
                        && $transaction['trc20TransferInfo'][0]['symbol'] == 'USDT'
                    ) {
                        $rules['from'][] = 'in:' . $transaction['trc20TransferInfo'][0]['from_address'];
                        $rules['to'][] = 'in:' . $transaction['trc20TransferInfo'][0]['to_address'];
                        request()->merge([
                            'amount' => UtilityHelper::convertTetherAmount($transaction['trc20TransferInfo'][0]),
                        ]);
                    }
                }
            }
        }

        return $rules;
    }
}
