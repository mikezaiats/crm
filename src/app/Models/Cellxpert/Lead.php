<?php

namespace App\Models\Cellxpert;

use App\Models\User;
use App\Jobs\CellxpertLeadRegisterJob;
use App\Jobs\CellxpertCreateNewLeadJob;
use Illuminate\Database\Eloquent\Model;

class Lead extends Model
{
    protected $connection = 'cellxpert';

    protected $perPage = 50;

    protected $guarded = ['id'];

    /**
     * create new cellxpert lead inside a JOB.
     * @param \App\Models\User $user
     * @param mixed $affiliate_id
     * @param mixed $cxd
     * @return Model|\Illuminate\Database\Eloquent\Builder|Lead|object|null
     */
    public static function createNewLead(User $user, $affiliate_id, $cxd)
    {
        if (!$cxd || $user->cannot('access-cellxpert-app')) {
            return;
        }

        $ip_address = ip_address();
        dispatch(new CellxpertCreateNewLeadJob($user, $cxd, $affiliate_id, $ip_address));
    }

    /** Register cellxpert inside a JOB.
     * @param Lead $lead
     * @return mixed
     */
    public static function LeadRegister(self $lead)
    {
        $ip_address = ip_address();
        dispatch(new CellxpertLeadRegisterJob($lead, $ip_address));
    }
}
