<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class DomainPolicy
{
    use HandlesAuthorization;

    /**
     * Create a new policy instance.
     *
     * @return void
     */
    public function __construct()
    {
    }

    public function access_asic_domain(?User $user)
    {
        return site_current()?->iso == 'au';
    }

    public function access_jsc_domain(?User $user)
    {
        return site_current()?->iso == 'jo';
    }

    public function access_sv_domain(?User $user)
    {
        return site_current()?->iso == 'sv';
    }

    public function access_global_domain(?User $user)
    {
        return site_current()?->iso == 'global';
    }

    public function access_africa_domain(?User $user)
    {
        return site_current()?->iso == 'africa';
    }

    public function access_cyprus_domain(?User $user)
    {
        return site_current()?->iso == 'cyprus';
    }

    public function access_sv_au_domains(?User $user)
    {
        return $this->access_sv_domain($user) || $this->access_asic_domain($user);
    }

    public function access_sv_au_glb_domains(?User $user)
    {
        return $this->access_sv_domain($user) || $this->access_asic_domain($user) || $this->access_global_domain($user);
    }

    public function access_jsc_glb_domains(?User $user)
    {
        return $this->access_jsc_domain($user) || $this->access_global_domain($user);
    }
}
