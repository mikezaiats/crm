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
                <form class="form-horizontal" action="{{ route('seminars.index') }}" method="GET">
                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('name') ?? '' }}" name="name"
                                placeholder="{{ __('content.name') }}" class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="start_from">{{ __('content.start_from') }}</span>
                                </div>
                                <input type="date" class="form-control" name="start_from" aria-describedby="start_from"
                                    value="{{ $request->start_from ?? '' }}">
                            </div>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="start_to">{{ __('content.start_to') }}</span>
                                </div>
                                <input type="date" class="form-control" name="start_to" aria-describedby="start_to"
                                    value="{{ $request->start_to ?? '' }}">
                            </div>
                        </div>

                    </div>
                    <div class="form-group row mb-0">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                <i class="la la-search"></i> {{ __('content.search') }}
                            </button>
                            <a class="btn btn-outline-danger btn-loading" href="{{ route('seminars.index') }}">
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
            <h4 class="card-title">{{ __('content.seminars') }}</h4>
            <div class="heading-elements">
                @can('create-seminar')
                    <a class="btn btn-success" href="{{ route('seminars.create') }}"><i class="la la-plus"></i> <span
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
                                <th>{{ __('content.start_time') }}</th>
                                <th>{{ __('content.end_time') }}</th>
                                <th>{{ __('content.reg_count') }}</th>
                                <th>{{ __('content.available_on') }}</th>
                                <th>{{ __('content.language') }}</th>
                                <th>{{ __('content.location') }}</th>
                                <th>{{ __('content.created_at') }}</th>
                                <th>{{ __('content.action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (count($seminars) > 0)
                                @php $counter = ($seminars->currentpage()-1) * $seminars->perpage() + 1; @endphp
                                @foreach ($seminars as $seminar)
                                    <tr>
                                        <td>{{ $counter++ }}</td>
                                        <td>{{ $seminar->name }}</td>
                                        <td>{{ date('Y-m-d h:i', strtotime($seminar->start_time)) ?? '-' }}</td>
                                        <td>{{ date('Y-m-d h:i', strtotime($seminar->end_time)) ?? '-' }}</td>
                                        <td>{{ $seminar->seminar_users_count ?? 0 }}</td>
                                        <td>{{ $seminar->affiliate_website_name ?? '-' }}</td>
                                        <td>{{ $seminar->language_abbreviation ?? '-' }}</td>
                                        <td>{{ $seminar->location ?? '-' }}</td>
                                        <td>{{ $seminar->created_at ?? '-' }}</td>
                                        <td>
                                            <div class="dropdown">
                                                <a id="ActionNav" data-boundary="window" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                    <i class="la la-ellipsis-v la-2x align-middle"></i>
                                                </a>
                                                <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                    <a class="dropdown-item"
                                                        href="{{ route('seminars.show', $seminar->id) }}">
                                                        {{ __('content.show') }}
                                                    </a>

                                                    @can('delete-seminar')
                                                        <a class="confirmation_dialog dropdown-item"
                                                            data-url="{{ route('seminars.destroy', $seminar->id) }}"
                                                            data-method="DELETE">
                                                            {{ __('content.delete') }}
                                                        </a>
                                                    @endcan
                                                    <a class="dropdown-item"
                                                        href="{{ route('seminar-users', $seminar->id) }}">
                                                        {{ __('content.users') }}
                                                    </a>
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
                    @include('templates.pub.paginator', ['model' => $seminars])
                </div>
            </div>
        </div>
    </div>

@endsection
