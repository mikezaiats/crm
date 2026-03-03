@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <a data-action="collapse">
            <div class="card-header">
                <h4 class="card-title">{{ __('content.search_filter') }}</h4>
                <div class="heading-elements">
                    <ul class="list-inline mb-0">
                        <li><i class="la la-plus"></i></li>
                    </ul>
                </div>
            </div>
        </a>
        <div class="card-content card-filters collapse {{ collapsed_filter() }}">
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('manage-transactions.index') }}" method="GET">
                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('reference_id') ?? '' }}" name="reference_id"
                                   placeholder="{{ __('content.reference_id') }}" class="form-control"/>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('application_id') ?? '' }}" name="application_id"
                                   placeholder="{{ __('content.app_id') }}" class="form-control"/>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="type" class="form-control selectpicker"
                                    data-live-search="true" data-live-search-placeholder="{{ __('content.transaction_type') }}"
                                    title="{{ __('content.transaction_type') }}">
                                <option value="">{{ __('content.transaction_type') }}</option>
                                @foreach ($types_strings as $id => $name)
                                    <option @if ($id == $request->get('type')) selected="selected" @endif
                                    value="{{ $id }}">{{ $name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('name') ?? '' }}" name="name"
                                   placeholder="{{ __('content.user_name') }}" class="form-control"/>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('email') ?? '' }}" name="email"
                                   placeholder="{{ __('content.email') }}" class="form-control"/>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('mt_account') ?? '' }}" name="mt_account"
                                   placeholder="{{ __('content.mt_login') }}" class="form-control"/>
                        </div>

                        @if (count($regulation_entities) > 0)
                            <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                                <select name="regulation_entity" id="regulation_entity"
                                        class="form-control selectpicker"
                                        title="{{ __('content.regulation_entity') }}"
                                        data-live-search="true" data-live-search-placeholder="{{ __('content.regulation_entity') }}">
                                    <option value="">{{ __('content.regulation_entity') }}</option>
                                    @foreach ($regulation_entities as $e_key => $e_name)
                                        <option value="{{ $e_key }}"
                                                @if ($request->get('regulation_entity') == $e_key) selected @endif>{{ $e_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        @endif

                        @if (count($account_manager) > 0)
                            <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                                <select name="account_manager[]" class="form-control selectpicker"
                                        data-live-search="true" data-live-search-placeholder="{{ __('content.account_manager') }}"
                                        title="{{ __('content.account_manager') }}" multiple data-actions-box="true">
                                    @foreach ($account_manager as $manager)
                                        <option value="{{ $manager->id }}" @if ($request->account_manager && in_array($manager->id, (array) $request->account_manager)) selected @endif>
                                            @foreach ($manager->user as $user)
                                                {{ $loop->first ? '' : ', ' }}
                                                {{ $user->first_name }} {{ $user->last_name ?? '' }}
                                            @endforeach
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        @endif

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="department" id="department" class="form-control selectpicker"
                                    title="{{ __('content.department') }}"
                                    data-live-search="true" data-live-search-placeholder="{{ __('content.department') }}">
                                <option value="">{{ __('content.department') }}</option>
                                @foreach ($departments as $key => $department)
                                    <option value="{{ $key }}"
                                            @if ($request->get('department') == $key) selected @endif>{{ $department }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="payment_gateway" id="payment_gateway" class="form-control selectpicker"
                                    title="{{ __('content.payment_gateway') }}"
                                    data-live-search="true" data-live-search-placeholder="{{ __('content.payment_gateway') }}">
                                <option value="">{{ __('content.payment_gateway') }}</option>
                                @foreach ($payment_gateways as $gateway_id => $gateway_name)
                                    <option value="{{ $gateway_id }}"
                                            @if ($request->get('payment_gateway') == $gateway_id) selected @endif>
                                        {{ $gateway_name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="status" class="form-control selectpicker" data-live-search="true"
                                data-live-search-placeholder="{{ __('content.status') }}"
                                title="{{ __('content.status') }}">
                                <option value=''>{{ __('content.status') }}</option>
                                @foreach ($statuses as $key => $status)
                                    <option value="{{ $key }}"
                                        @if ($request->get('status') != '' && $request->get('status') == $key) selected @endif>
                                        {{ $status }}</option>
                                @endforeach
                            </select>
                        </div>


                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="sort_by" id="sort_by" class="form-control selectpicker"
                                    title="{{ __('content.sort_by') }}"
                                    data-live-search="true" data-live-search-placeholder="{{ __('content.sort_by') }}">
                                <option value="">{{ __('content.sort_by') }}</option>
                                <option @if ($request->sort_by == "entity") selected @endif value="entity">{{ __('content.entity') }}</option>
                                <option @if ($request->sort_by == "payment_method") selected @endif value="payment_method">{{ __('content.payment_type') }}</option>
                                <option @if ($request->sort_by == "created_at") selected @endif value="created_at">{{ __('content.created_at') }}</option>
                            </select>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="created_at_from">{{ __('content.from') }}</span>
                                </div>
                                <input type="date" class="form-control" name="created_at_from"
                                       aria-describedby="created_at_from" value="{{ $request->created_at_from ?? '' }}">
                            </div>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="created_at_to">{{ __('content.to') }}</span>
                                </div>
                                <input type="date" class="form-control" name="created_at_to"
                                       aria-describedby="created_at_to" value="{{ $request->created_at_to ?? '' }}">
                            </div>
                        </div>

                        <div class="col-xl-3 col-lg-3 col-md-12 mb-1">
                            <select name="color" class="form-control selectpicker"
                                data-live-search="true" data-live-search-placeholder="{{ __('content.flag_type') }} ({{ __('content.color') }})"
                                title="{{ __('content.flag_type') }} ({{ __('content.color') }})">
                                <option value="">{{ __('content.flag_type') }} ({{ __('content.color') }})</option>
                                @foreach($flag_type_colors as $key => $color)
                                    <option @if (!is_null($request->color) && $request->color == $key) selected @endif value="{{$key}}" >{{__("content.$color")}}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('flag_text') ?? '' }}" name="flag_text"
                                placeholder="{{ __('content.flag_type') }} ({{ __('content.content') }})" class="form-control" />
                        </div>
                    </div>

                    <div class="form-group row mb-0">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                <i class="la la-search"></i> {{ __('content.search') }}
                            </button>
                            <a class="btn btn-outline-danger btn-loading"
                               href="{{ route('manage-transactions.index') }}">
                                <i class="la la-reply"></i> {{ __('content.reset') }}
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{ __('content.pending_transactions') }}</h4>
            <div class="heading-elements">
                @can('export-manage_transaction')
                    <a class="btn btn-warning text-white @if (count($transactions) == '0') disabled @endif"
                        data-title="tooltip" data-original-title="{{ __('content.export_limit_note') }}"
                        href="{{ route('manage-transactions.export') }}{{ $request ? '?' . http_build_query($request->query()) : '' }}">
                        <i class="la la-download"></i>
                        <span class="d-lg-inline-block d-none">{{ __('content.export') }}</span>
                    </a>
                @endcan

                @can('view-transaction')
                    <a class="btn btn-dark" href="{{ route('transactions.index') }}">
                        <i class="la la-history"></i> <span
                            class="d-lg-inline-block d-none">{{ __('content.transactions_history') }}</span>
                    </a>
                @endcan

                @can('create-manage_transaction')
                    <a class="btn btn-success text-white" href="{{ route('manage-transactions.create') }}">
                        <i class="la la-plus"></i> <span
                            class="d-lg-inline-block d-none">{{ __('content.create') }}</span>
                    </a>
                @endcan
            </div>
        </div>
        <div class="card-content">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                        <tr>
                            <th>#</th>
                            <th>{{ __('content.app_id') }}</th>
                            <th>{{ __('content.reference_id') }}</th>
                            <th>{{ __('content.payment_type') }}</th>
                            <th>{{ __('content.requested') }}</th>
                            <th>{{ __('content.transaction_type') }}</th>
                            <th>{{ __('content.name') }}</th>
                            <th>{{ __('content.country') }}</th>
                            <th>{{ __('content.entity') }}</th>
                            @can('view-flag_type')
                                <th>{{ __('content.flag_type') }}</th>
                            @endcan
                            <th>{{ __('content.risk_level') }}</th>
                            <th>{{ __('content.account_manager') }}</th>
                            <th>{{ __('content.transfer_to') }}</th>
                            <th>{{ __('content.last_view') }}</th>
                            <th>{{ __('content.timeframe') }}</th>
                            <th>{{ __('content.created_at') }}</th>
                            <th>{{ __('content.status') }}</th>
                            <th>{{ __('content.action') }}</th>
                        </tr>
                        </thead>
                        <tbody id="transactions-table-body">
                        @if (count($transactions) > 0)
                            @php $counter = ($transactions->currentpage()-1) * $transactions->perpage() + 1; @endphp

                            @foreach ($transactions as $transaction)
                                <tr id="{{$transaction->id}}">
                                    <td>{{ $counter++ }}</td>
                                    <td>{{ $transaction->application->appIdentifierId() }}</td>
                                    <td>
                                        <a href="{{ route('manage-transactions.show', $transaction->id) }}" target="_blank" class="border-dashed">
                                            {{ $transaction->id }}
                                        </a>
                                    </td>
                                    <td>{{ $transaction->paymentGateway->name ?? '-' }}</td>
                                    <td>{{ round($transaction->req_amount, 3) }} {{ $transaction->reqCurrency?->code ?? '' }}</td>
                                    <td>{{ $transaction->transactionType->name ?? '' }}</td>
                                    <td>
                                        @can('view-manage_application')
                                            <a target="_blank" class="border-dashed" href="{{ route('manage-applications.show', $transaction->application_id) }}">
                                        @endcan
                                            {{ $transaction?->user?->getUserHolderName() }}
                                        @can('view-manage_application')
                                            </a>
                                        @endcan
                                    </td>
                                    <td>{{ $transaction?->user?->getUserCountry() }}</td>
                                    <td>
                                        <div class="status badge badge-light-{{ $transaction->application->affiliateWebsite?->getBadgeClass() ?? 'primary' }}">
                                            {{ $transaction->application->getRegulatedEntity() ?? '-' }}
                                        </div>
                                    </td>
                                    @can('view-flag_type')
                                        <td class="max-line-250">
                                            @php
                                                $flags = [];
                                                if ($transaction->application->lastFlagType){
                                                    $flags[] = [
                                                        'title' => $transaction->application->lastFlagType->title,
                                                        'comment' => $transaction->application->lastFlagType->comment,
                                                        'color' => $transaction->application->lastFlagType->getBadgeClass(),
                                                        'admin_user_id' => $transaction->application->lastFlagType->commenter->full_name ?? __('content.system'),
                                                    ];
                                                }

                                                if ($transaction->lastFlagType){
                                                    $flags[] = [
                                                        'title' => $transaction->lastFlagType->title,
                                                        'comment' => $transaction->lastFlagType->comment,
                                                        'color' => $transaction->lastFlagType->getBadgeClass(),
                                                        'admin_user_id' => $transaction->lastFlagType->commenter->full_name ?? __('content.system'),
                                                    ];
                                                }
                                            @endphp

                                            @if (count($flags))
                                                <ul class="mb-0 list-unstyled flag-list">
                                                    @foreach ($flags as $flag)
                                                        <li class="d-flex">
                                                            <span>
                                                                <i class="{{ $flag['color'] }} flag-point mr-05" data-title="tooltip" data-placement="top" title="{{ $flag['comment'] }}"></i>
                                                            </span>
                                                            <span>
                                                                {{ $flag['title'] }}
                                                                @if (!blank($flag['admin_user_id']))
                                                                    <span class="d-block text-secondary small">{{ __('content.by') }}: {{ $flag['admin_user_id'] }}</span>
                                                                @endif
                                                            </span>
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            @endif
                                        </td>
                                    @endcan
                                    <td>
                                        @php $risk_level = $transaction->user?->country?->getRiskStatus($transaction->application->affiliate_website_id); @endphp
                                        @if ($risk_level)
                                            <div class="status badge {{ $transaction->user?->country?->getRiskStatusBadge($transaction->application->affiliate_website_id)}}">
                                                {{  $risk_level }}
                                            </div>
                                        @else
                                            <div class="status badge badge-outline-secondary">
                                                {{ __('content.not_set') }}
                                            </div>
                                        @endif
                                    </td>
                                    <td>{{ $transaction->accountManager?->mainUser?->full_name ?? __('content.not_assigned') }}</td>
                                    <td>{{ $transaction->role->display_name ?? '-' }}</td>
                                    <td>{{ $transaction->lastViewer ? $transaction?->lastViewer?->user?->getUserHolderName() . ' (' . $transaction->lastViewer->created_at->diffForHumans() . ')' : __('content.not_viewed_yet') }} </td>
                                    @if(auth()->user()?->can('view-risk-timeframe'))
                                        <td>
                                            <div class="status badge badge-outline-secondary">
                                                {{ $transaction->riskTimeFrame() ?? trans('content.not_assigned_to_risk') }}
                                            </div>
                                        </td>
                                    @elseif(auth()->user()?->can('view-payment-timeframe'))
                                        <td>
                                            <div class="status badge badge-outline-secondary">
                                                {{ $transaction->paymentTimeFrame() ?? trans('content.not_assigned_to_payment') }}
                                            </div>
                                        </td>
                                    @else
                                        <td>
                                            <div class="status badge badge-outline-secondary">
                                                {{ $transaction->created_at->diffForHumans() ?? '-' }}
                                            </div>
                                        </td>
                                    @endif
                                    <td>{{ $transaction->created_at ?? '-' }}</td>
                                    <td>
                                        <div class="status badge {{ $transaction->getBadgeClass() }}">
                                            {{ $transaction->getStringStatus() }}
                                            @if (!empty($transaction->comment))
                                                <i class="las la-question" data-title="tooltip" data-placement="top" title="{{ rip_tags($transaction->comment) }}"></i>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        <div class="dropdown">
                                            <a id="ActionNav" data-boundary="window" data-toggle="dropdown"
                                               aria-haspopup="true" aria-expanded="true">
                                                <i class="la la-ellipsis-v la-2x align-middle"></i>
                                            </a>
                                            <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                <a class="dropdown-item"
                                                    href="{{ route('manage-transactions.show', $transaction->id) }}">
                                                    {{ __('content.show') }}
                                                </a>
                                                @can('delete-manage_transaction')
                                                    <a class="dropdown-item confirmation_dialog"
                                                        data-url="{{ route('manage-transactions.destroy', $transaction->id) }}"
                                                        data-method="DELETE" data-placement="top">
                                                            {{ __('content.delete') }}
                                                    </a>
                                                @endcan
                                            </span>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                @php
                                    $rows = 17;
                                    if (auth()->user()?->can('view-flag_type')){
                                        $rows++;
                                    }
                                @endphp
                                <td colspan="{{ $rows }}">{{ __('content.no_data_available') }}</td>
                            </tr>
                        @endif
                        </tbody>
                    </table>
                    @include('templates.pub.paginator', ['model' => $transactions])
                </div>
            </div>
        </div>
    </div>

@endsection