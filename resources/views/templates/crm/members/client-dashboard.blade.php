@extends('templates.crm.client-layout')
@section('content')
    @php
        $can_open_real_account = auth()->user()?->can('auth-open-trading-account');
        $can_open_demo_account = auth()->user()?->can('auth-open-demo-account');
    @endphp

    @if (!$user->can('approved-account') && $user->application->appType->name == $user->application->appType::AGENT_CORPORATE)
        <div class="alert alert-secondary alert-icon-left alert-arrow-left alert-dismissible" role="alert">
            <span class="alert-icon"><i class="la la-bell"></i></span>
            @include('templates.crm.partials.complete-profile')
        </div>
    @endif

    @if (auth()->user()?->can('access-offers') && $user->application->pendingOffers->count())
        <div class="alert alert-secondary alert-icon-left alert-arrow-left alert-dismissible" role="alert">
            <span class="alert-icon"><i class="la la-bell"></i></span>
            <p>{!! __('content.pending_offers_warning', ['LINK' => route('offers')]) !!} </p>
        </div>
    @endif

    @if ($application->suspendedApplication)
        <div class="row mb-2">
            <div class="col-12">
                <div class="alert alert-danger alert-icon-left alert-arrow-left mb-0" role="alert">
                    <span class="alert-icon"><i class="las la-ban text-danger"></i></span>
                    <h4 class="font-weight-bold text-danger">{{ __('content.account_suspended') }}</h4>
                    <p class="mb-0">{{ __('content.will_contact_you') }}</p>
                </div>
            </div>
        </div>
    @endif

    <div class="row row-eq-height">
        @php
            $col_count = 6;
            if (isset($app_strength) &&
                count($promotions_sliders) > 0 &&
                auth()->user()?->can('access-account-manager-widget') &&
                auth()->user()?->getAccountManager()
            ) {
                $col_count = 4;
            }
        @endphp

        @if(isset($app_strength) && is_array($app_strength) && count($app_strength) > 0)
            <div class="col-xl-{{ $col_count }} col-lg-12 col-md-12 col-12">
                <div class="card border min-height-300">
                    <div class="card-content vertical-align">
                        <div class="card-body">
                            <div class="row border-separator">
                                <div class="col-xl-5 col-lg-5 col-md-12 col-12 text-center">
                                    <div class="circle-progress text-center mx-auto mb-1" data-percentage="{{ $app_strength['strength_value'] }}">
                                        @if (!$user->can('approved-account'))
                                            <span class="progress-left">
                                                <span class="progress-bar"></span>
                                            </span>
                                            <span class="progress-right">
                                                <span class="progress-bar"></span>
                                            </span>
                                        @endif
                                        <div class="progress-value text-center">
                                            @isset($user->profile_pic)
                                                <img src="{{ asset('storage/users/' . $user->profile_pic) }}"
                                                    class="rounded-circle profile-avatar user-image pointer align-self-center z-index-up"
                                                    alt="{{ $user->getUserHolderName() }}">
                                            @else
                                                <img src="{{ asset_local('templates/crm/default/imgs/avatar-placeholder.png') }}"
                                                    class="rounded-circle profile-avatar user-image pointer align-self-center z-index-up white-filter"
                                                    alt="{{ $user->getUserHolderName() }}">
                                            @endisset
                                        </div>
                                    </div>

                                    <div class="text-center">
                                        <small class="mb-0 font-weight-bold d-block text-uppercase">{{ __('content.profile') }}</small>
                                        <small class="font-weight-bold d-block text-uppercase">{{ __('content.completed') }} : {{ $app_strength['strength_value'] }}%</small>
                                    </div>

                                    @canany(['complete-account', 'rejected-account'])
                                        <div class="mt-1">
                                            <span class="text-primary">
                                                @can('complete-account')
                                                    <a class="text-primary" href="{{ route('verification') }}">
                                                        @if (!$application->suspendedApplication)
                                                            @if ($app_strength['strength_value'] == 100)
                                                                {{ __('content.under_review') }}
                                                                <i class="las la-info-circle" data-title="tooltip" data-placement="top"
                                                                    title="{{ __('content.profile_review_tooltip') }}"></i>
                                                            @else
                                                                {{ __('content.verify_your_profile') }}
                                                            @endif
                                                        @endif
                                                    </a>
                                                @elsecan ('rejected-account')
                                                    @can('access-asic-regulation')
                                                        {{ __('content.account_rejected_message_au') }}
                                                    @else
                                                        {{ __('content.account_rejected_message') }}
                                                    @endcan

                                                    @if($reject_comment)
                                                        <i class="las la-info-circle" data-title="tooltip" data-placement="top"
                                                            title="{{ $reject_comment }}">
                                                        </i>
                                                    @endif
                                                @endcan
                                            </span>
                                        </div>
                                    @endcanany
                                </div>
                                <div class="col-xl-7 col-lg-7 col-md-12 col-12 text-xl-left text-center">
                                    <h4 class="font-weight-bold">{{ $user->getUserHolderName() }}</h4>
                                    <p class="text-uppercase text-secondary small">
                                        {{ __('content.' . $user->application->appType->name) }}</p>
                                    <p class="text-lowercase">{{ $user->email }}</p>
                                    @can('auth-deposit')
                                        <div class="mt-md-3 mt-1">
                                            <x-button href="{{ route('deposit-fund') }}" class="btn btn-dark btn-deposit-usercard">
                                                {{ __('content.deposit_now') }}
                                            </x-button>
                                        </div>
                                    @endcan
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        @if (count($promotions_sliders) > 0)
            <div class="col-xl-{{ $col_count }} col-lg-12 col-md-12 col-12">
                <div class="card border">
                    <div class="card-content">
                        <div class="card-body p-0">
                            <div id="featured-carosel" class="carousel slide" data-ride="carousel">
                                <ol class="carousel-indicators">
                                    @if (count($promotions_sliders) > 1)
                                        @foreach ($promotions_sliders as $slider)
                                            <li data-target="#featured-carosel" data-slide-to="{{ $loop->index }}"
                                                class="@if ($loop->first) active @endif"></li>
                                        @endforeach
                                    @endif
                                </ol>
                                <div class="carousel-inner card-radius">
                                    @foreach ($promotions_sliders as $slider)
                                        <div class="carousel-item @if ($loop->first) active @endif">
                                            <div class="carousel-caption position-relative text-{{ $slider->alignment }} cover-banner"
                                                style="background-image: url({{ asset('storage/sliders/' . $slider->attachment) }})">
                                                <div class="overlay">
                                                    <div class="carousel-content vertical-align">
                                                        @if (!empty($slider->title))
                                                            <h3 class="text-white font-weight-bold mb-1">
                                                                {{ $slider->title }}</h3>
                                                        @endif
                                                        @if (!empty($slider->description))
                                                            <p>{!! $slider->description !!} </p>
                                                        @endif
                                                        @if (!empty($slider->link))
                                                            <x-button outlined color="white" href="{{ $slider->link }}"
                                                                class="mt-2">{{ __('content.learn_more') }}</x-button>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        @can('access-account-manager-widget')
            @if ($account_manager)
                <div class="col-xl-{{ $col_count }} col-lg-12 col-md-12 col-12">
                    <div class="card border min-height-300 account-manager-card">
                        <div class="card-content vertical-align">
                            <div class="card-body">
                                <div class="row border-separator">
                                    <div class="col-xl-4 col-lg-5 col-md-12 col-12 text-center">
                                        <div class="text-center mx-auto mb-1">
                                            <div class="text-center">
                                                <img src="{{ asset_local('templates/pub/imgs/mini-dark-logo.png') }}"
                                                    alt="{{ $account_manager->getUserHolderName() }}">
                                            </div>
                                        </div>
                                        <div class="text-center">
                                            <h6 class="mb-0 font-weight-bold d-block text-uppercase">
                                                {{ __('content.account_manager') }}
                                            </h6>
                                        </div>
                                    </div>
                                    <div class="col-xl-8 col-lg-7 col-md-12 col-12 text-xl-left text-center">
                                        <h4 class="font-weight-bold mb-1">{{ $account_manager->full_name ?? '' }}</h4>
                                        <ul class="profile-info list-unstyled">
                                            <li>
                                                <p class="text-lowercase">{{ $account_manager->email ?? '' }}</p>
                                            </li>
                                            <li>
                                                <p class="text-lowercase">{{ $account_manager_phone ?? '' }}</p>
                                            </li>
                                        </ul>

                                        @can('accept-account-manager-call-request', $account_manager->email)
                                            <x-button prependIcon="las la-phone" outlined href="{{ route('call-request') }}" class="mt-1">
                                                {{ __('content.request_a_call') }}
                                            </x-button>
                                        @endcan

                                        @can('show-whatsapp-icon-for-client')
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
        @endcan
    </div>

    @if (isset($live_accounts_ids) && count($live_accounts_ids) > 0)
        @php $live_accounts_ids = implode(',', $live_accounts_ids); @endphp 
        <div class="row row-eq-height">
            <div class="col-xl-4 col-lg-4 col-md-12 col-12">
                <div class="card border">
                    <div class="card-header">
                        <h6 class="card-title">{{ __('content.traded_lots_by_volume') }}</h6>
                        <div class="heading-elements">
                            <ul class="nav nav-pills nav-pills-rounded chart-action float-right btn-group" role="group">
                                <a class="charts active px-0" data-url="{{ route('charts.accounts-traded-lots-by-volume', $live_accounts_ids) }}" data-canvas-id="traded_lots">
                                    <i data-placement="top" data-title="tooltip"  title="{{ __('content.reload')}}" class="la la-redo-alt"></i>
                                </a>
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

            <div class="col-xl-4 col-lg-4 col-md-12 col-12">
                <div class="card border">
                    <div class="card-header">
                        <h6 class="card-title">{{ __('content.positions_by_sentiment') }}</h6>
                        <div class="heading-elements">
                            <ul class="list-inline mb-0">
                                <li>
                                    <a class="charts active px-0" data-url="{{ route('charts.accounts-positions-by-sentiment', $live_accounts_ids) }}" data-canvas-id="positions_by_sentiment">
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

            <div class="col-xl-4 col-lg-4 col-md-12 col-12">
                <div class="card border">
                    <div class="card-header">
                        <h6 class="card-title">{{ __('content.top_traded_instruments') }}</h6>
                        <div class="heading-elements">
                            <ul class="list-inline mb-0">
                                <li>
                                    <a class="charts active px-0" data-url="{{ route('charts.accounts-most-traded-instruments', $live_accounts_ids) }}" data-canvas-id="most_traded_inst">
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
        </div>
    @endif

    <div class="row row-eq-height">
        <div class="col-xl-6 col-lg-12 col-md-12 col-12">
            <div class="card border">
                <div class="card-header">
                    <h4 class="card-title">{{ __('content.account') }}</h4>
                </div>
                <ul class="nav nav-tabs nav-underline scrollable" id="pills-tab" role="tablist">
                    <li class="nav-item flex-grow-0">
                        <a class="nav-link text-center active " href="#orders" aria-controls="orders" data-toggle="tab">
                            <h6 class="text-uppercase">
                                {{ __('content.latest_orders') }}
                            </h6>
                        </a>
                    </li>
                    <li class="nav-item flex-grow-0">
                        <a class="nav-link text-center" href="#transactions" aria-controls="transactions"
                            data-toggle="tab">
                            <h6 class="text-uppercase">
                                {{ __('content.latest_transactions') }}
                            </h6>
                        </a>
                    </li>
                </ul>
                <div class="card-content">
                    <div class="card-body">

                        <div class="tab-content" id="myTabContent">
                            <div class="tab-pane fade show active" id="orders" role="tabpanel"
                                aria-labelledby="orders-tab">
                                <div class="table-responsive min-height-200">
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
                                                        <td>{{ $order->order_type_name ?? '-' }}</td>
                                                        <td>{{ $order->created_at->toDateString() }}</td>
                                                        <td>
                                                            <div
                                                                class="status badge
                                                        @if (in_array($order->status, ['-2', '-1'])) badge-outline-danger
                                                        @elseif($order->status == '0')
                                                            badge-outline-warning
                                                        @elseif($order->status == '1')
                                                            badge-outline-success @endif">
                                                                {{ __('content.' . $order::$statuses[$order->status]) }}
                                                            </div>
                                                        </td>
                                                        <td>
                                                            @if ($order->status == '0' && $order->order_type_cancelable)
                                                                <x-button size="sm" color="danger"
                                                                    class="confirmation_dialog d-flex align-items-center"
                                                                    data-url="{{ route('client-cancel-request', ['id' => $order->id, 'type' => 'order']) }}"
                                                                    data-method="PUT" data-title="tooltip"
                                                                    title="{{ __('content.cancel') }}">
                                                                    <i class="las la-times"></i>
                                                                </x-button>
                                                            @endif

                                                        </td>
                                                    </tr>
                                                @endforeach
                                            @else
                                                <tr>
                                                    <td colspan="5">
                                                        <x-no-data img="templates/crm/client/imgs/accounts.svg"
                                                            title="{{ __('content.no_data_available') }}">
                                                        </x-no-data>
                                                    </td>
                                                </tr>
                                            @endif
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="transactions" role="tabpanel"
                                aria-labelledby="transactions-tab">
                                <div class="table-responsive min-height-200">
                                    <table class="table mb-0">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>{{ __('content.transaction') }}</th>
                                                <th>{{ __('content.amount') }}</th>
                                                <th>{{ __('content.created_at') }}</th>
                                                <th>{{ __('content.status') }}</th>
                                                <th></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @if (count($latest_transactions) > 0)
                                                @foreach ($latest_transactions as $transaction)
                                                    <tr>
                                                        <td>{{ ++$loop->index }}</td>
                                                        <td>{{ $transaction->transaction_type_name }}</td>
                                                        <td>{{ $transaction->getTransactionAmount() }}</td>
                                                        <td>{{ $transaction->created_at?->toDateString() ?? '-' }}</td>
                                                        <td>
                                                            <div
                                                                class="status badge
                                                        @if (in_array($transaction->status, ['-2', '-1'])) badge-outline-danger
                                                        @elseif($transaction->status == '0')
                                                            badge-outline-warning
                                                        @elseif($transaction->status == '1')
                                                            badge-outline-success @endif">
                                                                {{ __('content.' . $transaction::$statuses[$transaction->status]) }}
                                                            </div>
                                                        </td>
                                                        <td>
                                                            @if (
                                                                $transaction->status == '0' &&
                                                                    $transaction->transaction_type_cancelable &&
                                                                    auth()->user()?->can('cancel-transaction', $transaction))
                                                                <x-button
                                                                    class="confirmation_dialog d-flex align-items-center"
                                                                    size="sm" color="danger"
                                                                    data-url="{{ route('client-cancel-request', ['id' => $transaction->id, 'type' => 'transaction']) }}"
                                                                    data-method="PUT" data-method="PUT"
                                                                    data-title="tooltip"
                                                                    title="{{ __('content.cancel') }}">
                                                                    <i class="las la-times"></i>
                                                                </x-button>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            @else
                                                <tr>
                                                    <td colspan="6">
                                                        <x-no-data img="templates/crm/client/imgs/accounts.svg"
                                                            title="{{ __('content.no_data_available') }}">
                                                        </x-no-data>
                                                    </td>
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
        </div>

        <div class="col-xl-6 col-lg-12 col-md-12 col-12">
            <div class="card border">
                <div class="card-header d-flex align-items-center">
                    <h4 class="card-title">{{ __('content.metatrader_accounts') }}</h4>
                    <div class="spacer"> </div>
                    <div class="dropdown d-none d-md-inline-block">
                        @if ($can_open_real_account || $can_open_demo_account)
                            <x-button size="sm" prependIcon="la la-plus" type="button"
                                class="btn btn-dark dropdown-toggle" data-toggle="dropdown" aria-haspopup="true"
                                aria-expanded="false">
                                {{ __('content.create-account') }}
                            </x-button>

                            <div class="dropdown-menu dropdown-menu-right">
                                @if ($can_open_real_account)
                                    <a href="{{ route('real-account') }}" class="dropdown-item">
                                        {{ __('content.open_a_real_account') }}
                                    </a>
                                @endif

                                @if ($can_open_demo_account)
                                    <a href="{{ route('demo-account') }}" class="dropdown-item">
                                        {{ __('content.open_a_demo_account') }}
                                    </a>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
                <ul class="nav nav-tabs nav-underline scrollable" id="pills-tab" role="tablist">
                    <li class="nav-item flex-grow-0">
                        <a class="nav-link text-center active" href="#demo" aria-controls="demo" data-toggle="tab">
                            <h6 class="text-uppercase">
                                {{ __('content.demo_accounts') }}
                            </h6>
                        </a>
                    </li>

                    @if ($can_open_real_account || ($live_accounts && count($live_accounts) > 0))
                        <li class="nav-item flex-grow-0">
                            <a class="nav-link text-center" href="#real" aria-controls="real" data-toggle="tab">
                                <h6 class="text-uppercase">
                                    {{ __('content.live_accounts') }}
                                </h6>
                            </a>
                        </li>
                    @endif
                </ul>
                <div class="card-content">
                    <div class="card-body">
                        <div class="tab-content" id="myTabContent">
                            <div class="tab-pane fade show active" id="demo" role="tabpanel" aria-labelledby="demo-tab">
                                <div class="table-responsive min-height-200">
                                    <table class="table mb-0">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>{{ __('content.mt_login') }}</th>
                                                <th>{{ __('content.platform') }}</th>
                                                <th>{{ __('content.currency') }}</th>
                                                <th>{{ __('content.account_type') }}</th>
                                                <th>{{ __('content.group') }}</th>
                                                <th>{{ __('content.created_at') }}</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @if (count($demo_accounts) > 0)
                                                @foreach ($demo_accounts as $demo)
                                                    <tr>
                                                        <td>{{ ++$loop->index }}</td>
                                                        <td>{{ $demo->login }}</td>
                                                        <td class="text-uppercase">
                                                            {{ $demo->mtGroup->tradingPlatform->name }}</td>
                                                        <td class="text-uppercase">{{ $demo->mtGroup->currency->code }}
                                                        </td>
                                                        <td class="text-uppercase">{{ $demo->mtGroup->account_type }}</td>
                                                        <td class="text-uppercase">{{ $demo->mtGroup->display_name }}</td>
                                                        <td>{{ $demo->created_at->toDateString() }}</td>
                                                    </tr>
                                                @endforeach
                                            @else
                                                <tr>
                                                    <td colspan="8">
                                                        <x-no-data img="templates/crm/client/imgs/accounts.svg"
                                                            title="{{ __('content.no_data_available') }}">
                                                        </x-no-data>
                                                    </td>
                                                </tr>
                                            @endif
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            @if ($can_open_real_account || ($live_accounts && count($live_accounts) > 0))
                                <div class="tab-pane fade" id="real" role="tabpanel" aria-labelledby="real-tab">
                                    <div class="table-responsive min-height-200">
                                        <table class="table mb-0">
                                            <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th>{{ __('content.mt_login') }}</th>
                                                    <th>{{ __('content.label') }}</th>
                                                    <th>{{ __('content.platform') }}</th>
                                                    <th>{{ __('content.currency') }}</th>
                                                    <th>{{ __('content.account_type') }}</th>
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
                                                            <td class="text-uppercase">
                                                                {{ $real->mtGroup->tradingPlatform->name }}</td>
                                                            <td class="text-uppercase">
                                                                {{ $real->mtGroup->currency->code }}</td>
                                                            <td class="text-uppercase">{{ $real->mtGroup->account_type }}
                                                            </td>
                                                            <td class="text-uppercase">{{ $real->mtGroup->display_name }}
                                                            </td>
                                                            <td>{{ $real->created_at?->toDateString() ?? '-' }}</td>
                                                        </tr>
                                                    @endforeach
                                                @else
                                                    <tr>
                                                        <td colspan="8">
                                                            <x-no-data img="templates/crm/client/imgs/accounts.svg"
                                                                title="{{ __('content.no_data_available') }}">
                                                            </x-no-data>
                                                        </td>
                                                    </tr>
                                                @endif
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
