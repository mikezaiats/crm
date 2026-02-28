@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{__('content.securities')}}</h4>
            <div class="heading-elements">
                @can('create-security')
                    <a class="btn btn-success" href="{{ route('securities.create') }}"><i class="la la-plus"></i>
                        <span class="d-lg-inline-block d-none">{{__('content.create')}}</span>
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
                            <th>{{ __('content.exchangeable') }}</th>
                            <th>{{ __('content.created_at') }}</th>
                            <th>{{ __('content.updated_at') }}</th>
                            <th>{{ __('content.action') }}</th>
                        </tr>
                        </thead>
                        <tbody>
                        @php $counter = ($securities->currentpage()-1) * $securities->perpage() + 1; @endphp
                        @forelse ($securities as $security)
                            <tr>
                                <td>{{ $counter++ }}</td>
                                <td>{{ $security->name }}</td>
                                <td>{{ $exchangeable_values[$security->exchangeable] ?? '-' }}</td>
                                <td>{{ $security->created_at ?? '-' }}</td>
                                <td>{{ $security->updated_at ?? '-' }}</td>
                                <td>
                                    <div class="dropdown">
                                        <a id="ActionNav" data-boundary="window" data-toggle="dropdown"
                                           aria-haspopup="true" aria-expanded="true">
                                            <i class="la la-ellipsis-v la-2x align-middle"></i>
                                        </a>
                                        <span aria-labelledby="ActionNav" class="dropdown-menu">
                                            <a class="dropdown-item" href="{{ route('securities.show', $security->id) }}">
                                                {{ __('content.show') }}
                                            </a>
                                            @can('delete-security')
                                                <a class="confirmation_dialog dropdown-item" data-url="{{ route('securities.destroy', $security->id) }}" data-method="DELETE">
                                                    {{ __('content.delete') }}
                                                </a>
                                            @endcan
                                        </span>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7">{{ __('content.no_data_available') }}</td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                    @include('templates.pub.paginator', ['model' => $securities])
                </div>
            </div>
        </div>
    </div>

@endsection
