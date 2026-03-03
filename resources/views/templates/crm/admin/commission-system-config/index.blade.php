@extends('templates.crm.layout')
@section('content')
    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{ __('content.commission_system_config') }}</h4>
            <div class="heading-elements">
                @can('create-api_key')
                    <a class="btn btn-success" href="{{ route('commission-system-config.create') }}">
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
                                <th>{{ __('content.key') }}</th>
                                <th>{{ __('content.value') }}</th>
                                <th>{{ __('content.created_at') }}</th>
                                <th>{{ __('content.action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $counter = ($configs->currentpage()-1) * $configs->perpage() + 1; @endphp
                            @forelse ($configs as $config)
                                <tr>
                                    <td>{{ $counter++ }}</td>
                                    <td>{{ $config->key }}</td>
                                    <td>{{ $config->value }}</td>
                                    <td>{{ $config->created_at ?? '-' }}</td>
                                    <td>
                                        <div class="dropdown">
                                            <a id="ActionNav" data-boundary="window" data-toggle="dropdown"
                                                aria-haspopup="true" aria-expanded="true">
                                                <i class="la la-ellipsis-v la-2x align-middle"></i></a>
                                            </a>
                                            <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                <a class="dropdown-item"
                                                    href="{{ route('commission-system-config.show', $config->id) }}">{{ __('content.show') }}
                                                </a>
                                                @can('delete-api_key')
                                                    <a class="dropdown-item confirmation_dialog"
                                                        data-url="{{ route('commission-system-config.destroy', $config->id) }}"
                                                        data-method="DELETE" title="">
                                                        {{ __('content.delete') }}
                                                    </a>
                                                @endcan
                                            </span>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6">{{ __('content.no_data_available') }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    @include('templates.pub.paginator', ['model' => $configs])
                </div>
            </div>
        </div>
    </div>
@endsection
