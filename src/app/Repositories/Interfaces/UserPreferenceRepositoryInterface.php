<?php

namespace App\Repositories\Interfaces;

use App\Models\User;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Model;

/**
 * @mixin BaseRepositoryInterface
 */
interface UserPreferenceRepositoryInterface
{
    /**
     * Get user preferences .
     *
     * @param int|User|Authenticatable $user
     *
     * @return array
     */
    public function getPreferencesByUser(int|User|Authenticatable $user): array;

    /**
     * Store|Add user preferences .
     *
     * @param int|User|Authenticatable $user
     * @param array $data
     *
     * @return Model
     */
    public function updateOrCreateByUser(int|User|Authenticatable $user, array $data): Model;
}
