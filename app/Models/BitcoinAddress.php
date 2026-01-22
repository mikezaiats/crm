<?php

namespace App\Models;

use App\Traits\ActivityLog;
use App\Traits\TimezoneAware;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class BitcoinAddress extends Model
{
    use HasFactory;
    use TimezoneAware;
    use ActivityLog;

    protected $perPage = 50;

    protected $casts = [
        'extra_details' => 'json',
    ];

    protected $guarded = ['id'];
}
