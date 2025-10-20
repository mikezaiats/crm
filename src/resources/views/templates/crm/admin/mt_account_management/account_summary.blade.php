@extends('templates.crm.'. (auth()->user()?->isClient() ? 'client-' : '').'layout')
@section('content')

    <div class="row">
        <div class="col-12">
            <div class="card border border-dark shadow-none">
                <div class="card-header">
                    <h6 class="card-title"> {{ __('content.advanced_report') }}:
                        {{ $mt_account->mtGroup->tradingPlatform->name }} - {{ $mt_account->login }}
                    </h6>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-2 col-lg-4 col-md-6 col-6">
            <div class="card border">
                <div class="card-content">
                    <div class="card-body card-widget rounded p-1">
                        <div class="media d-flex">
                            <div class="media-body">
                                <h6 class="font-weight-bold">{{ $account_info_obj->last_mt_access ?? '-' }}</h6>
                                <h6 class="small text-capitalize">
                                    <span>{{ __('content.last_access_date') }}</span>
                                    @if (isset($account_info_obj->last_mt_access_in_days))
                                        <span class="float-right">
                                            {{ trans_choice('content.day_ago', $account_info_obj->last_mt_access_in_days) }}
                                        </span>
                                    @endif
                                </h6>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @isset($account_info_obj->equity)
            @if (isset($account_info_obj->total_deposits) && $account_info_obj->equity > $account_info_obj->total_deposits)
                @php $equity_color = "text-success"; @endphp
            @else
                @php $equity_color = "text-danger"; @endphp
            @endif
            
            <div class="col-xl-2 col-lg-4 col-md-6 col-6">
                <div class="card border">
                    <div class="card-content">
                        <div class="card-body card-widget rounded p-1">
                            <div class="media d-flex">
                                <div class="media-body">
                                    <h6 class="font-weight-bold {{ $equity_color }}">{{ round($account_info_obj->equity, 2) ?? 0 }}</h6>
                                    <h6 class="small text-capitalize {{ $equity_color }}">{{ __('content.equity') }}</h6>
                                </div>
                                <div class="align-self-center">
                                    @if (isset($account_info_obj->total_deposits) && $account_info_obj->equity > $account_info_obj->total_deposits)
                                        <i class="la la-long-arrow-alt-up font-large-1 {{ $equity_color }}"></i>
                                    @else
                                        <i class="la la-long-arrow-alt-down font-large-1 {{ $equity_color }}"></i>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endisset

        @isset($account_info_obj->balance)
            <div class="col-xl-2 col-lg-4 col-md-6 col-6">
                <div class="card border">
                    <div class="card-content">
                        <div class="card-body card-widget rounded p-1">
                            <div class="media d-flex">
                                <div class="media-body">
                                    <h6 class="font-weight-bold">{{ round($account_info_obj->balance, 2) ?? 0 }}</h6>
                                    <h6 class="small text-capitalize">{{ __('content.balance') }}</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endisset

        @isset($account_info_obj->credit)
            <div class="col-xl-2 col-lg-4 col-md-6 col-6">
                <div class="card border">
                    <div class="card-content">
                        <div class="card-body card-widget rounded p-1">
                            <div class="media d-flex">
                                <div class="media-body">
                                    <h6 class="font-weight-bold">{{ round($account_info_obj->credit, 2) ?? 0 }}</h6>
                                    <h6 class="small text-capitalize">
                                        <span>{{ __('content.credit') }}</span>
                                        @if (isset($account_info_obj->LAST_CREDIT_DAY) && $account_info_obj->credit > 0)
                                            <span class="float-right">
                                                {{ trans_choice('content.day_ago', $account_info_obj->LAST_CREDIT_DAY) }}
                                            </span>
                                        @endif
                                    </h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endisset

        @isset($account_info_obj->margin )
            <div class="col-xl-2 col-lg-4 col-md-6 col-6">
                <div class="card border">
                    <div class="card-content">
                        <div class="card-body card-widget rounded p-1">
                            <div class="media d-flex">
                                <div class="media-body">
                                    <h6 class="font-weight-bold">
                                        {{ round($account_info_obj->margin, 2) ?? 0 }} / {{ round($account_info_obj->free_margin, 2) ?? 0 }}
                                    </h6>
                                    <h6 class="small text-capitalize">{{ __('content.margin') }} / {{ __('content.free_margin') }}</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endisset

        @isset($account_info_obj->margin_level)
            @if ($account_info_obj->margin_level > 150)
                @php $margin_level_color = "text-success"; @endphp
            @elseif ($account_info_obj->margin_level > 100)
                @php $margin_level_color = "text-warning"; @endphp
            @elseif ($account_info_obj->margin_level > 0)
                @php $margin_level_color = "text-danger"; @endphp
            @endif
            <div class="col-xl-2 col-lg-4 col-md-6 col-6">
                <div class="card border">
                    <div class="card-content">
                        <div class="card-body card-widget rounded p-1">
                            <div class="media d-flex">
                                <div class="media-body">
                                    <h6 class="font-weight-bold {{ $margin_level_color ?? '' }}"> {{ round($account_info_obj->margin_level, 2) ?? 0 }}%</h6>
                                    <h6 class="small text-capitalize {{ $margin_level_color ?? '' }}">{{ __('content.margin_percentage') }}</h6>
                                </div>
                                <div class="align-self-center">
                                    @if ($account_info_obj->margin_level > 150)
                                        <i class="la la-shield-alt font-large-1 {{ $margin_level_color }}"></i>
                                    @elseif ($account_info_obj->margin_level > 100)
                                        <i class="la la la-exclamation font-large-1 {{ $margin_level_color }}"></i>
                                    @elseif ($account_info_obj->margin_level > 0)
                                        <i class="la la la-exclamation font-large-1 {{ $margin_level_color }}"></i>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endisset

        @if (!in_array($mt_account->mtGroup?->account_type, $mt_account->mtGroup::AGENT_ACCOUNT_TYPES))
            @isset($account_info_obj->TOTAL_PROFIT)
                @if ($account_info_obj->TOTAL_PROFIT > 100)
                    @php $total_profit_color = "text-success"; @endphp
                @else
                    @php $total_profit_color = "text-danger"; @endphp
                @endif
                <div class="col-xl-2 col-lg-4 col-md-6 col-6">
                    <div class="card border">
                        <div class="card-content">
                            <div class="card-body card-widget rounded p-1">
                                <div class="media d-flex">
                                    <div class="media-body">
                                        <h6 class="font-weight-bold {{ $total_profit_color }}">{{ round($account_info_obj->TOTAL_PROFIT, 2) ?? 0 }}</h6>
                                        <h6 class="small text-capitalize {{ $total_profit_color }}">{{ __('content.total_profit') }}</h6>
                                    </div>
                                    <div class="align-self-center">
                                        @if ($account_info_obj->TOTAL_PROFIT > 0 )
                                            <i class="la la-long-arrow-alt-up font-large-1 {{ $total_profit_color }}"></i>
                                        @else
                                            <i class="la la-long-arrow-alt-down font-large-1 {{ $total_profit_color }}"></i>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <div class="col-xl-2 col-lg-4 col-md-6 col-6">
                    <div class="card border">
                        <div class="card-content">
                            <div class="card-body card-widget rounded p-1">
                                <div class="media d-flex">
                                    <div class="media-body">
                                        <h6 class="font-weight-bold"> 0 </h6>
                                        <h6 class="small text-capitalize">{{ __('content.total_profit') }}</h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endisset

            @isset ($account_info_obj->THIRTY_DAYS_PROFIT)
                @if ($account_info_obj->THIRTY_DAYS_PROFIT > 0)
                    @php $thirty_days_color = "text-success"; @endphp
                @else
                    @php $thirty_days_color = "text-danger"; @endphp
                @endif
                <div class="col-xl-2 col-lg-4 col-md-6 col-6">
                    <div class="card border">
                        <div class="card-content">
                            <div class="card-body card-widget rounded p-1">
                                <div class="media d-flex">
                                    <div class="media-body">
                                        <h6 class="font-weight-bold {{ $thirty_days_color }}">{{ round($account_info_obj->THIRTY_DAYS_PROFIT, 2) }}</h6>
                                        <h6 class="small text-capitalize {{ $thirty_days_color }}">{{ __('content.thirty_days_total_profits') }}</h6>
                                    </div>
                                    <div class="align-self-center">
                                        @if ($account_info_obj->THIRTY_DAYS_PROFIT > 0 )
                                            <i class="la la-long-arrow-alt-up font-large-1 {{ $thirty_days_color }}"></i>
                                        @else
                                            <i class="la la-long-arrow-alt-down font-large-1 {{ $thirty_days_color }}"></i>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endisset

            @isset($account_info_obj->SEVEN_DAYS_PROFIT)
                <div class="col-xl-2 col-lg-4 col-md-6 col-6">
                    @if ($account_info_obj->SEVEN_DAYS_PROFIT > 0)
                        @php $seven_days_color = "text-success"; @endphp
                    @else
                        @php $seven_days_color = "text-danger"; @endphp
                    @endif
                    <div class="card border">
                        <div class="card-content">
                            <div class="card-body card-widget rounded p-1">
                                <div class="media d-flex">
                                    <div class="media-body">
                                        <h6 class="font-weight-bold {{ $seven_days_color }}">{{ round($account_info_obj->SEVEN_DAYS_PROFIT, 2) ?? 0}}</h6>
                                        <h6 class="small text-capitalize {{ $seven_days_color }}">{{ __('content.seven_days_total_profits') }}</h6>
                                    </div>
                                    <div class="align-self-center">
                                        @if ($account_info_obj->SEVEN_DAYS_PROFIT > 0 )
                                            <i class="la la-long-arrow-alt-up font-large-1 {{ $seven_days_color }}"></i>
                                        @else
                                            <i class="la la-long-arrow-alt-down font-large-1 {{ $seven_days_color }}"></i>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endisset

            <div class="col-xl-2 col-lg-4 col-md-6 col-6">
                <div class="card border">
                    <div class="card-content">
                        <div class="card-body card-widget rounded p-1">
                            <div class="media d-flex">
                                <div class="media-body">
                                    <h6 class="font-weight-bold">{{ round($account_info_obj->PROFITABILITY_RATIO, 2) ?? 0 }}%</h6>
                                    <h6 class="small text-capitalize">{{ __('content.profitability_ratio') }}</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-2 col-lg-4 col-md-6 col-6">
                <div class="card border">
                    <div class="card-content">
                        <div class="card-body card-widget rounded p-1">
                            <div class="media d-flex">
                                <div class="media-body">
                                    <h6 class="font-weight-bold">{{ round($account_info_obj->THIRTY_PROFITABILITY_RATIO, 2) ?? 0 }}%</h6>
                                    <h6 class="small text-capitalize">{{ __('content.thirty_days_profitability_ratio') }}</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-2 col-lg-4 col-md-6 col-6">
                <div class="card border">
                    <div class="card-content">
                        <div class="card-body card-widget rounded p-1">
                            <div class="media d-flex">
                                <div class="media-body">
                                    <h6 class="font-weight-bold">{{ round($account_info_obj->SEVEN_PROFITABILITY_RATIO, 2) ?? 0 }}%</h6>
                                    <h6 class="small text-capitalize">{{ __('content.seven_days_profitability_ratio') }}</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            @if (!in_array($mt_account->mtGroup?->account_type, ['demo']))
                <div class="col-xl-2 col-lg-4 col-md-6 col-6">
                    <div class="card border">
                        <div class="card-content">
                            <div class="card-body card-widget rounded p-1">
                                <div class="media d-flex">
                                    <div class="media-body">
                                        <h6 class="font-weight-bold">
                                            <span>
                                                {{ __('content.open') }} <span class="x-small">{{ round($account_info_obj->OPEN_TRADED_LOTS_SHIFT_1, 2)  ?? 0 }} </span>
                                            </span>
                                            <span class="float-right">
                                                {{ __('content.count') }} <span class="x-small">{{ round($account_info_obj->OPEN_TRADED_COUNT_SHIFT_1, 2) ?? 0 }} </span>
                                            </span>
                                        </h6>
                                        <h6 class="small text-capitalize">{{ __('content.total_traded_lots') }} 00:00 - 08:00</h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-2 col-lg-4 col-md-6 col-6">
                    <div class="card border">
                        <div class="card-content">
                            <div class="card-body card-widget rounded p-1">
                                <div class="media d-flex">
                                    <div class="media-body">
                                        <h6 class="font-weight-bold">
                                            <span>
                                                {{ __('content.open') }} <span class="x-small">{{ round($account_info_obj->OPEN_TRADED_LOTS_SHIFT_2, 2)  ?? 0 }} </span>
                                            </span>
                                            <span class="float-right">
                                                {{ __('content.count') }} <span class="x-small">{{ round($account_info_obj->OPEN_TRADED_COUNT_SHIFT_2, 2) ?? 0 }} </span>
                                            </span>
                                        </h6>
                                        <h6 class="small text-capitalize">{{ __('content.total_traded_lots') }} 08:00 - 16:00</h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-2 col-lg-4 col-md-6 col-6">
                    <div class="card border">
                        <div class="card-content">
                            <div class="card-body card-widget rounded p-1">
                                <div class="media d-flex">
                                    <div class="media-body">
                                        <h6 class="font-weight-bold">
                                            <span>
                                                {{ __('content.open') }} <span class="x-small">{{ round($account_info_obj->OPEN_TRADED_LOTS_SHIFT_3, 2)  ?? 0 }} </span>
                                            </span>
                                            <span class="float-right">
                                                {{ __('content.count') }} <span class="x-small">{{ round($account_info_obj->OPEN_TRADED_COUNT_SHIFT_3, 2) ?? 0 }} </span>
                                            </span>
                                        </h6>
                                        <h6 class="small text-capitalize">{{ __('content.total_traded_lots') }} 16:00 - 23:59</h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-2 col-lg-4 col-md-6 col-6">
                    <div class="card border">
                        <div class="card-content">
                            <div class="card-body card-widget rounded p-1">
                                <div class="media d-flex">
                                    <div class="media-body">
                                        <h6 class="font-weight-bold">
                                            <span>
                                                {{ __('content.close') }} <span class="x-small">{{ round($account_info_obj->CLOSE_TRADED_LOTS_SHIFT_1, 2)  ?? 0 }} </span>
                                            </span>
                                            <span class="float-right">
                                                {{ __('content.count') }} <span class="x-small">{{ round($account_info_obj->CLOSE_TRADED_COUNT_SHIFT_1, 2) ?? 0 }} </span>
                                            </span>
                                        </h6>
                                        <h6 class="small text-capitalize">{{ __('content.total_traded_lots') }} 00:00 - 08:00</h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-2 col-lg-4 col-md-6 col-6">
                    <div class="card border">
                        <div class="card-content">
                            <div class="card-body card-widget rounded p-1">
                                <div class="media d-flex">
                                    <div class="media-body">
                                        <h6 class="font-weight-bold">
                                            <span>
                                                {{ __('content.close') }} <span class="x-small">{{ round($account_info_obj->CLOSE_TRADED_LOTS_SHIFT_2, 2)  ?? 0 }} </span>
                                            </span>
                                            <span class="float-right">
                                                {{ __('content.count') }} <span class="x-small">{{ round($account_info_obj->CLOSE_TRADED_COUNT_SHIFT_2, 2) ?? 0 }} </span>
                                            </span>
                                        </h6>
                                        <h6 class="small text-capitalize">{{ __('content.total_traded_lots') }} 08:00 - 16:00</h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-2 col-lg-4 col-md-6 col-6">
                    <div class="card border">
                        <div class="card-content">
                            <div class="card-body card-widget rounded p-1">
                                <div class="media d-flex">
                                    <div class="media-body">
                                        <h6 class="font-weight-bold">
                                            <span>
                                                {{ __('content.close') }} <span class="x-small">{{ round($account_info_obj->CLOSE_TRADED_LOTS_SHIFT_3, 2)  ?? 0 }} </span>
                                            </span>
                                            <span class="float-right">
                                                {{ __('content.count') }} <span class="x-small">{{ round($account_info_obj->CLOSE_TRADED_COUNT_SHIFT_3, 2) ?? 0 }} </span>
                                            </span>
                                        </h6>
                                        <h6 class="small text-capitalize">{{ __('content.total_traded_lots') }} 16:00 - 23:59</h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        @endif

        @if (!in_array($mt_account->mtGroup?->account_type, ['demo']))
            @isset($account_info_obj->TOTAL_DEPOSITS)
                <div class="col-xl-2 col-lg-4 col-md-6 col-6">
                    <div class="card border">
                        <div class="card-content">
                            <div class="card-body card-widget rounded p-1">
                                <div class="media d-flex">
                                    <div class="media-body">
                                        <h6 class="font-weight-bold">{{ round($account_info_obj->TOTAL_DEPOSITS, 2) ?? 0 }}</h6>
                                        <h6 class="small text-capitalize">{{ __('content.total_deposits') }}</h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endisset

            @isset($account_info_obj->THIRTY_DAYS_DEPOSITS)
                <div class="col-xl-2 col-lg-4 col-md-6 col-6">
                    <div class="card border">
                        <div class="card-content">
                            <div class="card-body card-widget rounded p-1">
                                <div class="media d-flex">
                                    <div class="media-body">
                                        <h6 class="font-weight-bold">{{ round($account_info_obj->THIRTY_DAYS_DEPOSITS, 2) ?? 0 }}</h6>
                                        <h6 class="small text-capitalize">{{ __('content.thirty_days_total_deposits') }}</h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endisset

            @isset($account_info_obj->THIRTY_DAYS_DEPOSITS)
                <div class="col-xl-2 col-lg-4 col-md-6 col-6">
                    <div class="card border">
                        <div class="card-content">
                            <div class="card-body card-widget rounded p-1">
                                <div class="media d-flex">
                                    <div class="media-body">
                                        <h6 class="font-weight-bold">{{ $account_info_obj->SEVEN_DAYS_DEPOSITS ?? 0 }}</h6>
                                        <h6 class="small text-capitalize">{{ __('content.seven_days_total_deposits') }}</h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endisset

            @isset($account_info_obj->TOTAL_WITHDRAWS)
                <div class="col-xl-2 col-lg-4 col-md-6 col-6">
                    <div class="card border">
                        <div class="card-content">
                            <div class="card-body card-widget rounded p-1">
                                <div class="media d-flex">
                                    <div class="media-body">
                                        <h6 class="font-weight-bold">{{ round($account_info_obj->TOTAL_WITHDRAWS, 2) ?? 0 }}</h6>
                                        <h6 class="small text-capitalize">{{ __('content.total_withdrawals') }}</h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endisset

            @isset($account_info_obj->THIRTY_DAYS_WITHDRAWS)
                <div class="col-xl-2 col-lg-4 col-md-6 col-6">
                    <div class="card border">
                        <div class="card-content">
                            <div class="card-body card-widget rounded p-1">
                                <div class="media d-flex">
                                    <div class="media-body">
                                        <h6 class="font-weight-bold">{{ round($account_info_obj->THIRTY_DAYS_WITHDRAWS, 2) ?? 0 }}</h6>
                                        <h6 class="small text-capitalize">{{ __('content.thirty_days_total_withdrawals') }}
                                        </h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endisset

            @isset($account_info_obj->SEVEN_DAYS_WITHDRAWS)
                <div class="col-xl-2 col-lg-4 col-md-6 col-6">
                    <div class="card border">
                        <div class="card-content">
                            <div class="card-body card-widget rounded p-1">
                                <div class="media d-flex">
                                    <div class="media-body">
                                        <h6 class="font-weight-bold">{{ round($account_info_obj->SEVEN_DAYS_WITHDRAWS, 2) ?? 0 }}</h6>
                                        <h6 class="small text-capitalize">{{ __('content.seven_days_total_withdrawals') }}
                                        </h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endisset
        @endif

        @if (!in_array($mt_account->mtGroup?->account_type, $mt_account->mtGroup::AGENT_ACCOUNT_TYPES))
            <div class="col-xl-2 col-lg-4 col-md-6 col-6">
                <div class="card border">
                    <div class="card-content">
                        <div class="card-body card-widget rounded p-1">
                            <div class="media d-flex">
                                <div class="media-body">
                                    <h6 class="font-weight-bold">{{ $account_info_obj->LAST_TRADE_DATE ?? '-' }}</h6>
                                    <h6 class="small text-capitalize">
                                        <span>{{ __('content.last_trade_date') }}</span>
                                        @if (isset($account_info_obj->LAST_TRADE_DAY))
                                            <span class="float-right">
                                                {{ trans_choice('content.day_ago', $account_info_obj->LAST_TRADE_DAY) }}
                                            </span>
                                        @endif
                                    </h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-2 col-lg-4 col-md-6 col-6">
                <div class="card border">
                    <div class="card-content">
                        <div class="card-body card-widget rounded p-1">
                            <div class="media d-flex">
                                <div class="media-body">
                                    <h6 class="font-weight-bold">
                                        @if ($account_info_obj->HIGHEST_PROFITABLE_TRADE)
                                            {{ round($account_info_obj->HIGHEST_PROFITABLE_TRADE, 2) }}
                                            <span class="xx-small">{{$account_info_obj->HIGHEST_PROFITABLE_SYMBOL}}</span>
                                        @else
                                            -
                                        @endif
                                    </h6>
                                    <h6 class="small text-capitalize">{{ __('content.highest_profitable_trade') }}</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-2 col-lg-4 col-md-6 col-6">
                <div class="card border">
                    <div class="card-content">
                        <div class="card-body card-widget rounded p-1">
                            <div class="media d-flex">
                                <div class="media-body">
                                    <h6 class="font-weight-bold">
                                        @if ($account_info_obj->HIGHEST_LOSING_TRADE)
                                            {{ round($account_info_obj->HIGHEST_LOSING_TRADE, 2) }}
                                            <span class="xx-small">{{$account_info_obj->HIGHEST_LOSING_SYMBOL}}</span>
                                        @else
                                            -
                                        @endif
                                    </h6>
                                    <h6 class="small text-capitalize">{{ __('content.highest_losing_trade') }}</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-2 col-lg-4 col-md-6 col-6">
                <div class="card border">
                    <div class="card-content">
                        <div class="card-body card-widget rounded p-1">
                            <div class="media d-flex">
                                <div class="media-body">
                                    <h6 class="font-weight-bold">{{ $account_info_obj->TOTAL_TRADES_COUNT ?? 0 }}</h6>
                                    <h6 class="small text-capitalize">{{ __('content.total_trades_count') }}</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-2 col-lg-4 col-md-6 col-6">
                <div class="card border">
                    <div class="card-content">
                        <div class="card-body card-widget rounded p-1">
                            <div class="media d-flex">
                                <div class="media-body">
                                    <h6 class="font-weight-bold">{{ $account_info_obj->THIRTY_DAYS_TRADES_COUNT ?? 0 }}</h6>
                                    <h6 class="small text-capitalize">{{ __('content.thirty_days_total_trades') }}</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-2 col-lg-4 col-md-6 col-6">
                <div class="card border">
                    <div class="card-content">
                        <div class="card-body card-widget rounded p-1">
                            <div class="media d-flex">
                                <div class="media-body">
                                    <h6 class="font-weight-bold">{{ $account_info_obj->SEVEN_DAYS_TRADES_COUNT ?? 0 }}</h6>
                                    <h6 class="small text-capitalize">{{ __('content.week_total_trades') }}</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-2 col-lg-4 col-md-6 col-6">
                <div class="card border">
                    <div class="card-content">
                        <div class="card-body card-widget rounded p-1">
                            <div class="media d-flex">
                                <div class="media-body">
                                    <h6 class="font-weight-bold">{{ $account_info_obj->WINNING_TRADES_COUNT ?? 0 }} / {{ round($account_info_obj->WINNING_TRADES_PERCENTAGE, 2) ?? 0 }}%</h6>
                                    <h6 class="small text-capitalize">{{ __('content.number_winning_trades') }}</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-2 col-lg-4 col-md-6 col-6">
                <div class="card border">
                    <div class="card-content">
                        <div class="card-body card-widget rounded p-1">
                            <div class="media d-flex">
                                <div class="media-body">
                                    <h6 class="font-weight-bold">{{ $account_info_obj->LOSING_TRADES_COUNT ?? 0 }} / {{ round($account_info_obj->LOSING_TRADES_PERCENTAGE, 2) ?? 0 }}%</h6>
                                    <h6 class="small text-capitalize">{{ __('content.number_losing_trades') }}</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-2 col-lg-4 col-md-6 col-6">
                <div class="card border">
                    <div class="card-content">
                        <div class="card-body card-widget rounded p-1">
                            <div class="media d-flex">
                                <div class="media-body">
                                    <h6 class="font-weight-bold">{{ round($account_info_obj->AVERAGE_PROFIT_PER_PROFITABLE_TRADES, 2) ?? 0}}</h6>
                                    <h6 class="small text-capitalize">{{ __('content.average_profit_per_profitable_trades') }}
                                    </h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-2 col-lg-4 col-md-6 col-6">
                <div class="card border">
                    <div class="card-content">
                        <div class="card-body card-widget rounded p-1">
                            <div class="media d-flex">
                                <div class="media-body">
                                    <h6 class="font-weight-bold">{{ round($account_info_obj->AVERAGE_LOSS_PER_LOSING_TRADES, 2) ?? 0}}</h6>
                                    <h6 class="small text-capitalize">{{ __('content.average_loss_per_losing_trades') }}
                                    </h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-2 col-lg-4 col-md-6 col-6">
                <div class="card border">
                    <div class="card-content">
                        <div class="card-body card-widget rounded p-1">
                            <div class="media d-flex">
                                <div class="media-body">
                                    <h6 class="font-weight-bold">{{ round($account_info_obj->THIRTY_DAYS_EQUITY_GROWTH, 2) ?? 0 }}%
                                    </h6>
                                    <h6 class="small text-capitalize">{{ __('content.thirty_days_equity_growth') }}</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-2 col-lg-4 col-md-6 col-6">
                <div class="card border">
                    <div class="card-content">
                        <div class="card-body card-widget rounded p-1">
                            <div class="media d-flex">
                                <div class="media-body">
                                    <h3 class="font-weight-bold">{{ round($account_info_obj->SEVEN_DAYS_EQUITY_GROWTH, 2) ?? 0 }}%
                                    </h3>
                                    <h6 class="small text-capitalize">{{ __('content.week_equity_growth') }}</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        @if (!in_array($mt_account->mtGroup?->account_type, ['agent', 'cash',  'demo']))
            <div class="col-xl-2 col-lg-4 col-md-6 col-6">
                <div class="card border">
                    <div class="card-content">
                        <div class="card-body card-widget rounded p-1">
                            <div class="media d-flex">
                                <div class="media-body">
                                    <h6 class="font-weight-bold">{{ round($account_info_obj->TOTAL_COMMISSION, 2) ?? 0 }}</h6>
                                    <h6 class="small text-capitalize">{{ __('content.total_commissions') }}</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-2 col-lg-4 col-md-6 col-6">
                <div class="card border">
                    <div class="card-content">
                        <div class="card-body card-widget rounded p-1">
                            <div class="media d-flex">
                                <div class="media-body">
                                    <h6 class="font-weight-bold">{{ round($account_info_obj->THIRTY_DAYS_COMMISSION, 2) ?? 0 }}</h6>
                                    <h6 class="small text-capitalize">{{ __('content.thirty_days_total_commissions') }}</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-2 col-lg-4 col-md-6 col-6">
                <div class="card border">
                    <div class="card-content">
                        <div class="card-body card-widget rounded p-1">
                            <div class="media d-flex">
                                <div class="media-body">
                                    <h6 class="font-weight-bold">{{ round($account_info_obj->SEVEN_DAYS_COMMISSION, 2) ?? 0}}</h6>
                                    <h6 class="small text-capitalize">{{ __('content.seven_days_total_commissions') }}</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-2 col-lg-4 col-md-6 col-6">
                <div class="card border">
                    <div class="card-content">
                        <div class="card-body card-widget rounded p-1">
                            <div class="media d-flex">
                                <div class="media-body">
                                    <h6 class="font-weight-bold">{{ round($account_info_obj->TOTAL_PROFIT_EXPERT, 2) ?? 0}}</h6>
                                    <h6 class="small text-capitalize">{{ __('content.total_expert_profit') }}</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-2 col-lg-4 col-md-6 col-6">
                <div class="card border">
                    <div class="card-content">
                        <div class="card-body card-widget rounded p-1">
                            <div class="media d-flex">
                                <div class="media-body">
                                    <h6 class="font-weight-bold">{{ round($account_info_obj->TOTAL_VOLUME_EXPERT, 2) ?? 0}}</h6>
                                    <h6 class="small text-capitalize">{{ __('content.total_expert_volume') }}</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-2 col-lg-4 col-md-6 col-6">
                <div class="card border">
                    <div class="card-content">
                        <div class="card-body card-widget rounded p-1">
                            <div class="media d-flex">
                                <div class="media-body">
                                    <h6 class="font-weight-bold">
                                        <span>
                                            {{ __('content.open') }} <span class="x-small">{{ round($account_info_obj->TOTAL_TRADED_OPEN_LOTS, 2)  ?? 0 }} </span>
                                        </span>
                                        <span class="float-right">
                                            {{ __('content.closed') }} <span class="x-small">{{ round($account_info_obj->TOTAL_TRADED_CLOSED_LOTS, 2) ?? 0 }} </span>
                                        </span>
                                    </h6>
                                    <h6 class="small text-capitalize">{{ __('content.total_traded_lots') }} </h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        @endif
    </div>

    @if (isset($account_info_obj->TOTAL_TRADES_COUNT) && $account_info_obj->TOTAL_TRADES_COUNT > 0)
        <div class="row">
            <div class="col-xl-12 col-lg-12 col-md-12 col-12">
                <div class="card border border-dark shadow-none">
                    <div class="card-header">
                        <h6 class="card-title">{{ __('content.traded_lots_by_volume') }}</h6>
                        <div class="heading-elements">
                            <ul class="nav nav-pills nav-pills-rounded chart-action float-right btn-group" role="group">
                                <li class="nav-item">
                                    <a data-toggle="tab"
                                        data-canvas-id="traded_lots"
                                        class="nav-link charts active"
                                        data-url="{{ route('charts.accounts-traded-lots-by-volume', $mt_account->id) }}"
                                        data-interval="daily"
                                        data-limit="30"
                                        >{{ __('content.daily') }}
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a data-toggle="tab"
                                    data-canvas-id="traded_lots"
                                    class="nav-link charts"
                                    data-url="{{ route('charts.accounts-traded-lots-by-volume', $mt_account->id) }}"
                                    data-interval="monthly"
                                    >{{ __('content.monthly') }}</a>
                                </li>
                                <li class="nav-item">
                                    <a data-toggle="tab"
                                    data-canvas-id="traded_lots"
                                    class="nav-link charts"
                                    data-url="{{ route('charts.accounts-traded-lots-by-volume', $mt_account->id) }}"
                                    data-interval="yearly"
                                    >{{ __('content.yearly') }}</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="card-content collapse show">
                        <div class="card-body">
                            <div>
                                <canvas class="chartjs" id="traded_lots" height="330"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-xl-8 col-lg-8 col-md-12 col-12">
                <div class="card border border-dark shadow-none">
                    <div class="card-header">
                        <h6 class="card-title">{{ __('content.top_traded_instruments') }}</h6>
                        <div class="heading-elements">
                            <ul class="list-inline mb-0">
                                <li>
                                    <a class="charts active" data-url="{{ route('charts.accounts-most-traded-instruments', $mt_account->id) }}" data-canvas-id="most_traded_inst">
                                        <i data-placement="top" data-title="tooltip"  title="{{ __('content.reload')}}" class="la la-redo-alt"></i>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="card-content collapse show">
                        <div class="card-body">
                            <div>
                                <canvas class="chartjs" id="most_traded_inst" height="330"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-4 col-lg-4 col-md-12 col-12">
                <div class="card border border-dark shadow-none">
                    <div class="card-header">
                        <h6 class="card-title">{{ __('content.positions_by_sentiment') }}</h6>
                        <div class="heading-elements">
                            <ul class="list-inline mb-0">
                                <li>
                                    <a class="charts active" data-url="{{ route('charts.accounts-positions-by-sentiment', $mt_account->id) }}" data-canvas-id="positions_by_sentiment">
                                        <i data-placement="top" data-title="tooltip"  title="{{ __('content.reload')}}" class="la la-redo-alt"></i>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="card-content collapse show">
                        <div class="card-body">
                            <div>
                                <canvas class="chartjs" id="positions_by_sentiment" height="330"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    @if (in_array($mt_account->mtGroup?->account_type, $mt_account->mtGroup::AGENT_ACCOUNT_TYPES))
        <div class="row">
            <div class="col-12">
                <div class="card border border-dark shadow-none">
                    <div class="card-header pb-0">
                        <h6 class="card-title">{{__('content.commissions_chart')}}</h6>
                        <div class="heading-elements">
                            <ul class="nav nav-pills nav-pills-rounded chart-action float-right btn-group" role="group">
                                <li class="nav-item">
                                    <a data-toggle="tab"
                                        data-canvas-id="commissions"
                                        class="nav-link charts active"
                                        data-url="{{ route('charts.commissions', [
                                            'login' => $mt_account->id,
                                            'interval' => 'daily'
                                            ]) }}"
                                        >{{ __('content.daily') }}
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a data-toggle="tab"
                                    data-canvas-id="commissions"
                                    class="nav-link charts"
                                    data-url="{{ route('charts.commissions', [
                                        'login'=> $mt_account->id,
                                        'interval' => 'monthly'
                                        ]) }}"
                                    >{{ __('content.monthly') }}</a>
                                </li>
                                <li class="nav-item">
                                    <a data-toggle="tab"
                                    data-canvas-id="commissions"
                                    class="nav-link charts"
                                    data-url="{{ route('charts.commissions', [
                                        'login' => $mt_account->id,
                                        'interval' => 'yearly'
                                    ]) }}"
                                    >{{ __('content.yearly') }}</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="card-content">
                        <div>
                            <canvas class="card-body chartjs" id="commissions" height="330"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

@endsection
