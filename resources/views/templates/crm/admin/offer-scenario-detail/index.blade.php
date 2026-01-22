@extends('templates.crm.layout')
@section('content')
    @if(!$editable)
        <div class="alert alert-secondary alert-icon-left alert-arrow-left alert-dismissible" role="alert">
            <span class="alert-icon"><i class="las la-exclamation text-white"></i></span>
            <p class="mb-0">{{ __('content.unable_to_edit_scenario_offers') }}</p>
        </div>
    @endif
    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{__('content.scenario_details') }} {{$offer_scenario?->name}}</h4>
            <div class="heading-elements">
                <a class="btn btn-success @if(!$editable) disabled @endif" href="{{ route('offer-scenario-details.create' , ['offer_scenario_id' => $offer_scenario->id]) }}">
                    <i class="la la-plus"></i> <span class="d-lg-inline-block d-none">{{__('content.create')}}</span>
                </a>
            </div>
        </div>
        <div class="card-content">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>{{__('content.item')}}</th>
                                <th>{{__('content.values_type')}}</th>
                                <th>{{__('content.markup')}}</th>
                                <th>{{__('content.lp')}}</th>
                                <th>{{__('content.max_commission')}}</th>
                                <th>{{__('content.updated_at')}}</th>
                                <th>{{__('content.created_at')}}</th>
                                <th>{{__('content.action')}}</th>
                            </tr>
                        </thead>
                        <tbody>
                        @forelse($offer_scenario->details as $detail)
                            <tr>
                                <td>{{ $loop->index +1  }}</td>
                                <td>{{ $detail->security->name ?? $detail->symbol->name ?? '-' }}</td>
                                <td>{{ $detail->values_type ?? '-' }}</td>
                                <td>{{ $detail->getValueBasedType('markup') ?? '-' }}</td>
                                <td>{{ $detail->getValueBasedType('lp') ?? '-' }}</td>
                                <td>{{ $detail->getValueBasedType('max_commission') ?? '-' }}</td>
                                <td>{{ $detail->updated_at ?? '-' }}</td>
                                <td>{{ $detail->created_at ?? '-' }}</td>
                                <td>
                                    <div class="dropdown">
                                        <a id="ActionNav" data-boundary="window" data-toggle="dropdown"
                                        aria-haspopup="true" aria-expanded="true">
                                            <i class="la la-ellipsis-v la-2x align-middle"></i>
                                        </a>
                                        <span aria-labelledby="ActionNav" class="dropdown-menu">
                                            <a class="dropdown-item" href="{{ route('offer-scenario-details.show', $detail->id) }}">{{ __('content.show') }}</a>
                                            @can('delete-offer_scenario_detail')
                                                <a class="confirmation_dialog dropdown-item"
                                                data-url="{{ route('offer-scenario-details.destroy', $detail->id) }}" data-method="DELETE">{{ __('content.delete') }}
                                                </a>
                                            @endcan
                                        </span>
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
                    @include('templates.pub.paginator', ['model' => $offer_scenario->details])
                </div>
            </div>
        </div>
    </div>

@endsection
