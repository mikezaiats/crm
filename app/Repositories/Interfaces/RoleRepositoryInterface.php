<?php

namespace App\Repositories\Interfaces;

use App\Models\User;

/**
 * @mixin BaseRepositoryInterface
 */
interface RoleRepositoryInterface
{
    /**
     * @param User $user
     * @return array
     */
    public function getAuthorizedRoleByUser(User $user): array;

    /**
     * @return array
     */
    public function getAllIsDepartment(): array;

    /**
     * @return array
     */
    public function getAllPaymentRoles(): array;
}
