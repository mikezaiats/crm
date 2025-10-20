<?php

namespace App\Repositories\Interfaces;

interface PaymentGatewayRepositoryInterface
{
    /**
     * Get all active payment gateways .
     *
     * @return array
     */
    public function getAllActivePluckNameAndId(): array;

    /**
     * Get all payment gateways .
     *
     * @return array
     */
    public function getAllPluckNameAndId(): array;
}
