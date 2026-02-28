@extends('templates.crm.client-layout')
@section('content')

    <x-page-card title="{{ __('content.reports') }}">

        @slot('prepend')
            @include('templates.crm.partials.view-reports-tabs')
        @endslot

        <form class="form-horizontal" action="{{ route('wallet-reports.index') }}" method="GET">
            <div class="form-group row mb-0">
                <div class="col-xl-3 col-lg-3 col-md-3 mb-1 mb-md-0">
                    <input type="text" value="{{ $request->name ?? '' }}" name="name"
                        placeholder="{{ __('content.name') }}" class="form-control" />
                </div>

                <div class="col-xl-3 col-lg-3 col-md-3 mb-1 mb-md-0">
                    <input type="text" value="{{ $request->email ?? '' }}" name="email"
                        placeholder="{{ __('content.email') }}" class="form-control" />
                </div>

                <div class="col-xl-3 col-lg-3 col-md-3 mb-1 mb-md-0">
                    <input type="text" value="{{ $request->login ?? '' }}" name="login"
                        placeholder="{{ __('content.mt_login') }}" class="form-control" />
                </div>
                <div class="col-xl-3 col-lg-3 col-md-3 align-content-center">
                    <x-button outlined prependIcon="la la-reply" href="{{ route('wallet-reports.index') }}">
                        {{ __('content.reset') }}
                    </x-button>
                    <x-button prependIcon="la la-search" type="submit">
                        {{ __('content.search') }}
                    </x-button>
                </div>
            </div>
        </form>

        @if ($request->wallet_at)
            <div role="alert" class="alert alert-secondary alert-icon-left alert-arrow-left">
                <span class="alert-icon"><i class="las la-question-circle text-white"></i></span>
                <p class="mb-0">{{ __('content.wallett_daily_balancies_note') }}</p>
            </div>
        @endif

        <div class="table-responsive mt-2">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>{{ __('content.app_id') }}</th>
                        <th>{{ __('content.user_name') }}</th>
                        <th>{{ __('content.client_type') }}</th>
                        <th>{{ __('content.currency') }}</th>
                        <th>{{ __('content.balance') }}</th>
                        <th>{{ __('content.total_withdrawals') }}</th>
                        <th>{{ __('content.total_deposits') }}</th>
                        <th>{{ __('content.fda') }}
                            <i class="la la-question-circle text-info" data-title="tooltip" data-placement="top"
                                data-original-title="{{ __('content.first_deposit_amount') }}"></i>
                        </th>
                        <th>{{ __('content.fdd') }}
                            <i class="la la-question-circle text-info" data-title="tooltip" data-placement="top"
                                data-original-title="{{ __('content.first_deposit_date') }}"></i>
                        </th>
                        <th>{{ __('content.ldd') }}
                            <i class="la la-question-circle text-info" data-title="tooltip" data-placement="top"
                                data-original-title="{{ __('content.last_deposit_date') }}"></i>
                        </th>
                        <th>{{ __('content.country') }}</th>
                        <th>{{ __('content.created_at') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @if (count($app_wallets) > 0)
                        @php $counter = ($app_wallets->currentpage()-1) * $app_wallets->perpage() + 1; @endphp
                        @foreach ($app_wallets as $app_wallet)
                            @php $application_id = $app_wallet->application_id; @endphp
                            <tr>
                                <td>{{ $counter++ }}</td>
                                <td>{{ $app_wallet->application->appIdentifierId() ?? '-' }}</td>
                                <td>{{ $app_wallet->application->mainUser?->getUserHolderName() ?? '-' }}</td>
                                <td>{{ $app_wallet->application->applicationClassification?->classificationOption?->display_name ?? '-' }} </td>
                                <td>{{ $app_wallet->currency->code ?? '-' }}</td>
                                <td>{{ number_format($app_wallet->balance, 2, '.', '') }}</td>
                                <td>
                                    @if (array_key_exists($application_id, $total_transactions))
                                        @php $total_withdrawals = $total_transactions[$application_id]['total_withdrawals']; @endphp
                                        {{ number_format($total_withdrawals, 2, '.', '') }}
                                        @if ($total_withdrawals > 0)
                                            ({{ trans_choice('content.transaction_number', $total_transactions[$application_id]['num_withdrawals']) }})
                                        @endif
                                    @else
                                        0.00
                                    @endif
                                </td>
                                <td>
                                    @if (array_key_exists($application_id, $total_transactions))
                                        @php $total_deposits = $total_transactions[$application_id]['total_deposits']; @endphp
                                        {{ number_format($total_deposits, 2, '.', '') }}
                                        @if ($total_deposits > 0)
                                            ({{ trans_choice('content.transaction_number', $total_transactions[$application_id]['num_deposits']) }})
                                        @endif
                                    @else
                                        0.00
                                    @endif
                                </td>
                                <td>{{ number_format($app_wallet->application->firstDeposit->rec_amount ?? 0, 2, '.', '') }}
                                </td>
                                <td>
                                    @if (array_key_exists($application_id, $total_transactions))
                                        {{ $total_transactions[$application_id]['first_deposit_date'] }}
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>
                                    @if (array_key_exists($application_id, $total_transactions))
                                        {{ $total_transactions[$application_id]['last_deposit_date'] }}
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>{{ $app_wallet->application->mainUser->country->name ?? '-' }}</td>
                                <td>{{ $app_wallet->created_at ?? '-' }}</td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="13">
                                {{ __('content.no_data_available') }}
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
            @include('templates.pub.paginator', ['model' => $app_wallets])
        </div>

    </x-page-card>

@endsection
