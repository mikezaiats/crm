<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Enums\DynamicEmailStatus;

class DynamicEmailActivityLog extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $guarded = ['id'];

    protected $perPage = 50;

    // Specify the connection if it's not the default
    protected $connection = 'auditing';

    protected $casts = [
        'status' => DynamicEmailStatus::class,
    ];

    // Define the inverse relationship with EmailLog
    public function emailLog()
    {
        return $this->belongsTo(DynamicEmailLog::class, 'email_log_id');
    }
}
