<?php

namespace App\Models;

use App\Models\Scopes\MailNotifierScopes;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class MailNotifier extends TranslationModel
{
    use HasFactory;
    use MailNotifierScopes;
    use TimezoneAware;
    use ActivityLog;
    use SoftDeletes;

    public static $statuses = [
        '1' => 'Published',
        '0' => 'Draft',
    ];

    public static $filters = [
        'archived',
        'has_deposited',
        'has_trading_account'
    ];

    protected $guarded = ['id'];

    protected $perPage = 50;

    protected $translatable = ['title', 'message'];
}
