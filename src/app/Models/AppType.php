<?php

namespace App\Models;

use App\Models\Scopes\AppTypeScopes;

use App\Traits\Cacheable;
use App\Traits\IngotTrait;
use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\SoftDeletes;

class AppType extends TranslationModel
{
    use SoftDeletes;
    use AppTypeScopes;
    use IngotTrait;
    use TimezoneAware;
    use ActivityLog;
    use Cacheable;

    public const INDIVIDUAL = 'individual';

    public const DEFAULT_APP_TYPE = 'individual';

    public const AGENT = 'agent';

    public const CORPORATE = 'corporate';

    public const AGENT_CORPORATE = 'agent-corporate';

    public const EMPLOYEE = 'employee';

    public const ADMIN = 'admin';

    public static $registrable = [
        'demo',
        'individual',
        'corporate',
        'agent',
        'agent-corporate',
        'affiliate',
        'referral',
        'hybrid',
    ];

    public static $referable = [
        'demo',
        'individual',
        'corporate',
        'agent',
    ];

    public static $hasTwoStepRegistration = [
        'agent',
        'affiliate',
        'referral',
        'hybrid',
        'agent-corporate',
        'individual',
    ];

    protected $guarded = ['id'];

    public static array $partnerAppTypes = ['agent', 'affiliate', 'referral', 'hybrid', 'agent-corporate'];

    public static $walletableAppTypes = ['individual', 'corporate', 'agent', 'agent-corporate', 'affiliate', 'referral', 'hybrid', 'whitelabel'];

    public static array $corporateAppTypes = [
        self::CORPORATE,
        self::AGENT_CORPORATE,
    ];

    public static array $agentAppTypes = [
        self::AGENT,
        self::AGENT_CORPORATE,
    ];

    protected $translatable = [
        'display_name',
        'description',
    ];

    protected $perPage = 50;

    public static function boot()
    {
        parent::boot();

        static::deleting(function ($app_type) {
            $app_type->application()->delete();
        });
    }

    public function application()
    {
        return $this->hasMany(Application::class);
    }

    public static function getAppTypes($names = null)
    {
        $where_ar = [
            'order_by' => 'display_name',
            'order_by_type' => 'asc',
            'with_relations' => ['translations'],
        ];

        if ($names) {
            $where_ar['where_in_arr'] = ['name' => $names];
        }

        return self::getTranslatedContent(self::getData(new self(), $where_ar), session('locale'))->sortBy('name');
    }
}
