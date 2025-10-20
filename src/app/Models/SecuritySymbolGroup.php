<?php

namespace App\Models;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SecuritySymbolGroup extends Model
{
    use HasFactory;
    use TimezoneAware;
    use ActivityLog;

    public function security()
    {
        return $this->belongsTo(Security::class, 'security_id');
    }

    public function symbolGroup()
    {
        return $this->belongsTo(SymbolGroup::class, 'symbol_group_id');
    }
}
