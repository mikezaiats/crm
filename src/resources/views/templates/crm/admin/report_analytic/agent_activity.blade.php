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
                <form class="form-horizontal" action="{{ route('agent-activity-reports.index') }}" method="GET">
                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->app_id ?? '' }}" name="app_id"
                                   placeholder="{{ __('content.app_id') }}" class="form-control"/>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->username ?? '' }}" name="username"
                                   placeholder="{{ __('content.username') }}" class="form-control"/>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->email ?? '' }}" name="email"
                                   placeholder="{{ __('content.email') }}" class="form-control"/>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->login ?? '' }}" name="login"
                                   placeholder="{{ __('content.mt_login') }}" class="form-control"/>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="from_app_date">
                                        {{ __('content.app_created_date') }} {{ __('content.from') }}</span>
                                </div>
                                <input type="date" class="form-control" name="from_app_date"
                                    aria-describedby="from_app_date" value="{{ $request->from_app_date ?? '' }}">
                            </div>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="to_app_date"> {{ __('content.app_created_date') }}
                                        {{ __('content.to') }}</span>
                                </div>
                                <input type="date" class="form-control" name="to_app_date"
                                    aria-describedby="to_app_date" value="{{ $request->to_app_date ?? '' }}">
                            </div>
                        </div>
                    </div>

                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" value="1" id="has_offers_only" name="has_offers_only" class="custom-control-input" @if ($request->has_offers_only) checked @endif>
                                <label for="has_offers_only" class="custom-control-label text-capitalize">{{ __('content.has_offers_only') }}</label>
                            </div>
                        </div>
                    </div>

                    <div class="form-group row mb-0">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                <i class="la la-search"></i> {{ __('content.search') }}
                            </button>
                            <a class="btn btn-outline-danger btn-loading" href="{{ route('agent-activity-reports.index') }}">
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
            <h4 class="card-title">{{ __('content.activity_agent_report') }}</h4>
            <div class="heading-elements">
                @can('export-agent_activity_report')
                    <a class="btn btn-warning text-white"
                        data-title="tooltip" data-original-title="{{ __('content.export_limit_note') }}"
                        href="{{ route('agent-activity-reports.export') }}{{ $request ? '?' . http_build_query($request->query()) : '' }}">
                        <i class="la la-download"></i>
                        <span class="d-lg-inline-block d-none"> {{ __('content.export') }} </span>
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
                            <th>{{ __('content.application_id') }}</th>
                            <th>{{ __('content.name') }}</th>
                            <th>{{ __('content.email') }}</th>
                            <th>{{ __('content.group_type') }}</th>
                            <th>{{ __('content.metatrader_id') }}</th>
                            <th>{{ __('content.group_name') }}</th>
                            <th>{{ __('content.creation_date') }}</th>
                            <th>{{ __('content.number_of_reg_acco') }}</th>
                            <th>{{ __('content.number_of_reg_app') }}</th>
                            <th>{{ __('content.number_of_traded') }}</th>
                            <th>{{ __('content.last_trade_date') }}</th>
                        </tr>
                        </thead>
                        <tbody>
                            @if (count($applications) > 0)
                                @php $counter = ($applications->currentpage()-1) * $applications->perpage() + 1; @endphp
                                @foreach ($applications as $application)
                                    @if(count($application->mtGroupShareds))
                                        <tr>
                                            <td rowspan="{{ count($application->mtGroupShareds) + 1 }}">{{ $counter++ }}</td>
                                            <td rowspan="{{ count($application->mtGroupShareds) + 1 }}">{{ $application->appIdentifierId() ?? '-' }}</td>
                                            <td rowspan="{{ count($application->mtGroupShareds) + 1 }}">{{ $application->mainUser->getUserHolderName() }}</td>
                                            <td rowspan="{{ count($application->mtGroupShareds) + 1 }}">{{ $application->mainUser->email }}</td>
                                            @foreach ($application->mtGroupShareds as $sharedGroup)
                                                <tr>
                                                    <td>{{ __('content.shared_group') }}</td>
                                                    <td> - </td>
                                                    <td>{{ $sharedGroup->mtGroup->name }}</td>
                                                    <td>{{ $sharedGroup->created_at?->format('Y-m-d') }}</td>
                                                    <td>{{ $prepared_data[$application->id]['group'][$sharedGroup->id]['registered_mt'] ?? '0' }}</td>
                                                    <td>{{ $prepared_data[$application->id]['group'][$sharedGroup->id]['registered_apps'] ?? '0' }}</td>
                                                    <td>{{ $prepared_data[$application->id]['group'][$sharedGroup->id]['traded_lots'] ?? '0' }}</td>
                                                    <td>{{ $prepared_data[$application->id]['group'][$sharedGroup->id]['last_traded_date'] ?? '-' }}</td>
                                                </tr>
                                            @endforeach
                                        </tr>
                                    @elseif(count($application->agentMtAccount))
                                        <tr>
                                            <td rowspan="{{ count($application->agentMtAccount) + 1 }}">{{ $counter++ }}</td>
                                            <td rowspan="{{ count($application->agentMtAccount) + 1 }}">{{ $application->appIdentifierId() ?? '-' }}</td>
                                            <td rowspan="{{ count($application->agentMtAccount) + 1 }}">{{ $application->mainUser->getUserHolderName() }}</td>
                                            <td rowspan="{{ count($application->agentMtAccount) + 1 }}">{{ $application->mainUser->email }}</td>
                                        @foreach ($application->agentMtAccount as $mtAccount)
                                                <tr>
                                                    @if($mtAccount->agentMtGroup)
                                                        <td>{{ __('content.owned_group') }}</td>
                                                        <td>{{ $mtAccount->login }}</td>
                                                        <td>{{ $mtAccount->agentMtGroup?->name ?? '-' }}</td>
                                                        <td>{{ $mtAccount->created_at?->format('Y-m-d') }}</td>
                                                        <td>{{ $mtAccount->agentMtGroup?->mtAccounts?->count() }}</td>
                                                        <td>{{ $mtAccount->agentMtGroup->mtAccounts()?->distinct('application_id')->count() }}</td>
                                                        <td>{{ $prepared_data[$application->id]['account'][$mtAccount->id]['traded_lots'] ?? '0' }}</td>
                                                        <td>{{ $prepared_data[$application->id]['account'][$mtAccount->id]['last_traded_date'] ?? '-' }}</td>
                                                    @endif
                                                </tr>
                                            @endforeach
                                        </tr>
                                    @else
                                        <tr>
                                            <td>{{ $counter++ }}</td>
                                            <td>{{ $application->appIdentifierId() ?? '-' }}</td>
                                            <td>{{ $application->mainUser->getUserHolderName() ?? '-' }}</td>
                                            <td>{{ $application->mainUser->email }}</td>
                                            <td colspan="8" class="text-warning">{{ __('content.no_groups_available') }}</td>
                                        </tr>
                                    @endif
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="12">{{ __('content.no_data_available') }}</td>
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
