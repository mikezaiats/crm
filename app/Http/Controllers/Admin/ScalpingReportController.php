<?php

namespace App\Http\Controllers\Admin;

use App\Enums\MetaTrader4Enum;
use App\Enums\MetaTrader5Enum;
use App\Models\MTSync\Real\MT4Trade;
use App\Models\MTSync\Real\MT5Deal;
use Carbon\Carbon;
use Exception;
use ReflectionClass;
use App\Models\Comment;
use App\Models\Country;
use App\Models\EmailTag;
use App\Models\ErrorLog;
use App\Models\MtAction;
use App\Models\MtAccount;
use App\Models\WatchList;
use App\Jobs\ProcessDataExportJob;
use Illuminate\Http\Request;
use App\Mail\NewCommentAdded;
use App\Mail\MemberNewScalping;
use App\Models\TradingPlatform;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Mail;
use App\Providers\AppServiceProvider;
use App\Helpers\ArrayPaginationHelper;

class ScalpingReportController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request, $export = 0)
    {
        $user = $this->user;

        $application_id = $user->application_id;

        $mt_scalping_list = $mtLoginArr = $mtDealsObj = $mtscalpinglist = [];

        $scalpingAllowedTime = 3;

        $watch_lists = WatchList::query()->where('user_id', $user->id)->pluck('name', 'id')->toArray();

        $countries = Country::query()->pluck('name', 'id')->toArray();

        $trading_platforms = TradingPlatform::query()->pluck('name', 'id')->toArray();

        $mtAccountsList = MtAccount::query();

        $mtAccountsList->whereHas('application', function ($a) {
            $a->userApplications();
        });

        $login_selected = $request->get('login');
        if (!empty($login_selected)) {
            $mtAccountsList->where('login', $login_selected);
        }

        $mt_group_selected = $request->get('mt_group');
        if (!empty($mt_group_selected)) {
            $mtAccountsList->whereHas('mtGroup', function ($m) use ($mt_group_selected) {
                $m->where('id', $mt_group_selected);
            });
        }

        $trading_platform_selected = $request->get('trading_platform');
        if (!empty($trading_platform_selected)) {
            $mtAccountsList->whereHas('mtGroup', function ($g) use ($trading_platform_selected) {
                $g->where('trading_platform_id', $trading_platform_selected);
            });
        }

        $country_selected = $request->get('country');
        if (!empty($country_selected)) {
            $mtAccountsList->whereHas('application', function ($a) use ($country_selected) {
                $a->whereHas('user', function ($u) use ($country_selected) {
                    $u->whereHas('country', function ($c) use ($country_selected) {
                        $c->where('id', $country_selected);
                    });
                });
            });
        }

        $city_selected = $request->get('city');
        if (!empty($city_selected)) {
            $mtAccountsList->whereHas('application', function ($a) use ($city_selected) {
                $a->whereHas('user', function ($u) use ($city_selected) {
                    $u->where('city', 'like', '%' . $city_selected . '%');
                });
            });
        }

        $watch_list_selected = $request->get('watch_list');
        if (!empty($watch_list_selected)) {
            $mtAccountsList->whereHas('watchListMtAccounts', function ($m) use ($watch_list_selected) {
                $m->whereHas('watchList', function ($w) {
                    $w->where('user_id', $this->user->id);
                })->where('watch_list_id', $watch_list_selected);
            });
        }

        $symbol_selected = $request->get('symbol');
        if ($symbol_selected) {
            $symbol_selected = explode(', ', $symbol_selected);
        }

        $from_date_selected = $request->get('from_date');
        $startDate = ($from_date_selected ? $from_date_selected : date('Y-m-d')) . ' 00:00:00';

        $to_date_selected = $request->get('to_date');
        $endDate = ($to_date_selected ? $to_date_selected : date('Y-m-d')) . ' 23:59:59';

        $action_selected = $request->get('action');
        $number_of_lots_selected = $request->get('number_of_lots');
        $position_id = $request->get('position_id');

        $mtAccountsList = $mtAccountsList->whereHas('mtGroup', function ($g) {
            $g->whereIn('account_type', ['real']);
        })->with(['mtGroup.tradingPlatform'])->get();

        foreach ($mtAccountsList as $mtAccount) {
            $mtLoginArr[$mtAccount->mtGroup->tradingPlatform->name][] = $mtAccount->login;
        }

        $actions = [
            'mt4' => MetaTrader4Enum::DEAL_ACTION,
            'mt5' => MetaTrader5Enum::DEAL_ACTION,
        ];

        try {
            $counter = 0;
            foreach ($mtLoginArr as $platform => $mtAccounts) {
                $wherecondition = [];
                $dealActions = array_flip($actions[strtolower($platform)]);

                switch (strtoupper($platform)) {
                    case 'MT4':
                        $wherecondition = [
                            'select_arr' => [
                                'login',
                                'ticket',
                                'symbol',
                                'action',
                                'volume',
                                'open_time',
                                'open_price',
                                'close_time',
                                'close_price',
                                'profit',
                            ],
                            'where_arr' => [
                                ['close_time', '>=', $startDate],
                                ['close_time', '<=', $endDate],
                            ],
                            'where_in_arr' => [
                                'login' => $mtAccounts,
                            ],
                        ];

                        if ($symbol_selected) {
                            $wherecondition['where_in_arr']['symbol'] = $symbol_selected;
                        }

                        if ($action_selected) {
                            $wherecondition['where_arr'][] = [
                                'action', $dealActions[$action_selected],
                            ];
                        } else {
                            $wherecondition['where_in_arr']['action'] = ['0', '1'];
                        }

                        if ($number_of_lots_selected) {
                            $wherecondition['where_arr'][] = [
                                'vloume', '>=', $number_of_lots_selected,
                            ];
                        }

                        if ($position_id) {
                            $wherecondition['where_arr'][] = [
                                'ticket', $position_id,
                            ];
                        }

                        $mtDealsObj[$platform] = MT4Trade::getScalpingTrades($wherecondition, $scalpingAllowedTime);

                        break;

                    case 'MT5':
                        $wherecondition = [
                            'select_arr' => [
                                'login',
                                'position_id',
                                'deal',
                                'symbol',
                                'action',
                                'volume',
                                'time',
                                'price',
                                'profit',
                            ],
                            'where_arr' => [
                                ['time', '>=', $startDate],
                                ['time', '<=', $endDate],
                            ],
                            'where_in_arr' => [
                                'login' => $mtAccounts,
                            ],
                            'group_by' => 'position_id',
                        ];

                        if ($action_selected) {
                            $wherecondition['where_arr'][] = [
                                'action', $dealActions[$action_selected],
                            ];
                        } else {
                            $wherecondition['where_in_arr']['action'] = [0, 1];
                        }

                        if ($number_of_lots_selected) {
                            $wherecondition['where_arr'][] = [
                                'volume', '>=',  $number_of_lots_selected,
                            ];
                        }

                        if ($position_id) {
                            $wherecondition['where_arr'][] = [
                                'position_id', $position_id,
                            ];
                        }

                        $mtDealsObj[$platform] = MT5Deal::getScalpingTrades($wherecondition, $scalpingAllowedTime);

                        break;
                }

                if ($mtDealsObj) {
                    foreach ($mtDealsObj[$platform] as $deal) {
                        // initialize values
                        $openTime = $deal['open_time'];
                        $closeTime = $deal['close_time'];
                        $volume = $deal['volume'];
                        $action = $actions[$platform][$deal['action']];
                        $period = round((strtotime($closeTime) - strtotime($openTime)) / 60, 2);

                        $mtscalpinglist[$counter]['login'] = $deal['login'];
                        $mtscalpinglist[$counter]['platform'] = $platform;
                        $mtscalpinglist[$counter]['ticket'] = $deal['ticket'];
                        $mtscalpinglist[$counter]['position_id'] = ('mt4' == $platform) ? $deal['ticket'] : $deal['position_id'];
                        $mtscalpinglist[$counter]['symbol'] = $deal['symbol'];
                        $mtscalpinglist[$counter]['open_time'] = Carbon::parse($openTime)->format('Y-m-d H:i:s') ;
                        $mtscalpinglist[$counter]['open_price'] = $deal['open_price'];
                        $mtscalpinglist[$counter]['close_time'] = Carbon::parse($closeTime)->format('Y-m-d H:i:s') ;
                        $mtscalpinglist[$counter]['close_price'] = $deal['close_price'];
                        $mtscalpinglist[$counter]['volume'] = $volume;
                        $mtscalpinglist[$counter]['profit'] = $deal['profit'];
                        $mtscalpinglist[$counter]['action'] = $action;
                        $mtscalpinglist[$counter]['period'] = $period;
                        $counter++;
                    }
                }
            }
        } catch (Exception $e) {
        }

        if ($export) {
            return collect($mtscalpinglist);
        }

        //  paginate the array result
        $mtscalpinglist = ArrayPaginationHelper::paginate($request, $mtscalpinglist, 'CLOSE_TIME');

        return view('templates.crm.admin.scalping_report.index', compact(
            'request',
            'watch_lists',
            'countries',
            'trading_platforms',
            'mtscalpinglist',
        ));
    }

    public function show(Request $request, $login, $position_id = null)
    {
        abort_if(!$position_id, 403);

        $MtAccount = MtAccount::query()->where('login', $login)->with(['mtGroup.tradingPlatform'])->firstOrFail();
        $platform = $MtAccount->mtGroup->tradingPlatform->name;

        $actions = [
            'mt4' => MetaTrader4Enum::DEAL_ACTION,
            'mt5' => MetaTrader5Enum::DEAL_ACTION,
        ];

        $mtscalping = $MtActions = $comments = [];
        $agent_account = $MtActionsCount = $mtDealObj = null;

        try {
            switch (strtoupper($platform)) {
                case 'MT4':
                    $wherecondition = [
                        'select_arr' => [
                            'login',
                            'ticket',
                            'symbol',
                            'action',
                            'volume',
                            'open_time',
                            'open_price',
                            'close_time',
                            'close_price',
                            'profit',
                        ],
                    ];

                    if ($position_id) {
                        $wherecondition['where_arr'][] = [
                            'ticket', $position_id,
                        ];
                    }

                    $mtDealObj = MT4Trade::getScalpingTrade($wherecondition);

                    break;
                case 'MT5':
                    $dealIds = explode('-', $position_id);
                    $dealIds = [
                        'before' => $dealIds[0],
                        'after' => $dealIds[1],
                    ];

                    $wherecondition = [
                        'select_arr' => [
                            'login',
                            'position_id',
                            'deal',
                            'symbol',
                            'action',
                            'volume',
                            'time',
                            'price',
                            'profit',
                        ],
                    ];

                    $wherecondition['deals_id'] = $dealIds;

                    $mtDealObj = MT5Deal::getScalpingTrade($wherecondition);

                    break;
            }

            if ($mtDealObj) {
                $openTime = $mtDealObj['scalping_data']['open_time'];
                $closeTime = $mtDealObj['scalping_data']['close_time'];
                $volume = $mtDealObj['scalping_data']['volume'];
                $action = $actions[$platform][$mtDealObj['scalping_data']['action']];

                $period = round((strtotime($closeTime) - strtotime($openTime)) / 60, 2);

                $mtscalping['platform'] = $platform;
                $mtscalping['open_time'] = $openTime;
                $mtscalping['close_time'] = $closeTime;
                $mtscalping['volume'] = $volume;
                $mtscalping['action'] = $action;
                $mtscalping['period'] = $period;
                $mtscalping['deal'] = $mtDealObj;

                $agent_account = MtAccount::query()->where('login', $login)->with([
                    'mtGroup', 'application.mainUser.country',
                ])->first();

                if ($platform == 'mt4') {
                    $comments = $mtDealObj['obj']->comments();
                } else {
                    $comments = $mtDealObj['second_deal']->comments();
                }

                $MtActions = MtAction::query()->where('model_type', $mtDealObj['scalping_data']['model'])->where('model_id', ($platform == 'mt4') ? $mtDealObj['scalping_data']['ticket'] : $dealIds['after'])->get();

                $MtActionsCount = count($MtActions);
            }
        } catch (Exception $e) {
        }

        $email_keys = EmailTag::query()->where('type', 'trade')->pluck('key', 'id')->toArray();
        $email_keys['other'] = 'other';

        return view('templates.crm.admin.scalping_report.edit', compact(
            'request',
            'mtscalping',
            'agent_account',
            'MtActions',
            'comments',
            'email_keys',
            'MtActionsCount'
        ));
    }

    public function storeComment(Request $request, $login, $id)
    {
        $MtAccount = MtAccount::query()->where('login', $login)->with([
            'mtGroup.tradingPlatform',
            'application.mainUser.language',
        ])->firstOrFail();
        $platform = $MtAccount->mtGroup->tradingPlatform->name;

        try {
            switch (strtoupper($platform)) {
                case 'MT4':
                    $mtDealObj = MT4Trade::query()->where('deal', $id)->first('login');

                    break;

                case 'MT5':
                    $mtDealObj = MT5Deal::query()->where('deal', $id)->first('login');

                    break;
            }

            $MtAccount = MtAccount::query()->where('login', ($platform == 'mt4') ? $mtDealObj->LOGIN : $mtDealObj->Login)->with(['application.mainUser.language'])->first();
            $user = $MtAccount->application->mainUser;
            $user_locale = $user->language->abbreviation ?? 'en';

            MtAction::query()->create([
                'model_type' => get_class($mtDealObj),
                'model_id' => $id,
                'user_id' => auth()->user()?->id,
                'email_tag_id' => $request->get('key'),
            ]);

            Mail::to($user->email)->locale($user_locale)->send(new MemberNewScalping($user, $request['comment'], $user_locale));

            $model_type = get_class($mtDealObj);
            $model_id = $id;
            $comment['comment'] = 'I have sent an email to ' . $user->email . ' with the content: ' . rip_tags($request->comment);
            $comment['model_id'] = $model_id;
            $comment['model_type'] = $model_type;
            $comment['admin_user_id'] = auth()->user()?->id;
            $new_comment = Comment::query()->create($comment);

            // send a notification email to the account manager
            $roles_emails = [];

            // send a notification email to the account manager
            $auth_user = auth()->user();

            $accountable_person = $new_comment->commentable?->getCommentAccountableManager();
            if ($accountable_person && $accountable_person->email && $accountable_person->application_id != $auth_user->application_id) {
                $leadSource = $accountable_person->application->getLeadSource();

                $source = null;
                $referer_link = AppServiceProvider::getRefererUrl($request);
                if ($referer_link) {
                    $source = http_host_name($leadSource) . parse_url($referer_link, PHP_URL_PATH);
                }

                $new_comment->referer_link = $source;

                $new_comment->type = (new ReflectionClass($model_type))->getShortName();
                $new_comment->accountable_person_name = $accountable_person->first_name;
                $new_comment->comment_time = $new_comment->created_at;

                // to prevent sending the same email twice to the same receiver
                if (!in_array($accountable_person->email, $roles_emails)) {
                    Mail::to($accountable_person->email)->locale('en')->send(new NewCommentAdded($new_comment));
                }
            }

            return redirect()->back()->with('success', __('content.updated_successfully'));
        } catch (Exception $e) {
            return redirect()->back()->with('fail', __('content.something_went_wrong'));
        }
    }

    public function storeResolved(Request $request, $login, $id)
    {
        $MtAccount = MtAccount::query()->where('login', $login)->with([
            'mtGroup.tradingPlatform',
            'application.mainUser.language',
        ])->firstOrFail();
        $platform = $MtAccount->mtGroup->tradingPlatform->name;

        try {
            switch (strtoupper($platform)) {
                case 'MT4':
                    $mtDealObj = MT4Trade::query()->where('deal', $id)->first('login');

                    break;

                case 'MT5':

                    $mtDealObj = MT5Deal::query()->where('deal', $id)->first('login');

                    break;
            }

            $model_type = get_class($mtDealObj);
            $model_id = $id;
            $comment['comment'] = 'Marked as resolved by ' . auth()->user()?->full_name . ' with the used ID ' . auth()->id();
            $comment['model_id'] = $model_id;
            $comment['model_type'] = $model_type;
            $comment['admin_user_id'] = auth()->user()?->id;
            $comment['resolved'] = 1;
            Comment::query()->create($comment);

            return redirect()->back()->with('success', __('content.updated_successfully'));
        } catch (Exception $e) {
            return redirect()->back()->with('fail', __('content.something_went_wrong'));
        }
    }

    public function export(Request $request)
    {
        try {
            $collection = $this->index(request: $request, export: true);

            ProcessDataExportJob::dispatch(
                exportType: 'scalpings',
                filters: $request->all(),
                user: auth()->user(),
                fileName: 'Scalping Report',
                collectionData: $collection,
            );

            session()->flash('info', __('content.export_send_by_mail'));
        } catch (Exception $e) {
            session()->flash('info', __('content.request_failed'));

            ErrorLog::query()->create([
                'user_id' => auth()->user()?->id,
                'application_id' => auth()->user()?->application_id,
                'table_name' => 'export',
                'error' => $e->getMessage(),
                'ip_address' => ip_address(),
                'request' => json_encode($request->request->all()),
            ]);
        }

        return redirect()->back();
    }
}
