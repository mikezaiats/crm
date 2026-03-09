<?php

namespace App\Services\HedgingAutomation\Rules\Common;

use App\Models\AppPaymentGateway;
use App\Models\Country;
use App\Models\PaymentMethodWebhookLog;
use App\Models\TemporaryFund;
use App\Models\Transaction;
use App\Models\User;
use App\Services\HedgingAutomation\Rules\BaseHedgingRule;

class CardholderMatchRule extends BaseHedgingRule
{
    private const ASSIGNEE_ROLE = 'jr-payment-analyst';

    private const SUPPORTED_SLUGS = ['mepspay'];

    private const NAME_MATCH_THRESHOLD = 80.0;

    public function matches(User $user, float $amount, string $transactionType, ?Transaction $transaction = null): bool
    {
        if (!$transaction) {
            return false;
        }

        $paymentGateway = $transaction->paymentGateway;
        if (!$paymentGateway || !in_array($paymentGateway->slug, self::SUPPORTED_SLUGS)) {
            return false;
        }

        $cardholderData = $this->getCardholderData($user, $paymentGateway->id, $transaction);
        if (!$cardholderData) {
            return false;
        }

        $violations = [];

        $nameMatch = $this->checkName($user, $cardholderData['name']);
        if ($nameMatch !== null) {
            $violations[] = $nameMatch;
        }

        $countryMatch = $this->checkCountry($user, $cardholderData['country']);
        if ($countryMatch !== null) {
            $violations[] = $countryMatch;
        }

        if (!empty($violations)) {
            return $this->fail(self::ASSIGNEE_ROLE, implode(' ', $violations));
        }

        return $this->pass(self::ASSIGNEE_ROLE, 'Checks have been completed successfully.');
    }

    /**
     * @return array{name: string, country: string}|null
     */
    private function getCardholderData(User $user, int $paymentGatewayId, ?Transaction $transaction = null): ?array
    {
        $appPaymentGateway = $transaction?->appPaymentGateway;

        if (!$appPaymentGateway) {
            $appPaymentGateway = AppPaymentGateway::query()
                ->where('application_id', $user->application_id)
                ->where('payment_gateway_id', $paymentGatewayId)
                ->latest()
                ->first();
        }

        if (!$appPaymentGateway) {
            return null;
        }

        // If extra_data exists, use it directly
        $extraData = $appPaymentGateway->extra_data;
        if ($extraData && !empty($extraData['name'])) {
            return [
                'name' => $extraData['name'],
                'country' => $extraData['country'] ?? null,
            ];
        }

        // Fallback: query webhook logs, backfill extra_data for future calls
        $webhookData = $this->getCardholderDataFromWebhook($user, $paymentGatewayId);
        if (!$webhookData) {
            return null;
        }

        $appPaymentGateway->update(['extra_data' => $webhookData]);

        return [
            'name' => $webhookData['name'],
            'country' => $webhookData['country'] ?? null,
        ];
    }

