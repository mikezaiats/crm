<?php

namespace App\Models;

use App\Models\Scopes\PaymentGatewayScopes;

use App\Traits\Cacheable;
use App\Traits\IngotTrait;
use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class PaymentGateway extends TranslationModel
{
    use SoftDeletes;
    use PaymentGatewayScopes;
    use IngotTrait;
    use Sluggable;
    use TimezoneAware;
    use ActivityLog;
    use Cacheable;

    protected $casts = [
        'wallet_currencies' => 'array',
        'withdraw_require_otp' => 'boolean',
    ];

    public static $ignored_fe_list = [
        'ingot-bitcoin',
        'e-fawateercom',
        'madfooatcom',
        'gate-to-pay',
        'm-pesapay'
    ];

    public static $ignored_store_fe_on_execute = [
        'new-age-crypto',
        'deus-x-pay',
        'madfooatcom',
        'e-fawateercom',
        'ethereum',
        'tron-usdt',
        'tether-usdt',
    ];

    public static $editable_fe_list = [
        'mepspay'
    ];

    public static $create_only_deposit = [
        'gate-to-pay',
    ];

    public static $bank_gateways = [
        'wire-transfer',
        'wire-transfer-jo',
        'wire-transfer-kmd',
        'help2pay',
    ];

    public static $online_bank = [
        'payid',
    ];

    public static $has_not_payment_config = [
        'irr-local-transfer',
        'local-exchanger-transfer',
        'wire-transfer',
        'wire-transfer-jo',
        'cliq',
        'local-bangladesh-transfer',
        'wire-transfer-kmd',
        'wmd-kuwait',
        'link-transfer-kuwait',
        'local-egypt-transfer',
    ];

    public static $required_bank_gateways = [
        'irr-local-transfer',
        'local-exchanger-transfer',
        'wire-transfer',
        'wire-transfer-jo',
        'wire-transfer-kmd',
        'help2pay',
        'cellulant',
        'thunderx-instant',
        'local-bangladesh-transfer',
        'local-egypt-transfer',
    ];

    public static $exists_in_app_banks = [
        'irr-local-transfer',
        'local-exchanger-transfer',
        'wire-transfer',
        'wire-transfer-jo',
        'wire-transfer-kmd',
        'help2pay',
        'cellulant',
        'thunderx-instant',
        'zain-cash',
        'orange-money',
        'local-bangladesh-transfer',
        'local-egypt-transfer',
    ];

    public static $walletes = [
        'zain-cash',
        'orange-money'
    ];

    public static $exchange_gateways = [
        'local-depositor',
        'irr-local-transfer',
    ];

    public static $credit_cards = [
        'bttpay',
        'credit-card',
        'mepspay',
    ];

    public static $cash = [
        'cash',
    ];

    public static $crypto_gateways = [
        'bitcoin',
        'ethereum',
        'tether-usdt',
        'tron-usdt'
    ];

    public static $all_crypto_gateways = [
        'bitcoin',
        'ethereum',
        'tether-usdt',
        'tron-usdt',
        'new-age-crypto',
        'deus-x-pay',
    ];

    public static $has_amount_in_currency = [
        'wire-transfer-kmd',
        'wmd-kuwait',
        'link-transfer-kuwait',
    ];

    public const EXECUTION_TYPES = [
        '0' => 'request',
        '1' => 'instant',
    ];

    public const INGOT_CARD_STATUS = [
        -2 => 'Verification is required before applying for an Ingot Card.',
        -1 => 'You are not currently eligible for an Ingot Card.',
        0 => 'No card request has been submitted.',
        1 => 'Your card request is in progress and pending approval.',
        2 => 'Your card has been successfully issued.',
    ];

    public const MAX_DEPOSIT_PRE_APPROVED = 500;

    public const MAX_DEPOSIT_PRE_APPROVED_GLOBAL = 5000;

    public const MAX_DEPOSIT_FOR_MOBILE = 10000;

    public static $gate_to_pay_base_currency = 'JOD';

    protected $guarded = ['id'];

    protected $perPage = 50;

    protected $translatable = [
        'name',
        'description',
        'deposit_execution_period',
        'withdrawal_execution_period',
    ];

    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'title',
            ],
        ];
    }

    protected static function booted(): void
    {
        static::deleting(function ($payment_gateway) {
            $payment_gateway->paymentGatewayExceptions()->delete();
            $payment_gateway->paymentGatewayConfigs()->delete();
            $payment_gateway->paymentGatewayWithdrawalLimits()->delete();

            // set alternative_payment_gateway_id to null in parents if it is the same as deleted payment method in alternativePaymentGatewayParents relation
            $payment_gateway->alternativePaymentGatewayParents()->each(function ($parent) use ($payment_gateway) {
                if ($parent->alternative_payment_gateway_id == $payment_gateway->id) {
                    $parent->alternative_payment_gateway_id = null;
                    $parent->save();
                }
            });

            $payment_gateway->transactionLogs()->delete();
            $payment_gateway->transactions()->delete();
            $payment_gateway->appPaymentBanks()->delete();
            $payment_gateway->appPaymentGateways()->delete();
        });
    }

    public static function isBankPaymentGateway($payemnt_id)
    {
        return self::query()->where('id', $payemnt_id)->where(function ($b) {
            $b->whereIn('slug', self::$bank_gateways);
        })->exists();
    }

    public static function getPaymentDepositFees($payemnt_id, $user = null)
    {
        $deposit_fees = $countryId = 0;

        if ($payemnt_id) {
            $PaymentGateway = self::query()->where('id', $payemnt_id)->with('paymentGatewayExceptions')->first();

            if ($user) {
                $countryId = $user->country_id;
            } else {
                $location = geo_location();
                if ($location && isset($location->id)) {
                    $countryId = $location->id;
                }
            }

            $paymentGatewayExcpFees = $PaymentGateway->paymentGatewayExceptions->where('country_id', $countryId)->pluck('deposit_fees')->first();

            if (isset($paymentGatewayExcpFees)) {
                $deposit_fees = $paymentGatewayExcpFees;
            } else {
                $deposit_fees = $PaymentGateway->deposit_fees;
            }
        }

        return $deposit_fees;
    }

    public static function getPaymentWithdrawalFees($payemnt_id, $user = null)
    {
        $withdrawal_fees = $countryId = 0;
        if ($payemnt_id) {
            $PaymentGateway = self::query()->where('id', $payemnt_id)->with('paymentGatewayExceptions')->first();

            if ($user) {
                $countryId = $user->country_id;
            } else {
                $location = geo_location();
                if ($location && isset($location->id)) {
                    $countryId = $location->id;
                }
            }

            $paymentGatewayExcpFees = $PaymentGateway->paymentGatewayExceptions->where('country_id', $countryId)->pluck('withdrawal_fees')->first();

            if (isset($paymentGatewayExcpFees)) {
                $withdrawal_fees = $paymentGatewayExcpFees;
            } else {
                $withdrawal_fees = $PaymentGateway->withdrawal_fees;
            }
        }

        return $withdrawal_fees;
    }

    public function alternativePaymentGateway()
    {
        return $this->belongsTo(__CLASS__, 'alternative_payment_gateway_id');
    }

    public function alternativePaymentGatewayParents()
    {
        return $this->hasMany(__CLASS__, 'alternative_payment_gateway_id', 'id');
    }

    public function appPaymentBanks()
    {
        return $this->hasMany(AppPaymentBank::class);
    }

    public function appPaymentGateways()
    {
        return $this->hasMany(AppPaymentGateway::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class, 'source');
    }

    public function totalDeposits()
    {
        $transaction_type = TransactionType::query()->where('key', 'deposit')->first();

        return $this->hasMany(Transaction::class, 'source', 'id')
            ->where('status', Transaction::STATUS_APPROVED)
            ->where('transaction_type_id', $transaction_type->id);
    }

    public function totalWithdrawals()
    {
        $transaction_type = TransactionType::query()->where('key', 'withdrawal')->first();

        return $this->hasMany(Transaction::class, 'source', 'id')
            ->where('status', Transaction::STATUS_APPROVED)
            ->where('transaction_type_id', $transaction_type->id);
    }

    public function transactionLogs()
    {
        return $this->hasMany(TransactionLog::class, 'source');
    }

    public function paymentGatewayConfigs()
    {
        return $this->hasMany(PaymentGatewayConfig::class);
    }

    public function paymentGatewayExceptions()
    {
        return $this->hasMany(PaymentGatewayException::class);
    }

    public function paymentGatewayWithdrawalLimits(): HasMany
    {
        return $this->hasMany(PaymentGatewayWithdrawalLimit::class);
    }

    public function getPaymentGatewayException($user = null)
    {
        if ($user) {
            $country_id = $user?->country_id;
        } else {
            $country_id = auth()->user()?->country_id;
        }

        if (!$country_id) {
            $location = geo_location();
            if ($location && isset($location->id)) {
                $country_id = $location->id;
            }
        }

        $exception = $this->paymentGatewayExceptions->where('country_id', $country_id)->first();

        $min_withdrawal = $exception->min_withdrawal ?? $this->min_withdrawal;
        $max_withdrawal = $exception->max_withdrawal ?? $this->max_withdrawal;
        $min_deposit = $exception->min_deposit ?? $this->min_deposit;
        $max_deposit = $exception->max_deposit ?? $this->max_deposit;
        $deposit_fees = $exception->deposit_fees ?? $this->deposit_fees;
        $withdrawal_fees = $exception->withdrawal_fees ?? $this->withdrawal_fees;

        return [
            'min_withdrawal' => $min_withdrawal,
            'max_withdrawal' => $max_withdrawal,
            'min_deposit' => $min_deposit,
            'max_deposit' => $max_deposit,
            'deposit_fees' => $deposit_fees,
            'withdrawal_fees' => $withdrawal_fees,
        ];
    }

    public function getStatusAttribute()
    {
        return count((array) $this->countries) && count((array) $this->websites)
        ? 'Active'
        : 'Inactive';
    }
}
