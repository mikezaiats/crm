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
                <form action="{{ route('applications.index') }}" method="GET" class="form-horizontal">
                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="app_type_id" class="form-control selectpicker"
                                data-live-search="true" data-live-search-placeholder="{{ __('content.application_types') }}"
                                title="{{ __('content.application_types') }}">
                                <option value="">{{ __('content.application_types') }}</option>
                                @foreach ($app_types as $app_type)
                                    <option value="{{ $app_type->id }}" @if ($request->app_type_id == $app_type->id) selected @endif>
                                        {{ $app_type->display_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input class="form-control" type="text" name="name" value="{{ $request->name ?? '' }}"
                                placeholder="{{ __('content.name') }}">
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input class="form-control" type="email" name="email" value="{{ $request->email ?? '' }}"
                                placeholder="{{ __('content.email') }}">
                        </div>


                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <div class="custom-control custom-checkbox custom-control-inline">
                                <input type="checkbox" value="1" class="custom-control-input" id="approved" name="approved"
                                    @if ($request->get('approved')) checked @endif>
                                <label class="custom-control-label" for="approved">{{ __('content.approved') }}</label>
                            </div>
                            <div class="custom-control custom-checkbox custom-control-inline">
                                <input type="checkbox" value="1" class="custom-control-input" id="disabled" name="disabled"
                                    @if ($request->get('disabled')) checked @endif>
                                <label class="custom-control-label" for="disabled">{{ __('content.disabled') }}</label>
                            </div>
                            <div class="custom-control custom-checkbox custom-control-inline">
                                <input type="checkbox" value="1" class="custom-control-input" id="trashed" name="trashed"
                                    @if ($request->get('trashed')) checked @endif>
                                <label class="custom-control-label" for="trashed">{{ __('content.show_trashed') }}</label>
                            </div>
                        </div>
                    </div>
                    <div class="form-group row mb-0">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                <i class="la la-search"></i> {{ __('content.search') }}
                            </button>
                            <a class="btn btn-outline-danger btn-loading" href="{{ route('applications.index') }}">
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
            <h4 class="card-title">{{ __('content.applications') }}</h4>
            <div class="heading-elements">
                @can('view-user')
                    <a class="btn btn-dark" href="{{ route('users.index') }}"> <i class="la la-user"></i>
                        <span class="d-lg-inline-block d-none">{{ __('content.users') }}</span></a>
                @endcan

                @can('create-application')
                    <a class="btn btn-success" href="{{ route('applications.create') }}"><i class="la la-plus"></i> <span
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
                                <th>{{ __('content.user_name') }}</th>
                                <th>{{ __('content.email') }}</th>
                                <th>{{ __('content.account_type') }}</th>
                                <th>{{ __('content.source') }}</th>
                                <th>{{ __('content.created_at') }}</th>
                                <th>{{ __('content.updated_at') }}</th>
                                <th>{{ __('content.action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (count($applications) > 0)
                                @php $counter = ($applications->currentpage()-1) * $applications->perpage() + 1; @endphp
                                @foreach ($applications as $application)
                                    <tr>
                                        <td>{{ $counter++ }}</td>
                                        <td>
                                            @foreach ($application->user as $user)
                                                {{ $loop->first ? '' : ', ' }}
                                                {{ $user->getUserHolderName() }}
                                            @endforeach
                                        </td>
                                        <td>
                                            @foreach ($application->user as $user)
                                                {{ $loop->first ? '' : ', ' }}
                                                {{ $user->email }}
                                            @endforeach
                                        </td>
                                        <td>{{ $application->appType->display_name ?? '-' }}</td>
                                        <td>{{ $application->affiliateWebsite->name ?? '-' }}</td>
                                        <td>{{ $application->created_at ?? '-' }}</td>
                                        <td>{{ $application->updated_at ?? '-' }}</td>
                                        <td>
                                            <div class="dropdown">
                                                <a id="ActionNav" data-boundary="window" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                    <i class="la la-ellipsis-v la-2x align-middle"></i></a>
                                                </a>
                                                <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                    <a class="dropdown-item"
                                                        href="{{ route('applications.show', $application['id']) }}">
                                                        {{ __('content.show') }}
                                                    </a>

                                                    @can('delete-application')
                                                        <a class="confirmation_dialog dropdown-item"
                                                            data-url="{{ route('applications.destroy', $application['id']) }}"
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
                                    <td colspan="8">{{ __('content.no_data_available') }}</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                    @include('templates.pub.paginator', ['model' => $applications])
                </div>
            </div>
        </div>
    </div>

@endsection
