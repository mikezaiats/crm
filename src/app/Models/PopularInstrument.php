<?php

namespace App\Models;

use App\Models\Scopes\PopularInstrumentScopes;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PopularInstrument extends Model
{
    use TimezoneAware;
    use PopularInstrumentScopes;
    use ActivityLog;

    protected $guarded = ['id'];

    protected $casts = [
        'active' => 'boolean',
    ];

    public function instrument(): BelongsTo
    {
        return $this->belongsTo(Instrument::class, 'instrument_id');
    }

    /**
     * @param $query
     *
     * @return mixed
     */
    /**
     * @param $query
     *
     * @return mixed
     */
    /**
     * @param $query
     * @param $instrumentId
     *
     * @return mixed
     */
    /**
     * @param $query
     * @param $instrumentIds
     *
     * @return mixed
     */
    /**
     * @param $query
     * @param $instrumentId
     *
     * @return mixed
     */
    /**
     * @param $query
     * @param $instrumentIds
     *
     * @return mixed
     */
}
