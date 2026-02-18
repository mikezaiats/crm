<?php

namespace App\Models;

use App\Traits\ActivityLog;
use App\Traits\TimezoneAware;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ComplaintRate extends Model
{
    use HasFactory;
    use HasFactory;
    use SoftDeletes;
    use TimezoneAware;
    use ActivityLog;

    protected $guarded = ['id'];

    protected $perPage = 50;

    public static $rates = [
        '1' => 'Poor',
        '2' => 'Neutral',
        '3' => 'Good',
        '4' => 'Excellent',
        '5' => 'Outstanding',
    ];
}
