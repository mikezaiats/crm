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
                <form class="form-horizontal" action="{{ route('user-sessions.index') }}" method="GET"
                    class="form-horizontal">
                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->name ?? '' }}" name="name"
                                placeholder="{{ __('content.name') }}" class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('ip_address') ?? '' }}"
                                name="ip_address" placeholder="{{ __('content.ip_address') }}"
                                class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="visitor_type" class="form-control">
                                <option value="">- {{ __('content.visitor_types') }} -</option>
                                @foreach ($visitors as $visitor)
                                    <option @if ($request->get('visitor_type') == $visitor) selected @endif>
                                        {{ $visitor }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="form-group row mb-0">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                <i class="la la-search"></i> {{ __('content.search') }}
                            </button>
                            <a class="btn btn-outline-danger btn-loading"
                                href="{{ route('user-sessions.index') }}">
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
            <h4 class="card-title">{{ __('content.user_sessions') }}</h4>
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
                                <th>{{ __('content.user_name') }}</th>
                                <th>{{ __('content.ip_address') }}</th>
                                <th>{{ __('content.last_activity') }}</th>
                                @can('delete-user_session')
                                    <th>{{ __('content.action') }}</th>
                                @endcan
                            </tr>
                        </thead>
                        <tbody>
                            @if (count($users_sessions) > 0)
                                @php $counter = ($users_sessions->currentpage()-1) * $users_sessions->perpage() + 1; @endphp
                                @foreach ($users_sessions as $session)
                                    <tr>
                                        <td>{{ $counter++ }}</td>
                                        <td>{{ $session->user->full_name ?? '-' }}</td>
                                        <td>{{ $session->ip_address ?? '-' }}</td>
                                        <td>{{ $session->last_activity ?? '-' }}</td>
                                        @can('delete-user_session')
                                            <td>
                                                <button class="btn btn-sm btn-danger confirmation_dialog"
                                                    data-url="{{ route('user-sessions.destroy', $session->id) }}"
                                                    data-method="DELETE"
                                                    title="{{ __('content.delete') }}">
                                                    <i class="las la-times"></i>
                                                </button>
                                            </td>
                                        @endcan
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="@can('delete-user_session') 5 @else 4 @endcan">
                                        {{ __('content.no_data_available') }}</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                    @include('templates.pub.paginator', ['model' => $users_sessions])
                </div>
            </div>
        </div>
    </div>

@endsection
