<?php

namespace App\Models\Scopes;

use Illuminate\Support\Facades\DB;

trait Mt4AgentTransactionReportScopes
{
    public function scopeUserApplications($query)
    {
        return $query->whereHas('application', function ($a) {
            $a->userApplications();
        });
    }

    public function scopeSelectTotals($query)
    {
        return $query->select(
            'mt_group_id',
            DB::raw('Max(agent_login) as agent_login'),
            DB::raw('Max(agent_application_id) as agent_application_id'),
            DB::raw('Max(currency_code) as currency_code'),
            DB::raw('Max(mt_group_number) as mt_group_number'),
            DB::raw('Max(mt_group_name) as mt_group_name'),
            DB::raw('Max(allocation_id) as allocation_id'),
            DB::raw('Max(allocation_name) as allocation_name'),
            DB::raw('Max(trading_platform_id) as trading_platform_id'),
            DB::raw('Max(platform) as platform'),
            DB::raw('SUM(deposit) As deposit'),
            DB::raw('SUM(withdrawal) As withdrawal'),
            DB::raw('SUM(commission) As commission'),
            DB::raw('SUM(credit) As credit'),
        )->groupBy('mt_group_id');
    }
}
