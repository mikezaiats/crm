<?php

namespace App\Models;

use App\Models\Scopes\CommissionTransactionScopes;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;

class CommissionTransaction extends Model
{
    use HasFactory;
    use CommissionTransactionScopes;
    use TimezoneAware;
    use ActivityLog;

    public static array $COMMISSION_PAID_VALUES = [
        self::COMMISSION_NOT_PAID => 'No',
        self::COMMISSION_PAID => 'Yes',
    ];

    public static array $TRADE_TYPE_VALUES = [
        self::TRADE_TYPE_CLOSE_POSITION => 'Close',
        self::TRADE_TYPE_OPEN_POSITION => 'Open',
    ];

    public static array $RECEIVER_TYPES = [
        self::COMMISSION_RECEIVER_SALES => self::COMMISSION_RECEIVER_SALES,
        self::COMMISSION_RECEIVER_AGENT => self::COMMISSION_RECEIVER_AGENT,
    ];

    public static array $ENTRY_TYPE = [
        self::ENTRY_IN => 'IN',
        self::ENTRY_OUT => 'OUT',
        self::ENTRY_INOUT => 'IN-OUT',
    ];

    public static array $ENTRY_PERCENT = [
        self::ENTRY_IN => '50%',
        self::ENTRY_OUT => '50%',
        self::ENTRY_INOUT => '100%',
    ];

    public const COMMISSION_PAID = 1;

    public const COMMISSION_NOT_PAID = 0;

    public const ENTRY_IN = 0;

    public const ENTRY_OUT = 1;

    public const ENTRY_INOUT = 2;

    public const ENTRY_OUT_BY = 3;

    public const COMMISSION_RECEIVER_SALES = 'sales';

    public const COMMISSION_RECEIVER_AGENT = 'agent';

    public const TRADE_TYPE_CLOSE_POSITION = 'close-position';

    public const TRADE_TYPE_OPEN_POSITION = 'open-position';

    protected $guarded = ['id'];

    protected $perPage = 50;

    protected $casts = [
        'paid_at' => 'datetime',
    ];

    public function AppAvailableOffer(): BelongsTo
    {
        return $this->belongsTo(AppAvailableOffer::class, 'app_available_offer_id');
    }

    public function IbOfferScenarioDetails(): BelongsTo
    {
        return $this->belongsTo(IbOfferScenarioDetails::class, 'ib_offer_scenario_details_id');
    }

    public function TradingPlatform(): BelongsTo
    {
        return $this->belongsTo(TradingPlatform::class);
    }

    public function Symbol(): BelongsTo
    {
        return $this->belongsTo(Symbol::class);
    }

    public function Security(): BelongsTo
    {
        return $this->belongsTo(Security::class);
    }

    public function Application(): BelongsTo
    {
        return $this->belongsTo(Application::class, 'agent_app_id');
    }

    public function mtAccount(): BelongsTo
    {
        return $this->belongsTo(MtAccount::class);
    }

    public function direction()
    {
        $this->mtAccount?->application->load('appRelation');

        return $this->mtAccount?->application?->appRelation?->parent_app_id == $this->agent_app_id ? 'direct' : 'indirect';
    }

    public function appOfferId()
    {
        if ($app_offer_id = $this?->AppAvailableOffer?->appOffer) {
            return $app_offer_id;
        }

        return $this->AppAvailableOffer?->appOfferScenarioGroup?->app_offer_id;
    }

    public static function getData($transaction_ids)
    {
        $data = [];
        $user = auth()->user();

        # Get sum of traded volumes
        $data['total_volumes'] = CommissionTransaction::query()
            ->select([DB::raw('SUM( distinct trade_volume) as total_volumes')])
            ->whereIn('commission_transactions.id', $transaction_ids)
            ->commissionTransactions($user->application_id)
            ->first()['total_volumes'] ?? 0;

        # Get total paid commissions
        $data['total_paid'] = CommissionTransaction::query()
            ->select([DB::raw('SUM(commission) as total_amount'), 'offer_currency'])
            ->where('paid', CommissionTransaction::COMMISSION_PAID)
            ->whereIn('commission_transactions.id', $transaction_ids)
            ->commissionTransactions($user->application_id)
            ->groupBy('offer_currency')
            ->pluck('total_amount', 'offer_currency')
            ->toArray();

        # Get total unpaid commission
        $data['total_unpaid'] = CommissionTransaction::query()
            ->select([DB::raw('SUM(commission) as total_amount'), 'offer_currency'])
            ->where('paid', CommissionTransaction::COMMISSION_NOT_PAID)
            ->whereIn('commission_transactions.id', $transaction_ids)
            ->commissionTransactions($user->application_id)
            ->groupBy('offer_currency')
            ->pluck('total_amount', 'offer_currency')
            ->toArray();

        # Get total commissions
        $data['commissions'] = CommissionTransaction::query()
            ->select([DB::raw('SUM(commission) as total_amount'), 'offer_currency'])
            ->commissionTransactions($user->application_id)
            ->whereIn('commission_transactions.id', $transaction_ids)
            ->groupBy('offer_currency')
            ->pluck('total_amount', 'offer_currency')
            ->toArray();

        # Get commissions per agent
        $data['per_agent'] = CommissionTransaction::query()
            ->select([DB::raw('SUM(commission) as total_amount'), DB::raw('CONCAT(first_name , " ", last_name ) as name')])
            ->whereIn('commission_transactions.id', $transaction_ids)
            ->commissionTransactions($user->application_id)
            ->join('mt_accounts', 'mt_accounts.id', '=', 'mt_account_id')
            ->join('app_relations', 'mt_accounts.application_id', '=', 'app_relations.child_app_id')
            ->join('users', 'users.application_id', '=', 'app_relations.parent_app_id')
            ->groupBy(['name'])
            ->pluck('total_amount', 'name')
            ->toArray();

        # Get commissions per group/scenario
        $data['per_group'] = CommissionTransaction::query()
            ->select([DB::raw('SUM(commission) as total_amount'), DB::raw('offer_scenarios.name as name')])
            ->join('ib_offer_scenario_details', 'ib_offer_scenario_details.id', '=', 'commission_transactions.ib_offer_scenario_details_id')
            ->join('offer_scenarios', 'ib_offer_scenario_details.offer_scenario_id', '=', 'offer_scenarios.id')
            ->commissionTransactions($user->application_id)
            ->whereIn('commission_transactions.id', $transaction_ids)
            ->groupBy(['name'])
            ->pluck('total_amount', 'name')
            ->toArray();

        # Get commissions per symbol
        $data['per_symbol'] = CommissionTransaction::query()
            ->select([DB::raw('SUM(commission) as total_amount'), DB::raw('symbols.name as name')])
            ->join('symbols', 'symbols.id', '=', 'symbol_id')
            ->commissionTransactions($user->application_id)
            ->whereIn('commission_transactions.id', $transaction_ids)
            ->groupBy(['name'])
            ->pluck('total_amount', 'name')
            ->toArray();

        # Get commissions per security
        $data['per_security'] = CommissionTransaction::query()
            ->select([DB::raw('SUM(commission) as total_amount'), DB::raw('securities.name as name')])
            ->join('securities', 'securities.id', '=', 'security_id')
            ->commissionTransactions($user->application_id)
            ->whereIn('commission_transactions.id', $transaction_ids)
            ->groupBy(['name'])
            ->pluck('total_amount', 'name')
            ->toArray();

        return $data;
    }
}
