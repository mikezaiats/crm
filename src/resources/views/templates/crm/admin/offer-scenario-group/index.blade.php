@extends('templates.crm.layout')
@section('content')
    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{__('content.offer_scenario_groups')}}</h4>
            <div class="heading-elements">
                @can('create-offer_scenario_groups')
                    <a class="btn btn-success" href="{{ route('offer-scenario-groups.create') }}">
                        <i class="la la-plus"></i> <span class="d-lg-inline-block d-none">{{__('content.create')}}</span>
                    </a>
                @endcan
            </div>
        </div>
        <div class="card-content">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover mb-0 table-layers">
                        <thead>
                            <tr>
                                <th style="vertical-align: middle;" rowspan="2">#</th>
                                <th style="vertical-align: middle;" rowspan="2">{{ __('content.name') }}</th>
                                <th style="vertical-align: middle;" rowspan="2">{{ __('content.applications') }}</th>
                                <th colspan="{{$entities->count()}}">Scenarios</th>
                                <th style="vertical-align: middle;" rowspan="2">{{ __('content.updated_at') }}</th>
                                <th style="vertical-align: middle;" rowspan="2">{{ __('content.created_at') }}</th>
                                <th style="vertical-align: middle;" rowspan="2">{{ __('content.action') }}</th>
                            </tr>
                            <tr>
                                @foreach($entities as $entity)
                                    <td class="text-uppercase">{{$entity?->affiliateWebsite?->iso}}</td>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($offer_scenario_groups as $group)
                                <tr>
                                    <td>{{ $loop->index +1  }}</td>
                                    <td>{{ $group->name ?? '-'}}</td>
                                    <td>{{ $group->apps ?? '-' }}</td>
                                    @foreach($entities as $entity)
                                        <td>
                                            @if($entity?->affiliateWebsite?->id)
                                                {!! $group->getScenarioName($entity->affiliateWebsite->id) ?? '<i class="text-danger la la-close"></i>'!!}
                                            @endif
                                        </td>
                                    @endforeach
                                    <td>{{ $group->updated_at ?? '-' }}</td>
                                    <td>{{ $group->created_at ?? '-' }}</td>
                                    <td>
                                        <div class="dropdown">
                                            <a id="ActionNav" data-boundary="window" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                <i class="la la-ellipsis-v la-2x align-middle"></i>
                                            </a>

                                            @canany(['edit-offer_scenario_groups','delete-offer_scenario_groups'])
                                                <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                    @can('edit-offer_scenario_groups')
                                                        <a class="dropdown-item" href="{{ route('offer-scenario-groups.show', $group->id) }}">{{ __('content.edit') }}</a>
                                                    @endcan
                                                    @can('delete-offer_scenario_groups')
                                                        <a class="confirmation_dialog dropdown-item"
                                                        data-url="{{ route('offer-scenario-groups.destroy', $group->id) }}" data-method="DELETE">{{ __('content.delete') }}
                                                        </a>
                                                    @endcan
                                                </span>
                                            @endcanany
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9">{{ __('content.no_data_available') }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    @include('templates.pub.paginator', ['model' => $offer_scenario_groups])
                </div>
            </div>
        </div>
    </div>
@endsection
