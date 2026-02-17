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
                <form class="form-horizontal" action="{{ route('app-relation-reports.index') }}" method="GET">
                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->application_id ?? '' }}" name="application_id" placeholder="{{ __('content.app_id') }}" class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->name ?? '' }}" name="name" placeholder="{{ __('content.name') }}" class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->email ?? '' }}" name="email" placeholder="{{ __('content.email') }}" class="form-control" />
                        </div>

                        @if (count($regulation_entities) > 0)
                            <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                                <select name="regulation_entity" id="regulation_entity" class="form-control selectpicker"
                                    title="{{ __('content.regulation_entity') }}"
                                    data-live-search="true" data-live-search-placeholder="{{ __('content.regulation_entity') }}">
                                    <option value="">{{ __('content.regulation_entity') }}</option>
                                    @foreach ($regulation_entities as $e_key => $e_name)
                                        <option value="{{ $e_key }}"
                                            @if ($request->get('regulation_entity') == $e_key) selected @endif>{{ $e_name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        @endif

                        @if (count($closers))
                            <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                                <select name="closer[]" class="form-control selectpicker"
                                    data-live-search="true" data-live-search-placeholder="{{ __('content.acquisition_manager') }}"
                                    title="{{ __('content.acquisition_manager') }}" multiple data-actions-box="true">
                                    @foreach ($closers as $app_id => $name)
                                        <option value="{{ $app_id}}"
                                            @if ($request->closer && in_array($app_id, $request->closer)) selected @endif>{{$name}}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        @endif

                        @if (count($followers))
                            <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                                <select name="follower[]" class="form-control selectpicker"
                                    data-live-search="true" data-live-search-placeholder="{{ __('content.retention_manager') }}"
                                    title="{{ __('content.retention_manager') }}" multiple data-actions-box="true">
                                    @foreach ($followers as $app_id => $name)
                                        <option value="{{ $app_id}}"
                                            @if ($request->follower && in_array($app_id, $request->follower)) selected @endif> {{$name}}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        @endif

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->country ?? '' }}" name="country" placeholder="{{ __('content.country') }}" class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->citizenship ?? '' }}" name="citizenship" placeholder="{{ __('content.citizenship') }}" class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('mt_accounts') ?? '' }}" name="mt_accounts" placeholder="{{ __('content.logins') }} ({{ __('content.separated_by_commas') }})" class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="from_app_date"> {{ __('content.app_created_date') }} {{ __('content.from') }}</span>
                                </div>
                                <input type="date" class="form-control" name="from_app_date" aria-describedby="from_app_date" value="{{ $request->from_app_date ?? '' }}">
                            </div>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="to_app_date"> {{ __('content.app_created_date') }} {{ __('content.to') }}</span>
                                </div>
                                <input type="date" class="form-control" name="to_app_date" aria-describedby="to_app_date" value="{{ $request->to_app_date ?? '' }}">
                            </div>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <div class="input-group" id="deposit_amount">
                                <div class="input-group-prepend">
                                    <div class="input-group-text">
                                        <input type="checkbox" value="1" id="has_deposited" name="has_deposited"
                                            @if ($request->get('has_deposited')) checked @endif>
                                        <label class="text-capitalize mb-0 ml-sm"
                                            for="has_deposited">{{ __('content.has_deposited') }}</label>
                                    </div>
                                </div>
                                <input type="text" value="{{ $request->min_deposit_amount ?? '' }}"
                                    name="min_deposit_amount" placeholder="{{ __('content.from') }} $"
                                    class="form-control" />
                                <input type="text" value="{{ $request->max_deposit_amount ?? '' }}"
                                    name="max_deposit_amount" placeholder="{{ __('content.to') }} $"
                                    class="form-control" />
                            </div>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <div class="input-group" id="withdraw_amount">
                                <div class="input-group-prepend">
                                    <div class="input-group-text">
                                        <input type="checkbox" value="1" id="has_withdrawal" name="has_withdrawal"
                                            @if ($request->get('has_withdrawal')) checked @endif>
                                        <label class="text-capitalize mb-0 ml-sm"
                                            for="has_withdrawal">{{ __('content.has_withdrawal') }}</label>
                                    </div>
                                </div>
                                <input type="text" value="{{ $request->min_withdraw_amount ?? '' }}"
                                    name="min_withdraw_amount" placeholder="{{ __('content.from') }} $"
                                    class="form-control" />
                                <input type="text" value="{{ $request->max_withdraw_amount ?? '' }}"
                                    name="max_withdraw_amount" placeholder="{{ __('content.to') }} $"
                                    class="form-control" />
                            </div>
                        </div>

								<div class="col-xl-3 col-lg-4 col-md-4 mb-1">
									<input type="text" value="{{ $request->comment ?? '' }}" name="comment" placeholder="{{ __('content.comment') }}" class="form-control" />
							  </div>

                        <div class="col-xl-12 col-lg-12 col-md-12 mb-1">
                            <div class="custom-control custom-checkbox custom-control">
                                <input type="checkbox" value="1" class="custom-control-input" id="has_not_deposited"
                                    name="has_not_deposited" @if ($request->get('has_not_deposited')) checked @endif>
                                <label class="custom-control-label text-capitalize"
                                    for="has_not_deposited">{{ __('content.has_not_deposited') }}</label>
                            </div>

                            <div class="custom-control custom-checkbox custom-control">
                                <input type="checkbox" value="1" class="custom-control-input" id="has_not_withdrawal"
                                    name="has_not_withdrawal" @if ($request->get('has_not_withdrawal')) checked @endif>
                                <label class="custom-control-label text-capitalize"
                                    for="has_not_withdrawal">{{ __('content.has_not_withdrawal') }}</label>
                            </div>

                            <div class="custom-control custom-checkbox custom-control">
                                <input type="checkbox" value="1" class="custom-control-input" id="has_trading_account"
                                    name="has_trading_account" @if ($request->get('has_trading_account')) checked @endif>
                                <label class="custom-control-label text-capitalize"
                                    for="has_trading_account">{{ __('content.has_trading_account') }}</label>
                            </div>

                            <div class="custom-control custom-checkbox custom-control">
                                <input type="checkbox" value="1" class="custom-control-input" id="relationship_changed"
                                    name="relationship_changed" @if ($request->get('relationship_changed')) checked @endif>
                                <label class="custom-control-label text-capitalize"
                                    for="relationship_changed">{{ __('content.relationship_changed') }}</label>
                            </div>
                        </div>
                    </div>

                    <div class="form-group row mb-0">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                <i class="la la-search"></i> {{ __('content.search') }}
                            </button>
                            <a class="btn btn-outline-danger btn-loading"
                                href="{{ route('app-relation-reports.index') }}">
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
            <h4 class="card-title">{{ __('content.app_relation_report') }}</h4>
            <div class="heading-elements">
                @can('export-app_relation_report')
                    <a class="btn btn-warning text-white @if (count($applications) == '0') disabled @endif"
                        data-title="tooltip" data-original-title="{{ __('content.export_limit_note') }}"
                        href="{{ route('app-relation-reports.export') }}{{ $request ? '?' . http_build_query($request->query()) : '' }}">
                        <i class="la la-download"></i>
                        <span class="d-lg-inline-block d-none">{{ __('content.export') }}</span>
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
                                <th>{{ __('content.app_id') }}</th>
                                <th>{{ __('content.name') }}</th>
                                <th>{{ __('content.email') }}</th>
                                <th>{{ __('content.country') }}</th>
                                <th>{{ __('content.type') }}</th>
                                <th>{{ __('content.entity') }}</th>
                                <th>{{ __('content.acquisition_manager') }}</th>
                                <th>{{ __('content.retention_manager') }}</th>
                                <th>{{ __('content.referral') }}</th>
                                <th>{{ __('content.app_status') }}</th>
                                <th>{{ __('content.last_login') }}</th>
                                <th>{{ __('content.created_at') }}</th>
                                <th>{{ __('content.last_assign_date') }}</th>
                                <th>{{ __('content.number_of_logs') }}</th>
                                <th>{{ __('content.action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (count($applications) > 0)
                                @foreach ($applications as $app)
                                <tr>
                                    <td>{{ $app->appIdentifierId() ?? '-' }}</td>
                                    <td>{{ $app->mainUser?->getUserHolderName() ?? '-' }}</td>
                                    <td>{{ $app->mainUser?->email ?? '-' }}</td>
                                    <td>{{ $app->mainUser?->getUserCountry() ?? '-' }}</td>
                                    <td>{{ $app->appType->display_name ?? '-' }}</td>
                                    <td>
                                        <div class="status badge badge-light-{{ $app->affiliateWebsite?->getBadgeClass() ?? 'primary' }}">
                                            {{ $app->getRegulatedEntity() ?? '-' }}
                                        </div>
                                    </td>
                                    <td>{{ $app->getAppAcquisitionManagerName() ?? '-' }}</td>
                                    <td>{{ $app->getAppRetentionManagerName() ?? '-' }}</td>
									<td>{{ $app->getAppParentName() ??'-' }}</td>
                                    <td>
                                        @if ($app->appOpportunityOption)
                                            {{ $app->appOpportunityOption->opportunityOption->display_name  ?? '-' }}
                                        @else
                                            <span class='font-weight-light text-warning'>{{ __('content.not_contacted') }}</span>
                                        @endif
                                    </td>
                                    <td>{{ $app->latest_login_created_at ?? __('content.never_logged_in') }}</td>
                                    <td>{{ $app->created_at ?? '-' }}</td>
                                    <td>{{ $app->appRelation?->latestLog?->created_at ?? '-' }}</td>
                                    <td>{{ trans_choice('content.record_number', $app->relation_log_count_count) }}</td>
                                    <td>
                                        <div class="dropdown">
                                            <a id="ActionNav" data-boundary="window" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                <i class="la la-ellipsis-v la-2x align-middle"></i>
                                            </a>
                                            <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                <a href="{{ route('app-relation-reports.show', $app->id) }}" class="dropdown-item">{{ __('content.show') }}</a>
                                            </span>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach

                            @else
                                <tr>
                                    <td colspan="15" class="text-center">
                                        {{ __('content.no_data_available') }}
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                    @include('templates.pub.paginator', ['model' => $applications])
                </div>
            </div>
        </div>
    </div>

@endsection
