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
                <form class="form-horizontal" action="{{ route('application-status-tags.index') }}" method="GET">
                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="type" class="form-control selectpicker"
                                data-live-search="true" data-live-search-placeholder="{{ __('content.type') }}" title="{{ __('content.type') }}">
                                <option value="">{{ __('content.type') }}</option>
                                @foreach ($statuses as $status)
                                    <option value="{{ $status }}" @if ($request->type == $status) selected @endif>
                                        {{ $status }}</option>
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
                                href="{{ route('application-status-tags.index') }}">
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
            <h4 class="card-title">{{ __('content.application_status_tags') }}</h4>
            <div class="heading-elements">
                @can('create-application_status_tag')
                    <a class="btn btn-success" href="{{ route('application-status-tags.create') }}">
                        <i class="la la-plus"></i> <span class="d-lg-inline-block d-none">{{ __('content.create') }}</span>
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
                                <th>{{ __('content.type') }}</th>
                                <th>{{ __('content.comment') }}</th>
                                <th>{{ __('content.created_at') }}</th>
                                <th>{{ __('content.updated_at') }}</th>
                                <th>{{ __('content.action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $counter = ($app_status_tags->currentpage()-1) * $app_status_tags->perpage() + 1; @endphp
                            @forelse($app_status_tags as $app_status_tag)
                                <tr>
                                    <td>{{ $counter++ }}</td>
                                    <td>{{ $app_status_tag->type }}</td>
                                    <td>{{ $app_status_tag->comment ?? '-' }}</td>
                                    <td>{{ $app_status_tag->created_at ?? '-' }}</td>
                                    <td>{{ $app_status_tag->updated_at ?? '-' }}</td>
                                    <td>
                                        <div class="dropdown">
                                            <a id="ActionNav" data-boundary="window" data-toggle="dropdown"
                                                aria-haspopup="true" aria-expanded="true">
                                                <i class="la la-ellipsis-v la-2x align-middle"></i>
                                            </a>
                                            <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                <a class="dropdown-item"
                                                    href="{{ route('application-status-tags.show', $app_status_tag->id) }}">
                                                    {{ __('content.show') }}
                                                </a>

                                                @can('delete-application_status_tag')
                                                    <a class="confirmation_dialog dropdown-item"
                                                        data-url="{{ route('application-status-tags.destroy', $app_status_tag->id) }}"
                                                        data-method="DELETE">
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
                    @include('templates.pub.paginator', ['model' => $app_status_tags])
                </div>
            </div>
        </div>
    </div>
@endsection
