@extends('templates.crm.layout')
@section('content')

    @php
        if (isset($chart_count) && $chart_count == 1) {
            $class = 'col-12 col-xl-12 col-lg-12 col-md-12';
        } elseif (isset($chart_count) && $chart_count > 1 && (12 / $chart_count) == 4) {
            $class = 'col-12 col-xl-4 col-lg-12 col-md-12';
        } else {
            $class = 'col-12 col-xl-6 col-lg-12 col-md-12';
        }
    @endphp

    <div class="row row-eq-height">
        @if(isset($vacation_requests) && $user->can('view-vacation-requests') && count($vacation_requests) > 0)
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">{{ __('content.vacation_requests') }}</h4>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                            <div class="table-responsive min-height-200 mb-0">
                                <table class="table table-hover mb-0">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>{{ __('content.user_name') }}</th>
                                            <th>{{ __('content.from_date') }}</th>
                                            <th>{{ __('content.to_date') }}</th>
                                            <th>{{ __('content.requested_at') }}</th>
                                            <th>{{ __('content.status') }}</th>
                                            <th></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    @if (count($vacation_requests) > 0)
                                        @php $counter=1; @endphp
                                        @foreach ($vacation_requests as $v_request)
                                            <tr>
                                                <td>{{ $loop->index + 1 }}</td>
                                                <td>{{ $v_request->user->getUserHolderName() }}</td>
                                                <td>{{ $v_request->extra_data['from_date'] }}</td>
                                                <td>{{ $v_request->extra_data['to_date'] }}</td>
                                                <td>{{ $v_request->created_at }}</td>
                                                <td>
                                                    <div
                                                        class="status badge
                                                            @if ($v_request->status == '1') badge-outline-success
                                                            @elseif ($v_request->status == '-1') badge-outline-danger
                                                            @elseif ($v_request->status == '0') badge-outline-warning
                                                            @elseif ($v_request->status == '-2') badge-outline-secondary
                                                            @else badge-outline-warning @endif">

                                                        {{ __('content.' . $v_request::$statuses[$v_request->status]) }}
                                                    </div>
                                                </td>
                                                <td>
                                                    <button class="btn btn-sm confirmation_dialog btn-outline-success"
                                                            data-url="{{ route('store-vacation-response', [$v_request->id, '1']) }}"
                                                            data-method="POST">
                                                        {{ __('content.accept') }}
                                                    </button>
                                                    <button class="btn btn-sm confirmation_dialog btn-outline-danger"
                                                            data-url="{{ route('store-vacation-response', [$v_request->id, '-1']) }}"
                                                            data-method="POST">
                                                        {{ __('content.reject') }}
                                                    </button>
                                                </td>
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
        @endif

        @if ($user->can('view-manage_application'))
            <div class="col-12">
                @include('templates.crm.admin.dashboard.map_data')
            </div>
        @endif
    </div>

    @can('lead-dashboard-widget-leads_report')
        <div class="row row-eq-height">
            <div class="col-12 gx-1 leads-widgets-cards">
                <div class="card widget-card">
                    <div class="card-content">
                        <div class="card-body card-widget rounded">
                            <div class="media">
                                <div class="media-body">
                                    <h4 class="font-weight-bold card-title mb-05 text-uppercase">{{ __('content.deposits') }} <span class="font-small-1">({{$num_of_deposits}})</span></h4>
                                    <span class="mb-0"> $ {{ number_format($total_deposits, 4) }} </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card widget-card">
                    <div class="card-content">
                        <div class="card-body card-widget rounded">
                            <div class="media">
                                <div class="media-body">
                                    <h4 class="font-weight-bold card-title mb-05 text-uppercase">{{ __('content.withdrawals') }} <span class="font-small-1">({{$num_of_withdrawals}})</span></h4>
                                    <span class="mb-0"> $ {{ number_format($total_withdrawals, 4) }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card widget-card">
                    <div class="card-content">
                        <div class="card-body card-widget rounded">
                            <div class="media">
                                <div class="media-body">
                                    <h4 class="font-weight-bold card-title mb-05 text-uppercase">{{ __('content.number_of_new_ftd') }}</h4>
                                    <span class="mb-0">{{ trans_choice('content.trans_count', $number_of_first_deposits) }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card widget-card">
                    <div class="card-content">
                        <div class="card-body card-widget rounded">
                            <div class="media">
                                <div class="media-body">
                                    <h4 class="font-weight-bold card-title mb-05 text-uppercase">{{ __('content.total_accounts') }}</h4>
                                    <span class="mb-0">{{ trans_choice('content.num_accounts', $total_accounts) }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card widget-card">
                    <div class="card-content">
                        <div class="card-body card-widget rounded">
                            <div class="media">
                                <div class="media-body">
                                    <h4 class="font-weight-bold card-title mb-05 text-uppercase">{{ __('content.traded_lots') }}</h4>
                                    <span class="mb-0">{{ trans_choice('content.volume_sum', $total_volumes) }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card widget-card">
                    <div class="card-content">
                        <div class="card-body card-widget rounded">
                            <div class="media">
                                <div class="media-body">
                                    <h4 class="font-weight-bold card-title mb-05 text-uppercase">
                                        {{ __('content.number_of_active_retails_accounts') }}
                                        <i data-title="tooltip" data-placement="top" data-original-title="{{ __('content.number_of_active_retails_note')  }}" class="la la-question-circle text-info small"></i>
                                    </h4>
                                    <span class="mb-0">{{ trans_choice('content.num_accounts', $active_retail_accounts) }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card widget-card">
                    <div class="card-content">
                        <div class="card-body card-widget rounded">
                            <div class="media">
                                <div class="media-body ">
                                    <h4 class="font-weight-bold card-title mb-05 text-uppercase">
                                        {{ __('content.number_of_active_ibs') }}
                                        <i data-title="tooltip" data-placement="top" data-original-title="{{ __('content.number_of_active_partner_note')  }}" class="la la-question-circle text-info small"></i>
                                    </h4>
                                    <span class="mb-0">{{ trans_choice('content.num_accounts', $active_ibs) }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <div class="row row-eq-height">
        @if ($user->can('view-manage_application') || $user->can('view-application'))
            <div class="{{ $class }}">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">{{ __('content.app_chart_by_reg_date') }}</h4>
                        <div class="heading-elements">
                            <ul class="list-inline mb-0">
                                <li>
                                    <a class="charts active px-0" data-url="{{ route('charts.app-analytics') }}"
                                        data-canvas-id="registrants" data-limit="14">
                                        <i data-placement="top" data-title="tooltip" title="{{ __('content.reload') }}" class="la la-redo-alt"></i>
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
        @endif

        @if ($user->can('view-user_login_log'))
            <div class="{{ $class }}">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">{{ __('content.login_log_count') }}</h4>
                        <div class="heading-elements">
                            <ul class="list-inline mb-0">
                                <li>
                                    <a class="charts active px-0" data-url="{{ route('charts.login-log') }}"
                                        data-canvas-id="login_log" data-limit="14">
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
                                <canvas class="chartjs" id="login_log" height="330"> </canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endcan

        @if ($user->can('view-manage_mt_account') || $user->can('view-mt_account'))
            <div class="{{ $class }}">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">{{ __('content.total_new_mt_accounts') }}</h4>
                        <div class="heading-elements">
                            <ul class="list-inline mb-0">
                                <li>
                                    <a class="charts active px-0" data-url="{{ route('charts.mt-accounts') }}"
                                        data-canvas-id="mt_accounts" data-limit="14">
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
        @endif
    </div>

    <div class="row row-eq-height">
        @can('view-manage_application')
            @if (isset($assigned_apps))
                @include('templates.crm.partials.new-assigned')
            @endif

            @if (isset($last_users_arr))
                <div class="col-12 col-xl-6 col-lg-6 col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">{{ __('content.user_applications') }}</h4>
                            <div class="heading-elements">
                                <ul class="list-inline mb-0">
                                    <li>
                                        <a class="btn btn-sm btn-dark pull-right" href="{{ route('manage-applications.index') }}">
                                            {{ __('content.show_all_applications') }}
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div class="card-content">
                            <div class="card-body">
                                <div class="table-responsive min-height-200 mb-0">
                                    <table class="table table-hover mb-0">
                                        <thead>
                                            <tr>
                                                <th>{{ __('content.app_id') }}</th>
                                                <th>{{ __('content.name') }}</th>
                                                <th>{{ __('content.account_type') }}</th>
                                                <th>{{ __('content.country') }}</th>
                                                <th>{{ __('content.created_at') }}</th>
                                                <th>{{ __('content.status') }}</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @if (count($last_users_arr) > 0)
                                                @foreach ($last_users_arr as $last_user)
                                                    @php $last_user_name = $last_user->mainUser; @endphp
                                                    <tr class="pointer"
                                                        onclick="redirect('{{ route('manage-applications.show', $last_user->id) }}')">
                                                        <td>{{ $last_user->appIdentifierId() ?? '' }}</td>
                                                        <td>{{ $last_user_name->full_name ?? '-' }}</td>
                                                        <td>{{ $last_user->appType->display_name ?? '-' }}</td>
                                                        <td>{{ $last_user_name->country->name ?? '-' }}</td>
                                                        <td>{{ $last_user->created_at ?? '-' }}</td>
                                                        <td>
                                                            <span class="status badge app-status {{ $last_user->getStatusBadge() }}">
                                                                {{ __('content.' . $last_user->getStatus()) }}
                                                            </span>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            @else
                                                <tr>
                                                    <td colspan="6">{{ __('content.no_data_available') }}</td>
                                                </tr>
                                            @endif
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        @endcan

        @if (isset($transactions) && ($user->can('view-manage_transaction')))
            <div class="col-12 col-xl-6 col-lg-6 col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">{{ __('content.latest_transactions') }}</h4>
                        <div class="heading-elements">
                            <ul class="list-inline mb-0">
                                @can('view-manage_transaction')
                                    <li>
                                        <a class="btn btn-sm btn-dark pull-right" href="{{ route('manage-transactions.index') }}">
                                            {{ __('content.pending_transactions') }}
                                        </a>
                                    </li>
                                @endcan
                            </ul>
                        </div>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                            <div class="table-responsive min-height-200 mb-0">
                                <table class="table table-hover mb-0">
                                    <thead>
                                        <tr>
                                            <th>{{ __('content.app_id') }}</th>
                                            <th>{{ __('content.reference_id') }}</th>
                                            <th>{{ __('content.name') }}</th>
                                            <th>{{ __('content.transaction') }}</th>
                                            <th>{{ __('content.amount') }}</th>
                                            <th>{{ __('content.created_at') }}</th>
                                            <th>{{ __('content.status') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if (count($transactions) > 0)
                                            @foreach ($transactions as $transaction)
                                                <tr
                                                    @if (!$transaction->status) class="pointer" onclick="redirect('{{ route('manage-transactions.show', $transaction->id) }}')" @endif>
                                                    <td>{{ "INGOT-". $transaction->application_id ?? '' }}</td>
                                                    <td>{{ $transaction->id }}</td>
                                                    <td>{{ $transaction->user->full_name ?? '-' }}</td>
                                                    <td>{{ $transaction?->transactionType->name  ?? '-'}}</td>
                                                    <td>
                                                        @if ($transaction->rec_amount)
                                                            {{ round($transaction->rec_amount, 3) }}
                                                            {{ $transaction->recCurrency->code ?? '' }}
                                                        @else
                                                            {{ round($transaction->req_amount, 3) }}
                                                            {{ $transaction->reqCurrency->code ?? '' }}
                                                        @endif
                                                    </td>
                                                    <td>{{ $transaction->created_at ?? '-' }}</td>
                                                    <td>
                                                        <div class="status badge {{ $transaction->getBadgeClass() }}">
                                                            {{ $transaction->getStringStatus() }}

                                                            @if (!empty($transaction->comment))
                                                                <i class="las la-question" data-title="tooltip" data-placement="top" title="{{ rip_tags($transaction->comment) }}"></i>
                                                            @endif
                                                        </div>
                                                    </td>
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
        @endif

        @if (isset($latest_tickets) && $user->can('view-manage_ticket'))
            <div class="col-12 col-xl-6 col-lg-6 col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">{{ __('content.latest_tickets') }}</h4>
                        <div class="heading-elements">
                            <ul class="list-inline mb-0">
                                <li>
                                    <a class="btn btn-sm btn-dark pull-right"  href="{{ route('manage-tickets.index') }}">
                                        {{ __('content.pending_tickets') }}
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                            <div class="table-responsive min-height-200 mb-0">
                                <table class="table table-hover mb-0">
                                    <thead>
                                        <tr>
                                            <th>{{ __('content.app_id') }}</th>
                                            <th>{{ __('content.ticket_number') }}</th>
                                            <th>{{ __('content.user_name') }}</th>
                                            <th>{{ __('content.category') }}</th>
                                            <th>{{ __('content.created_at') }}</th>
                                            <th>{{ __('content.status') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if (count($latest_tickets) > 0)
                                            @foreach ($latest_tickets as $ticket)
                                                <tr @if ($ticket->status != 1) class="pointer" onclick="redirect('{{ route('manage-tickets.show', $ticket->id) }}')" @endif>
                                                    <td>{{ "INGOT-". $ticket->user->application_id ?? '' }}</td>
                                                    <td>{{ $ticket->number ?? '-' }}</td>
                                                    <td>{{ $ticket->user->full_name ?? '-' }}</td>
                                                    <td>{{ $ticket->subject->subject ?? '-' }}</td>
                                                    <td>{{ $ticket->created_at ?? '-' }}</td>
                                                    <td>
                                                        @php $statuses = $ticket::$statuses; @endphp
                                                        <div
                                                            class="status badge @if (isset($statuses[$ticket->status]) && ($statuses[$ticket->status] == 'waiting_client_feedback' || $statuses[$ticket->status] == 'pending')) badge-outline-warning
                                                            @elseif(isset($statuses[$ticket->status]) && $statuses[$ticket->status] == 'under_review')
                                                                badge-outline-secondary
                                                            @elseif(isset($statuses[$ticket->status]) && $statuses[$ticket->status] == 'on_hold')
                                                                badge-outline-danger
                                                                @elseif(isset($statuses[$ticket->status]) && in_array($statuses[$ticket->status], ['closed', 'in_active']))
                                                            badge-outline-success
                                                                @elseif(isset($statuses[$ticket->status]) && $statuses[$ticket->status] == 're_opended')
                                                            badge-outline-secondary @endif">
                                                            {{ $statuses[$ticket->status] ? __('content.' . $statuses[$ticket->status]) : $ticket->status }}
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        @else
                                            <tr>
                                                <td colspan="6">{{ __('content.no_data_available') }}</td>
                                            </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        @if (isset($latest_complaints) && $user->can('view-manage_complaint'))
            <div class="col-12 col-xl-6 col-lg-6 col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">{{ __('content.latest_complaints') }}</h4>
                        <div class="heading-elements">
                            <ul class="list-inline mb-0">
                                <li>
                                    <a class="btn btn-sm btn-dark pull-right" href="{{ route('manage-complaints.index') }}">
                                        {{ __('content.pending_complaints') }}
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                            <div class="table-responsive min-height-200 mb-0">
                                <table class="table table-hover mb-0">
                                    <thead>
                                        <tr>
                                            <th>{{ __('content.app_id') }}</th>
                                            <th>{{ __('content.ticket_number') }}</th>
                                            <th>{{ __('content.user_name') }}</th>
                                            <th>{{ __('content.category') }}</th>
                                            <th>{{ __('content.created_at') }}</th>
                                            <th>{{ __('content.status') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if (count($latest_complaints) > 0)
                                            @foreach ($latest_complaints as $complaint)
                                                <tr @if ($complaint->status != 1) class="pointer" onclick="redirect('{{ route('manage-complaints.show', $complaint->id) }}')" @endif>
                                                    <td>{{ "INGOT-". $complaint->user->application_id ?? '' }}</td>
                                                    <td>{{ $complaint->number ?? '-' }}</td>
                                                    <td>{{ $complaint->user->full_name ?? '-' }}</td>
                                                    <td>{{ $complaint->subject->subject ?? '-' }}</td>
                                                    <td>{{ $complaint->created_at ?? '-' }}</td>
                                                    <td>
                                                        @php $statuses = $complaint::$statuses; @endphp
                                                        <div
                                                            class="status badge @if (isset($statuses[$complaint->status]) && ($statuses[$complaint->status] == 'waiting_client_feedback' || $statuses[$complaint->status] == 'pending')) badge-outline-warning
                                                            @elseif(isset($statuses[$complaint->status]) && $statuses[$complaint->status] == 'under_review')
                                                                badge-outline-secondary
                                                            @elseif(isset($statuses[$complaint->status]) && $statuses[$complaint->status] == 'on_hold')
                                                                badge-outline-danger
                                                            @elseif(isset($statuses[$complaint->status]) && in_array($statuses[$complaint->status], ['closed', 'in_active']))
                                                                badge-outline-success
                                                            @elseif(isset($statuses[$complaint->status]) && $statuses[$complaint->status] == 're_opended')
                                                                badge-outline-secondary @endif">
                                                            {{ $statuses[$complaint->status] ? __('content.' . $statuses[$complaint->status]) : $complaint->status }}
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        @else
                                            <tr>
                                                <td colspan="6">{{ __('content.no_data_available') }}</td>
                                            </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
   
        @if (isset($orders) && ($user->can('view-manage_order') || $user->can('view-order')))
            <div class="col-12 col-xl-6 col-lg-6 col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">{{ __('content.latest_orders') }}</h4>
                        <div class="heading-elements">
                            <ul class="list-inline mb-0">
                                @can('view-manage_order')
                                    <li>
                                        <a class="btn btn-sm btn-dark pull-right" href="{{ route('manage-orders.index') }}">
                                            {{ __('content.pending_orders') }}
                                        </a>
                                    </li>
                                @endcan
                            </ul>
                        </div>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                            <div class="table-responsive min-height-200 mb-0">
                                <table class="table table-hover mb-0">
                                    <thead>
                                        <tr>
                                            <th>{{ __('content.app_id') }}</th>
                                            <th>{{ __('content.reference_id') }}</th>
                                            <th>{{ __('content.name') }}</th>
                                            <th>{{ __('content.order') }}</th>
                                            <th>{{ __('content.created_at') }}</th>
                                            <th>{{ __('content.status') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if (count($orders) > 0)
                                            @foreach ($orders as $order)
                                                <tr
                                                    @if (!$order->status) class="pointer" onclick="redirect('{{ route('manage-orders.show', $order->id) }}')" @endif>
                                                    <td>{{ "INGOT-". $order->application_id ?? '' }}</td>
                                                    <td>{{ $order->id }}</td>
                                                    <td>{{ $order->user->full_name ?? '-' }}</td>
                                                    <td>{{ $order->orderType->name ?? '-' }}</td>
                                                    <td>{{ $order->created_at ?? '' }}</td>
                                                    <td>
                                                        <div
                                                            class="status badge
                                                            @if ($order::$statuses[$order->status] == 'pending') badge-outline-warning
                                                            @elseif($order::$statuses[$order->status] == 'approved')
                                                                badge-outline-success
                                                            @elseif(in_array($order::$statuses[$order->status], ['rejected', 'canceled']))
                                                                badge-outline-danger @endif">
                                                            {{ __('content.' . $order::$statuses[$order->status]) }}
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        @else
                                            <tr>
                                                <td colspan="6">{{ __('content.no_data_available') }}</td>
                                            </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        @can('kpi-retention_report')
            <div class="col-12 col-xl-6 col-lg-6 col-md-12">
                @include('templates.crm.admin.dashboard.partials.retention_kpi')
            </div>
        @endcan

        @canany(['persian-retention-role' , 'view-persian_kpis'])
            <div class="col-12 col-xl-6 col-lg-6 col-md-12">
                @include('templates.crm.admin.dashboard.partials.kpis.retention-kpi')
            </div>
        @endcan

        @canany(['persian-acquisition-role', 'view-persian_kpis'])
            <div class="col-12 col-xl-6 col-lg-6 col-md-12">
                @include('templates.crm.admin.dashboard.partials.kpis.acquisition-kpi')
            </div>
        @endcan

        @canany(['daily-kpi-acquisition_report', 'monthly-kpi-acquisition_report'])
            @php $day_param_exist = \Request::exists('day') @endphp
            @php $month_param_exist = \Request::exists('acquisition-month') @endphp

            <div class="col-xl-6 col-lg-12">
                <div class="card">
                    <div class="card-header pb-0">
                        <h4 class="card-title mb-xl-0 mb-2">{{ __('content.acquisition_kpi') }}</h4>
                    </div>
                    <div class="card-content">
                        <div class="card-body tab-dark">
                            <ul class="nav nav-tabs nav-underline no-hover-bg nav-justified">
                                @can('daily-kpi-acquisition_report')
                                    <li class="nav-item">
                                        <a class="nav-link {{ $day_param_exist ? 'active' : ($month_param_exist ? '' : 'active') }}"
                                            id="daily-tab" data-toggle="tab" href="#dailyTab" aria-controls="dailyTab"
                                            aria-expanded="true">{{ __('content.daily') }}</a>
                                    </li>
                                @endcan
                                @can('monthly-kpi-acquisition_report')
                                    <li class="nav-item">
                                        <a class="nav-link {{ $month_param_exist ? 'active' : '' }}" id="monthly-tab"
                                            data-toggle="tab" href="#monthlyTab" aria-controls="monthlyTab"
                                            aria-expanded="false">{{ __('content.monthly') }}</a>
                                    </li>
                                @endcan
                            </ul>

                            <div class="tab-content pt-1">
                                @can('daily-kpi-acquisition_report')
                                    <div role="tabpanel"
                                        class="tab-pane {{ $day_param_exist ? 'active' : ($month_param_exist ? '' : 'active') }}"
                                        id="dailyTab" aria-labelledby="active-tab32" aria-expanded="true">
                                        @include('templates.crm.admin.dashboard.partials.acquisition_daily_kpi')
                                    </div>
                                @endcan

                                @can('monthly-kpi-acquisition_report')
                                    <div class="tab-pane {{ $month_param_exist ? 'active' : '' }} " id="monthlyTab"
                                        role="tabpanel" aria-labelledby="monthly-tab" aria-expanded="false">
                                        @include('templates.crm.admin.dashboard.partials.acquisition_monthly_kpi')
                                    </div>
                                @endcan
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endcanany

        @can('view-risk_hedging_kpi')
            <div class="col-xl-6 col-lg-12 col-md-12 col-12">
                @php $risk_kpi_date = request('risk_kpi_date') ? \Illuminate\Support\Carbon::parse(request('risk_kpi_date') ): now() @endphp
                <div class="card">
                    <div class="card-header pb-0">
                        <h4 class="card-title mb-xl-0 mb-2">{{ __('content.risk_kpi') }} / {{ __('content.hedging') }}</h4>
                        <div class="heading-elements md-pos">
                            <form class="form-horizontal" method="GET">
                                <div class="form-group row mb-0 d-inline-block">
                                    <div class="col-xl-12 col-lg-12 col-md-12 mb-1 mb-sm-0">
                                        <input type="date" class="form-control form-control-sm" name="risk_kpi_date" aria-describedby="day" value="<?= $risk_kpi_date->format('Y-m-d'); ?>">
                                    </div>
                                </div>
                                <div class="form-group row mb-0 d-inline-block" style="vertical-align: top;">
                                    <div class="col-xl-12 col-lg-12 col-md-12">
                                        <button name="submit" type="submit" value="1" class="btn btn-md btn-dark btn-loading btn-sm">
                                            <i class="la la-search"></i> {{ __('content.generate') }}
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    <div class="card-content">
                        <div class="card-body tab-dark">
                            <ul class="nav nav-tabs nav-underline no-hover-bg nav-justified">
                                <li class="nav-item">
                                    <a class="nav-link active"
                                        id="daily-risk-tab" data-toggle="tab" href="#dailyRiskTab" aria-controls="dailyRiskTab"
                                        aria-expanded="true">{{ __('content.daily') }}</a>
                                </li>

                                <li class="nav-item">
                                    <a class="nav-link" id="weekly-risk-tab"
                                        data-toggle="tab" href="#weeklyRiskTab" aria-controls="weeklyRiskTab"
                                        aria-expanded="false">{{ __('content.weekly') }}</a>
                                </li>

                                <li class="nav-item">
                                    <a class="nav-link" id="monthly-risk-tab"
                                        data-toggle="tab" href="#monthlyRiskTab" aria-controls="monthlyRiskTab"
                                        aria-expanded="false">{{ __('content.monthly') }}</a>
                                </li>
                            </ul>

                            <div class="tab-content pt-1">
                                <div role="tabpanel" class="tab-pane active"
                                        id="dailyRiskTab" aria-labelledby="active-tab32" aria-expanded="true">
                                    @include('templates.crm.admin.dashboard.partials.risk_daily_kpi')
                                </div>

                                <div class="tab-pane " id="weeklyRiskTab"
                                        role="tabpanel" aria-labelledby="weekly-tab" aria-expanded="false">
                                    @include('templates.crm.admin.dashboard.partials.risk_weekly_kpi')
                                </div>

                                <div class="tab-pane " id="monthlyRiskTab"
                                        role="tabpanel" aria-labelledby="monthly-risk-tab" aria-expanded="false">
                                    @include('templates.crm.admin.dashboard.partials.risk_monthly_kpi')
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endcan

        @can('view-risk_product_kpi')
            <div class="col-xl-6 col-lg-12 col-md-12 col-12">
                @php $risk_kpi_date = request('risk_kpi_date') ? \Illuminate\Support\Carbon::parse(request('risk_kpi_date') ): now() @endphp
                <div class="card">
                    <div class="card-header pb-0">
                        <h4 class="card-title mb-xl-0 mb-2">{{ __('content.risk_kpi') }} / {{ __('content.product_partnership') }}</h4>
                        <div class="heading-elements md-pos">
                            <form class="form-horizontal" method="GET">
                                <div class="form-group row mb-0 d-inline-block">
                                    <div class="col-xl-12 col-lg-12 col-md-12 mb-1 mb-sm-0">
                                        <input type="date" class="form-control form-control-sm" name="risk_kpi_date" aria-describedby="day" value="<?= $risk_kpi_date->format('Y-m-d'); ?>">
                                    </div>
                                </div>
                                <div class="form-group row mb-0 d-inline-block" style="vertical-align: top;">
                                    <div class="col-xl-12 col-lg-12 col-md-12">
                                        <button name="submit" type="submit" value="1" class="btn btn-md btn-dark btn-loading btn-sm">
                                            <i class="la la-search"></i> {{ __('content.generate') }}
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    <div class="card-content">
                        <div class="card-body tab-dark">
                            <ul class="nav nav-tabs nav-underline no-hover-bg nav-justified">
                                <li class="nav-item">
                                    <a class="nav-link active"
                                        id="daily-product-tab" data-toggle="tab" href="#dailyRiskTabProduct" aria-controls="dailyRiskTabProduct"
                                        aria-expanded="true">{{ __('content.daily') }}</a>
                                </li>

                                <li class="nav-item">
                                    <a class="nav-link" id="weekly-product-tab"
                                        data-toggle="tab" href="#weeklyRiskTabProduct" aria-controls="weeklyRiskTabProduct"
                                        aria-expanded="false">{{ __('content.weekly') }}</a>
                                </li>

                                <li class="nav-item">
                                    <a class="nav-link" id="monthly-product-tab"
                                        data-toggle="tab" href="#monthlyRiskTabProduct" aria-controls="monthlyRiskTabProduct"
                                        aria-expanded="false">{{ __('content.monthly') }}</a>
                                </li>
                            </ul>

                            <div class="tab-content pt-1">
                                <div role="tabpanel" class="tab-pane active"
                                        id="dailyRiskTabProduct" aria-labelledby="active-tab32" aria-expanded="true">
                                    @include('templates.crm.admin.dashboard.partials.risk_daily_kpi_product')
                                </div>
                                <div class="tab-pane " id="weeklyRiskTabProduct"
                                        role="tabpanel" aria-labelledby="weekly-tab" aria-expanded="false">
                                    @include('templates.crm.admin.dashboard.partials.risk_weekly_kpi_product')
                                </div>

                                <div class="tab-pane " id="monthlyRiskTabProduct"
                                        role="tabpanel" aria-labelledby="monthly-risk-tab" aria-expanded="false">
                                    @include('templates.crm.admin.dashboard.partials.risk_monthly_kpi_product')
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endcan

        @if (isset($expired_accounts) && $user->can('view-expired_account_report'))
            <div class="col-xl-6 col-lg-6 col-md-12 col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">{{ __('content.expired_accounts') }}</h4>
                        <div class="heading-elements">
                            <ul class="list-inline mb-0">
                                <li><a class="btn btn-sm btn-dark pull-right"
                                        href="{{ route('expired-account-reports.index') }}">{{ __('content.expired_accounts') }}</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                            <div class="table-responsive min-height-200 mb-0">
                                <table class="table table-hover mb-0">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>{{ __('content.user_name') }}</th>
                                            <th>{{ __('content.expired_at') }}</th>
                                            <th>{{ __('content.created_at') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if (count($expired_accounts) > 0)
                                            @php $counter=1; @endphp
                                            @foreach ($expired_accounts as $account)
                                                <tr>
                                                    <td>{{ $loop->index + 1 }}</td>
                                                    <td>
                                                        <a class="border-dashed" target="_blank"
                                                            href="{{ route('manage-applications.show', $account->application_id) }}">
                                                            {{ $account->getUserHolderName() }}
                                                        </a>
                                                    </td>
                                                    <td>
                                                        {{ $account->userExtra->expiry_date }}
                                                    </td>
                                                    <td>{{ $account->created_at }}</td>
                                                </tr>
                                            @endforeach
                                        @else
                                            <tr>
                                                <td colspan="4">{{ __('content.no') }}
                                                    {{ __('content.expired_accounts') }}</td>
                                            </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>

@endsection
