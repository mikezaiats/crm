<?php

namespace App\Services\HedgingAutomation\Rules\Common;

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

        $cardholderData = $this->getCardholderData($user, $paymentGateway->id);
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
    private function getCardholderData(User $user, int $paymentGatewayId): ?array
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

        $customerDetails = $webhookLog->response['request']['customer_details'] ?? null;
        if (!$customerDetails || empty($customerDetails['name'])) {
            return null;
        }

        return [
            'name' => $customerDetails['name'],
            'country' => $customerDetails['country'] ?? null,
        ];
    }

    private function checkName(User $user, string $cardholderName): ?string
    {
        $cardName = mb_strtolower(trim($cardholderName));
        $isArabicCard = (bool) preg_match('/\p{Arabic}/u', $cardName);

        $portalNames = $this->getPortalNames($user, $isArabicCard);

        $bestMatch = 0.0;
        $bestPortalName = $user->full_name;

        foreach ($portalNames as $portalName) {
            similar_text(mb_strtolower($portalName), $cardName, $percentage);
            if ($percentage > $bestMatch) {
                $bestMatch = $percentage;
                $bestPortalName = $portalName;
            }
        }

        if ($bestMatch < self::NAME_MATCH_THRESHOLD) {
            return sprintf(
                'Cardholder name "%s" does not match portal name "%s" (%.0f%% match).',
                $cardholderName,
                $bestPortalName,
                $bestMatch
            );
        }

        return null;
    }

    /**
     * @return string[]
     */
    private function getPortalNames(User $user, bool $isArabicCard): array
    {
        $names = [trim($user->full_name)];

        $extra = $user->userExtra;
        if (!$extra) {
            return $names;
        }

        if ($isArabicCard) {
            $arParts = array_filter([
                $extra->first_name_ar,
                $extra->second_name_ar,
                $extra->third_name_ar,
                $extra->last_name_ar,
            ]);
            if (!empty($arParts)) {
                $names[] = implode(' ', $arParts);
                $names[] = trim(($extra->first_name_ar ?? '') . ' ' . ($extra->last_name_ar ?? ''));
            }
        } else {
            $enParts = array_filter([
                $extra->first_name_en,
                $extra->second_name_en,
                $extra->third_name_en,
                $extra->last_name_en,
            ]);
            if (!empty($enParts)) {
                $names[] = implode(' ', $enParts);
                $names[] = trim(($extra->first_name_en ?? '') . ' ' . ($extra->last_name_en ?? ''));
            }
        }

        return array_filter($names);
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
            'Cardholder country "%s" does not match user residence/citizenship (%s).',
            $webhookCode,
            implode('/', $userCountryCodes)
        );
    }
}
