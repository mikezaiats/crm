<?php

namespace App\Models;

use App\Models\Scopes\TimezoneScopes;

use App\Traits\ActivityLog;
use App\Traits\TimezoneAware;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Timezone extends Model
{
    use HasFactory;
    use TimezoneScopes;
    use SoftDeletes;
    use TimezoneAware;
    use ActivityLog;

    protected $perPage = 50;

    protected $guarded = ['id'];

    public function countries()
    {
        return $this->hasMany(Country::class);
    }
}
