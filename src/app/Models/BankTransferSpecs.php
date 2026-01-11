<?php

namespace App\Models;

use App\Models\Scopes\BankTransferSpecsScopes;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BankTransferSpecs extends Model
{
    use HasFactory;
    use BankTransferSpecsScopes;
    use SoftDeletes;
    use TimezoneAware;
    use ActivityLog;

    public static $statuses = [
        '1' => 'required',
        '0' => 'optional',
    ];

    protected $guarded = ['id'];

    protected $perPage = 50;

    public function country()
    {
        return $this->belongsTo(Country::class);
    }
}
