@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{__('content.symbol_groups')}}</h4>
            <div class="heading-elements">
                @can('create-symbol_group')
                    <a class="btn btn-success" href="{{ route('symbol-groups.create') }}"><i class="la la-plus"></i>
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
                            <th>{{ __('content.created_at') }}</th>
                            <th>{{ __('content.updated_at') }}</th>
                            <th>{{ __('content.action') }}</th>
                        </tr>
                        </thead>
                        <tbody>
                        @php $counter = ($symbol_groups->currentpage()-1) * $symbol_groups->perpage() + 1; @endphp
                        @forelse ($symbol_groups as $symbol_group)
                            <tr>
                                <td>{{ $counter++ }}</td>
                                <td>{{ $symbol_group->name }}</td>
                                <td>{{ $symbol_group->created_at ?? '-' }}</td>
                                <td>{{ $symbol_group->updated_at ?? '-' }}</td>
                                <td>
                                    <div class="dropdown">
                                        <a id="ActionNav" data-boundary="window" data-toggle="dropdown"
                                           aria-haspopup="true" aria-expanded="true">
                                            <i class="la la-ellipsis-v la-2x align-middle"></i>
                                        </a>
                                        <span aria-labelledby="ActionNav" class="dropdown-menu">
                                            <a class="dropdown-item" href="{{ route('symbol-groups.show', $symbol_group->id) }}">
                                                {{ __('content.show') }}
                                            </a>
                                            @can('delete-symbol_group')
                                                <a class="confirmation_dialog dropdown-item" data-url="{{ route('symbol-groups.destroy', $symbol_group->id) }}" data-method="DELETE">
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
                    @include('templates.pub.paginator', ['model' => $symbol_groups])
                </div>
            </div>
        </div>
    </div>

@endsection
