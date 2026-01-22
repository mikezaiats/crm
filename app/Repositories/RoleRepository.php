<?php

namespace App\Repositories;

use App\Models\Role;
use App\Models\User;
use App\Repositories\Interfaces\RoleRepositoryInterface;
use App\Traits\Repositories\CacheableRepository;

class RoleRepository extends BaseRepository implements RoleRepositoryInterface
{
    use CacheableRepository;

    public $modelClass = Role::class;

    public function getAuthorizedRoleByUser(User $user): array
    {
        return $this->putToCache(
            key: "authorized-roles:{$user->id}",
            callback: fn () => $this->query()
                ->whereIn('id', Role::authorizedRoles($user))
                ->whereHas('users')
                ->pluck('display_name', 'id')
                ->toArray()
        );
    }

    public function getAllIsDepartment(): array
    {
        return $this->putToCache(
            key: 'roles:is-department',
            callback: fn () => $this->query()
                ->where('is_department', true)
                ->whereHas('users')
                ->pluck('display_name', 'id')
                ->toArray()
        );
    }

    public function getAllPaymentRoles(): array
    {
        return $this->putToCache(
            key: 'roles:payment',
            callback: fn () => $this->query()
                ->whereIn('name', ['sr-payment-analyst', 'jr-payment-analyst', 'hedging'])
                ->pluck('name', 'id')
                ->toArray()
        );
    }
}
