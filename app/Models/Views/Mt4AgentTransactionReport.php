<?php

namespace App\Models\Views;

use App\Models\Scopes\Mt4AgentTransactionReportScopes;

use App\Models\MtGroup;
use App\Models\MtAccount;
use App\Models\Application;
use Illuminate\Database\Eloquent\Model;

class Mt4AgentTransactionReport extends Model
{
    use Mt4AgentTransactionReportScopes;

    protected $guarded = ['id'];

    protected $table = 'mt4_allocation_agent_commission_report';

    protected $perPage = 50;

    public function application()
    {
        return $this->belongsTo(Application::class, 'agent_application_id');
    }

    public function mtGroup()
    {
        return $this->belongsTo(MtGroup::class, 'mt_group_id');
    }

    public function mtAccount()
    {
        return $this->belongsTo(MtAccount::class, 'mt_account_id');
    }
}
