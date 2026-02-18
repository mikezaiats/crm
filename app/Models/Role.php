<?php

namespace App\Models;

use App\Models\Scopes\RoleScopes;

use App\Enums\OrderEnum;
use App\Enums\TicketEnum;
use App\Traits\Cacheable;
use App\Traits\ActivityLog;
use App\Enums\ComplaintEnum;
use App\Traits\TimezoneAware;
use App\Enums\TransactionEnum;
use Illuminate\Database\Eloquent\SoftDeletes;

class Role extends TranslationModel
{
    use SoftDeletes;
    use RoleScopes;
    use TimezoneAware;
    use ActivityLog;
    use Cacheable;

    public static $admin_role = [
        'admin',
    ];

    public static $client_roles = [
        'client',
        'agent',
        'agent-corporate',
        'whitelabel',
        'referral',
        'affiliate',
        'hybrid',
    ];

    public static $whitelabel_roles = [
        'wl-jr-treasury',
        'wl-sr-treasury',
    ];

    public static $agent_roles = [
        'agent',
        'agent-corporate',
        'whitelabel',
        'referral',
        'affiliate',
        'hybrid',
    ];

    public static $referral_roles = [
        'referral',
    ];

    public static $agent_cash_role_names = [
        'Agent Cash Transfer',
        'Agent Cash Accounts',
    ];

    public static $audit_roles = [
        'mg-internal-audit',
        'internal-audit'
    ];

    public static $account_manager_roles = [
        'sales',
        'sales-manager',
        'telesales',
        'persian-acquisition',
        'persian-retention',
        'acquisition-telesales',
        'jr-retention-telesales',
        'sr-retention-telesales',
        'mg-retention',
        'telesales-manager',
        'mg-acquisition',
        'global-expansion',
    ];

    public static $sales_roles = [
        'sales',
        'sales-manager',
    ];

    public static $marketing_roles = [
        'marketing',
        'marketing-manager',
    ];

    public static $leads_generator_roles = [
        'leads-generator',
    ];

    public static $telesales_roles = [
        'telesales',
        'persian-acquisition',
        'persian-retention',
        'telesales-manager',
        'mg-acquisition',
        'mg-retention',
        'acquisition-telesales',
        'jr-retention-telesales',
        'sr-retention-telesales',
    ];

    public static $retail_roles = [
        'mg-acquisition',
        'mg-retention',
        'acquisition-telesales',
        'jr-retention-telesales',
        'sr-retention-telesales',
    ];

    public static $retention_roles = [
        'mg-retention',
        'jr-retention-telesales',
        'sr-retention-telesales',
        'persian-retention',
    ];

    public static $retention_assigned_roles = [
        'jr-retention-telesales',
        'sr-retention-telesales',
    ];

    public static $acquisition_roles = [
        'mg-acquisition',
        'acquisition-telesales',
        'persian-acquisition',
    ];

    public static $accounting_roles = [
        'mg-accounting',
        'sr-accounting',
        'jr-accounting',
        'sr-accounting-jo',
        'jr-accounting-jo',
    ];

    public static $sr_accounting_roles = [
        'mg-accounting',
        'sr-accounting',
        'sr-accounting-jo',
    ];

    public static $js_accounting_roles = [
        'mg-accounting',
        'jr-accounting',
        'jr-accounting-jo',
    ];

    public static $global_accounting_roles = [
        'mg-accounting',
        'sr-accounting',
        'jr-accounting',
    ];

    public static $customer_services = [
        'jr-customer-service',
        'sr-customer-service',
        'mg-customer-service',
    ];

    public static $risk_roles = [
        'mg-risk-management',
        'mg-hedging',
        'jr-bo-admin',
        'sr-bo-admin',
        'mg-bo-admin',
        'dealing',
        'hedging',
        'partnership-product',
        'data-analytics',
        'mg-data-analytics'
    ];

    public static $hedging = [
        'hedging'
    ];

    public static $partnership = [
        'partnership-product'
    ];

    public static $compliance = [
        'compliance'
    ];

    public static $payment_analysis_roles = [
        'sr-payment-analyst',
        'jr-payment-analyst',
        'mg-payment-analyst',
    ];

    public static $mutual_jr_roles = [
        'jr-payment-analyst',
        'jr-accounting-jo',
    ];

