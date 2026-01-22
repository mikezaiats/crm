<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\DataAwareRule;
use Illuminate\Contracts\Validation\ValidationRule;

class ValidCryptoWalletAddress implements DataAwareRule, ValidationRule
{
    protected array $data = [];

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $coin = $this->data['coin'] ?? null;

        $regex = match ($coin) {
            'btc' => '/^(bc1|[13])[a-zA-HJ-NP-Z0-9]{25,89}$/',
            'eth', 'erc20/usdt' => '/^0x[a-fA-F0-9]{40}$/',
            'ltc' => '/^L[a-zA-HJ-NP-Z0-9]{26,33}$/',
            'xrp' => '/^r[0-9a-zA-Z]{24,34}$/',
            'bch' => '/^bitcoincash:q[a-zA-HJ-NP-Z0-9]{41}$/',
            'ada' => '/^addr1[0-9a-zA-Z]{58}$/',
            'doge' => '/^D[a-zA-HJ-NP-Z0-9]{33}$/',
            'bnb' => '/^bnb1[a-zA-HJ-NP-Z0-9]{38}$/',
            default => null,
        };

        if (!$regex) {
            return;
        }

        if (!preg_match($regex, $value)) {
            $fail('validation.invalid_wallet_address')->translate(['coin' => $coin]);
        }
    }

    public function setData(array $data): static
    {
        $this->data = $data;

        return $this;
    }
}
