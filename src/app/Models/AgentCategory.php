<?php

namespace App\Models;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AgentCategory extends Model
{
    use HasFactory;
    use SoftDeletes;
    use TimezoneAware;
    use ActivityLog;

    protected $perPage = 50;

    protected $guarded = ['id'];

    protected $casts = ['deleted_at' => 'datetime'];

    public function getAccountsRangeAttribute()
    {
        if ($this->min_accounts && $this->max_accounts) {
            return $this->min_accounts . ' - ' . $this->max_accounts;
        }
    }
}
