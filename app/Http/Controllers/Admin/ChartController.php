<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\ArrayStufZerosHelper;
use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Contact;
use App\Models\Instrument;
use App\Models\MarketReport;
use App\Models\MTSync\Real\MT4Trade;
use App\Models\MTSync\Real\MT5Deal;
use App\Models\MtAccount;
use App\Models\MtGroup;
use App\Models\Order;
use App\Models\PaymentGateway;
use App\Models\TemporaryFund;
use App\Models\Ticket;
use App\Models\TicketRate;
use App\Models\TrackAffiliateLink;
use App\Models\TrackEmail;
use App\Models\TrackEmailLink;
use App\Models\Transaction;
use App\Models\TransactionType;
use App\Models\User;
use App\Models\UserLoginLog;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ChartController extends Controller
{
    private $daily_limit;

    private $monthly_limit;

    private $yearly_limit;

    private $user;

    public function __construct()
    {
        $this->user = auth()->user();

        $this->daily_limit = 30;

        $this->monthly_limit = 11;

        $this->yearly_limit = round((strtotime(date('Y-m-d')) - strtotime('2015-01-01')) / (60 * 60 * 24 * 365.24));
    }

    /**
     * Email analytics function
     *
     * @param  Request  $request
     * @return void
     */
    public function getOpenRateChart(Request $request)
    {
        $chart_type = $request->get('chart_type');
        if (!$chart_type) {
            $chart_type = 'bar';
        }

        $limit = $request->get('limit');
        if (!$limit) {
            $limit = $this->daily_limit;
        }

        $open_rates = TrackEmail::query()->where(['model_name' => 'MarketReport'])->orderBy('created_at', 'desc')->take($limit);

        $reports = MarketReport::select(DB::raw('CONCAT(SUBSTR(market_report_types.type,1,4), DATE_FORMAT(market_reports.created_at," %d %b")) as label'))
            ->whereIn('market_reports.id', $open_rates->pluck('model_id')->toArray())
            ->leftJoin('market_report_types', 'market_reports.market_report_type_id', '=', 'market_report_types.id')
            ->pluck('label')->toArray();

        $data = array_reverse($open_rates->pluck('open_count')->toArray());

        $chart_data = [
            'labels' => $reports,
            'dataset_name' => ['Open Count'],
            'type' => $chart_type,
            'data' => [$data],
            'color' => ['#6a717a'],
            'backgroundColor' => ['#6a717a'],
            'legend' => false,
        ];

        return response()->json([
            'data' => json_encode($chart_data),
            'status' => !empty($data),
        ]);
    }

    /**
     * Contacts Rate Chart function
     *
     * @return void
     */
    public function getContactsRateChart(Request $request)
    {
        $contact_arr = $user_names = $counts = $rates = $rated_count = $rated_contact_arr = $datasets = $colors = $dataset_names = [];

        $contacts = Contact::query();
        if (!$this->user->can('view-assign-contact')) {
            $contacts->where(function ($query) {
                $query->where('user_id', $this->user->id)->orWhere('assigned_user_id', $this->user->id);
            });
        }
        $contacts = $contacts->withAggregate('owner', 'first_name')->get();

        $chart_type = $request->get('chart_type');
        if (!$chart_type) {
            $chart_type = 'bar';
        }

        foreach ($contacts as $contact) {
            $contact_arr[$contact->user_id][] = $contact->rate;
            if ($contact->rate) {
                $rated_contact_arr[$contact->user_id][] = $contact->rate;
            }
            $user_names[$contact->user_id] = $contact->owner_first_name;
        }

        foreach ($contact_arr as $user_contacts) {
            $counts[] = count($user_contacts);
        }
        if (count($counts)) {
            $datasets[] = $counts;
            $colors[] = '#328ccd';
            $dataset_names[] = 'Contacts Count';
        }
        foreach ($rated_contact_arr as $user_contacts) {
            if ($user_contacts) {
                $rated_count[] = count($rated_contact_arr);
                $rates[] = array_sum($user_contacts) / count($user_contacts);
            }
        }
        if (count($rated_count)) {
            $datasets[] = $rated_count;
            $colors[] = '#512382';
            $dataset_names[] = 'Contacts Rated Count';
        }
        if (count($rates)) {
            $datasets[] = $rates;
            $colors[] = ' #BD1C80';
            $dataset_names[] = 'Contacts Average Rate';
        }

        $chart_data = [
            'labels' => array_values($user_names),
            'dataset_name' => $dataset_names,
            'type' => $chart_type,
            'data' => $datasets,
            'color' => $colors,
            'backgroundColor' => $colors,
        ];

        return response()->json([
            'data' => json_encode($chart_data),
            'status' => !empty($datasets),
        ]);
    }

    /**
     * Email analytics function
     *
     * @param  int  $id
     * @return void
     */
    public function getReportEmailChart($id)
    {
        $clicks_arr = $links = [];
        $random_color = '';

        $report_tracking = TrackEmail::query()->where('id', $id)->first();

        if ($report_tracking) {
            $opens_arr['info'] = $report_tracking;
            $opens_arr['open_rate'] = '%' . ($report_tracking->target_count ? round(100 * $report_tracking->open_count / $report_tracking->target_count) : 0);
            $report_links_tracking = TrackEmailLink::query()->where('track_email_id', $id)->get();
            foreach ($report_links_tracking as $rlt) {
                $links[] = parse_url($rlt->link)['path'];
                $clicks_arr[] = $rlt->click_count;
            }

            for ($x = 0; $x < 3; $x++) {
                $random_color .= str_pad(dechex(mt_rand(0, 255)), 2, '0', STR_PAD_LEFT);
            }
        }

        $chart_data = [
            'labels' => $links,
            'dataset_name' => ['Click Count'],
            'type' => 'bar',
            'data' => [$clicks_arr],
            'color' => ['#' . $random_color],
            'backgroundColor' => ['#' . $random_color],
            'legend' => false,
        ];

        return response()->json([
            'data' => json_encode($chart_data),
            'status' => !empty($clicks_arr),
        ]);
    }

    /**
     * Get commissions function specific clients
     *
     * @param  Request  $request
     * @param  int  $login
     * @return void
     */
    public function getAgentCommissionsChart(Request $request, $login_id, $interval = null)
    {
        $where_arr = $commissions = $data = $labels = [];

        $dataset_name = ['Commission'];

        $mt_account = MtAccount::query()->where('id', $login_id)->with(['mtGroup.tradingPlatform:id,name'])->first();

        if ($mt_account) {
            $check_app_auth = Application::isMyApplication($mt_account->application_id);
            if ($check_app_auth) {
                $platform = $mt_account->mtGroup->tradingPlatform->name;
                $login = $mt_account->login;

                foreach (['from_date', 'to_date'] as $k) {
                    $where_arr[$k] = $request->get($k);
                }

                $limit = $this->getDaysNumber($where_arr['from_date'], $where_arr['to_date'], $interval);

                $chart_dimensions = $this->prepareChartDimensions($interval, $limit);
                $group_by_fn = $chart_dimensions['group_by_fn'];
                $dates = $chart_dimensions['dates'];
                $labels = $chart_dimensions['labels'];

                if ($platform == 'mt5') {
                    $commissions = MT5Deal::getCommissions($login, $where_arr, $interval, $group_by_fn);
                } else {
                    $commissions = MT4Trade::getCommissions($login, $where_arr, $interval, $group_by_fn);
                }

                $commission_arr = ArrayStufZerosHelper::fill($dates);
                $rebate_arr = ArrayStufZerosHelper::fill($dates);

                foreach ($commissions as $commission) {
                    $commission_arr[$commission->date] = $commission->total_commission;
                    $rebate_arr[$commission->date] = $commission->total_rebates;
                }

                if ($platform == 'mt4') {
                    $dataset_name[] = 'Rebates';

                    $data[] = array_values($rebate_arr);
                }

                $data[] = array_values($commission_arr);
            }
        }

        $chart_data = [
            'labels' => $labels,
            'dataset_name' => $dataset_name,
            'type' => 'bar',
            'data' => $data,
            'color' => ['#512382', '#328ccd'],
            'backgroundColor' => ['#512382', '#328ccd'],
        ];

        return response()->json([
            'data' => json_encode($chart_data),
            'status' => !empty($data),
        ]);
    }

    /**
     * Total Transactions Chart function for specific clients
     *
     * @param  Request  $request
     * @param  int  $login
     * @return void
     */
    public function getUserTransactionsChart(Request $request, $login_id)
    {
        $where_arr = $deposit_and_withdrawal = $data = $labels = [];

        $mt_account = MtAccount::query()->where('id', $login_id)->with(['mtGroup.tradingPlatform:id,name'])->first();
        if ($mt_account) {
            $check_app_auth = Application::isMyApplication($mt_account->application_id);
            if ($check_app_auth) {
                $platform = $mt_account->mtGroup->tradingPlatform->name;

                $login = $mt_account->login;

                $interval = $request->get('interval');

                foreach (['from_date', 'to_date'] as $k) {
                    $where_arr[$k] = $request->get($k);
                }

                $limit = $this->getDaysNumber($where_arr['from_date'], $where_arr['to_date'], $interval);

                $chart_dimensions = $this->prepareChartDimensions($interval, $limit);
                $group_by_fn = $chart_dimensions['group_by_fn'];
                $dates = $chart_dimensions['dates'];
                $labels = $chart_dimensions['labels'];

                if ($platform == 'mt5') {
                    $deposit_and_withdrawal = MT5Deal::getMonthlyDepositAndWithdrawal($login, $where_arr, $group_by_fn);
                } else {
                    $deposit_and_withdrawal = MT4Trade::getMonthlyDepositAndWithdrawal($login, $where_arr, $group_by_fn);
                }

                $depsit_arr = ArrayStufZerosHelper::fill($dates);
                $withdrawal_arr = ArrayStufZerosHelper::fill($dates);

                foreach ($deposit_and_withdrawal as $item) {
                    $depsit_arr[$item->date] = $item->deposit;
                    $withdrawal_arr[$item->date] = $item->withdrawal;
                }

                $data[] = array_values($depsit_arr);
                $data[] = array_values($withdrawal_arr);
            }
        }

        $deposit_name = TransactionType::query()->where('key', 'deposit')->value('name');

        $withdraw_name = TransactionType::query()->where('key', 'withdrawal')->value('name');

        $chart_data = [
            'labels' => $labels,
            'dataset_name' => [$deposit_name, $withdraw_name],
            'type' => 'bar',
            'data' => $data,
            'color' => ['#512382', ' #BD1C80'],
            'backgroundColor' => ['#512382', ' #BD1C80'],
        ];

        return response()->json([
            'data' => json_encode($chart_data),
            'status' => !empty($data),
        ]);
    }

    /**
     * MetaTrader Accounts By Country Chart function
     *
     * @return void
     */
    public function getUserCountriesChart(Request $request)
    {
        $chart_type = $request->get('chart_type');
        if (!$chart_type) {
            $chart_type = 'pie';
        }

        $accounts = User::query()
            ->whereHas('application', function ($a) {
                $a->userApplications()->active();
            })
            ->leftJoin('countries', 'countries.id', '=', 'users.country_id')
            ->select(DB::raw('COUNT(*) as user_count'), 'countries.name')
            ->orderBy('user_count', 'DESC')
            ->groupBy('countries.id')
            ->get()
            ->toArray();

        $labels = array_column(array_slice($accounts, 0, 8), 'name');
        $labels[] = 'Rest of Countries';
        $dataset = array_column(array_slice($accounts, 0, 8), 'user_count');
        $dataset[] = array_sum(array_column(array_slice($accounts, 8), 'user_count'));

        $colors = [];

        foreach ($labels as $group) {
            $random_color = '';
            for ($x = 0; $x < 3; $x++) {
                $random_color .= str_pad(dechex(mt_rand(0, 255)), 2, '0', STR_PAD_LEFT);
            }
            $colors[] = '#' . $random_color;
        }

        $chart_data = [
            'labels' => $labels,
            'dataset_name' => ['User Countries Count'],
            'type' => $chart_type,
            'data' => [$dataset],
            'color' => [$colors],
        ];

        return response()->json([
            'data' => json_encode($chart_data),
            'status' => !empty($dataset),
        ]);
    }

    /**
     * Users By browser login Chart function
     *
     * @param  Request  $request
     * @return void
     */
    public function getBrowserLoginChart(Request $request)
    {
        $chart_type = $request->get('chart_type');
        if (!$chart_type) {
            $chart_type = 'pie';
        }

        $logins = UserLoginLog::query()->select(
            DB::raw('COUNT(*) as login_count'),
            'browser'
        )->whereHas('application', function ($a) {
            $a->userApplications()->active();
        })
            ->groupBy('browser')
            ->orderBy('login_count', 'DESC')
            ->get()
            ->toArray();

        $labels = array_column(array_slice($logins, 0, 8), 'browser');
        $labels[] = 'Rest of Browsers';
        $dataset = array_column(array_slice($logins, 0, 8), 'login_count');
        $dataset[] = array_sum(array_column(array_slice($logins, 8), 'login_count'));
        $colors = [];

        foreach ($labels as $browser) {
            $random_color = '';
            for ($x = 0; $x < 3; $x++) {
                $random_color .= str_pad(dechex(mt_rand(0, 255)), 2, '0', STR_PAD_LEFT);
            }
            $colors[] = '#' . $random_color;
        }

        $chart_data = [
            'labels' => $labels,
            'dataset_name' => ['Logins Count'],
            'type' => $chart_type,
            'data' => [$dataset],
            'color' => [$colors],
        ];

        return response()->json([
            'data' => json_encode($chart_data),
            'status' => !empty($dataset),
        ]);
    }

    /**
     * Applications By Entity Chart function
     *
     * @param  Request  $request
     * @return void
     */
    public function getApplicationsByEntityChart(Request $request)
    {
        $chart_type = $request->get('chart_type', 'pie');

        $applications = Application::query()
            ->userApplications()->active()
            ->select(DB::raw('COUNT(*) as app_count'), 'regulation_entities.name as entity')
            ->leftJoin('affiliate_websites', 'affiliate_websites.id', '=', 'applications.affiliate_website_id')
            ->leftJoin('regulation_entities', 'regulation_entities.id', '=', 'affiliate_websites.regulation_entity_id')
            ->whereNotNull('affiliate_websites.regulation_entity_id')
            ->groupBy('regulation_entities.id', 'regulation_entities.name')
            ->orderByDesc('app_count')
            ->get()
            ->toArray();

        if (empty($applications)) {
            return response()->json([
                'data' => [],
                'status' => false,
            ]);
        }

        $total = array_sum(array_column($applications, 'app_count'));

        $labels = [];
        $dataset = [];
        $colors = [];

        foreach ($applications as $item) {
            $labels[] = $item['entity'];
            $percentage = (($item['app_count'] / $total) * 100);
            $dataset[] = round($percentage, 2) ;
        }

        // Generate colors
        foreach ($labels as $entity) {
            $random_color = '';
            for ($x = 0; $x < 3; $x++) {
                $random_color .= str_pad(dechex(mt_rand(0, 255)), 2, '0', STR_PAD_LEFT);
            }
            $colors[] = '#' . $random_color;
        }

        $chart_data = [
            'labels' => $labels,
            'dataset_name' => ['Applications by Entity (%)'],
            'type' => $chart_type,
            'data' => [$dataset],
            'color' => [$colors],
        ];

        return response()->json([
            'data' => json_encode($chart_data),
            'status' => true,
        ]);
    }

    /**
     * Users By platform login Chart function
     *
     * @param  Request  $request
     * @return void
     */
    public function getPlatformLoginChart(Request $request)
    {
        $chart_type = $request->get('chart_type');
        if (!$chart_type) {
            $chart_type = 'pie';
        }

        $logins = UserLoginLog::query()->select(
            DB::raw('COUNT(*) as login_count'),
            'platform'
        )->whereHas('application', function ($a) {
            $a->userApplications()->active();
        })
            ->groupBy('platform')
            ->orderBy('login_count', 'DESC')
            ->get()
            ->toArray();

        $labels = array_column(array_slice($logins, 0, 8), 'platform');
        $labels[] = 'Rest of Browsers';
        $dataset = array_column(array_slice($logins, 0, 8), 'login_count');
        $dataset[] = array_sum(array_column(array_slice($logins, 8), 'login_count'));
        $colors = [];

        foreach ($labels as $platform) {
            $random_color = '';
            for ($x = 0; $x < 3; $x++) {
                $random_color .= str_pad(dechex(mt_rand(0, 255)), 2, '0', STR_PAD_LEFT);
            }
            $colors[] = '#' . $random_color;
        }

        $chart_data = [
            'labels' => $labels,
            'dataset_name' => ['Logins Count'],
            'type' => $chart_type,
            'data' => [$dataset],
            'color' => [$colors],
        ];

        return response()->json([
            'data' => json_encode($chart_data),
            'status' => !empty($dataset),
        ]);
    }

    /**
     * MetaTrader Accounts By Group Chart function
     *
     * @return void
     */
    public function getMtGroupsChart(Request $request)
    {
        $chart_type = $request->get('chart_type');
        if (!$chart_type) {
            $chart_type = 'pie';
        }

        $accounts = MtAccount::query()
            ->whereHas('application', function ($a) {
                $a->userApplications()->active();
            })
            ->leftJoin('mt_groups', 'mt_groups.id', '=', 'mt_accounts.mt_group_id')
            ->select(DB::raw('COUNT(*) as mt_count'), 'mt_groups.name')
            ->groupBy(DB::raw('mt_groups.id'))
            ->orderBy('mt_count', 'DESC')
            ->get()
            ->toArray();

        $labels = array_column(array_slice($accounts, 0, 8), 'name');
        $labels[] = 'Rest of Groups';
        $dataset = array_column(array_slice($accounts, 0, 8), 'mt_count');
        $dataset[] = array_sum(array_column(array_slice($accounts, 8), 'mt_count'));
        $colors = [];

        foreach ($labels as $group) {
            $random_color = '';
            for ($x = 0; $x < 3; $x++) {
                $random_color .= str_pad(dechex(mt_rand(0, 255)), 2, '0', STR_PAD_LEFT);
            }
            $colors[] = '#' . $random_color;
        }

        $chart_data = [
            'labels' => $labels,
            'dataset_name' => ['MT Groups Count'],
            'type' => $chart_type,
            'data' => [$dataset],
            'color' => [$colors],
        ];

        return response()->json([
            'data' => json_encode($chart_data),
            'status' => !empty($dataset),
        ]);
    }

    /**
     * User Login Count Chart function
     *
     * @param  Request  $request
     * @return void
     */
    public function getLoginLogChart(Request $request)
    {
        $interval = $request->get('interval');
        $limit = $request->get('limit');

        $chart_dimensions = $this->prepareChartDimensions($interval, $limit);
        $date_date_ago = $chart_dimensions['date_date_ago'];
        $select_part = $chart_dimensions['select_part'];
        $dates = $chart_dimensions['dates'];
        $labels = $chart_dimensions['labels'];
        $where_fn = $chart_dimensions['where_fn'];

        $chart_type = $request->get('chart_type');
        if (!$chart_type) {
            $chart_type = 'line';
        }

        $login_logs = UserLoginLog::query()->select(
            DB::raw('count(user_id) as log_count'),
            DB::raw('count(distinct user_id) as unique_user_log_count'),
            DB::raw($select_part . ' as date')
        )->whereHas('application', function ($a) {
            $a->userApplications()->active();
        })
            ->$where_fn('created_at', '>=', $date_date_ago)
            ->groupBy('date')
            ->orderBy('date', 'desc')->get()->toArray();

        $log_count_arr = ArrayStufZerosHelper::fill($dates);
        $unique_log_count_arr = ArrayStufZerosHelper::fill($dates);

        foreach ($login_logs as $log) {
            $log_count_arr[$log['date']] = $log['log_count'];
            $unique_log_count_arr[$log['date']] = $log['unique_user_log_count'];
        }
        $data = [array_values($unique_log_count_arr), array_values($log_count_arr)];
        $chart_data = [
            'labels' => $labels,
            'dataset_name' => ['Unique Login Count', 'Login Count'],
            'type' => $chart_type,
            'data' => $data,
            'color' => ['#328ccd', '#ccc'],
        ];

        return response()->json([
            'data' => json_encode($chart_data),
            'status' => !empty($data),
        ]);
    }

    /**
     * Total Transactions Chart function for all clients
     *
     * @param  Request  $request
     * @return void
     */
    public function getTransactionsChart(Request $request)
    {
        $interval = $request->get('interval');
        $limit = $request->get('limit');

        $chart_dimensions = $this->prepareChartDimensions($interval, $limit);
        $date_date_ago = $chart_dimensions['date_date_ago'];
        $select_part = $chart_dimensions['select_part'];
        $dates = $chart_dimensions['dates'];
        $labels = $chart_dimensions['labels'];
        $where_fn = $chart_dimensions['where_fn'];

        $chart_type = $request->get('chart_type');
        if (!$chart_type) {
            $chart_type = 'bar';
        }

        $daily_deposits = Transaction::select(DB::raw($select_part . ' as date'), DB::raw('SUM(usd_amount) as deposits'))
            ->whereHas('application', function ($a) {
                $a->userApplications()->active();
            })->whereHas('transactionType', function ($t) {
                $t->keys(['deposit', 'deposit_correction']);
            })
            ->where('status', Transaction::STATUS_APPROVED)
            ->whereNotNull('usd_amount')
            ->$where_fn('created_at', '>=', $date_date_ago)
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->toArray();

        $daily_withdrawals = Transaction::select(DB::raw($select_part . ' as date'), DB::raw('SUM(usd_amount) as withdrawals'))
            ->whereHas('application', function ($a) {
                $a->userApplications()->active();
            })
            ->whereHas('transactionType', function ($t) {
                $t->keys(['withdrawal', 'withdrawal_correction']);
            })
            ->where('status', Transaction::STATUS_APPROVED)
            ->whereNotNull('usd_amount')
            ->$where_fn('created_at', '>=', $date_date_ago)
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->toArray();

        $deposits = $withdrawals = $net = [];

        // prepare the chart labels
        $deposits = ArrayStufZerosHelper::fill($dates);
        $withdrawals = ArrayStufZerosHelper::fill($dates);
        $net = ArrayStufZerosHelper::fill($dates);

        foreach ($daily_deposits as $item) {
            $deposits[$item['date']] = round($item['deposits'], 2);
        }
        foreach ($daily_withdrawals as $item) {
            $withdrawals[$item['date']] = round(-1 * $item['withdrawals'], 2);
        }
        foreach ($deposits as $date => $value) {
            $net[$date] = $value + $withdrawals[$date];
        }

        $dataset_names = $dataset_values = $dataset_colors = $dataset_bg_colors = [];

        $colors_set = [
            'deposits' => 'rgb(40, 208, 148)',
            'withdrawals' => 'rgb(205, 33, 36)',
            'net' => 'rgb(255, 145, 73)',
        ];

        foreach (['deposits' => 'Deposits', 'withdrawals' => 'Withdrawals', 'net' => 'Net Deposit'] as $array => $display_name) {
            $dataset_names[] = $display_name;
            $dataset_values[] = array_values($$array);
            $dataset_colors[] = $colors_set[$array];
            $dataset_bg_colors[] = $colors_set[$array];
        }

        $chart_data = [
            'labels' => $labels,
            'dataset_name' => $dataset_names,
            'type' => $chart_type,
            'data' => $dataset_values,
            'color' => $dataset_colors,
            'backgroundColor' => $dataset_bg_colors,
            'legend' => false,
        ];

        return response()->json([
            'data' => json_encode($chart_data),
            'status' => !empty($dataset_values),
        ]);
    }

    /**
     * Users By Registration Date Chart function
     *
     * @param  Request  $request
     * @return void
     */
    public function getApplicationsChart(Request $request)
    {
        $interval = $request->input('interval');
        $limit = $request->input('limit', 8); // Default limit value if not provided.
        $chart_type = $request->input('chart_type', 'bar'); // Default chart type.

        $chart_dimensions = $this->prepareChartDimensions($interval, $limit);
        extract($chart_dimensions);

        $accounts = Application::query()->userApplications()
        ->selectRaw('COUNT(*) as app_count')
        ->selectRaw("$select_part as date")
            ->$where_fn('created_at', '>=', $date_date_ago)
            ->groupBy('date')
            ->get()
            ->toArray();

        $reg_counts = ArrayStufZerosHelper::fill($dates);
        foreach ($accounts as $account) {
            $reg_counts[$account['date']] = $account['app_count'];
        }
        $dataset = array_values($reg_counts);

        return response()->json([
            'data' => json_encode([
                'labels' => $labels,
                'dataset_name' => ['Registrant Count'],
                'type' => $chart_type,
                'data' => [$dataset],
                'color' => ['#BD1C80'],
                'legend' => false,
            ]),
            'status' => !empty($dataset),
        ]);
    }

    /**
     * Total Accounts Chart function
     *
     * @param  Request  $request
     * @return void
     */
    public function getMtAccountsChart(Request $request)
    {
        $interval = $request->get('interval');
        $limit = $request->get('limit');

        $chart_dimensions = $this->prepareChartDimensions($interval, $limit);
        $date_date_ago = $chart_dimensions['date_date_ago'];
        $select_part = $chart_dimensions['select_part'];
        $dates = $chart_dimensions['dates'];
        $labels = $chart_dimensions['labels'];
        $where_fn = $chart_dimensions['where_fn'];

        $chart_type = $request->get('chart_type');
        if (!$chart_type) {
            $chart_type = 'bar';
        }

        $accounts = MtAccount::select(
            DB::raw('COUNT(*) as mt_count'),
            DB::raw($select_part . ' as date')
        )->whereHas('application', function ($a) {
            $a->userApplications()->active();
        })
            ->$where_fn('created_at', '>=', $date_date_ago)
            ->groupBy('date')
            ->get()
            ->toArray();

        $reg_counts = ArrayStufZerosHelper::fill($dates);
        foreach ($accounts as $account) {
            $reg_counts[$account['date']] = $account['mt_count'];
        }
        $dataset = array_values($reg_counts);

        $chart_data = [
            'labels' => $labels,
            'dataset_name' => ['Registrant Count'],
            'type' => $chart_type,
            'data' => [$dataset],
            'color' => ['#512382'],
            'legend' => false,
        ];

        return response()->json([
            'data' => json_encode($chart_data),
            'status' => !empty($data),
        ]);
    }

    /**
     * affiliate links chart
     *
     * @param  int  $application_id
     * @param  bool  $add_views
     * @param  Request  $request
     * @return void
     */
    public function getAffiliateChart($application_id, $add_views, Request $request)
    {
        // init variables
        $click_count = $unique_click_count = $dataset_names = [];
        $link_ids = null;

        $interval = $request->get('interval');
        $limit = $request->get('limit');

        $chart_dimensions = $this->prepareChartDimensions($interval, $limit);
        $date_date_ago = $chart_dimensions['date_date_ago'];
        $select_part = $chart_dimensions['select_part'];
        $dates = $chart_dimensions['dates'];
        $labels = $chart_dimensions['labels'];
        $where_fn = $chart_dimensions['where_fn'];

        $chart_type = $request->get('chart_type');
        if (!$chart_type) {
            $chart_type = 'line';
        }

        $application = Application::query()->where('id', $application_id)->with(['referralLinksConfig:id,type'])->first();

        if (!$application->referralLinksConfig?->type) {
            $link_ids = MtGroup::query()
            ->whereHas('mtAccount', function ($m) use ($application_id) {
                $m->where('application_id', $application_id);
            })
            ->orWhereHas('mtGroupShareds', function ($m) use ($application_id) {
                $m->where('application_id', $application_id);
            })
            ->pluck('name', 'id')->toArray();
        }

        // single link case
        if (!$link_ids) {
            $link_ids[$application_id] = '';
        }

        // prepare an empty arrays
        foreach ($link_ids as $id => $name) {
            $click_count[$id] = ArrayStufZerosHelper::fill($dates);
            $unique_click_count[$id] = ArrayStufZerosHelper::fill($dates);
        }
        // get traffic for last interval period if exist
        $track_affiliate_links = TrackAffiliateLink::select(
            DB::raw('SUM(count) as click_count'),
            DB::raw('count(count) as unique_click_count'),
            DB::raw($select_part . ' as date'),
            'mt_group_id'
        )
            ->where('application_id', $application_id)
            ->$where_fn('created_at', '>=', $date_date_ago)
            ->groupBy('date')
            ->groupBy('mt_group_id')
            ->get();

        foreach ($track_affiliate_links as $link) {
            $date = $link->date;
            $click_count[$link->mt_group_id ?? $application_id][$date] = $link->click_count;
            $unique_click_count[$link->mt_group_id ?? $application_id][$date] = $link->unique_click_count;
        }

        foreach ($link_ids as $id => $name) {
            $random_color = '';
            for ($x = 0; $x < 3; $x++) {
                $random_color .= str_pad(dechex(mt_rand(0, 255)), 2, '0', STR_PAD_LEFT);
            }

            $dataset_names[] = $name . ' clicks';
            $datasets[] = array_values($click_count[$id]);
            $colors[] = '#' . $random_color;

            if ($add_views) {
                $dataset_names[] = $name . ' views';
                $datasets[] = array_values($unique_click_count[$id]);
                $colors[] = '#' . $random_color;
            }
        }

        $chart_data = [
            'labels' => $labels,
            'dataset_name' => $dataset_names,
            'type' => $chart_type,
            'data' => $datasets,
            'color' => $colors,
            'legend' => count($link_ids) == 1 ? false : true,
        ];

        return response()->json([
            'data' => json_encode($chart_data),
            'status' => !empty($datasets),
        ]);
    }

    /**
     * get Positions By Sentiment (Buy, Sell)
     *
     * @param  Request  $request
     * @param [type] $login_id
     * @return void
     */
    public function getAccountsPositionsBySentiment(Request $request, $mt_account_ids = [])
    {
        $user = $this->user;
        $dataset = $colors = $mtLoginArr = [];

        $chart_type = $request->get('chart_type') ?? 'doughnut';

        $mt_account_ids = is_int($mt_account_ids)
            ? (array) $mt_account_ids
            : explode(',', (string) $mt_account_ids);

        if (!empty($mt_account_ids)) {
            $app_ids = $user->role->name == 'client'
                ? (array) $user->application_id
                : Application::activeAppIds();

            $mtAccounts = MtAccount::query()
                ->whereIntegerInRaw('id', $mt_account_ids)
                ->whereIntegerInRaw('application_id', $app_ids)
                ->with(['mtGroup.tradingPlatform:id,name'])
                ->get();

            foreach ($mtAccounts as $mtAccount) {
                $mtGroupPlatform = $mtAccount->mtGroup->tradingPlatform->name;
                if (!array_key_exists($mtGroupPlatform, $mtLoginArr)) {
                    $mtLoginArr[$mtGroupPlatform] = [];
                }
                $mtLoginArr[$mtGroupPlatform][] = $mtAccount->login;
            }

            foreach ($mtLoginArr as $platform => $logins) {
                if ($platform == 'mt4') {
                    $traded_sent = MT4Trade::getPositionsBySentiment($logins);
                } elseif ($platform == 'mt5') {
                    $traded_sent = MT5Deal::getPositionsBySentiment($logins);
                }

                foreach ($traded_sent as $trade) {
                    $action = $trade->CMD;
                    if (!array_key_exists($action, $dataset)) {
                        $dataset[$action] = 0;
                    }

                    $dataset[$action] += round($trade->TOTAL, 2);
                }
            }

            $colors = ['#512382', ' #BD1C80'];
        }

        $chart_data = [
            'labels' => ['buy', 'sell'],
            'dataset_name' => ['Positions By Sentiment'],
            'type' => $chart_type,
            'data' => [array_values($dataset)],
            'color' => [$colors],
        ];

        return response()->json([
            'data' => json_encode($chart_data),
            'status' => !empty($dataset),
        ]);
    }

    /**
     * get mt account lots by traded volume
     *
     * @param  Request  $request
     * @param [type] $login_id
     * @return void
     */
    public function getAccountsTradedLotsByVolume(Request $request, $mt_account_ids = [])
    {
        $user = $this->user;

        $where_arr = $traded_lots = $data = $labels = $mtLoginArr = [];

        $interval = $request->get('interval') ?? 'yearly';

        $chart_type = $request->get('chart_type');
        if (!$chart_type) {
            $chart_type = 'bar';
        }

        $mt_account_ids = is_int($mt_account_ids)
            ? (array) $mt_account_ids
            : explode(',', (string) $mt_account_ids);

        if (!empty($mt_account_ids)) {
            $app_ids = $user->role->name == 'client'
                ? (array) $user->application_id
                : Application::activeAppIds();

            $mtAccounts = MtAccount::query()
                ->whereIntegerInRaw('id', $mt_account_ids)
                ->whereIntegerInRaw('application_id', $app_ids)
                ->with(['mtGroup.tradingPlatform:id,name'])
                ->get();

            foreach ($mtAccounts as $mtAccount) {
                $mtGroupPlatform = $mtAccount->mtGroup->tradingPlatform->name;
                if (!array_key_exists($mtGroupPlatform, $mtLoginArr)) {
                    $mtLoginArr[$mtGroupPlatform] = [];
                }
                $mtLoginArr[$mtGroupPlatform][] = $mtAccount->login;
            }

            foreach (['from_date', 'to_date'] as $k) {
                $where_arr[$k] = $request->get($k);
            }

            $limit = $this->getDaysNumber($where_arr['from_date'], $where_arr['to_date'], $interval);

            $chart_dimensions = $this->prepareChartDimensions($interval, $limit);
            $group_by_fn = $chart_dimensions['group_by_fn'];
            $dates = $chart_dimensions['dates'];
            $labels = $chart_dimensions['labels'];

            $lots_arr = ArrayStufZerosHelper::fill($dates);

            foreach ($mtLoginArr as $platform => $logins) {
                if ($platform == 'mt4') {
                    $traded_lots = MT4Trade::getTradedLotsByVolume($logins, $where_arr, $group_by_fn);
                } elseif ($platform == 'mt5') {
                    $traded_lots = MT5Deal::getTradedLotsByVolume($logins, $where_arr, $group_by_fn);
                }

                foreach ($traded_lots as $item) {
                    $date = $item->date;
                    if (!array_key_exists($date, $lots_arr)) {
                        $lots_arr[$date] = 0;
                    }

                    $lots_arr[$date] += $item->lots;
                }
            }

            $data[] = array_values($lots_arr);
        }

        $chart_data = [
            'labels' => $labels,
            'dataset_name' => ['Traded Lots'],
            'type' => $chart_type,
            'data' => $data,
            'color' => ['#328ccd'],
            'backgroundColor' => ['#328ccd'],
            'legend' => false,
        ];

        return response()->json([
            'data' => json_encode($chart_data),
            'status' => !empty($data),
        ]);
    }

    /**
     * get top mast traded instruments
     *
     * @param  Request  $request
     * @param [int] $login_id
     * @return void
     */
    public function getAccountsMostTradedInstrumentChart(Request $request, $mt_account_ids = [])
    {
        $user = $this->user;
        $labels = $dataset = $mtLoginArr = [];

        $chart_type = $request->get('chart_type');
        if (!$chart_type) {
            $chart_type = 'line';
        }

        $mt_account_ids = is_int($mt_account_ids)
            ? (array) $mt_account_ids
            : explode(',', (string) $mt_account_ids);

        if (!empty($mt_account_ids)) {
            $app_ids = $user->role->name == 'client'
                ? (array) $user->application_id
                : Application::activeAppIds();

            $mtAccounts = MtAccount::query()
                ->whereIntegerInRaw('id', $mt_account_ids)
                ->whereIntegerInRaw('application_id', $app_ids)
                ->with(['mtGroup.tradingPlatform:id,name'])
                ->get();

            foreach ($mtAccounts as $mtAccount) {
                $mtGroupPlatform = $mtAccount->mtGroup->tradingPlatform->name;
                if (!array_key_exists($mtGroupPlatform, $mtLoginArr)) {
                    $mtLoginArr[$mtGroupPlatform] = [];
                }
                $mtLoginArr[$mtGroupPlatform][] = $mtAccount->login;
            }

            foreach ($mtLoginArr as $platform => $logins) {
                if ($platform == 'mt4') {
                    $traded_inst = MT4Trade::getUserMostTraded($logins);
                } else {
                    $traded_inst = MT5Deal::getUserMostTraded($logins);
                }

                foreach ($traded_inst as $trade) {
                    $labels[] = [
                        $trade->symbol ,
                    ];
                    $dataset[] = round($trade->total, 2);
                }
            }
        }

        $chart_data = [
            'labels' => $labels,
            'dataset_name' => [''],
            'type' => $chart_type,
            'data' => [$dataset],
            'color' => ['#BD1C80'],
            'backgroundColor' => ['#512382'],
            'legend' => false,
        ];

        return response()->json([
            'data' => json_encode($chart_data),
            'status' => !empty($dataset),
        ]);
    }

    /**
     * Total Tickets Chart function
     *
     * @param  Request  $request
     * @return void
     */
    public function getTicketsChart(Request $request)
    {
        $interval = $request->get('interval');
        $limit = $request->get('limit');

        $chart_dimensions = $this->prepareChartDimensions($interval, $limit);
        $date_date_ago = $chart_dimensions['date_date_ago'];
        $select_part = $chart_dimensions['select_part'];
        $dates = $chart_dimensions['dates'];
        $labels = $chart_dimensions['labels'];
        $where_fn = $chart_dimensions['where_fn'];

        $chart_type = $request->get('chart_type');
        if (!$chart_type) {
            $chart_type = 'bar';
        }

        $accounts = Ticket::select(
            DB::raw('COUNT(*) as ticket'),
            DB::raw($select_part . ' as date')
        )->whereHas('user', function ($u) {
            $u->whereHas('application', function ($a) {
                $a->userApplications()->active();
            });
        })
            ->$where_fn('created_at', '>=', $date_date_ago)
            ->groupBy('date')
            ->get()
            ->toArray();

        $reg_counts = ArrayStufZerosHelper::fill($dates);
        foreach ($accounts as $account) {
            $reg_counts[$account['date']] = $account['ticket'];
        }
        $dataset = array_values($reg_counts);

        $chart_data = [
            'labels' => $labels,
            'dataset_name' => ['Tickets Count'],
            'type' => $chart_type,
            'data' => [$dataset],
            'color' => ['#512382'],
            'legend' => false,
        ];

        return response()->json([
            'data' => json_encode($chart_data),
            'status' => !empty($data),
        ]);
    }

    /**
     * Total Tickets Chart function per categories
     *
     * @param  Request  $request
     * @param  int  $login
     * @return void
     */
    public function getTicketsByCategoryChart(Request $request)
    {
        $chart_type = $request->get('chart_type');
        if (!$chart_type) {
            $chart_type = 'pie';
        }

        $tickets = Ticket::query()->whereHas('user', function ($u) {
            $u->whereHas('application', function ($a) {
                $a->userApplications()->active();
            });
        })->leftJoin('contact_request_subjects', 'contact_request_subjects.id', '=', 'tickets.subject_id')
            ->select(DB::raw('COUNT(*) as tickets_count'), 'contact_request_subjects.subject')
            ->orderBy('tickets_count', 'DESC')
            ->groupBy('contact_request_subjects.id')
            ->get()
            ->toArray();

        $labels = array_column(array_slice($tickets, 0, 8), 'subject');
        $dataset = array_column(array_slice($tickets, 0, 8), 'tickets_count');

        $colors = [];

        foreach ($labels as $group) {
            $random_color = '';
            for ($x = 0; $x < 3; $x++) {
                $random_color .= str_pad(dechex(mt_rand(0, 255)), 2, '0', STR_PAD_LEFT);
            }
            $colors[] = '#' . $random_color;
        }

        $chart_data = [
            'labels' => $labels,
            'dataset_name' => ['Tickets Category Count'],
            'type' => $chart_type,
            'data' => [$dataset],
            'color' => [$colors],
        ];

        return response()->json([
            'data' => json_encode($chart_data),
            'status' => !empty($dataset),
        ]);
    }

    /**
     * Total Tickets Chart function per rate
     *
     * @param  Request  $request
     * @param  int  $login
     * @return void
     */
    public function getTicketsByRateChart(Request $request)
    {
        $chart_type = $request->get('chart_type');
        if (!$chart_type) {
            $chart_type = 'pie';
        }

        $tickets = Ticket::query()->whereHas('user', function ($u) {
            $u->whereHas('application', function ($a) {
                $a->userApplications()->active();
            });
        })->leftJoin('ticket_rates', 'ticket_rates.ticket_id', '=', 'tickets.id')
            ->select(DB::raw('COUNT(*) as tickets_count'), 'ticket_rates.rate')
            ->orderBy('tickets_count', 'DESC')
            ->groupBy('ticket_rates.rate')
            ->get()
            ->toArray();

        for ($x = 0; $x < count($tickets); $x++) {
            if ($tickets[$x]['rate'] != null) {
                $tickets[$x]['rate'] = TicketRate::$rates[$tickets[$x]['rate']];
            } else {
                $tickets[$x]['rate'] = 'not rated';
            }
        }

        $labels = array_column(array_slice($tickets, 0, 8), 'rate');
        $dataset = array_column(array_slice($tickets, 0, 8), 'tickets_count');

        $colors = [];

        foreach ($labels as $group) {
            $random_color = '';
            for ($x = 0; $x < 3; $x++) {
                $random_color .= str_pad(dechex(mt_rand(0, 255)), 2, '0', STR_PAD_LEFT);
            }
            $colors[] = '#' . $random_color;
        }

        $chart_data = [
            'labels' => $labels,
            'dataset_name' => ['Tickets Rate Count'],
            'type' => $chart_type,
            'data' => [$dataset],
            'color' => [$colors],
        ];

        return response()->json([
            'data' => json_encode($chart_data),
            'status' => !empty($dataset),
        ]);
    }

    /**
     * Total Market Report requests Chart function
     *
     * @param  Request  $request
     * @return void
     */
    public function getMarketReportRequestChart(Request $request)
    {
        $interval = $request->get('interval');
        $limit = $request->get('limit');

        $chart_dimensions = $this->prepareChartDimensions($interval, $limit);
        $date_date_ago = $chart_dimensions['date_date_ago'];
        $select_part = $chart_dimensions['select_part'];
        $dates = $chart_dimensions['dates'];
        $labels = $chart_dimensions['labels'];
        $where_fn = $chart_dimensions['where_fn'];

        $chart_type = $request->get('chart_type');
        if (!$chart_type) {
            $chart_type = 'bar';
        }

        $accounts = Order::select(
            DB::raw('COUNT(*) as reports'),
            DB::raw($select_part . ' as date')
        )->whereHas('orderType', function ($o) {
            $o->where('key', 'request_new_report');
        })->whereHas('user', function ($u) {
            $u->whereHas('application', function ($a) {
                $a->userApplications()->active();
            });
        })
            ->$where_fn('created_at', '>=', $date_date_ago)
            ->groupBy('date')
            ->get()
            ->toArray();

        $reg_counts = ArrayStufZerosHelper::fill($dates);
        foreach ($accounts as $account) {
            $reg_counts[$account['date']] = $account['reports'];
        }
        $dataset = array_values($reg_counts);

        $chart_data = [
            'labels' => $labels,
            'dataset_name' => ['Reports Count'],
            'type' => $chart_type,
            'data' => [$dataset],
            'color' => ['#512382'],
            'legend' => false,
        ];

        return response()->json([
            'data' => json_encode($chart_data),
            'status' => !empty($data),
        ]);
    }

    /**
     * Total Market Report Chart function per language
     *
     * @param  Request  $request
     * @param  int  $login
     * @return void
     */
    public function getMarketReportLanguageRequestChart(Request $request)
    {
        $chart_type = $request->get('chart_type');
        if (!$chart_type) {
            $chart_type = 'pie';
        }

        $orders = Order::query()->whereHas('application', function ($a) {
            $a->userApplications()->active();
        })->whereHas('orderType', function ($o) {
            $o->where('key', 'request_new_report');
        })
            ->select(DB::raw('COUNT(*) as order_count'), 'extra_data->language as language')
            ->orderBy('order_count')
            ->groupBy('language')
            ->get()
            ->toArray();

        $labels = array_column(array_slice($orders, 0, 8), 'language');
        $dataset = array_column(array_slice($orders, 0, 8), 'order_count');

        $colors = [];

        foreach ($labels as $group) {
            $random_color = '';
            for ($x = 0; $x < 3; $x++) {
                $random_color .= str_pad(dechex(mt_rand(0, 255)), 2, '0', STR_PAD_LEFT);
            }
            $colors[] = '#' . $random_color;
        }

        $chart_data = [
            'labels' => $labels,
            'dataset_name' => ['Requests By Language'],
            'type' => $chart_type,
            'data' => [$dataset],
            'color' => [$colors],
        ];

        return response()->json([
            'data' => json_encode($chart_data),
            'status' => !empty($dataset),
        ]);
    }

    /**
     * Total Market Report Chart function per language
     *
     * @param  Request  $request
     * @param  int  $login
     * @return void
     */
    public function getMarketReportInstrumentRequestChart(Request $request)
    {
        $chart_type = $request->get('chart_type');
        if (!$chart_type) {
            $chart_type = 'pie';
        }

        $orders = Order::query()->whereHas('application', function ($a) {
            $a->userApplications()->active();
        })->whereHas('orderType', function ($o) {
            $o->where('key', 'request_new_report');
        })
            ->select('extra_data->instrument_ids as instrument_ids')
            ->get()
            ->toArray();

        $instrument_ids = $instrument_names = [];
        foreach ($orders as $array_item) {
            if (!is_null($array_item['instrument_ids'])) {
                $instrument_ids = array_merge($instrument_ids, json_decode($array_item['instrument_ids']));
            }
        }
        $instruments = Instrument::whereIn('id', $instrument_ids)->withTrashed()->pluck('symbol', 'id')->toArray();

        foreach ($instrument_ids as $id) {
            if (!array_key_exists($instruments[$id], $instrument_names)) {
                $instrument_names[$instruments[$id]] = 0;
            }

            $instrument_names[$instruments[$id]] += 1;
        }
        arsort($instrument_names);

        $labels = array_slice(array_keys($instrument_names), 0, 8);
        $labels[] = 'Rest of Instruments';
        $dataset = array_slice(array_values($instrument_names), 0, 8);
        $dataset[] = array_sum(array_slice(array_values($instrument_names), 8));

        $colors = [];
        foreach ($labels as $group) {
            $random_color = '';
            for ($x = 0; $x < 3; $x++) {
                $random_color .= str_pad(dechex(mt_rand(0, 255)), 2, '0', STR_PAD_LEFT);
            }
            $colors[] = '#' . $random_color;
        }

        $chart_data = [
            'labels' => $labels,
            'dataset_name' => ['Requests By Instruments'],
            'type' => $chart_type,
            'data' => [$dataset],
            'color' => [$colors],
        ];

        return response()->json([
            'data' => json_encode($chart_data),
            'status' => !empty($dataset),
        ]);
    }

    /**
     * Get Deposit and withdraw volumes
     *
     * @param  Request  $request
     * @return void
     */
    public function getDepositAndWithdrawalVolumes(Request $request)
    {
        $chart_type = $request->get('chart_type');
        if (!$chart_type) {
            $chart_type = 'doughnut';
        }

        $cryptoPaymentGatewayIds = PaymentGateway::query()->whereIn('slug', PaymentGateway::$crypto_gateways)->pluck('id')->toArray();

        $mepsPaymentGatewayIds = PaymentGateway::query()->where('slug', 'mepspay')->pluck('id')->toArray();

        $cryptoDepositVolumes = Transaction::query()->where('application_id', $request->application_id)
            ->where('status', Transaction::STATUS_APPROVED)
            ->whereIn('source', $cryptoPaymentGatewayIds)
            ->sum('usd_amount');

        $mepsDepositVolumes = Transaction::query()->where('application_id', $request->application_id)
            ->where('status', Transaction::STATUS_APPROVED)
            ->whereIn('source', $mepsPaymentGatewayIds)
            ->sum('usd_amount');

        // convert them to percentage
        $total = $cryptoDepositVolumes + $mepsDepositVolumes;

        if ($total > 0) {
            $cryptoDepositVolumes = round(($cryptoDepositVolumes / $total) * 100, 2);
            $mepsDepositVolumes = round(($mepsDepositVolumes / $total) * 100, 2);
            $dataset[] = [$cryptoDepositVolumes, $mepsDepositVolumes];
        } else {
            $dataset[] = [0, 0];
        }

        $colors[] = ['#595c65','#333a40'];
        $chart_data = [
            'labels' => [
                'Crypto',
                'Credit Card'
            ],
            'dataset_name' => [''],
            'type' => $chart_type,
            'data' => $dataset,
            'color' => $colors,
            'legend' => false,
        ];

        return response()->json([
            'data' => json_encode($chart_data),
            'status' => !empty($dataset),
        ]);
    }

    public function depositTransactions(Request $request)
    {
        $chart_type = $request->get('chart_type');
        if (!$chart_type) {
            $chart_type = 'bar';
        }

        // get all deposit transactions and group by month from Transaction model
        $deposits = Transaction::query()->where('application_id', $request->application_id)
            ->where('status', Transaction::STATUS_APPROVED)
            ->groupBy(DB::raw('MONTH(created_at)'))
            ->select(DB::raw('SUM(usd_amount) as total'))
            ->pluck('total')
            ->toArray();

        $dataset = [$deposits];
        $colors[] = ['#595c65','#333a40'];
        $chart_data = [
            'labels' => [
                'Jan',
                'Feb',
                'Mar',
                'Apr',
                'May',
                'Jun',
                'Jul',
                'Aug',
                'Sep',
                'Oct',
                'Nov',
                'Dec'
            ],
            'dataset_name' => [''],
            'type' => $chart_type,
            'data' => $dataset,
            'color' => $colors,
            'legend' => false,
        ];

        return response()->json([
            'data' => json_encode($chart_data),
            'status' => !empty($dataset),
        ]);
    }

    public function depositAttempts(Request $request)
    {
        $chart_type = $request->get('chart_type');
        if (!$chart_type) {
            $chart_type = 'bar';
        }

        $attempts = TemporaryFund::query()
            ->where('application_id', $request->application_id)
            ->where('status', '1')
            ->withTrashed()
            ->where('created_at', '>=', Carbon::now()->subDays(12))
            ->groupBy(DB::raw('DAY(created_at)'))
            ->select(DB::raw('COUNT(*) as total'))
            ->pluck('total')
            ->toArray();

        $dataset = [$attempts];
        $colors[] = ['#595c65','#333a40'];
        $chart_data = [
            'labels' => [
                '1',
                '2',
                '3',
                '4',
                '5',
                '6',
                '7',
                '8',
                '9',
                '10',
                '11',
                '12'
            ],
            'dataset_name' => [''],
            'type' => $chart_type,
            'data' => $dataset,
            'color' => $colors,
            'legend' => false,
        ];

        return response()->json([
            'data' => json_encode($chart_data),
            'status' => !empty($dataset),
        ]);
    }

    /**
     * prepare Chart config function
     *
     * @param  string  $interval
     * @param  int  $limit
     * @return array
     */
    private function prepareChartDimensions($interval, $limit)
    {
        if (!$interval) {
            $interval = 'daily';
        }

        $where_fn = 'where';
        if ($interval == 'yearly') {
            if (!$limit) {
                $limit = $this->yearly_limit;
            }

            for ($i = $limit; $i >= 0; $i--) {
                $year = date('Y', strtotime("$i years ago"));
                $labels[] = $year;
                $dates[] = $year;
            }
            $date_date_ago = date('Y', strtotime($limit . '  years ago'));
            $group_by_fn = ['YEAR'];
            $where_fn = 'whereYear';
        } elseif ($interval == 'monthly') {
            if (!$limit) {
                $limit = $this->monthly_limit;
            }

            for ($i = $limit; $i >= 0; $i--) {
                $labels[] = date('F Y', strtotime(date('Y-m') . " -$i months"));
                $dates[] = date('FY', strtotime(date('Y-m') . " -$i months"));
            }

            $date_date_ago = date('Y-m-d', strtotime($limit . '  months ago'));
            $group_by_fn = ['MONTHNAME', 'YEAR'];
        } else {
            if (!$limit) {
                $limit = $this->daily_limit;
            }

            for ($i = $limit; $i >= 0; $i--) {
                $labels[] = date('j M y', strtotime(($i) . ' days ago'));
                $dates[] = date('z', strtotime(date('Y-m-d') . " $i days ago")) + 1;
            }

            $date_date_ago = date('Y-m-d', strtotime($limit . '  days ago'));

            $group_by_fn = ['DAYOFYEAR'];
        }

        $group_by_part_arr = [];
        foreach ($group_by_fn as $fn) {
            $group_by_part_arr[] = $fn . '(created_at)';
        }

        $group_by_part = implode(',', (array) $group_by_part_arr);
        if (count($group_by_part_arr) > 1) {
            $select_part = 'CONCAT(' . $group_by_part . ')';
        } else {
            $select_part = $group_by_part;
        }

        return [
            'dates' => $dates,
            'labels' => $labels,
            'date_date_ago' => $date_date_ago,
            'select_part' => $select_part,
            'group_by_fn' => $group_by_fn,
            'where_fn' => $where_fn,
        ];
    }

    private function getDaysNumber(&$from_date, $to_date, $interval)
    {
        if (empty($to_date)) {
            $to_date = date('Y-m-d H:s:i');
        }

        switch ($interval) {
            case 'daily':
                $div = 60 * 60 * 24;
                $key = 'days';
                $limit = $this->daily_limit;

                break;
            case 'monthly':
                $div = 60 * 60 * 24 * 30;
                $key = 'months';
                $limit = $this->monthly_limit;

                break;
            default:
                $div = 60 * 60 * 24 * 365;
                $key = 'years';
                $limit = $this->yearly_limit;

                break;
        }

        if (!empty($from_date) && !empty($to_date)) {
            $diff_date = strtotime($to_date) - strtotime($from_date);
            $diff = floor($diff_date / $div);
        } else {
            $diff = $limit;

            $from_date = Carbon::now()
                ->sub($diff, $key)
                ->{$key === 'year' ? 'startOfYear' : 'startOfMonth'}()
                ->toDateString();
        }

        return $diff;
    }
}
