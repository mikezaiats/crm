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
                <form class="form-horizontal" action="{{ route('oauth-clients.index') }}" method="GET"
                      class="form-horizontal">
                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('name') ?? '' }}" name="name"
                                   placeholder="{{ __('content.name') }}" class="form-control"/>
                        </div>
                    </div>
                    <div class="form-group row mb-0">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                <i class="la la-search"></i> {{ __('content.search') }}
                            </button>
                            <a class="btn btn-outline-danger btn-loading"
                               href="{{ route('oauth-clients.index') }}">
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
            <h4 class="card-title">{{ __('content.oauth_clients') }}</h4>
            <div class="heading-elements">
                @can('create-oauth_client_config_key')
                    <a class="btn btn-dark" href="{{ route('oauth-client-config-keys.index') }}">
                        <span class="d-lg-inline-block d-none">{{ __('content.configuration_keys') }}</span></a>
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
                                <th>{{ __('content.id') }}</th>
                                <th>{{ __('content.name') }}</th>
                                <th>{{ __('content.type') }}</th>
                                <th>{{ __('content.secret') }}</th>
                                <th>{{ __('content.created_at') }}</th>
                                <th>{{ __('content.updated_at') }}</th>
                                <th>{{ __('content.action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (count($clients) > 0)
                                @php $counter = ($clients->currentpage()-1) * $clients->perpage() + 1; @endphp
                                @foreach ($clients as $client)
                                    <tr>
                                        <td>{{ $counter++ }}</td>
                                        <td>{{ $client->id ?? '-' }}</td>
                                        <td>{{ $client->name ?? '-' }}</td>
                                        <td>{{ $client->type ?? '-' }}</td>
                                        <td>{{ $client->secret ?? '-' }}</td>
                                        <td>{{ $client->created_at ?? '-' }}</td>
                                        <td>{{ $client->updated_at ?? '-' }}</td>
                                        <td>
                                            <div class="dropdown">
                                                <a id="ActionNav" data-boundary="window" data-toggle="dropdown"
                                                aria-haspopup="true" aria-expanded="true">
                                                    <i class="la la-ellipsis-v la-2x align-middle"></i></a>
                                                </a>
                                                <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                        <a class="dropdown-item"
                                                        href="{{ route('oauth-clients.show', $client->id) }}">
                                                            {{ __('content.show') }}
                                                        </a>

                                                    @can('edit-client-keys-oauth_client_config_key')
                                                        <a class="dropdown-item"
                                                        href="{{ route('oauth-client-config-keys.edit-client-keys' ,['client_id' => $client->id]) }}">
                                                                {{ __('content.configurations') }}
                                                            </a>
                                                    @endcan

                                                    @can('delete-oauth_client')
                                                        <a class="confirmation_dialog dropdown-item"
                                                        data-url="{{ route('oauth-clients.destroy', $client->id) }}"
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
                                    <td colspan="6">{{ __('content.no_data_available') }}</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                    @include('templates.pub.paginator', ['model' => $clients])
                </div>
            </div>
        </div>
    </div>

@endsection