    public static $default_dashboard_route = [
        'wl-sr-treasury' => [
            'class' => 'WhitelabelTransactionManagementController',
            'function' => 'pendingTransactions',
        ],
        'wl-jr-treasury' => [
            'class' => 'WhitelabelTransactionManagementController',
            'function' => 'pendingTransactions',
        ],
        'Agent Cash Transfer' => [
            'class' => 'UserRequestsController',
            'function' => 'showInternalTransferForm',
        ],
        'Agent Cash Accounts' => [
            'class' => 'UserRequestsController',
            'function' => 'showRegisterNewAccountForm',
        ],
    ];

    public static $idwise_documents_upload = [
        'jr-customer-service',
        'sr-customer-service',
        'mg-customer-service',
        'admin',
        'sales',
        'sales-manager',
        'persian-acquisition',
        'persian-retention',
        'telesales',
        'acquisition-telesales',
        'sr-retention-telesales',
        'jr-retention-telesales',
        'mg-retention',
        'mg-acquisition',
    ];

    public static $payment_department_comments_permissions = [
        'mg-payment-analyst' => [
            'sr-payment-analyst',
            'jr-payment-analyst',
        ],
        'sr-payment-analyst' => [
            'jr-payment-analyst',
        ],
        'jr-payment-analyst' => null,
    ];

    public const ROLE_SETTINGS = [
        'has_authorized_regions',
        'has_assigned_childrens',
        'has_assigned_view_ams',
        'has_managed_roles',
        'has_country_scope_only',
        'encrypt_confidential_data',
    ];

    public static $dealing = 'dealing';

    protected $guarded = ['id'];

    protected $translatable = ['display_name'];

    protected $perPage = 50;

    protected $casts = [
        'website_ids' => 'array',
        'managed_roles' => 'array',
        'authorized_ams' => 'array',
        'ip_addresses' => 'array',
    ];

    protected static function booted(): void
    {
        static::deleting(function ($role) {
            $role->users()->delete();
        });
    }

    public static function setting($user = null)
    {
        if (!$user) {
            $user = auth()->user();
        }

        return json_decode($user->role->settings, true);
    }

    public static function authorizedRegions($user = null)
    {
        if (!$user) {
            $user = auth()->user();
        }

        return json_decode($user->role->authorized_regions, true);
    }

    public static function authorizedAccountManagers($user = null)
    {
        if (!$user) {
            $user = auth()->user();
        }

        return $user->role->authorized_ams;
    }

    public static function managedWebsites($user = null)
    {
        if (!$user) {
            $user = auth()->user();
        }

        return $user->role->website_ids;
    }

    public static function authorizedRoles($user = null)
    {
        if (!$user) {
            $user = auth()->user();
        }

        $authorized_roles = json_decode($user->role->authorized_roles, true);
        if (in_array('all', $authorized_roles)) {
            $authorized_roles = self::pluck('id')->toArray();
        }

        return $authorized_roles;
    }

    public static function managedRoles($user = null)
    {
        if (!$user) {
            $user = auth()->user();
        }

        return $user->role->managed_roles;
    }

    public static function getManagedRoles($user = null)
    {
        if (!$user) {
            $user = auth()->user();
        }

        $managed_roles = self::managedRoles($user);

        $roles = self::query();

        if ($managed_roles && !in_array('all', $managed_roles)) {
            $roles = $roles->whereIn('id', $managed_roles);
        }

        return $roles->pluck('display_name', 'id')->toArray();
    }

    public static function getAuthDeptRoles($user = null)
    {
        if (!$user) {
            $user = auth()->user();
        }

        $authRoleIds = self::authorizedRoles($user);

        return self::whereIn('id', $authRoleIds)->where('is_department', 1)->pluck('display_name', 'id')->toArray();
    }

    public static function getRole($role)
    {
        return self::query()->where('name', $role)->first();
    }

    public static function getRegistrableRoles()
    {
        return self::query()->where('registrable', '1')->pluck('id')->toArray();
    }

