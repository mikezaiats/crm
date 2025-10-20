@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{__('content.offer_scenarios')}}</h4>
            <div class="heading-elements">
                @can('create-offer_scenario_groups')
                    <a class="btn btn-dark" href="{{ route('offer-scenario-groups.index') }}">
                        <i class="las la-puzzle-piece"></i>
                        <span class="d-lg-inline-block d-none">{{ __('content.offer_scenario_groups') }}</span>
                    </a>
                @endcan
                @can('create-offer_scenario')
                    <a class="btn btn-success" href="{{ route('offer-scenarios.create') }}">
                        <i class="la la-plus"></i> <span class="d-lg-inline-block d-none">{{__('content.create')}}</span>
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
                                <th>{{ __('content.name') }}</th>
                                <th>{{ __('content.offer_scenario_group') }}</th>
                                <th>{{ __('content.currency') }}</th>
                                <th>{{ __('content.calculation_models') }}</th>
                                <th>{{ __('content.connected_groups') }}</th>
                                <th>{{ __('content.applications') }}</th>
                                <th>{{ __('content.updated_at') }}</th>
                                <th>{{ __('content.created_at') }}</th>
                                <th>{{ __('content.action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($offer_scenarios as $scenario)
                                <tr>

                                    <td>{{ $loop->index +1  }}</td>
                                    <td>{{ $scenario->name  ?? '-'}}</td>
                                    <td>{{ $scenario->offerScenario_group_name  ?? '-'}}</td>
                                    <td>{{ $scenario->currency_code ?? '-'}}</td>
                                    <td>{{ $calculation_models[$scenario->calculation_model] ?? '-'}}</td>
                                    <td>{{ $scenario->mt_group_name ?? '-' }}</td>
                                    <td>{{ $scenario->offerScenarioGroup->apps ?? '-' }}</td>
                                    <td>{{ $scenario->updated_at ?? '-' }}</td>
                                    <td>{{ $scenario->created_at ?? '-' }}</td>
                                    <td>
                                        <div class="dropdown">
                                            <a id="ActionNav" data-boundary="window" data-toggle="dropdown"
                                            aria-haspopup="true" aria-expanded="true">
                                                <i class="la la-ellipsis-v la-2x align-middle"></i>
                                            </a>

                                            @canany(['edit-offer_scenario','delete-offer_scenario'])
                                                <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                    @can('edit-offer_scenario')
                                                        <a class="dropdown-item" href="{{ route('offer-scenarios.show', $scenario->id) }}">{{ __('content.edit') }}</a>
                                                    @endcan

                                                    @can('clone-offer_scenario')
                                                        <a class="dropdown-item" href="{{ route('offer-scenarios.clone', $scenario->id) }}">{{ __('content.clone') }}</a>
                                                    @endcan

                                                    @can('delete-offer_scenario')
                                                        <a class="confirmation_dialog dropdown-item"
                                                        data-url="{{ route('offer-scenarios.destroy', $scenario->id) }}" data-method="DELETE">{{ __('content.delete') }}
                                                        </a>
                                                    @endcan

                                                    @can('index-details-offer_scenario_detail')
                                                        <a class="dropdown-item" href="{{ route('offer-scenario-details.index-details', $scenario->id) }}">{{ __('content.details') }}</a>
                                                    @endcan
                                                </span>
                                            @endcanany
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="10">{{ __('content.no_data_available') }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    @include('templates.pub.paginator', ['model' => $offer_scenarios])
                </div>
            </div>
        </div>
    </div>

@endsection
