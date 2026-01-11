@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{ __('content.all_flag_per') }}</h4>
            <div class="heading-elements">
                @can('create-flag_per')
                    <a class="btn btn-success" href="{{ route('flag-per.create') }}">
                        <i class="la la-plus"></i>
                        <span  class="d-lg-inline-block d-none">{{ __('content.create') }}</span>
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
                                <th>{{ __('content.country') }}</th>
                                <th>{{ __('content.payment_gateway') }}</th>
                                <th>{{ __('content.entity') }}</th>
                                <th>{{ __('content.title') }}</th>
                                <th>{{ __('content.comment') }}</th>
                                <th>{{ __('content.created_at') }}</th>
                                <th>{{ __('content.action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (count($flag_per) > 0)
                                @php $counter = ($flag_per->currentpage()-1) * $flag_per->perpage() + 1; @endphp
                                @foreach ($flag_per as $item)
                                    <tr>
                                        <td>{{ $counter++ }}</td>
                                        <td>{{ $item->country_name ?? '-' }}</td>
                                        <td>{{ $item->payment_gateway_name ?? '-' }}</td>
                                        <td>{{ $item->entity_name ?? '-' }}</td>
                                        <td>{{ $item->title ?? '-' }}</td>
                                        <td>{{ $item->comment ?? '-'  }}</td>
                                        <td>{{ $item->created_at ?? '-' }}</td>
                                        <td>
                                            <div class="dropdown">
                                                <a id="ActionNav" data-boundary="window" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                    <i class="la la-ellipsis-v la-2x align-middle"></i></a>
                                                </a>
                                                <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                    <a class="dropdown-item"
                                                        href="{{ route('flag-per.show', $item->id) }}">
                                                        {{ __('content.show') }}
                                                    </a>

                                                    @can('delete-feedback')
                                                        <a class="confirmation_dialog dropdown-item"
                                                            data-url="{{ route('flag-per.destroy', $item->id) }}"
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

                </div>
            </div>
        </div>
    </div>

@endsection
