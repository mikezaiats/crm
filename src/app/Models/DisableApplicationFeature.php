<?php

namespace App\Models;

use App\Traits\ActivityLog;
use App\Traits\TimezoneAware;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Scopes\DisableApplicationFeatureScopes;

class DisableApplicationFeature extends Model
{
    use HasFactory;
    use TimezoneAware;
    use ActivityLog;
    use DisableApplicationFeatureScopes;

    protected $guarded = ['id'];

    protected $perPage = 50;

    public function disableType()
    {
        return $this->belongsTo(DisableApplicationFeatureType::class, 'app_feature_type_id');
    }
}
