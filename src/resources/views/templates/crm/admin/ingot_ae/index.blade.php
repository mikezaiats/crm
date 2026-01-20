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
                <form class="form-horizontal" action="{{ route('ingot-ae-clients.index') }}" method="GET" class="form-horizontal">
                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('name') ?? '' }}" name="name"
                                placeholder="{{ __('content.name') }}" class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('email') ?? '' }}" name="email"
                                placeholder="{{ __('content.email') }}" class="form-control" />
                        </div>

                            <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('country') ?? '' }}" name="country"
                                placeholder="{{ __('content.country') }}" class="form-control" />
                        </div>
                    </div>

                    <div class="form-group row mb-0">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                <i class="la la-search"></i> {{ __('content.search') }}
                            </button>
                            <a class="btn btn-outline-danger btn-loading" href="{{ route('ingot-ae-clients.index') }}">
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
            <h4 class="card-title">{{ __('content.ingot_ae_registers') }}</h4>
            <div class="heading-elements">

            </div>
        </div>
        <div class="card-content">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>{{ __('content.app_id') }}</th>
                                <th>{{ __('content.name') }}</th>
                                <th>{{ __('content.country') }}</th>
                                <th>{{ __('content.email') }}</th>
                                <th>{{ __('content.phone') }}</th>
                                <th>{{ __('content.account_manager') }}</th>
                                <th>{{ __('content.created_at') }}</th>
                                @can('delete-ingot_ae_clients')
                                    <th>{{ __('content.action') }}</th>
                                @endcan
                            </tr>
                        </thead>
                        <tbody>
                            @if (count($clients) > 0)
                                @php $counter = ($clients->currentpage()-1) * $clients->perpage() + 1; @endphp
                                @foreach ($clients as $client)
                                    <tr>
                                        <td>{{ $counter++ }}</td>
                                        <td>{{ $client->application_id ?? '-' }}</td>
                                        <td>{{ $client->name ?? '-' }}</td>
                                        <td>{{ $client->country ?? '-' }}</td>
                                        <td>{{ $client->email ?? '-' }}</td>
                                        <td>{{ $client->phone ?? '-' }}</td>
                                        <td>{{ $client->account_manager ?? '-' }}</td>
                                        <td>{{ $client->created_at ?? '-' }}</td>
                                        @can('delete-ingot_ae_clients')
                                            <td>
                                                <div class="dropdown">
                                                    <a id="ActionNav" data-boundary="window" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                        <i class="la la-ellipsis-v la-2x align-middle"></i>
                                                    </a>
                                                    <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                        <a class="dropdown-item confirmation_dialog"
                                                            data-url="{{ route('ingot-ae-clients.destroy', $client->id) }}"
                                                            data-method="DELETE">
                                                            {{ __('content.delete') }}
                                                        </a>
                                                    </span>
                                                </div>
                                            </td>
                                        @endcan
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="@can('delete-ingot_ae_clients') 9 @else 8 @endif">
                                        {{ __('content.no_data_available') }}
                                    </td>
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
