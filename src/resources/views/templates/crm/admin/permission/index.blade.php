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
                <form class="form-horizontal" action="{{ route('permissions.index') }}" method="GET" class="form-horizontal">
                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="table" class="form-control selectpicker"
                                data-live-search="true" data-live-search-placeholder="{{ __('content.category') }}"
                                title="{{ __('content.category') }}">
                                <option value="">{{ __('content.category') }}</option>
                                @foreach ($tables as $table)
                                    <option @if ($request->get('table') == $table) selected @endif>{{ $table }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <div class="form-group mb-0">
                                <input type="text" name="permission" id="permission" class="form-control"
                                    value="{{ $request->get('permission') ?? '' }}" placeholder="Permission" />
                            </div>
                        </div>
                    </div>
                    <div class="form-group row mb-0">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                <i class="la la-search"></i> {{ __('content.search') }}
                            </button>
                            <a class="btn btn-outline-danger btn-loading" href="{{ route('permissions.index') }}">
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
            <h4 class="card-title">{{ __('content.permissions') }}</h4>
            <div class="heading-elements">
                @can('export-permission')
                    <a class="btn btn-warning text-white @if (count($permissions) == '0') disabled @endif"
                    data-title="tooltip" data-original-title="{{ __('content.export_limit_note') }}"
                    href="{{ route('permissions.export') }}{{ $request ? '?' . http_build_query($request->query()) : '' }}">
                        <i class="la la-download"></i>
                        <span class="d-lg-inline-block d-none">{{ __('content.export') }}</span>
                    </a>
                @endcan

                @can('create-permission')
                    <a class="btn btn-success" href="{{ route('permissions.create') }}"><i class="la la-plus"></i>
                        <span class="d-lg-inline-block d-none">{{ __('content.create') }}</span>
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
                                <th>{{ __('content.permissions') }}</th>
                                <th>{{ __('content.name') }}</th>
                                <th>{{ __('content.category') }}</th>
                                <th>{{ __('content.description') }}</th>
                                <th>{{ __('content.created_at') }}</th>
                                <th>{{ __('content.action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (count($permissions) > 0)
                                @php $counter = ($permissions->currentpage()-1) * $permissions->perpage() + 1; @endphp
                                @foreach ($permissions as $permission)
                                    <tr>
                                        <td>{{ $counter++ }}</td>
                                        <td>{{ $permission->permission }}</td>
                                        <td>{{ $permission->name }}</td>
                                        <td>{{ $permission->table }}</td>
                                        <td class="max-line-250">{{ $permission->description ?? '-' }}</td>
                                        <td>{{ $permission->created_at ?? '-' }}</td>
                                        <td>
                                            <div class="dropdown">
                                                <a id="ActionNav" data-boundary="window" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                    <i class="la la-ellipsis-v la-2x align-middle"></i></a>
                                                </a>
                                                <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                    <a class="dropdown-item"
                                                        href="{{ route('permissions.show', $permission->id) }}">
                                                        {{ __('content.show') }}
                                                    </a>

                                                    @can('delete-permission')
                                                        <a class="confirmation_dialog dropdown-item"
                                                            data-url="{{ route('permissions.destroy', $permission->id) }}"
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
                                    <td colspan="7">{{ __('content.no_data_available') }}</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                    @include('templates.pub.paginator', ['model' => $permissions])
                </div>
            </div>
        </div>
    </div>

@endsection
