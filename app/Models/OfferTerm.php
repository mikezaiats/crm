<?php

namespace App\Models;

use App\Models\Scopes\OfferTermScopes;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class OfferTerm extends TranslationModel
{
    use HasFactory;
    use OfferTermScopes;
    use SoftDeletes;
    use TimezoneAware;
    use ActivityLog;

    protected $guarded = ['id'];

    public static $statuses = [
        '1' => 'Active',
        '0' => 'Inactive',
    ];

    protected $translatable = ['text'];

    protected $perPage = 50;
}
