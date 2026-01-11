@extends('templates.crm.client-layout')
@section('content')

    @php
        $user = auth()->user();
        $access_account_manager = $account_manager && $user->can('access-account-manager-widget');
    @endphp

    @if ($user->can('access-offers') && $user->application->pendingOffers?->count())
        <div class="alert alert-secondary alert-icon-left alert-arrow-left alert-dismissible" role="alert">
            <span class="alert-icon"><i class="la la-bell"></i></span>
            <p>{!! __('content.pending_offers_warning', ['LINK' => route('offers')]) !!}</p>
        </div>
    @endif

    @cannot('completed-account')
        <div class="alert alert-secondary alert-icon-left alert-arrow-left alert-dismissible" role="alert">
            <span class="alert-icon"><i class="la la-bell"></i></span>
            @include('templates.crm.partials.complete-profile')
        </div>
    @endcannot

    <div class="row row-eq-height">
        @can('approved-account')
            <div class="col-12 @if (!$access_account_manager) col-xl-12 @else col-xl-8 @endif col-lg-12  col-md-12">
                @include('templates.crm.admin.dashboard.map_data')
            </div>
        @endcan

        @if($access_account_manager)
            <div class="col-xl-4 col-lg-12 col-md-12 col-12">
                <div class="card border min-height-300 account-manager-card float-end">
                    <div class="card-content vertical-align">
                        <div class="card-body">
                            <div class="row border-separator">
                                <div class="col-xl-4 col-lg-4 col-md-12 col-12">
                                    <div class="mx-auto mb-1">
                                        <div class="text-center">
                                            <img src="{{ asset_local('templates/pub/imgs/mini-dark-logo.png') }}"
                                            alt="{{ $account_manager->getUserHolderName() }}">
                                        </div>
                                    </div>
                                    <div class="text-center">
                                        <h6 class="mb-0 font-weight-bold d-block text-uppercase">{{ __('content.account_manager') }}</h6>
                                    </div>
                                </div>
                                <div class="col-xl-8 col-lg-8 col-md-12 col-12 text-xl-left text-center">
                                    <h3 class="font-weight-bold mb-1">{{ $account_manager->full_name }}</h2>
                                    <ul class="profile-info list-unstyled">
                                        <li>
                                            <p class="text-lowercase">{{ $account_manager->email ?? '' }}</p>
                                        </li>
                                        @if ($account_manager->phone)
                                            <li>
                                                <p class="text-lowercase">{{ $account_manager->phone ?? '' }}</p>
                                            </li>
                                        @endif
                                    </ul>

                                    @can('accept-account-manager-call-request', $account_manager->email)
                                        <x-button prependIcon="las la-phone" outlined href="{{ route('call-request') }}" class="mt-1">
                                            {{ __('content.request_a_call') }}
                                        </x-button>
                                    @endcan

                                    @can('show-whatsapp-icon')
                                        @php
                                            $whatsappNumber = $account_manager->application->conversAccount?->phone_number;
                                            $whatsappUrl = "https://wa.me/$whatsappNumber";
                                        @endphp

                                        @if ($whatsappNumber)
                                            <x-button size="sm" prependIcon="lab la-whatsapp" outlined href="{{$whatsappUrl}}" target="_blank">
                                                {{ __('content.chat_on_whats_app') }}
                                            </x-button>
                                        @endif
                                    @endcan
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>

    @if ($user->can('approved-account'))
        <div class="row row-eq-height">
            @isset($$app_registered_count)
                <div class="col-xl-2-5 col-lg-4 col-md-6 col-12">
                    <div class="card border widget-card">
                        <div class="card-content">
                            <div class="card-body card-widget rounded">
                                <div class="media d-flex">
                                    <div class="media-body">
                                        <h4 class="font-weight-bold card-title mb-05">{{ __('content.registered_apps') }}</h4>
                                        <span class="small text-capitalize mb-0">{{ trans_choice('content.clients_number', $app_registered_count) }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endisset

            @isset($mt_registered_count)
                <div class="col-xl-2-5 col-lg-4 col-md-6 col-12">
                    <div class="card border widget-card">
                        <div class="card-content">
                            <div class="card-body card-widget rounded">
                                <div class="media d-flex">
                                    <div class="media-body">
                                        <h4 class="font-weight-bold card-title mb-05">{{ __('content.registered_mt_accounts') }}
                                        </h4>
                                        <span
                                            class="small text-capitalize mb-0">{{ trans_choice('content.num_accounts', $mt_registered_count) }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endisset

            @isset($deposits_count)
                <div class="col-xl-2-5 col-lg-4 col-md-6 col-12">
                    <div class="card border widget-card">
                        <div class="card-content">
                            <div class="card-body card-widget rounded">
                                <div class="media d-flex">
                                    <div class="media-body">
                                        <h4 class="font-weight-bold card-title mb-05">{{ __('content.deposits_count') }}</h4>
                                        <span
                                            class="small text-capitalize mb-0">{{ trans_choice('content.num_deposits', $deposits_count) }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endisset

            @isset($withdrawals_count)
                <div class="col-xl-2-5 col-lg-4 col-md-6 col-12">
                    <div class="card border widget-card">
                        <div class="card-content">
                            <div class="card-body card-widget rounded">
                                <div class="media d-flex">
                                    <div class="media-body">
                                        <h4 class="font-weight-bold card-title mb-05">{{ __('content.withdrawals_count') }}</h4>
                                        <span
                                            class="small text-capitalize mb-0">{{ trans_choice('content.num_withdrawals', $withdrawals_count) }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endisset

            @isset($total_deposits)
                <div class="col-xl-2-5 col-lg-4 col-md-6 col-12">
                    <div class="card border widget-card">
                        <div class="card-content">
                            <div class="card-body card-widget rounded">
                                <div class="media d-flex">
                                    <div class="media-body">
                                        <h4 class="font-weight-bold card-title mb-05">{{ __('content.total_deposits') }}</h4>
                                        @forelse ($total_deposits as $currency => $value)
                                            {{ $loop->first ? '' : ', ' }}
                                            <span class="small text-capitalize mb-0">{{ number_format($value, 2) }}
                                                {{ $currency }}
                                            </span>
                                        @empty
                                            0
                                        @endforelse
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endisset

            @isset($total_withdrawals)
                <div class="col-xl-2-5 col-lg-4 col-md-6 col-12">
                    <div class="card border widget-card">
                        <div class="card-content">
                            <div class="card-body card-widget rounded">
                                <div class="media d-flex">
                                    <div class="media-body">
                                        <h4 class="font-weight-bold card-title mb-05">{{ __('content.total_withdrawals') }}</h4>
                                        @forelse ($total_withdrawals as $currency => $value)
                                            {{ $loop->first ? '' : ', ' }}
                                            <span class="small text-capitalize mb-0">{{ number_format($value, 2) }}
                                                {{ $currency }}
                                            </span>
                                        @empty
                                            0
                                        @endforelse
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endisset

            @isset($net_deposits )
                <div class="col-xl-2-5 col-lg-4 col-md-6 col-12">
                    <div class="card border widget-card">
                        <div class="card-content">
                            <div class="card-body card-widget rounded">
                                <div class="media d-flex">
                                    <div class="media-body">
                                        <h4 class="font-weight-bold card-title mb-05">{{ __('content.net_deposits') }}</h4>
                                        @forelse ($net_deposits as $currency => $value)
                                            {{ $loop->first ? '' : ', ' }}
                                            <span class="small text-capitalize mb-0">{{ number_format($value, 2) }}
                                                {{ $currency }}
                                            </span>
                                        @empty
                                            0
                                        @endforelse
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endisset

            @isset($total_withdrawals_mtd)
                <div class="col-xl-2-5 col-lg-4 col-md-6 col-12">
                    <div class="card border widget-card">
                        <div class="card-content">
                            <div class="card-body card-widget rounded">
                                <div class="media d-flex">
                                    <div class="media-body">
                                        <h4 class="font-weight-bold card-title mb-05">{{ __('content.total_withdrawals_mtd') }}
                                        </h4>
                                        @forelse ($total_withdrawals_mtd as $currency => $value)
                                            {{ $loop->first ? '' : ', ' }}
                                            <span class="small text-capitalize mb-0">{{ number_format($value, 2) }}
                                                {{ $currency }} </span>
                                        @empty
                                            0
                                        @endforelse
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endisset

            @isset($total_deposits_mtd)
                <div class="col-xl-2-5 col-lg-4 col-md-6 col-12">
                    <div class="card border widget-card">
                        <div class="card-content">
                            <div class="card-body card-widget rounded">
                                <div class="media d-flex">
                                    <div class="media-body">
                                        <h4 class="font-weight-bold card-title mb-05">{{ __('content.total_deposits_mtd') }}</h4>
                                        @forelse ($total_deposits_mtd as $currency => $value)
                                            {{ $loop->first ? '' : ', ' }}
                                            <span class="small text-capitalize mb-0">{{ number_format($value, 2) }}
                                                {{ $currency }} </span>
                                        @empty
                                            0
                                        @endforelse
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endisset

            @isset($net_deposits_mtd)
                <div class="col-xl-2-5 col-lg-4 col-md-6 col-12">
                    <div class="card border widget-card">
                        <div class="card-content">
                            <div class="card-body card-widget rounded">
                                <div class="media d-flex">
                                    <div class="media-body">
                                        <h4 class="font-weight-bold card-title mb-05">{{ __('content.net_deposits_mtd') }}</h4>
                                        @forelse ($net_deposits_mtd as $currency => $value)
                                            {{ $loop->first ? '' : ', ' }}
                                            <span class="small text-capitalize mb-0">{{ number_format($value, 2) }}
                                                {{ $currency }} </span>
                                        @empty
                                            0
                                        @endforelse
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endisset
        </div>

        <div class="row row-eq-height">
            <div class="col-lg-4 col-md-12 col-12">
                <div class="card border">
                    <div class="card-header">
                        <h4 class="card-title">{{ __('content.app_chart_by_reg_date') }}</h4>
                        <div class="heading-elements">
                            <ul class="list-inline mb-0">
                                <li>
                                    <a class="charts active px-0" data-url="{{ route('charts.app-analytics') }}"
                                        data-canvas-id="registrants" data-limit="14" data-chart-type="line">
                                        <i data-placement="top" data-title="tooltip" title="{{ __('content.reload') }}"
                                            class="la la-redo-alt"></i>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="card-content collapse show">
                        <div class="card-body">
                            <div>
                                <canvas class="chartjs" id="registrants" height="330"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-12 col-12">
                <div class="card border">
                    <div class="card-header">
                        <h4 class="card-title">{{ __('content.transactions_chart') }}</h4>
                        <div class="heading-elements">
                            <ul class="list-inline mb-0">
                                <li>
                                    <a class="charts active px-0" data-url="{{ route('charts.daily-deposits') }}"
                                        data-canvas-id="deposit_chart" data-limit="14">
                                        <i data-placement="top" data-title="tooltip" title="{{ __('content.reload') }}"
                                            class="la la-redo-alt"></i>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <div class="card-content collapse show">
                        <div class="card-body">
                            <div>
                                <canvas class="chartjs" id="deposit_chart" height="330"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-12 col-12">
                <div class="card border">
                    <div class="card-header">
                        <h4 class="card-title">{{ __('content.total_new_mt_accounts') }}</h4>
                        <div class="heading-elements">
                            <ul class="list-inline mb-0">
                                <li>
                                    <a class="charts active px-0" data-url="{{ route('charts.mt-accounts') }}"
                                        data-canvas-id="mt_accounts" data-limit="14" data-chart-type="line">
                                        <i data-placement="top" data-title="tooltip" title="{{ __('content.reload') }}"
                                            class="la la-redo-alt"></i>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="card-content collapse show">
                        <div class="card-body">
                            <div>
                                <canvas class="chartjs" id="mt_accounts" height="330"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <div class="row row-eq-height">
        @can('auth-open-trading-account')
            <div class="col-xl-6 col-lg-12 col-md-12 col-12">
                <div class="card border">
                    <div class="card-header">
                        <h4 class="card-title">{{ __('content.live_accounts') }}</h4>
                        <div class="heading-elements">
                            <a href="{{ route('real-account') }}" class="font-weight-bold">
                                <i class="las la-plus"></i> {{ __('content.open_a_real_account') }}
                            </a>
                        </div>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                            <div class="table-responsive min-height-200 mb-0">
                                <table class="table mb-0">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>{{ __('content.mt_login') }}</th>
                                            <th>{{ __('content.label') }}</th>
                                            <th>{{ __('content.platform') }}</th>
                                            <th>{{ __('content.currency') }}</th>
                                            <th>{{ __('content.group') }}</th>
                                            <th>{{ __('content.created_at') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if (count($live_accounts) > 0)
                                            @foreach ($live_accounts as $real)
                                                <tr>
                                                    <td>{{ ++$loop->index }}</td>
                                                    <td>{{ $real->login }}</td>
                                                    <td>{{ $real->label ?? '-' }}</td>
                                                    <td class="text-uppercase">{{ $real->mtGroup->tradingPlatform->name }}
                                                    </td>
                                                    <td class="text-uppercase">{{ $real->mtGroup->currency->code }}</td>
                                                    <td class="text-uppercase">{{ $real->mtGroup->display_name }}</td>
                                                    <td>{{ $real->created_at?->toDateString() ?? '-' }}</td>
                                                </tr>
                                            @endforeach
                                        @else
                                            <tr>
                                                <td colspan="7">{{ __('content.no_data_available') }}</td>
                                            </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endcan

        <div class="@can('auth-open-trading-account') col-xl-6 @else col-xl-12 @endif col-lg-12 col-md-12 col-12">
            <div class="card border">
                <div class="card-header">
                    <h4 class="card-title">{{ __('content.latest_orders') }}</h4>
                </div>
                <div class="card-content">
                    <div class="card-body">
                        <div class="table-responsive min-height-200 mb-0">
                            <table class="table mb-0">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>{{ __('content.order') }}</th>
                                        <th>{{ __('content.created_at') }}</th>
                                        <th>{{ __('content.status') }}</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if (count($latest_orders) > 0)
                                        @foreach ($latest_orders as $order)
                                            <tr>
                                                <td>{{ ++$loop->index }}</td>
                                                <td>{{ $order->orderType->name ?? '-' }}</td>
                                                <td>{{ $order->created_at->toDateString() }}</td>
                                                <td>
                                                    <div class="status badge
                                                    @if (in_array($order->status, ['-2', '-1'])) badge-outline-danger
                                                    @elseif($order->status == '0')
                                                        badge-outline-warning
                                                    @elseif($order->status == '1')
                                                        badge-outline-success @endif">
                                                        {{ __('content.' . $order::$statuses[$order->status]) }}
                                                    </div>
                                                </td>
                                                <td>
                                                    @if ($order->status == '0' && $order->orderType->cancelable)
                                                        <button class="btn btn-outline-danger btn-sm confirmation_dialog"
                                                            data-url="{{ route('client-cancel-request', ['id' => $order->id, 'type' => 'order']) }}"
                                                            data-method="PUT">
                                                            {{ __('content.cancel') }}
                                                        </button>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    @else
                                        <tr>
                                            <td colspan="5">{{ __('content.no_data_available') }}</td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