    public static function roleAffiliateBased($role, $affiliate_website_id = null)
    {
        $affiliate_website_id ??= site_current()?->id;

        return self::query()->where('name', $role)
            ->where(fn ($u) => $u->whereJsonContains('website_ids', (string) $affiliate_website_id)
                ->orWhereJsonContains('website_ids', ['all']))
                ->first();
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function activeUsers()
    {
        return $this->hasMany(User::class)->whereHas('application', function ($query) {
            $query->active();
        });
    }

    public function hasAccess(array $permissions): bool
    {
        foreach ($permissions as $permission) {
            if ($this->hasPermission($permission)) {
                return true;
            }
        }

        return false;
    }

    protected function hasPermission(string $permission)
    {
        $permissions = json_decode($this->permissions, true);
        if (!empty($permissions)) {
            return in_array($permission, $permissions) ?? false;
        }

        return false;
    }

    public static function getRoleDepartmentEmail($role)
    {
        return self::query()->where('name', $role)->value('department_email');
    }

    public function hasSettingsValue($value)
    {
        $settings = json_decode($this->settings, true);

        return in_array($value, (array) $settings);
    }

    public function authorizedRegionsByName()
    {
        $regions = json_decode($this->authorized_regions ?? [], true);
        if (in_array('all', $regions)) {
            return 'All';
        }

        return Country::query()->whereIn('id', $regions)->pluck('name')->toArray();
    }

    // get assignee roles based on category and type
    public static function assigneeBasedWorkflow($category, $type = null, $affiliate_website_id = null)
    {
        $affiliate_website_id ??= site_current()?->id;

        $workflows = [
            'order' => [OrderEnum::getWorkflow(), true],
            'transaction' => [TransactionEnum::getWorkflow(), true],
            'ticket' => [TicketEnum::getWorkflow(), false],
            'complaint' => [ComplaintEnum::getWorkflow(), false],
        ];

        if (isset($workflows[$category])) {
            [$workflow, $requiresType] = $workflows[$category];

            if (isset($workflow[$affiliate_website_id])) {
                $role = $requiresType
                    ? $workflow[$affiliate_website_id][$type]['assign_to_role'] ?? null
                    : $workflow[$affiliate_website_id]['assign_to_role'] ?? null;
            }
        }

        $role ??= 'jr-customer-service';

        return self::query()->where('name', $role)
            ->where(fn ($u) => $u->whereJsonContains('website_ids', (string) $affiliate_website_id)
            ->orWhereJsonContains('website_ids', ['all']))
            ->first();
    }

    // get roles list based on category and type
    public static function departmentsBasedWorkflow($category, $type = null, $affiliate_website_id = null)
    {
        $affiliate_website_id ??= site_current()?->id;
        $roles = [];

        $workflows = [
            'order' => [OrderEnum::getWorkflow(), true],
            'transaction' => [TransactionEnum::getWorkflow(), true],
            'ticket' => [TicketEnum::getWorkflow(), false],
            'complaint' => [ComplaintEnum::getWorkflow(), false],
        ];

        if (isset($workflows[$category])) {
            [$workflow, $requiresType] = $workflows[$category];

            if (isset($workflow[$affiliate_website_id])) {
                $roles = $requiresType
                    ? $workflow[$affiliate_website_id][$type]['departments'] ?? null
                    : $workflow[$affiliate_website_id]['departments'] ?? null;
            }
        }

        return self::query()
            ->whereIn('name', (array) $roles)
            ->where('is_department', '1')
            ->where(fn ($u) => $u->whereJsonContains('website_ids', (string) $affiliate_website_id)
            ->orWhereJsonContains('website_ids', ['all']))
            ->get();
    }

    public static function notificationListBasedWorkflow($category, $type = null, $affiliate_website_id = null)
    {
        $affiliate_website_id ??= site_current()?->id;
        $role = 'jr-customer-service';

        $workflows = [
            'order' => [OrderEnum::getWorkflow(), true],
            'transaction' => [TransactionEnum::getWorkflow(), true],
            'ticket' => [TicketEnum::getWorkflow(), false],
            'complaint' => [ComplaintEnum::getWorkflow(), false],
        ];

        if (isset($workflows[$category])) {
            [$workflow, $requiresType] = $workflows[$category];

            if (isset($workflow[$affiliate_website_id])) {
                $role = $requiresType
                    ? $workflow[$affiliate_website_id][$type]['notification'] ?? null
                    : $workflow[$affiliate_website_id]['notification'] ?? null;
            }
        }

        if (!$role) {
            return [];
        }

        return self::query()
            ->where('name', $role)
            ->where('is_department', '1')
            ->whereNotNull('department_email')
            ->where(fn ($u) => $u->whereJsonContains('website_ids', (string) $affiliate_website_id)
            ->orWhereJsonContains('website_ids', ['all']))
            ->pluck('department_email')
            ->unique()
            ->toArray();
    }
}
