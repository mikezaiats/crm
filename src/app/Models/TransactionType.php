<?php

namespace App\Models;

use App\Models\Scopes\TransactionTypeScopes;

use App\Traits\Cacheable;
use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class TransactionType extends TranslationModel
{
    use HasFactory;
    use TransactionTypeScopes;
    use SoftDeletes;
    use TimezoneAware;
    use ActivityLog;
    use Cacheable;

    public static $cancelable = [
        '1' => 'yes',
        '0' => 'no',
    ];

    public static $direction = [
        'in',
        'out',
        'no_effect'
    ];

    public static $queueable = [
        'internal_transfer',
    ];

    protected $guarded = ['id'];

    protected $translatable = [
        'name',
    ];

    public static $risk_kpi_transactions = [
        'internal_transfer',
        'withdrawal'
    ];

    protected $perPage = 50;

    public function emailTagSubType()
    {
        return $this->morphMany(EmailTagSubType::class, 'model_type');
    }

    public static function getTransactionTypes()
    {
        return self::pluck('name', 'id')->toArray();
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }
}
