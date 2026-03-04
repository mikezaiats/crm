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
                <form class="form-horizontal" action="{{ route('transactions.index') }}" method="GET">
                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->application_id ?? '' }}" name="application_id"
                                placeholder="{{ __('content.app_id') }}" class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" name="transaction_id" value="{{ $request->get('transaction_id') ?? '' }}"
                                class="form-control" placeholder="{{ __('content.transaction_id') }}" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" name="reference_id" value="{{ $request->get('reference_id') ?? '' }}"
                                class="form-control" placeholder="{{ __('content.reference_id') }}" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('name') ?? '' }}" name="name"
                                placeholder="{{ __('content.user_name') }}" class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('email') ?? '' }}" name="email"
                                placeholder="{{ __('content.email') }}" class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('executed_by') ?? '' }}" name="executed_by"
                                placeholder="{{ __('content.executed_by') }}" class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('mt_sender') ?? '' }}" name="mt_sender"
                                placeholder="{{ __('content.mt_sender') }}" class="form-control" />
                        </div>
                        
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('mt_receiver') ?? '' }}" name="mt_receiver"
                                placeholder="{{ __('content.mt_receiver') }}" class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="country[]" class="form-control selectpicker" data-live-search="true"
                                data-live-search-placeholder="{{ __('content.country') }}"
                                title="{{ __('content.country') }}" multiple data-actions-box="true">
                                @foreach ($countries as $country_id => $country_name)
                                    <option @if ($request->country && in_array($country_id, $request->country)) selected @endif value="{{ $country_id }}"
                                        @if ($request->country == $country_id) selected @endif>{{ $country_name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="gt_amount">{{ __('content.great_than') }}</span>
                                </div>
                                <input type="text" class="form-control" name="gt_amount"
                                    placeholder="{{ __('content.amount') }}" value="{{ $request->gt_amount ?? '' }}">
                            </div>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="lt_amount">{{ __('content.less_than') }}</span>
                                </div>
                                <input type="text" class="form-control" name="lt_amount"
                                    placeholder="{{ __('content.amount') }}" value="{{ $request->lt_amount ?? '' }}">
                            </div>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('req_currency') ?? '' }}" name="req_currency"
                                placeholder="{{ __('content.req_currency') }}" class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('rec_currency') ?? '' }}" name="rec_currency"
                                placeholder="{{ __('content.rec_currency') }}" class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="group[]" class="form-control selectpicker" data-live-search="true"
                                data-live-search-placeholder="{{ __('content.group') }}" title="{{ __('content.group') }}"
                                multiple data-actions-box="true">
                                @foreach ($mt_groups as $g_key => $g_name)
                                    <option @if ($request->group && in_array($g_key, $request->group)) selected @endif value="{{ $g_key }}"
                                        @if ($request->get('group') == $g_key) selected @endif>{{ $g_name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="entity" class="form-control selectpicker" data-live-search="true"
                                data-live-search-placeholder="{{ __('content.entity') }}">
                                <option value="">{{ __('content.entity') }}</option>
                                @foreach ($entities as $key => $entity)
                                    <option value="{{ $key }}" @if ($request->get('entity') != '' && $request->get('entity') == $key) selected @endif>
                                        {{ $entity }}</option>
                                @endforeach
                            </select>
                        </div>

                        @can('view-mt_group_allocation')
                            <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                                <select name="allocation" class="form-control selectpicker" data-live-search="true"
                                    data-live-search-placeholder="{{ __('content.mt_group_allocation') }}"
                                    title="{{ __('content.mt_group_allocation') }}">
                                    <option value=''>{{ __('content.mt_group_allocation') }}</option>
                                    @foreach ($allocation_names as $all_key => $all_name)
                                        <option @if ($all_key == $request->get('allocation')) selected @endif value="{{ $all_key }}">
                                            {{ $all_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        @endcan

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="account_manager[]" class="form-control selectpicker" data-live-search="true"
                                data-live-search-placeholder="{{ __('content.account_manager') }}"
                                title="{{ __('content.account_manager') }}" multiple data-actions-box="true">
                                <option value=''>{{ __('content.account_manager') }}</option>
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

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="type" class="form-control selectpicker" data-live-search="true"
                                data-live-search-placeholder="{{ __('content.type') }}"
                                title="{{ __('content.type') }}">
                                <option value=''>{{ __('content.type') }}</option>
                                @foreach ($transaction_types as $t_key => $t_type)
                                    <option value="{{ $t_key }}" @if ($request->get('type') == $t_key) selected @endif>
                                        {{ $t_type }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->referral ?? '' }}" name="referral"
                                placeholder="{{ __('content.referral_name') }}" class="form-control" />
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
                            <select name="payment_gateway" class="form-control selectpicker" data-live-search="true"
                                data-live-search-placeholder="{{ __('content.payment_gateway') }}"
                                title="{{ __('content.payment_gateway') }}">
                                <option value=''>{{ __('content.payment_gateway') }}</option>
                                @foreach ($payment_gateways as $g_id => $g_name)
                                    <option value="{{ $g_id }}"
                                        @if ($request->get('payment_gateway') != '' && $request->get('payment_gateway') == $g_id) selected @endif>
                                        {{ $g_name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="bank" class="form-control selectpicker" data-live-search="true"
                                data-live-search-placeholder="{{ __('content.Banks_agencies') }}">
                                <option value="">{{ __('content.Banks_agencies') }}</option>
                                @foreach ($banks as $bank)
                                    <option value="{{ $bank->id }}"
                                        @if ($request->get('bank') == $bank->id) selected @endif>
                                        {{ $bank->beneficiary_bank }} ({{ $bank->currency_code }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="from_date">{{ __('content.created_from') }}</span>
                                </div>
                                <input type="date" class="form-control" name="from_date" aria-describedby="from_date"
                                    value="{{ $request->from_date ?? '' }}">
                            </div>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="to_date">{{ __('content.created_to') }}</span>
                                </div>
                                <input type="date" class="form-control" name="to_date" aria-describedby="to_date"
                                    value="{{ $request->to_date ?? '' }}">
                            </div>
                        </div>

                        <div class="col-xl-3 col-lg-6 col-md-6 mb-1">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"
                                        id="executed_from_date">{{ __('content.executed_from_date') }}</span>
                                </div>
                                <input type="date" class="form-control" name="executed_from_date"
                                    aria-describedby="executed_from_date"
                                    value="{{ $request->executed_from_date ?? '' }}">
                            </div>
                        </div>

                        <div class="col-xl-3 col-lg-6 col-md-6 mb-1">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"
                                        id="executed_to_date">{{ __('content.executed_to_date') }}</span>
                                </div>
                                <input type="date" class="form-control" name="executed_to_date"
                                    aria-describedby="executed_to_date" value="{{ $request->executed_to_date ?? '' }}">
                            </div>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="exchange" class="form-control selectpicker" data-live-search="true"
                                data-live-search-placeholder="{{ __('content.exchange_agencies') }}">
                                <option value="">{{ __('content.exchange_agencies') }}</option>
                                @foreach ($exchanges as $exchange)
                                    <option value="{{ $exchange->id }}"
                                        @if ($request->get('exchange') == $exchange->id) selected @endif>
                                        {{ $exchange->beneficiary_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="department" id="department" class="form-control selectpicker"
                                title="{{ __('content.department') }}" data-live-search="true"
                                data-live-search-placeholder="{{ __('content.department') }}">
                                <option value="">{{ __('content.department') }}</option>
                                @foreach ($departments as $key => $department)
                                    <option value="{{ $key }}"
                                        @if ($request->get('department') == $key) selected @endif>{{ $department }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="sort" class="form-control selectpicker" data-live-search="true"
                                data-live-search-placeholder="{{ __('content.sort') }}"
                                title="{{ __('content.sort') }}">
                                <option value=''>{{ __('content.sort') }}</option>
                                <option value="username" @if ($request->get('sort') == 'username') selected @endif>
                                    {{ __('content.username') }}</option>
                                <option value="created_at" @if ($request->get('sort') == 'created_at') selected @endif>
                                    {{ __('content.created_at') }}</option>
                                <option value="updated_at" @if ($request->get('sort') == 'updated_at') selected @endif>
                                    {{ __('content.updated_at') }}</option>
                            </select>
                        </div>

                        <div class="col-xl-3 col-lg-3 col-md-12 mb-1">
                            <select name="color" class="form-control selectpicker" data-live-search="true"
                                data-live-search-placeholder="{{ __('content.flag_type') }} ({{ __('content.color') }})"
                                title="{{ __('content.flag_type') }} ({{ __('content.color') }})">
                                <option value="">{{ __('content.flag_type') }} ({{ __('content.color') }})
                                </option>
                                @foreach ($flag_type_colors as $key => $color)
                                    <option @if (!is_null($request->color) && $request->color == $key) selected @endif
                                        value="{{ $key }}">{{ __("content.$color") }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('flag_text') ?? '' }}" name="flag_text"
                                placeholder="{{ __('content.flag_type') }} ({{ __('content.content') }})"
                                class="form-control" />
                        </div>
                    </div>

                  <div class="form-group row mb-0">
                        <div class="col-xl-4 col-lg-6 col-md-12 mb-1">
                            @can('export-transaction')
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" value="1" id="include_comments" name="include_comments" class="custom-control-input" @if($request->include_comments) checked @endif>
                                    <label for="include_comments" class="custom-control-label text-capitalize">{{ __('content.include_comments_in_export') }}</label>
                                </div>
                            @endcan

                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" value="1" id="retrieved_after_execution" name="retrieved_after_execution" class="custom-control-input" @if($request->retrieved_after_execution) checked @endif>
                                <label for="retrieved_after_execution" class="custom-control-label text-capitalize">{{ __('content.retrieved_after_execution') }}</label>
                            </div>

                            @can('view-comment')
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" value="1" id="no_internal_comments" name="no_internal_comments" class="custom-control-input" @if($request->no_internal_comments) checked @endif>
                                    <label for="no_internal_comments" class="custom-control-label text-capitalize">{{ __('content.no_internal_comments') }}</label>
                                </div>
                            @endcan
                        </div>
                    </div>

                    <div class="form-group row mb-0">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                <i class="la la-search"></i> {{ __('content.search') }}
                            </button>
                            <a class="btn btn-outline-danger btn-loading" href="{{ route('transactions.index') }}">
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
            <h4 class="card-title">{{ __('content.transactions_history') }}</h4>
            <div class="heading-elements">
                @can('view-temporary_fund')
                    <a class="btn btn-secondary text-white" href="{{ route('temporary-funds.index') }}">
                        <i class="las la-funnel-dollar"></i> 
                        <span class="d-lg-inline-block d-none">{{ __('content.temporary_funds_list') }}</span>
                    </a>
                @endcan

                <a class="btn btn-dark text-white" href="{{ route('transactions.internal-transfers') }}">
                    <i class="la la-exchange"></i> 
                    <span class="d-lg-inline-block d-none">{{ __('content.internal_transfer_history') }}</span>
                </a>

                @can('export-transaction')
                    <a class="btn btn-warning text-white @if (count($transactions) == '0') disabled @endif"
                        data-title="tooltip" data-original-title="{{ __('content.export_limit_note') }}"
                        href="{{ route('transactions.export') }}{{ $request ? '?' . http_build_query($request->query()) : '' }}">
                        <i class="la la-download"></i> <span class="d-lg-inline-block d-none">{{ __('content.export') }}</span>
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
                                <th>{{ __('content.user_name') }}</th>
                                <th>{{ __('content.application_type') }}</th>
                                <th>{{ __('content.country') }}</th>
                                <th>{{ __('content.entity') }}</th>
                                <th>{{ __('content.transaction') }}</th>
                                <th>{{ __('content.amount') }}</th>
                                <th>{{ __('content.mt_sender') }}</th>
                                <th>{{ __('content.mt_receiver') }}</th>
                                <th>{{ __('content.payment_type') }}</th>
                                <th>{{ __('content.account_manager') }}</th>
                                <th>{{ __('content.transfer_to') }}</th>
                                @can('view-flag_type')
                                    <th>{{ __('content.flag_type') }}</th>
                                @endcan
                                <th>
                                    {{ __('content.proceed_by') }}
                                    <i data-title="tooltip" data-placement="top"
                                        data-original-title="{{ __('content.proceed_by_note') }}"
                                        class="la la-question-circle text-info"></i>
                                </th>
                                <th>
                                    {{ __('content.executed_by') }}
                                    <i data-title="tooltip" data-placement="top"
                                        data-original-title="{{ __('content.executed_by_note') }}"
                                        class="la la-question-circle text-info"></i>
                                </th>
                                <th>{{ __('content.executed_at') }}</th>
                                @can('is-payment')
                                    <th>{{ __('content.payment_execution_time') }}</th>
                                    <th>{{ __('content.senior_execution_time') }}</th>
                                    <th>{{ __('content.junior_execution_time') }}</th>
                                    <th>{{ __('content.hedging_execution_time') }}</th>
                                @endcan
                                <th>{{ __('content.created_at') }}</th>
                                <th>{{ __('content.updated_at') }}</th>
                                <th>{{ __('content.execution_time') }}</th>
                                <th>{{ __('content.ip_address') }}</th>
                                <th>{{ __('content.status') }}</th>
                                <th>{{ __('content.action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (count($transactions) > 0)
                                @php $counter = ($transactions->currentpage()-1) * $transactions->perpage() + 1; @endphp
                                @foreach ($transactions as $transaction)
                                    <tr @if ($transaction->hidden) class="bg-secondary" @endif>
                                        <td>{{ $counter++ }}</td>
                                        <td>{{ $transaction->application->appIdentifierId() }}</td>
                                        <td>
                                            <a href="{{ route('transactions.show', $transaction->id) }}" target="_blank" class="border-dashed">
                                                {{ $transaction->id }}
                                            </a>
                                        </td>
                                        <td>
                                            @can('view-manage_application')
                                                <a target="_blank" class="border-dashed"
                                                    href="{{ route('manage-applications.show', $transaction->application_id) }}">
                                            @endcan
                                                {{ $transaction->user->getUserHolderName() }}
                                            @can('view-manage_application')
                                                </a>
                                            @endcan
                                        </td>
                                        <td>{{ $transaction->user?->application?->appType?->display_name ?? '-' }}</td>
                                        <td>{{ $transaction->user->country->name ?? '-' }} </td>
                                        <td>
                                            <div class="status badge badge-light-{{ $transaction->application->affiliateWebsite?->getBadgeClass() ?? 'primary' }}">
                                                {{ $transaction->application->getRegulatedEntity() ?? '-' }}
                                            </div>
                                        </td>
                                        <td>{{ $transaction->transactionType->name ?? '-' }}</td>
                                        <td>
                                            @if ($transaction->rec_amount && $transaction->rec_currency)
                                                {{ round($transaction->rec_amount, 3) }}
                                                {{ $transaction->recCurrency?->code ?? '' }}
                                            @else
                                                {{ round($transaction->req_amount, 3) }}
                                                {{ $transaction->reqCurrency?->code ?? '' }}
                                            @endif
                                        </td>
                                        <td>{{ $transaction->trashedSenderMtAccount->login ?? '-' }}</td>
                                        <td>{{ $transaction->trashedRecMtAccount->login ?? '-' }}</td>
                                        <td>{{ $transaction->source ? $transaction->paymentGateway->name : '-' }}</td>
                                        <td>{{ $transaction->accountManager->mainUser->full_name ?? __('content.not_assigned') }}</td></td>
                                        <td>{{ $transaction->role->display_name ?? '-' }}</td>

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
                                        <td>{{ ($transaction->proceedBy ? $transaction->proceedBy->first_name . ' ' . $transaction->proceedBy->last_name : null) ?? '-' }}</td>
                                        <td>{{ ($transaction->executedBy ? $transaction->executedBy->first_name . ' ' . $transaction->executedBy->last_name : null) ?? '-' }}</td>
                                        <td>{{ $transaction->executed_at ? $transaction->executed_at : '-' }}</td>
                                        @can('is-payment')
                                            <td>{{ $transaction->paymentTimeFrame() ?? trans('content.not_assigned_to_payment') }}</td>
                                            <td>{{ $transaction_KPIs[$transaction->id]['sr-payment-analyst'] ?? '-' }}</td>
                                            <td>{{ $transaction_KPIs[$transaction->id]['jr-payment-analyst'] ?? '-' }}</td>
                                            <td>{{ $transaction_KPIs[$transaction->id]['hedging'] ?? '-' }}</td>
                                        @endcan
                                        <td>{{ $transaction->created_at?->format('Y-m-d H:i A') ?? '-' }}</td>
                                        <td>{{ $transaction->updated_at?->format('Y-m-d H:i A') ?? '-' }}</td>
                                        <td>
                                            @if (!in_array($transaction::$statuses[$transaction->status], ['pending']))
                                                {{ $transaction->getExecutionTime() }}
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td>{{ $transaction->ip_address ?? '-' }}</td>
                                        <td>
                                            <div
                                                class="status badge
                                                @if ($transaction::$statuses[$transaction->status] == 'pending')
                                                    badge-outline-warning
                                                @elseif($transaction::$statuses[$transaction->status] == 'approved')
                                                    badge-outline-success
                                                @elseif($transaction::$statuses[$transaction->status] == 'rejected')
                                                    badge-outline-danger
                                                @elseif($transaction::$statuses[$transaction->status] == 'canceled')
                                                    badge-outline-secondary
                                                @elseif($transaction::$statuses[$transaction->status] == 'processing')
                                                    badge-outline-dark
                                                @endif">
                                                {{ __('content.' . $transaction::$statuses[$transaction->status]) }}
                                                @if (!empty($transaction->comment))
                                                    <i class="las la-question" data-title="tooltip" data-placement="top" title="{{ rip_tags($transaction->comment) }}"></i>
                                                @endif
                                            </div>
                                        </td>
                                        <td>
                                            <div class="dropdown">
                                                <a id="ActionNav" data-boundary="window" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                    <i class="la la-ellipsis-v la-2x align-middle"></i>
                                                </a>
                                                <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                    <a class="dropdown-item"
                                                        href="{{ route('transactions.show', $transaction->id) }}">
                                                        {{ __('content.show') }}
                                                    </a>

                                                    @can('toggle-visibility-transaction')
                                                        <a class="confirmation_dialog dropdown-item"
                                                            data-url="{{ route('transactions.toggle-visibility', $transaction->id) }}"
                                                            data-method="POST">
                                                            @if ($transaction->hidden)
                                                                {{ __('content.show_to_clients') }}
                                                            @else
                                                                {{ __('content.hide_from_clients') }}
                                                            @endif
                                                        </a>
                                                    @endcan

                                                    @can('delete-transaction')
                                                        <a class="confirmation_dialog dropdown-item"
                                                            data-url="{{ route('transactions.destroy', $transaction->id) }}"
                                                            data-method="DELETE">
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
                                    <td colspan="@can('is-payment') 24 @else 23 @endif">{{ __('content.no_data_available') }}</td>
                                </tr>
                            @endif
                            </tbody>
                        </table>
                        @include('templates.pub.paginator', ['model' => $transactions])
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
