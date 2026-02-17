<?php

namespace App\Traits;

use App\Models\Role;
use App\Models\Application;

trait CustomPermissionTrait
{
    /**
     * to check if the user has authority to edit or view the record
     *
     * @return boolean
     */
    public function checkRoleAccess($user = null)
    {
        if (!$user) {
            $user = auth()->user();
        }

        if (in_array($user->role->name, $this::$execution_roles) || $user->role?->name == $this->role?->name
            // if logged in user has jr payment unit role and doesnt transfer it to sr level
            || (isset($this::$cross_entities_roles) && in_array($user->role->name, $this::$cross_entities_roles))
            && (isset(Role::$mutual_jr_roles) && in_array($this->role?->name, Role::$mutual_jr_roles))
            || (property_exists($this, 'exchange_roles') && array_key_exists($this->role?->name, $this::$exchange_roles)
                && in_array($user->role->name, $this::$exchange_roles[$this->role?->name]))
            || (property_exists($this, 'allowed_related_roles') && in_array($this->role?->name, $this::$allowed_related_roles))
        ) {
            return true;
        }

        return false;
    }

    /**
     * user can access to the transaction if they can see this user application
     * and has this or can always view this transaction
     */
    public function hasAccess($user = null)
    {
        if (!$user) {
            $user = auth()->user();
        }

        return Application::isMyApplication($this->application_id) && ($this->checkRoleAccess() || in_array($user->role->name, $this::$following_roles));
    }
}
