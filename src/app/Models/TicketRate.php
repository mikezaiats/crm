<?php

namespace App\Models;

use App\Traits\IngotTrait;
use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TicketRate extends Model
{
    use SoftDeletes;
    use IngotTrait;
    use TimezoneAware;
    use ActivityLog;

    public static $rates = [
        '0' => 'poor',
        '1' => 'neutral',
        '2' => 'good',
        '3' => 'excellent',
    ];

    protected $guarded = ['id'];

    protected $perPage = 50;

    protected $casts = ['deleted_at' => 'datetime'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function ticket()
    {
        return $this->belongsTo(Ticket::class);
    }
}
