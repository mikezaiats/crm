<?php

namespace App\Repositories\Interfaces;

interface PaymentGatewayRepositoryInterface
{
    /**
     * Get all active payment methods .
     *
     * @return array
     */
    public function getAllActivePluckNameAndId(): array;

    /**
     * Get all payment methods .
     *
     * @return array
     */
    public function getAllPluckNameAndId(): array;
}
