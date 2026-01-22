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
                <form class="form-horizontal" action="{{ route('mt-group-applications.index') }}" method="GET">
                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" name="app_id" class="form-control"
                                placeholder="{{ __('content.app_id') }}"
                                value="{{ request()->has('app_id') ? request()->get('app_id') : '' }}">
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" name="name" class="form-control"
                                placeholder="{{ __('content.name') }}"
                                value="{{ request()->has('name') ? request()->get('name') : '' }}">
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" name="mt_group" class="form-control"
                                placeholder="{{ __('content.mt_group') }}"
                                value="{{ request()->has('mt_group') ? request()->get('mt_group') : '' }}">
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" name="keyword" class="form-control"
                                placeholder="{{ __('content.keyword') }}"
                                value="{{ request()->has('keyword') ? request()->get('keyword') : '' }}">
                        </div>
                    </div>

                    <div class="form-group row mb-0">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                <i class="la la-search"></i> {{ __('content.search') }}
                            </button>
                            <a class="btn btn-outline-danger btn-loading" href="{{ route('mt-group-applications.index') }}">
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
            <h4 class="card-title">{{ __('content.custom_referral_links') }}</h4>
            <div class="heading-elements">
                @can('create-mt_group_application')
                    <a class="btn btn-success" href="{{ route('mt-group-applications.create') }}">
                        <i class="la la-plus"></i> <span
                            class="d-lg-inline-block d-none">{{ __('content.create') }}</span>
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
                                <th>{{ __('content.app_id') }}</th>
                                <th>{{ __('content.name') }}</th>
                                <th>{{ __('content.mt_group') }}</th>
                                <th>{{ __('content.keyword') }}</th>
                                <th>{{ __('content.created_at') }}</th>
                                <th>{{ __('content.updated_at') }}</th>
                                <th>{{ __('content.action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (count($applications) > 0)
                                @php $counter = ($applications->currentpage()-1) * $applications->perpage() + 1; @endphp
                                @foreach ($applications as $link)
                                    <tr>
                                        <td>{{ $counter++ }}</td>
                                        <td>{{ $link->application->appIdentifierId() }}</td>
                                        <td>
                                            @can('view-manage_application')
                                                <a target="_blank" class="border-dashed" href="{{ route('manage-applications.show', $link->application_id) }}">
                                            @endcan
                                                {{ $link->application->mainUser?->full_name ?? '-' }}
                                            @can('view-manage_application')
                                                </a>
                                            @endcan
                                        </td>
                                        <td>{{ $link->mtGroup?->name ?? '-' }}</td>
                                        <td>{{ !blank($link->keyword) ? $link->keyword : '-' }}</td>
                                        <td>{{ $link->created_at ?? '-' }}</td>
                                        <td>{{ $link->updated_at ?? '-' }}</td>
                                        <td>
                                            <div class="dropdown">
                                                <a id="ActionNav_{{ $link->id }}" data-boundary="window" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                    <i class="la la-ellipsis-v la-2x align-middle"></i></a>
                                                </a>
                                                <span aria-labelledby="ActionNav_{{ $link->id }}" class="dropdown-menu">
                                                    <a href="{{ route('mt-group-applications.show', $link->id) }}"
                                                        class="dropdown-item">
                                                        {{ __('content.show') }}
                                                    </a>
                                                    @can('delete-mt_group_application')
                                                        <a class="dropdown-item confirmation_dialog"
                                                            data-url="{{ route('mt-group-applications.destroy', $link->id) }}"
                                                            data-method="DELETE" data-placement="top"
                                                            data-title="tooltip">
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
                                    <td colspan="5">{{ __('content.no_data_available') }}</td>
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
