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
                <form class="form-horizontal" class="form-horizontal">
                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('name') ?? '' }}" name="name"
                                placeholder="{{ __('content.name') }}" class="form-control" />
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="email" value="{{ $request->get('email') ?? '' }}" name="email"
                                placeholder="{{ __('content.email') }}" class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="from_date">{{ __('content.from') }}</span>
                                </div>
                                <input type="date" class="form-control" name="from_date" aria-describedby="from_date"
                                    value="{{ $request->from_date ?? '' }}">
                            </div>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="to_date">{{ __('content.to') }}</span>
                                </div>
                                <input type="date" class="form-control" name="to_date" aria-describedby="to_date"
                                    value="{{ $request->to_date ?? '' }}">
                            </div>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="sort_by" class="form-control text-capitalize selectpicker"
                                data-live-search="true" data-live-search-placeholder="{{ __('content.sort') }}"
                                title="{{ __('content.sort') }}">
                                <option selected value="created_at">{{ __('content.created_at') }}</option>
                                <option @if ($request->get('sort_by') == 'name') selected @endif value="name">
                                    {{ __('content.name') }}</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group row mb-0">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                <i class="la la-search"></i> {{ __('content.search') }}
                            </button>
                            <a class="btn btn-outline-danger btn-loading"
                                href="{{ route('duplicate-application-reports.index') }}">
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
            <h4 class="card-title">{{ __('content.similar_apps') }}</h4>
            <div class="heading-elements"></div>
        </div>
        <div class="card-content">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>{{ __('content.name') }}</th>
                                <th>{{ __('content.email') }}</th>
                                <th>{{ __('content.created_at') }}</th>
                                @can('view-manage_application')
                                    <th>{{ __('content.action') }}</th>
                                @endcan
                            </tr>
                        </thead>
                        <tbody>
                            @if (count($users) > 0)
                                @foreach ($users as $name => $user)
                                    <tr>
                                        <td rowspan="{{ count($user) + 1 }}">{{ $loop->index + 1 }}</td>
                                        <td rowspan="{{ count($user) + 1 }}">{{ $name }}</td>
                                        @foreach ($user as $u)
                                    <tr>
                                        <td>
                                            {{ $u->email }}
                                        </td>
                                        <td>
                                            {{ $u->created_at }}
                                        </td>
                                        @can('view-manage_application')
                                            <td>
                                                <div class="dropdown">
                                                    <a id="ActionNav" data-boundary="window" data-toggle="dropdown"
                                                        aria-haspopup="true" aria-expanded="true">
                                                        <i class="la la-ellipsis-v la-2x align-middle"></i></a>
                                                    </a>
                                                    <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                        <a target="_blank"
                                                            href="{{ route('manage-applications.show', $u->application_id) }}"
                                                            class="dropdown-item">{{ __('content.show') }}</a>


                                                        @can('archive-manage_application')
                                                            @if ($u->application->archivedApplication)
                                                                <a class="dropdown-item confirmation_dialog"
                                                                    data-url="{{ route('manage-applications.archive', ['param' => $u->application->archivedApplication->id]) }}"
                                                                    data-method="POST">
                                                                    <i class="la la-clipboard"></i> {{ __('content.unarchive') }}
                                                                </a>
                                                            @else
                                                                <a href="#"
                                                                    onclick="return showAppStatusAppModal(this, {{ $u->application->id }}, 'archive')"
                                                                    class="dropdown-item" data-placement="top"
                                                                    data-title="tooltip">
                                                                    {{ __('content.archive') }}
                                                                </a>
                                                            @endif
                                                        @endcan

                                                        @can('enable-disable-manage_application')
                                                            @if ($u->application->disabledApplication)
                                                                <a class="dropdown-item confirmation_dialog"
                                                                    data-url="{{ route('manage-applications.enable-disable', ['param' => $u->application->disabledApplication->id]) }}"
                                                                    data-method="POST">
                                                                    <i class="la la-clipboard"></i> {{ __('content.enable') }}
                                                                </a>
                                                            @else
                                                                <a href="#"
                                                                    onclick="return showAppStatusAppModal(this, {{ $u->application->id }}, 'disable')"
                                                                    class="dropdown-item" data-placement="top"
                                                                    data-title="tooltip">
                                                                     {{ __('content.disable') }}
                                                                </a>
                                                            @endif
                                                        @endcan

                                                        @can('duplicate-manage_application')
                                                            <a class="dropdown-item confirmation_dialog"
                                                                data-url="{{ route('manage-applications.duplicate', ['param' => $u->application->id]) }}"
                                                                data-method="POST">
                                                                {{ __('content.duplicate') }}
                                                            </a>
                                                        @endcan
                                                    </span>
                                                </div>
                                            </td>
                                        @endcan
                                    </tr>
                                @endforeach
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="@can('view-manage_application') 5 @else 4 @endcan">
                                    {{ __('content.no_data_available') }}</td>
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
