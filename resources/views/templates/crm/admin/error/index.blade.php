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
                <form class="form-horizontal" action="{{ route('error-logs.index') }}" method="GET"
                    class="form-horizontal">
                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('name') ?? '' }}" name="name"
                                placeholder="{{ __('content.name') }}" class="form-control" />
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="status" class="form-control selectpicker">
                                <option value="">- {{ __('content.status') }} -</option>
                                @foreach ($statuses as $key => $value)
                                    <option value="{{ $key }}"
                                        @if ($request->get('status') != '' && $request->get('status') == $key) selected @endif>{{ $value }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('model') ?? '' }}" name="model"
                                placeholder="{{ __('content.model') }}" class="form-control" />
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('error') ?? '' }}" name="error"
                                placeholder="{{ __('content.error') }}" class="form-control" />
                        </div>
                    </div>
                    <div class="form-group row mb-0">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                <i class="la la-search"></i> {{ __('content.search') }}
                            </button>
                            <a class="btn btn-outline-danger btn-loading"
                                href="{{ route('error-logs.index') }}">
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
            <h4 class="card-title">{{ __('content.errors_log') }}</h4>
            <div class="heading-elements">
                @can('export-error_log')
                    <a class="btn btn-warning text-white @if (count($errors) == '0') disabled @endif"
                        data-title="tooltip" data-original-title="{{ __('content.export_limit_note') }}"
                        href="{{ route('error-logs.export') }}{{ $request ? '?' . http_build_query($request->query()) : '' }}">
                        <i class="la la-download"></i>
                        <span class="d-lg-inline-block d-none">{{ __('content.export') }}</span>
                    </a>
                @endcan

                @can('delete-error_log')
                    <a class="btn btn-danger text-white confirmation_dialog"
                        data-url="{{ route('error-logs.delete-all') }}" data-method="get">
                        <i class="las la-times"></i> <span
                            class="d-lg-inline-block d-none">{{ __('content.delete_all') }}</span>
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
                                <th>{{ __('content.username') }}</th>
                                <th>{{ __('content.model') }}</th>
                                <th>{{ __('content.error') }}</th>
                                <th>{{ __('content.ip_address') }}</th>
                                <th>{{ __('content.status') }}</th>
                                <th>{{ __('content.created_at') }}</th>
                                <th>{{ __('content.action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (count($errors) > 0)
                                @php $counter = ($errors->currentpage()-1) * $errors->perpage() + 1; @endphp
                                @foreach ($errors as $error)
                                    <tr>
                                        <td>{{ $counter++ }}</td>
                                        <td>
                                            @if(isset($error->user->application_id))
                                                @can('view-manage_application')
                                                    <a class="border-dashed" target="_blank" href="{{ route('manage-applications.show', $error->user->application_id) }}">
                                                        {{ $error->user->full_name ?? '-' }}
                                                    </a>
                                                @endcan
                                            @else
                                                {{ $error->user->full_name ?? '-' }}
                                            @endif
                                        </td>
                                        <td>{{ $error->table_name ?? '-' }}</td>
                                        <td>
                                            <a class="border-dashed" target="_blank" href="{{ route('error-logs.show', $error->id) }}">
                                                {{ Str::limit($error->error, 100) }}
                                            </a>
                                        </td>
                                        <td>{{ $error->ip_address }}</td>
                                        <td>
                                            <div class="status badge @if ($error::$statuses[$error->status] == 'Pending') badge-outline-warning
                                                @elseif($error::$statuses[$error->status] == 'Resolved')
                                                badge-outline-success @endif">
                                                {{ $error::$statuses[$error->status] }}
                                            </div>
                                        </td>
                                        <td>{{ $error->created_at ?? '-' }}</td>
                                        <td>
                                            <div class="dropdown">
                                                <a id="ActionNav" data-boundary="window" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                    <i class="la la-ellipsis-v la-2x align-middle"></i></a>
                                                </a>
                                                <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                    <a class="dropdown-item"
                                                        href="{{ route('error-logs.show', $error->id) }}">
                                                        {{ __('content.show') }}
                                                    </a>

                                                    @can('delete-error_log')
                                                        <a class="confirmation_dialog dropdown-item"
                                                            data-url="{{ route('error-logs.destroy', $error->id) }}"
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
                    @include('templates.pub.paginator', ['model' => $errors])
                </div>
            </div>
        </div>
    </div>

@endsection
