@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{ __('content.check_list') }}</h4>
            <div class="heading-elements">
                @can('create-check_list')
                    <a class="btn btn-success" href="{{ route('check-list.create') }}">
                        <i class="la la-plus"></i> <span class="d-lg-inline-block d-none">{{ __('content.create') }}</span>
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
                                <th>{{ __('content.entities') }}</th>
                                <th>{{ __('content.payment_gateways') }}</th>
                                <th>{{ __('content.countries') }}</th>
                                <th>{{ __('content.created_at') }}</th>
                                <th>{{ __('content.updated_at') }}</th>
                                <th>{{ __('content.action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (count($checkLists) > 0)
                                @php $counter = ($checkLists->currentpage()-1) * $checkLists->perpage() + 1; @endphp
                                @foreach ($checkLists as $checklist)
                                    <tr>
                                        <td>{{ $counter++ }}</td>
                                        <td>{{ $checklist->name }}</td>
                                        <td>
                                            @forelse ((array) $checklist->entities as $entity_id)
                                                @if (array_key_exists($entity_id, $entities))
                                                    {{ $entities[$entity_id] }}
                                                    {!! !$loop->last ? '<br/>' : '' !!}
                                                @endif
                                            @empty
                                                -
                                            @endforelse
                                        </td>
                                        <td>
                                            @forelse ((array) $checklist->payment_gateways as $payment_id)
                                                @if (array_key_exists($payment_id, $paymentGateways))
                                                    {{ $paymentGateways[$payment_id] }}
                                                    {!! ($loop->first ? '' : $loop->index % 20 == 0) ? '<br/>' : ', ' !!}
                                                @endif
                                            @empty
                                                -
                                            @endforelse
                                        </td>
                                        <td>
                                            @forelse ((array) $checklist->countries as $country_id)
                                                @if (array_key_exists($country_id, $countries))
                                                    {{ $countries[$country_id] }}
                                                    {!! ($loop->first ? '' : $loop->index % 20 == 0) ? '<br/>' : ', ' !!}
                                                @endif
                                            @empty
                                                -
                                            @endforelse
                                        </td>
                                        <td>{{ $checklist->created_at ?? '-' }}</td>
                                        <td>{{ $checklist->updated_at ?? '-' }}</td>
                                        <td>
                                            <div class="dropdown">
                                                <a id="ActionNav" data-boundary="window" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                    <i class="la la-ellipsis-v la-2x align-middle"></i>
                                                </a>
                                                <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                    <a class="dropdown-item"
                                                        href="{{ route('check-list.show', $checklist->id) }}">
                                                        {{ __('content.show') }}
                                                    </a>
                                                    @can('delete-check_list')
                                                        <a class="confirmation_dialog dropdown-item"
                                                            data-url="{{ route('check-list.destroy', $checklist->id) }}"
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
                                    <td colspan="8">{{ __('content.no_data_available') }}</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                    @include('templates.pub.paginator', ['model' => $checkLists])
                </div>
            </div>
        </div>
    </div>

@endsection
