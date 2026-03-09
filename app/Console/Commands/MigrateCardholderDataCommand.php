<?php

namespace App\Console\Commands;

use App\Models\AppPaymentGateway;
use App\Models\PaymentGateway;
use App\Models\PaymentMethodWebhookLog;
use App\Models\TemporaryFund;
use Illuminate\Console\Command;
use Illuminate\Support\Collection;

class MigrateCardholderDataCommand extends Command
{
    protected $signature = 'mepspay:migrate-cardholder-data
                            {--dry-run : Preview changes without writing to database}';

    protected $description = 'Migrate cardholder data from webhook logs to app_payment_gateways extra_data';

    public function handle(): int
    {
        $dryRun = $this->option('dry-run');

        $paymentGateway = PaymentGateway::query()->where('slug', 'mepspay')->first();

        if (!$paymentGateway) {
            $this->error('MepsPay payment gateway not found.');

            return self::FAILURE;
        }

        $gatewayId = $paymentGateway->id;
        $this->info("MepsPay gateway ID: {$gatewayId}");

        // Pre-load all mepspay AppPaymentGateway rows indexed by account_number
        $apgByCard = AppPaymentGateway::query()
            ->where('payment_gateway_id', $gatewayId)
            ->whereNotNull('account_number')
            ->get()
            ->keyBy('account_number');

        $this->info("Found {$apgByCard->count()} AppPaymentGateway records.");

        $updated = 0;
        $matched = [];

        // Pass 1: Iterate webhook logs, match by card number, keep latest per card
        PaymentMethodWebhookLog::query()
            ->where('payment_gateway_id', $gatewayId)
            ->whereJsonContains('response->type', 'webhook')
            ->select(['id', 'response'])
            ->orderByDesc('id')
            ->chunk(500, function (Collection $logs) use ($apgByCard, &$matched): void {
                foreach ($logs as $log) {
                    $cardNumber = $log->response['request']['payment_info']['payment_description'] ?? null;

                    if (!$cardNumber || isset($matched[$cardNumber]) || !$apgByCard->has($cardNumber)) {
                        continue;
                    }

                    $matched[$cardNumber] = $this->extractCardholderData($log);
                }
            });

        $this->info('Pass 1 (by card number): matched ' . count($matched) . ' cards.');

        // Apply pass 1 updates
        foreach ($matched as $cardNumber => $data) {
            $apg = $apgByCard->get($cardNumber);

            if (!$dryRun) {
                $apg->update(['extra_data' => $data]);
            }

            $updated++;
        }

        // Pass 2: For unmatched rows, query TemporaryFund for order_ids, then fetch those specific webhooks by cart_id
        $unmatchedApgs = $apgByCard->reject(fn ($apg) => isset($matched[$apg->account_number]));
        $pass2Updated = 0;

        if ($unmatchedApgs->isNotEmpty()) {
            // Get latest order_id per app_payment_id (keyed by app_payment_id)
            $fundOrderIds = TemporaryFund::query()
                ->where('payment_gateway_id', $gatewayId)
                ->whereIn('app_payment_id', $unmatchedApgs->pluck('id'))
                ->whereNotNull('order_id')
                ->orderByDesc('id')
                ->pluck('order_id', 'app_payment_id');

            if ($fundOrderIds->isNotEmpty()) {
                // Flip to order_id => app_payment_id for lookup
                $orderToApgId = [];
                foreach ($fundOrderIds as $apgId => $orderId) {
                    if (!isset($orderToApgId[$orderId])) {
                        $orderToApgId[$orderId] = $apgId;
                    }
                }

                // Batch query webhooks by cart_id in chunks of 200 order_ids
                $orderIdChunks = array_chunk(array_keys($orderToApgId), 200);

                foreach ($orderIdChunks as $orderIdBatch) {
                    $logs = PaymentMethodWebhookLog::query()
                        ->where('payment_gateway_id', $gatewayId)
                        ->whereJsonContains('response->type', 'webhook')
                        ->whereRaw(
                            "JSON_UNQUOTE(JSON_EXTRACT(response, '$.request.cart_id')) IN (" .
                            implode(',', array_fill(0, count($orderIdBatch), '?')) . ')',
                            $orderIdBatch
                        )
                        ->orderByDesc('id')
                        ->get(['id', 'response']);

                    $matchedCartIds = [];
                    foreach ($logs as $log) {
                        $cartId = $log->response['request']['cart_id'] ?? null;

                        if (!$cartId || isset($matchedCartIds[$cartId]) || !isset($orderToApgId[$cartId])) {
                            continue;
                        }

                        $apgId = $orderToApgId[$cartId];
                        $apg = $unmatchedApgs->firstWhere('id', $apgId);

                        if (!$apg) {
                            continue;
                        }

                        $data = $this->extractCardholderData($log);

                        if (!$dryRun) {
                            $apg->update(['extra_data' => $data]);
                        }

                        $updated++;
                        $pass2Updated++;
                        $matchedCartIds[$cartId] = true;
                    }
                }
            }
        }

        $this->info("Pass 2 (by order_id): matched {$pass2Updated} cards.");

        $notFound = $apgByCard->count() - $updated;
        $label = $dryRun ? 'Would update' : 'Updated';
        $this->info("{$label}: {$updated}");
        $this->info("No webhook data found: {$notFound}");

        return self::SUCCESS;
    }

    /**
     * @return array{name: ?string, country: ?string, state: ?string, card_number: ?string, bank_name: ?string, currency: ?string}
     */
    private function extractCardholderData(PaymentMethodWebhookLog $log): array
    {
        $request = $log->response['request'] ?? [];
        $customerDetails = $request['customer_details'] ?? [];
        $paymentInfo = $request['payment_info'] ?? [];

        return [
            'name' => $customerDetails['name'] ?? null,
            'country' => $customerDetails['country'] ?? null,
            'state' => $customerDetails['state'] ?? null,
            'card_number' => $paymentInfo['payment_description'] ?? null,
            'bank_name' => $paymentInfo['issuerName'] ?? null,
            'currency' => $request['cart_currency'] ?? null,
            'payment_method' => $paymentInfo['payment_method'] ?? null,
            'card_scheme' => $paymentInfo['card_scheme'] ?? null,
        ];
    }
}
