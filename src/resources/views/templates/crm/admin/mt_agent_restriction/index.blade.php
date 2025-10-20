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
                <form class="form-horizontal" action="{{ route('agent-settings.index') }}" method="GET"
                    class="form-horizontal">

                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('app_id') ?? '' }}" name="app_id"
                                placeholder="{{ __('content.app_id') }}" class="form-control"/>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('name') ?? '' }}" name="name"
                                placeholder="{{ __('content.name') }}" class="form-control"/>
                        </div>
                    </div>

                    <div class="form-group row mb-0">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                <i class="la la-search"></i> {{ __('content.search') }}
                            </button>
                            <a class="btn btn-outline-danger btn-loading"
                                href="{{ route('agent-settings.index') }}">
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
            <h4 class="card-title">{{ __('content.ib_settings') }}</h4>
            <div class="heading-elements">
                @can('export-mt_agent_restriction')
                    <a class="btn btn-warning text-white @if (count($mtAgentRestrictions) == '0') disabled @endif"
                        data-title="tooltip" data-original-title="{{ __('content.export_limit_note') }}"
                        href="{{ route('agent-settings.export') }}{{ $request ? '?' . http_build_query($request->query()) : '' }}">
                        <i class="la la-download"></i> <span class="d-md-inline-block d-none">{{ __('content.export') }}</span>
                    </a>
                @endcan

                @can('create-mt_agent_restriction')
                    <a class="btn btn-success" href="{{ route('agent-settings.create') }}">
                        <i class="la la-plus"></i> 
                        <span class="d-lg-inline-block d-none">{{ __('content.create') }}</span>
                    </a>
                @endcan
            </div>
        </div>
        <div class="card-content">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr class="text-center">
                                <th></th>
                                <th colspan="4">{{ __('content.user') }}</th>
                                <th colspan="5" class="bg-muted">{{ __('content.client_restrictions') }}</th>
                                <th colspan="4" class="bg-muted-2">{{ __('content.ib_restrictions') }}</th>
                                <th colspan="3"></th>
                            </tr>
                            <tr>
                                <th>#</th>
                                <th>{{ __('content.app_id') }}</th>
                                <th>{{ __('content.username') }}</th>
                                <th>{{ __('content.country') }}</th>
                                <th>{{ __('content.citizenship') }}</th>
                                <th class="bg-muted">{{ __('content.deposit') }}</th>
                                <th class="bg-muted">{{ __('content.withdrawal') }}</th>
                                <th class="bg-muted">{{ __('content.transfer_fund') }}</th>
                                <th class="bg-muted">{{ __('content.open_a_real_account') }}</th>
                                <th class="bg-muted">{{ __('content.client_transfer_to_ib_wallet') }}</th>
                                <th class="bg-muted-2">{{ __('content.transfer_fund') }}</th>
                                <th class="bg-muted-2">{{ __('content.agent_transfer_from_agent_client_mt') }}</th>
                                <th class="bg-muted-2">{{ __('content.agent_transfer_from_mam_client_mt') }}</th>
                                <th class="bg-muted-2">{{ __('content.agent_transfer_to_client_wallet') }}</th>
                                <th>{{ __('content.entity') }}</th>
                                <th>{{ __('content.created_at') }}</th>
                                <th>{{ __('content.updated_at') }}</th>
                                <th>{{ __('content.action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (count($mtAgentRestrictions) > 0)
                                @php $counter = ($mtAgentRestrictions->currentpage()-1) * $mtAgentRestrictions->perpage() + 1; @endphp
                                @foreach ($mtAgentRestrictions as $account)
                                    <tr>
                                        <td>{{ $counter++ }}</td>
                                        <td>{{ $account->application->appIdentifierId() ?? '-' }}</td>
                                        <td>
                                            @if (auth()->user()?->can('view-manage_application'))
                                                <a class="border-dashed" target="_blank" href="{{ route('manage-applications.show', $account->application->id) }}">
                                                   {{ $account->application->mainUser?->full_name ?? '-' }}
                                                </a>
                                            @else
                                                {{ $account->application->mainUser?->full_name ?? '-' }}
                                            @endif
                                        </td>
                                        <td>{{ $account->application->mainUser?->country->name ?? '-' }}</td>
                                        <td>{{ $account->application->mainUser?->userCitizenship->name ?? '-' }}</td>
                                        <td class="bg-muted">
                                            {!! $account->client_can_deposit 
                                                ? "<span class='text-danger'>" . __('content.no') . "</span>" 
                                                : "<span class='text-success'>" . __('content.yes') . "</span>" 
                                            !!}
                                        </td>
                                        <td class="bg-muted">
                                            {!! $account->client_can_withdraw 
                                                ? "<span class='text-danger'>" . __('content.no') . "</span>" 
                                                : "<span class='text-success'>" . __('content.yes') . "</span>" 
                                            !!}
                                        </td>
                                        <td class="bg-muted">
                                            {!! $account->client_can_fund_transfer 
                                                ? "<span class='text-danger'>" . __('content.no') . "</span>" 
                                                : "<span class='text-success'>" . __('content.yes') . "</span>" 
                                            !!}
                                        </td>
                                        <td class="bg-muted">
                                            {!! $account->client_can_open_trading_account
                                                ? "<span class='text-danger'>" . __('content.no') . "</span>" 
                                                : "<span class='text-success'>" . __('content.yes') . "</span>" 
                                            !!}
                                        </td>
                                        <td class="bg-muted">
                                            {!! $account->client_can_fund_transfer_to_agent_wallet
                                                ? "<span class='text-success'>" . __('content.yes') . "</span>" 
                                                : "<span class='text-danger'>" . __('content.no') . "</span>" 
                                            !!}
                                        </td>
                                        <td class="bg-muted-2">
                                            {!! $account->ib_can_fund_transfer
                                                ? "<span class='text-danger'>" . __('content.no') . "</span>" 
                                                : "<span class='text-success'>" . __('content.yes') . "</span>" 
                                            !!}
                                        </td>
                                        <td class="bg-muted-2">
                                            {!! $account->ib_can_fund_transfer_from_agent_to_client_mt
                                                ? "<span class='text-success'>" . __('content.yes') . "</span>" 
                                                : "<span class='text-danger'>" . __('content.no') . "</span>" 
                                            !!}
                                        </td>
                                        <td class="bg-muted-2">
                                            {!! $account->ib_can_fund_transfer_from_and_to_mam
                                                ? "<span class='text-success'>" . __('content.yes') . "</span>" 
                                                : "<span class='text-danger'>" . __('content.no') . "</span>" 
                                            !!}
                                        </td>
                                        <td class="bg-muted-2">
                                            {!! $account->ib_can_fund_transfer_to_client_wallet
                                                ? "<span class='text-success'>" . __('content.yes') . "</span>" 
                                                : "<span class='text-danger'>" . __('content.no') . "</span>" 
                                            !!}
                                        </td>
                                        <td>
                                            <div class="status badge badge-light-{{ $account->application->affiliateWebsite?->getBadgeClass() ?? 'primary' }}">
                                                {{ $account->application->getRegulatedEntity() ?? '-' }}
                                            </div>
                                        </td>
                                        <td>{{ $account->created_at ?? '-' }}</td>
                                        <td>{{ $account->updated_at ?? '-' }}</td>
                                        <td>
                                            <div class="dropdown">
                                                <a id="ActionNav" data-boundary="window" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                    <i class="la la-ellipsis-v la-2x align-middle"></i></a>
                                                </a>
                                                <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                    <a class="dropdown-item"
                                                        href="{{ route('agent-settings.show', $account->id) }}">
                                                        {{ __('content.show') }}
                                                    </a>

                                                    @can('delete-mt_agent_restriction')
                                                        <a class="confirmation_dialog dropdown-item"
                                                            data-url="{{ route('agent-settings.destroy', $account->id) }}"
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
                                    <td colspan="18">{{ __('content.no_data_available') }}</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                    @include('templates.pub.paginator', ['model' => $mtAgentRestrictions])
                </div>
            </div>
        </div>
    </div>

@endsection
