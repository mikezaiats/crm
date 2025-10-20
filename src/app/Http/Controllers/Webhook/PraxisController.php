<?php

namespace App\Http\Controllers\Webhook;

use App\Payments\Praxis;
use App\Models\TemporaryFund;
use App\Models\PaymentGateway;
use App\Helpers\TransactionHelper;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use App\Models\PaymentMethodWebhookLog;

class PraxisController extends Controller
{
    protected $paymentGatewayConfig;

    protected $incoming_signature;

    protected $approvedStatus = ['approved'];

    protected $pendingStatus = ['initialized', 'pending', 'authorized'];

    protected $declinedStatus = ['rejected', 'cancelled', 'error'];

    public function status()
    {
        $data = request()->all();

        // Get Payment Gateway
        $paymentGateway = PaymentGateway::query()
            ->where('slug', 'praxis-cashier')->with([
                'paymentGatewayConfigs'
            ])
            ->first();

        // Log Webhook
        PaymentMethodWebhookLog::query()->create([
            'payment_gateway_id' => $paymentGateway?->id,
            'response' => [
                'request' => request()->all(),
                'header' => request()->headers->all(),
                'method' => request()->method(),
                'type' => 'webhook',
            ],
        ]);

        $response = [
            'status' => 0,
            'version' => Praxis::API_VERSION,
            'timestamp' => time()
        ];

        if (!$paymentGateway) {
            $response['description'] = 'payment gateway not found or configured';

            return response()->json($response);
        }

        $this->incoming_signature = request()->header('gt-authentication');

        $this->paymentGatewayConfig = $paymentGateway->paymentGatewayConfigs;

        $this->paymentGatewayConfig = $this->paymentGatewayConfig->mapWithKeys(function ($item) {
            return [$item['key'] => $item['value']];
        });

        // Check Hash signature
        if (!$this->checkHash($data)) {
            $response['description'] = 'hash received does not match';

            return response()->json($response);
        }

        $session_data = $data['session'] ?? [];
        $token = $session_data['order_id'] ?? null;
        $user_id = $session_data['cid'] ?? null;
        $status = $data['transaction']['transaction_status'] ?? 'unknown';
        $transaction_id = $data['transaction']['tid'] ?? null;

        $tempFundsObj = TemporaryFund::query()
        ->where([
            'status' => '0',
            'fund_token' => $token,
            'user_id' => $user_id,
        ])->first();

        if (!$tempFundsObj || !$paymentGateway) {
            $response['description'] = 'payment request not found';

            return response()->json($response);
        }

        if (!in_array($status, $this->pendingStatus)) {
            $tempFundsObj?->increment('attempts');

            if ($tempFundsObj->attempts > 1) {
                return false;
            }
        }

        if (in_array($status, $this->approvedStatus)) {
            $tempFundsObj->extra_transaction_id = $transaction_id;
            TransactionHelper::approve($tempFundsObj);
        } elseif (in_array($status, $this->declinedStatus)) {
            TransactionHelper::reject($tempFundsObj);
        }

        $response['description'] = $status . ' payment received';

        return response()->json($response);
    }

    public function checkHash($data)
    {
        $concatenated_string = $this->getConcatenatedString($data);

        $signature = hash('sha384', $concatenated_string);

        if ($signature == $this->incoming_signature) {
            return true;
        }

        return false;
    }

    private function getConcatenatedString($data): string
    {
        $concatenated_string = '';
        $concatenated_string .= $data['merchant_id'];
        $concatenated_string .= $data['application_key'];
        $concatenated_string .= $data['timestamp'];
        $concatenated_string .= $data['customer']['customer_token'];
        $concatenated_string .= $data['session']['order_id'];
        $concatenated_string .= $data['transaction']['tid'];
        $concatenated_string .= $data['transaction']['currency'];
        $concatenated_string .= $data['transaction']['amount'];
        $concatenated_string .= $data['transaction']['conversion_rate'];
        $concatenated_string .= $data['transaction']['processed_currency'];
        $concatenated_string .= $data['transaction']['processed_amount'];
        $concatenated_string .= $this->paymentGatewayConfig['MERCHANT_SECRET'];

        return $concatenated_string;
    }
}
