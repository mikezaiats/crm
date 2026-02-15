@php 
    $access_mt_groups = auth()->user()?->can('view-mt_group');
@endphp

<div class="card">
    <div class="card-header">
        <h4 class="card-title">{{ __('content.app_available_groups') }}</h4>
        <div class="heading-elements">
            @can('create-app_available_group')
                <a class="btn btn-success" href="{{ route('app-available-groups.create', ['app_id' => $application->id]) }}">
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
                    <tr>
                        <th>#</th>
                        <th>{{ __('content.group_name') }}</th>
                        <th>{{ __('content.display_name') }}</th>
                        <th>{{ __('content.platform') }}</th>
                        <th>{{ __('content.created_at') }}</th>
                        <th>{{ __('content.updated_at') }}</th>
                        @if(!$agent_groups)
                            @canany(['edit-app_available_group', 'delete-app_available_group'])
                                <th>{{ __('content.action') }}</th>
                            @endcanany
                        @endif
                    </tr>
                    </thead>
                    <tbody>
                    @if (count($available_groups) > 0)
                        @php $counter = 1; @endphp
                        @foreach ($available_groups as $group)
                            <tr class="{{ $group->trashed() ? 'bg-danger text-white' : '' }}">
                                <td>{{ $counter++ }}</td>
                                <td>
                                    @if ($access_mt_groups)
                                        <a href="{{ route('mt-groups.show', $group->mt_group_id) }}" target="_blank" class="dashed-border">
                                    @endif

                                    {{ $group->mtGroup?->name ?? '-' }}

                                    @if ($access_mt_groups)
                                        </a>
                                    @endif
                                </td>
                                <td>{{ $group?->mtGroup?->display_name ?? '-' }}</td>
                                <td class="text-uppercase">{{ $group?->mtGroup?->tradingPlatform?->name ?? '-' }}</td>
                                @if ($group->deleted_at)
                                    <td colspan="3">
                                        {{ __('content.created_at') }} {{ $group->created_at ?? '-' }}
                                        , {{ __('content.deleted_at') }} {{ $group->deleted_at ?? '-' }}
                                    </td>
                                @else
                                    <td>{{ $group->created_at ?? '-' }}</td>
                                    <td>{{ $group->updated_at ?? '-' }}</td>
                                    @if(!$agent_groups)
                                        @canany(['edit-app_available_group', 'delete-app_available_group'])
                                            <td>
                                                <div class="dropdown">
                                                    <a id="ActionNav" data-boundary="window" data-toggle="dropdown"
                                                        aria-haspopup="true" aria-expanded="true">
                                                        <i class="la la-ellipsis-v la-2x align-middle"></i></a>
                                                    </a>
                                                    <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                        @can('edit-app_available_group')
                                                            <a class="dropdown-item"
                                                                href="{{ route('app-available-groups.show', $group->id) }}">
                                                                {{ __('content.show') }}
                                                            </a>
                                                        @endcan

                                                        @can('delete-app_available_group')
                                                            <a class="dropdown-item confirmation_dialog"
                                                                data-url="{{ route('app-available-groups.destroy', $group->id) }}"
                                                                data-method="DELETE">
                                                                {{ __('content.delete') }}
                                                            </a>
                                                        @endcan
                                                    </span>
                                                </div>
                                            </td>
                                        @endcanany
                                    @endif
                                @endif
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td
                                colspan="@canany(['edit-app_available_group', 'delete-app_available_group']) 7 @else 6 @endcanany">
                                {{ __('content.no_data_available') }}
                            </td>
                        </tr>
                    @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@if(isset($agent_mt_accounts) && count($agent_mt_accounts))
    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{ __('content.agent_mt_accounts') }}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>{{ __('content.mt_login') }}</th>
                                <th>{{ __('content.platform') }}</th>
                                <th>{{ __('content.group') }}</th>
                                <th>{{ __('content.currency') }}</th>
                                <th>{{ __('content.account_type') }}</th>
                                <th>{{ __('content.created_at') }}</th>
                                <th>{{ __('content.updated_at') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($agent_mt_accounts as $acc)
                                <tr class="{{ $acc->hidden || $acc->disabled_at ? 'bg-secondary ' : '' }} {{ $acc->trashed() ? 'bg-danger text-white' : '' }}">
                                    <td>{{ $loop->index + 1 }}</td>
                                    <td>{{ $acc->login }}</td>
                                    <td class="text-uppercase">
                                        {{ !empty($acc->mtGroup?->tradingPlatform) ? $acc->mtGroup?->tradingPlatform->name : '-' }}
                                    </td>
                                    <td>{{ $acc->mtGroup?->display_name ?? '-' }}</td>
                                    <td>{{ !empty($acc->mtGroup?->currency) ? $acc->mtGroup?->currency->code : '-' }}</td>
                                    <td class="text-capitalize">{{ $acc->mtGroup?->account_type ?? '-' }}</td>
                                    <td>{{ $acc->created_at ?? '-' }}</td>
                                    <td>{{ $acc->updated_at ?? '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endif

<div class="card">
    <div class="card-header">
        <h4 class="card-title">{{ __('content.app_available_offer') }}</h4>
        <div class="heading-elements">
            @can('edit-app_available_offer')
                @if($available_offers)
                    <a class="btn btn-warning text-white" href="{{ route('app-available-offers.show', $available_offers->id) }}">
                        <i class="la la-pencil"></i> <span class="d-lg-inline-block d-none"> {{ __('content.update') }} </span>
                    </a>
                @endif
            @endcan
            @can('create-app_available_offer')
                @if(!$available_offers)
                    <a class="btn btn-success" href="{{ route('app-available-offers.create', ['app_id'=>$application->id] ) }}">
                        <i class="la la-plus"></i> <span class="d-lg-inline-block d-none"> {{ __('content.create') }} </span>
                    </a>
                @endif
            @endcan
        </div>
    </div>
    <div class="card-content">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>{{ __('content.offer_scenario') }}</th>
                            <th>{{ __('content.offer_scenario_group') }}</th>
                            <th>{{ __('content.group_name') }}</th>
                            <th>{{ __('content.display_name') }}</th>
                            <th>{{ __('content.platform') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if ($available_offers)
                            @foreach ($available_offers->availableScenarios() as $scenario)
                                <tr>
                                    <td>{{$scenario->name}}</td>
                                    <td>{{$scenario->offerScenarioGroup?->name}}</td>
                                    <td>{{$scenario->mtGroup?->name}}</td>
                                    <td>{{$scenario->mtGroup?->display_name}}</td>
                                    <td class="text-uppercase">{{$scenario->mtGroup?->tradingPlatform?->name}}</td>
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