    /**
     * @return array{name: ?string, country: ?string, state: ?string, card_number: ?string, bank_name: ?string, currency: ?string, payment_method: ?string, card_scheme: ?string}|null
     */
    private function getCardholderDataFromWebhook(User $user, int $paymentGatewayId): ?array
    {
        $latestFund = TemporaryFund::query()
            ->where('user_id', $user->id)
            ->where('payment_gateway_id', $paymentGatewayId)
            ->whereNotNull('order_id')
            ->latest()
            ->first();

        if (!$latestFund) {
            return null;
        }

        $webhookLog = PaymentMethodWebhookLog::query()
            ->where('payment_gateway_id', $paymentGatewayId)
            ->whereJsonContains('response->type', 'webhook')
            ->whereRaw("JSON_UNQUOTE(JSON_EXTRACT(response, '$.request.cart_id')) = ?", [$latestFund->order_id])
            ->first();

        if (!$webhookLog) {
            return null;
        }

        $request = $webhookLog->response['request'] ?? [];
        $customerDetails = $request['customer_details'] ?? [];
        $paymentInfo = $request['payment_info'] ?? [];

        if (empty($customerDetails['name'])) {
            return null;
        }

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

    private function checkName(User $user, string $cardholderName): ?string
    {
        $cardName = mb_strtolower(trim($cardholderName));
        $isArabicCard = (bool) preg_match('/\p{Arabic}/u', $cardName);
        $candidates = $this->getNameCandidates($user, $isArabicCard);

        // Layer 1: Full-string similar_text against all full name candidates
        $bestFullMatch = 0.0;
        foreach ($candidates['full_names'] as $fullName) {
            similar_text(mb_strtolower($fullName), $cardName, $percentage);
            if ($percentage > $bestFullMatch) {
                $bestFullMatch = $percentage;
            }
        }

        if ($bestFullMatch >= self::NAME_MATCH_THRESHOLD) {
            return null;
        }

        // Layer 2: Token-based first + last name matching
        $cardTokens = preg_split('/[\s\-]+/', $cardName, -1, PREG_SPLIT_NO_EMPTY);

        foreach ($candidates['first_last_pairs'] as [$firstName, $lastName]) {
            $firstLower = mb_strtolower($firstName);
            $lastLower = mb_strtolower($lastName);

            $firstMatched = $this->tokenMatches($firstLower, $cardTokens);
            $lastMatched = $this->tokenMatches($lastLower, $cardTokens);

            if ($firstMatched && $lastMatched) {
                return null;
            }
        }

        return sprintf(
            'Name mismatch: cardholder "%s" does not match portal "%s" (%.0f%% best match).',
            $cardholderName,
            $candidates['full_names'][0] ?? $user->full_name,
            $bestFullMatch
        );
    }

    /**
     * Check if a name token matches any of the cardholder tokens at ≥80% similarity.
     *
     * @param string[] $cardTokens
     */
    private function tokenMatches(string $nameToken, array $cardTokens): bool
    {
        foreach ($cardTokens as $cardToken) {
            similar_text($nameToken, $cardToken, $percentage);
            if ($percentage >= self::NAME_MATCH_THRESHOLD) {
                return true;
            }
        }

        return false;
    }

    /**
     * @return array{full_names: string[], first_last_pairs: array<array{0: string, 1: string}>}
     */
    private function getNameCandidates(User $user, bool $isArabicCard): array
    {
        $fullNames = [trim($user->full_name)];
        $firstLastPairs = [[trim($user->first_name), trim($user->last_name)]];

        $extra = $user->userExtra;
        if (!$extra) {
            return ['full_names' => $fullNames, 'first_last_pairs' => $firstLastPairs];
        }

        if ($isArabicCard) {
            $first = $extra->first_name_ar;
            $last = $extra->last_name_ar;
            $parts = array_filter([$first, $extra->second_name_ar, $extra->third_name_ar, $last]);
        } else {
            $first = $extra->first_name_en;
            $last = $extra->last_name_en;
            $parts = array_filter([$first, $extra->second_name_en, $extra->third_name_en, $last]);
        }

        if (!empty($parts)) {
            $fullNames[] = implode(' ', $parts);
        }

        if ($first && $last) {
            $fullNames[] = trim($first . ' ' . $last);
            $firstLastPairs[] = [trim($first), trim($last)];
        }

        return ['full_names' => $fullNames, 'first_last_pairs' => $firstLastPairs];
    }

    private function checkCountry(User $user, ?string $webhookCountryCode): ?string
    {
        if (!$webhookCountryCode) {
            return null;
        }

        $webhookCode = mb_strtoupper(trim($webhookCountryCode));

        $userCountryCodes = Country::query()
            ->whereIn('id', array_filter([$user->country_id, $user->citizenship_id]))
            ->pluck('country_code')
            ->map(fn (string $code) => mb_strtoupper($code))
            ->toArray();

        if (in_array($webhookCode, $userCountryCodes)) {
            return null;
        }

        return sprintf(
            'Country/citizenship mismatch: cardholder country "%s" does not match user residence/citizenship (%s).',
            $webhookCode,
            implode('/', $userCountryCodes)
        );
    }
}
