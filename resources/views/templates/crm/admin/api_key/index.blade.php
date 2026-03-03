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
                <form class="form-horizontal" action="{{ route('api-keys.index') }}" method="GET" class="form-horizontal">
                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('name') ?? '' }}" name="name"
                                placeholder="{{ __('content.name') }}" class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('key') ?? '' }}" name="key"
                                placeholder="{{ __('content.key') }}" class="form-control" />
                        </div>
                    </div>
                    <div class="form-group row mb-0">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                <i class="la la-search"></i> {{ __('content.search') }}
                            </button>
                            <a class="btn btn-outline-danger btn-loading" href="{{ route('api-keys.index') }}">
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
            <h4 class="card-title">{{ __('content.api_keys') }}</h4>
            <div class="heading-elements">
                @can('create-api_key')
                    <a class="btn btn-success" href="{{ route('api-keys.create') }}"> <i class="la la-plus"></i> <span
                            class="d-lg-inline-block d-none">{{ __('content.create') }}</span></a>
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
                                <th>{{ __('content.key') }}</th>
                                <th>{{ __('content.events_count') }}</th>
                                <th>{{ __('content.last_use_date') }}</th>
                                <th>{{ __('content.status') }}</th>
                                <th>{{ __('content.created_at') }}</th>
                                <th>{{ __('content.action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $counter = ($api_keys->currentpage()-1) * $api_keys->perpage() + 1; @endphp
                            @forelse ($api_keys as $key)
                                <tr>
                                    <td>{{ $counter++ }}</td>
                                    <td>{{ $key->name }}</td>
                                    <td>{{ string_mask($key->key) }}</td>
                                    <td>{{ trans_choice('content.event_number', $key->access_events_count) ?? '-' }}</td>
                                    <td>{{ $key->latest_event_created_at ?? '-' }}</td>
                                    <td>
                                        @php $statuses = $key::$statuses @endphp
                                        @if (array_key_exists($key->status, $statuses))
                                            {{ $key::$statuses[$key->status] }}
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td>{{ $key->created_at ?? '-' }}</td>
                                    <td>
                                        <div class="dropdown">
                                            <a id="ActionNav" data-boundary="window" data-toggle="dropdown"
                                                aria-haspopup="true" aria-expanded="true">
                                                <i class="la la-ellipsis-v la-2x align-middle"></i></a>
                                            </a>
                                            <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                <a class="dropdown-item"
                                                    href="{{ route('api-keys.show', $key->id) }}">{{ __('content.show') }}
                                                </a>
                                                @can('delete-api_key')
                                                    <a class="dropdown-item confirmation_dialog"
                                                        data-url="{{ route('api-keys.destroy', $key->id) }}"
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
                                    <td colspan="8">{{ __('content.no_data_available') }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    @include('templates.pub.paginator', ['model' => $api_keys])
                </div>
            </div>
        </div>
    </div>

@endsection
