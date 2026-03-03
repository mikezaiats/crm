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
                <form class="form-horizontal" action="{{ route('user-restrictions.index') }}"
                    method="GET" class="form-horizontal">
                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('application_id') ?? '' }}" name="application_id"
                                   placeholder="{{ __('content.application_id') }}" class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('email') ?? '' }}" name="email"
                                placeholder="{{ __('content.email') }}" class="form-control" />
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('name') ?? '' }}" name="name"
                                placeholder="{{ __('content.name') }}" class="form-control" />
                        </div>
                    </div>
                    <div class="form-group row mb-0">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                <i class="la la-search"></i> {{ __('content.search') }}
                            </button>
                            <a class="btn btn-outline-danger btn-loading"
                                href="{{ route('user-restrictions.index') }}">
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
            <h4 class="card-title">{{ __('content.user-restrictions') }}</h4>
            <div class="heading-elements">
                @can('create-user_restriction')
                    <a class="btn btn-success" href="{{ route('user-restrictions.create') }}"><i
                            class="la la-plus"></i> <span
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
                                <th>{{ __('content.user') }}</th>
                                <th>{{ __('content.application_id') }}</th>
                                <th>{{ __('content.email') }}</th>
                                <th>{{ __('content.ip_addresses') }}</th>
                                <th>{{ __('content.blocked_actions') }}</th>
                                <th>{{ __('content.created_at') }}</th>
                                <th>{{ __('content.updated_at') }}</th>
                                <th>{{ __('content.actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (count($users) > 0)
                                @php $counter = ($users->currentpage()-1) * $users->perpage() + 1; @endphp
                                @foreach ($users as $user)
                                    <tr>
                                        <td>{{ $counter++ }} </td>
                                        <td>{{ $user->user->fullname }}</td>
                                        <td>{{ $user->user->application_id }}</td>
                                        <td>{{ $user->user->email }}</td>
                                        <td>
                                            @if($user->ip_addresses)
                                                @foreach ($user->ip_addresses as $ip)
                                                    <span class="badge badge-primary">{{ $ip }}</span>
                                                @endforeach
                                            @else
                                                <span class="badge badge-primary">{{ __('content.none') }}</span>
                                            @endif
                                        </td>
                                        <td>

                                            @foreach ($user->action_bitmask_column as $action)
                                                <span class="badge badge-primary">{{ $action }}</span>
                                            @endforeach
                                        </td>
                                        <td>{{ $user->created_at ?? '-' }}</td>
                                        <td>{{ $user->updated_at ?? '-' }}</td>
                                        <td>
                                            <div class="dropdown">
                                                <a id="ActionNav" data-boundary="window" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                    <i class="la la-ellipsis-v la-2x align-middle"></i></a>
                                                <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                    <a class="dropdown-item"
                                                        href="{{ route('user-restrictions.show', $user->id) }}">
                                                        {{ __('content.show') }}
                                                    </a>

                                                    @can('delete-user_restriction')
                                                        <a class="confirmation_dialog dropdown-item"
                                                            data-url="{{ route('user-restrictions.destroy', $user->id) }}"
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
                                    <td colspan="9">{{ __('content.no_data_available') }}</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                    @include('templates.pub.paginator', ['model' => $users])
                </div>
            </div>
        </div>
    </div>

@endsection
