<?php

namespace App\Models;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class OrderLog extends Model
{
    use SoftDeletes;
    use TimezoneAware;
    use ActivityLog;

    public static $statuses = [
        '0' => 'pending',
        '1' => 'approved',
        '-1' => 'rejected',
        '-2' => 'canceled',
    ];

    protected $guarded = ['id'];

    protected $casts = [
        'extra_data' => 'array',
    ];

    protected $perPage = 50;

    public function executedBy()
    {
        return $this->belongsTo(User::class, 'executed_by');
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function application()
    {
        return $this->belongsTo(Application::class);
    }

    public function mtAccount()
    {
        return $this->belongsTo(MtAccount::class);
    }

    public function emailTag()
    {
        return $this->belongsTo(EmailTag::class);
    }
}
