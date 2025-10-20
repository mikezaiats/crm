<?php

namespace App\Repositories;

use App\Models\PaymentGateway;
use App\Repositories\Interfaces\PaymentGatewayRepositoryInterface;
use App\Traits\Repositories\CacheableRepository;

class PaymentGatewayRepository extends BaseRepository implements PaymentGatewayRepositoryInterface
{
    use CacheableRepository;

    public $modelClass = PaymentGateway::class;

    public function getAllActivePluckNameAndId(): array
    {
        return $this->putToCache(
            key: 'all-active',
            callback: fn () => $this->query()
                ->active()
                ->pluck('name', 'id')
                ->toArray()
        );
    }

    public function getAllPluckNameAndId(): array
    {
        return $this->putToCache(
            key: 'all-payment-gateways',
            callback: fn () => $this->query()
                ->pluck('name', 'id')
                ->toArray()
        );
    }
}
