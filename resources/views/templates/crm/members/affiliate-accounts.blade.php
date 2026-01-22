@extends('templates.crm.'. (auth()->user()?->isClient() ? 'client-' : '').'layout')
@section('content')

    @php
        $meta_data = auth()->user()->can(['access-mt-statistics', 'access-user-account']);
    @endphp

    <x-page-card title="{{ __('content.user_management') }}">
        @slot('prepend')
            @include('templates.crm.partials.view-affiliate-tabs')
        @endslot

        @slot('actions')
            @can('access-affiliate-links')
                <x-button prependIcon="la la-download" class="{{ count($mt_accounts) == 0 ? 'disabled' : '' }}" size="sm"
                    href="{{ route('affiliate-accounts.export') }}{{ $request ? '?' . http_build_query($request->query()) : '' }}">
                    <span class="d-lg-inline-block d-none">{{ __('content.export') }}
                    </span></x-button>
            @endcan
        @endslot

        <form class="form-horizontal" action="{{ route('affiliate-accounts') }}" method="GET" class="form-horizontal">
            <div class="form-group row mb-0">
                <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                    <input type="text" value="{{ $request->app_id ?? '' }}" name="app_id"
                        placeholder="{{ __('content.app_id') }}" class="form-control" />
                </div>

                <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                    <input type="text" value="{{ $request->login ?? '' }}" name="login"
                        placeholder="{{ __('content.login') }}" class="form-control" />
                </div>

                <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                    <input type="text" value="{{ $request->name ?? '' }}" name="name"
                        placeholder="{{ __('content.name') }}" class="form-control" />
                </div>

                <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                    <input type="text" value="{{ $request->agent_profile_name ?? '' }}" name="agent_profile_name"
                        placeholder="{{ __('content.agent_profile_name') }}" class="form-control" />
                </div>

                <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                    <select name="account_type" class="form-control selectpicker" data-live-search="true"
                        data-live-search-placeholder="{{ __('content.account_type') }}"
                        title="{{ __('content.account_type') }}">
                        <option value="">{{ __('content.account_type') }}</option>
                        @foreach ($account_types as $key => $account)
                            <option value="{{ $key }}" @if ($request->account_type == $key) selected @endif>
                                {{ $account }} </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                    <select name="platform" class="form-control selectpicker" data-live-search="true"
                        data-live-search-placeholder="{{ __('content.platform') }}" title="{{ __('content.platform') }}">
                        <option value="">{{ __('content.platform') }}</option>
                        @foreach ($trading_platforms as $key => $platform)
                            <option value="{{ $platform }}" @if ($request->platform == $platform) selected @endif>
                                {{ $platform }} </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                    <input type="text" value="{{ $request->group ?? '' }}" name="group"
                        placeholder="{{ __('content.group') }}" class="form-control" />
                </div>

                <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                    <select name="currency" class="form-control selectpicker" data-live-search="true"
                        data-live-search-placeholder="{{ __('content.currency') }}" title="{{ __('content.currency') }}">
                        <option value="">{{ __('content.currency') }}</option>
                        @foreach ($currencies as $currency)
                            <option value="{{ $currency->code }}" @if ($request->currency == $currency->code) selected @endif>
                                {{ $currency->currency }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text" id="daterange">{{ __('content.created_at') }}</span>
                        </div>
                        <input type="text" name="daterange" class="daterange form-control"
                            value="{{ $request->daterange ?? '' }}" />
                    </div>
                </div>
            </div>
            <div class="form-group row mb-0">
                <div class="col-xl-12 col-lg-12 col-md-12">
                    <x-button outlined prependIcon="la la-reply" href="{{ route('affiliate-accounts') }}">
                        {{ __('content.reset') }}
                    </x-button>
                    <x-button type="submit" prependIcon="la la-search">
                        {{ __('content.search') }}
                    </x-button>
                </div>
            </div>
        </form>

        <div class="table-responsive mt-2">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>{{ __('content.app_id') }}</th>
                        <th>{{ __('content.mt_login') }}</th>
                        <th>{{ __('content.user_name') }}</th>
                        <th>{{ __('content.agent_profile_name') }}</th>
                        <th>{{ __('content.account_type') }}</th>
                        <th>{{ __('content.platform') }}</th>
                        <th>{{ __('content.group') }}</th>
                        <th>{{ __('content.currency') }}</th>
                        @if ($meta_data)
                            <th>{{ __('content.leverage') }}</th>
                            <th>{{ __('content.equity') }}</th>
                            <th>{{ __('content.balance') }}</th>
                            <th>{{ __('content.credit') }}</th>
                            <th>{{ __('content.margin') }}</th>
                            <th>{{ __('content.margin_percentage') }}</th>
                        @endif
                        <th>{{ __('content.created_at') }}</th>
                        @if ($meta_data)
                            <th></th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @if (count($mt_accounts) > 0)
                        @php $counter = ($mt_accounts->currentpage()-1) * $mt_accounts->perpage() + 1; @endphp
                        @foreach ($mt_accounts as $mt_account)
                            @php
                                $metaTraderRelation = null;
                                $account_type = $mt_account->mtGroup?->account_type ?? '-';
                                $agent_name = $mt_account->mtGroup->mtAccount->application->mainUser->full_name ?? '-';
                                $platform = $mt_account->mtGroup->tradingPlatform->name ?? '-';
                                if ($meta_data) {
                                    $metaTraderRelation = $mt_account->isReal()
                                        ? $mt_account->metaTraderRealAccount
                                        : $mt_account->metaTraderDemoAccount;
                                }

                            @endphp
                            <tr>
                                <td>{{ $counter++ }}</td>
                                <td>{{ $mt_account->application->id }}</td>
                                <td>{{ $mt_account->login }}</td>
                                <td>{{ $mt_account->application->mainUser->full_name }}</td>
                                <td>{{ $agent_name }}</td>
                                <td class="text-uppercase">{{ $account_type ?? '-' }}</td>
                                <td class="text-uppercase">{{ $platform ?? '-' }}</td>
                                <td class="text-uppercase">{{ $mt_account->mtGroup->name ?? '-' }}</td>
                                <td class="text-uppercase">{{ $mt_account->mtGroup->currency->code ?? '-' }}
                                </td>
                                @if ($meta_data)
                                    <td>{{ $metaTraderRelation?->leverage ?? '-' }}</td>
                                    <td>{{ is_null($metaTraderRelation?->equity) ? '-' : number_format($metaTraderRelation->equity, 2) }}
                                    </td>
                                    <td>{{ is_null($metaTraderRelation?->balance) ? '-' : number_format($metaTraderRelation->balance, 2) }}
                                    </td>
                                    <td>{{ is_null($metaTraderRelation?->credit) ? '-' : number_format($metaTraderRelation->credit, 2) }}
                                    </td>
                                    <td>{{ is_null($metaTraderRelation?->margin) ? '-' : number_format($metaTraderRelation->margin, 2) }}
                                    </td>
                                    <td>{{ is_null($metaTraderRelation?->margin_level) ? '-' : number_format($metaTraderRelation->margin_level, 2) . '%' }}
                                    </td>
                                @endif
                                <td>{{ $mt_account->created_at ?? '-' }}</td>
                                @if ($meta_data)
                                    <td>
                                        @if ($metaTraderRelation)
                                            <a href="{{ route('advanced-report', $mt_account->id) }}" data-placement="top"
                                                data-title="tooltip" data-original-title="{{ __('content.summary') }}">
                                                <i class="la la-chart-bar la-2x text-primary"></i>
                                            </a>

                                            <a href="{{ route('mt-positions', $mt_account->id) }}"  data-placement="top"
                                                class="ml-1" data-title="tooltip"
                                                data-original-title="{{ __('content.open_positions') }}">
                                                <i class="la la-exchange-alt la-2x text-primary"></i>
                                            </a>

                                            <a href="{{ route('mt-orders', $mt_account->id) }}" data-placement="top"
                                                class="ml-1" data-title="tooltip"
                                                data-original-title="{{ __('content.pending_orders') }}">
                                                <i class="las la-hourglass-start la-2x text-primary"></i>
                                            </a>

                                            <a href="{{ route('mt-history', $mt_account->id) }}" data-placement="top"
                                                class="ml-1" data-title="tooltip"
                                                data-original-title="{{ __('content.history') }}">
                                                <i class="las la-history la-2x text-primary"></i>
                                            </a>
                                        @endif
                                    </td>
                                @endif
                            </tr>
                        @endforeach
                    @else
                        <tr class="no-hover">
                            <td colspan="{{ $meta_data ? '17' : '10' }}">
                                <x-no-data img="templates/crm/client/imgs/users.svg"
                                    title="{{ __('content.no_data_available') }}">
                                </x-no-data>
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
            @include('templates.pub.paginator', ['model' => $mt_accounts])
        </div>
    </x-page-card>

@endsection
