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
                <form class="form-horizontal" action="{{ route('flag-types.index') }}" method="GET"
                    class="form-horizontal">
                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" name="title" class="form-control" placeholder="{{ __('content.title') }}"
                                value="{{ $request->get('title') }}" />
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" name="comment" class="form-control" placeholder="{{ __('content.comment') }}"
                                value="{{ $request->get('comment') }}" />
                        </div>
                    </div>

                    <div class="form-group row mb-0">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                <i class="la la-search"></i> {{ __('content.search') }}
                            </button>
                            <a class="btn btn-outline-danger btn-loading" href="{{ route('flag-types.index') }}">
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
            <h4 class="card-title">{{ __('content.flag_types') }}</h4>
            <div class="heading-elements">

                @can('export-flag_type')
                    <a class="btn btn-warning text-white @if (count($flag_types) == '0') disabled @endif"
                        data-title="tooltip" data-original-title="{{ __('content.export_limit_note') }}"
                        href="{{ route('flag-types.export') }}{{ $request ? '?' . http_build_query($request->query()) : '' }}">
                        <i class="la la-download"></i>
                        <span class="d-lg-inline-block d-none">{{ __('content.export') }}</span>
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
                                <th>{{__('content.username')}}</th>
                                <th>{{ __('content.title') }}</th>
                                <th>{{ __('content.comment') }}</th>
                                <th>{{ __('content.executed_by') }}</th>
                                <th>{{ __('content.type') }}</th>
                                <th>{{ __('content.created_at') }}</th>
                                <th>{{ __('content.updated_at') }}</th>
                                <th>{{ __('content.action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $counter = ($flag_types->currentpage()-1) * $flag_types->perpage() + 1; @endphp
                            @forelse ($flag_types as $flag_type)
                                <tr>
                                    <td>{{ $counter++ }}</td>
                                    <td>{{ $flag_type->getCommentableUser()?->full_name ?? '-' }}</td>
                                    <td>{{ $flag_type->title }}</td>
                                    <td class="max-line-200">{{ $flag_type->comment }}</td>
                                    <td>{{ $flag_type->commenter?->full_name ?? __('content.system') }}</td>
                                    <td>{{ $flag_type->model_type ?? '-' }}</td>
                                    <td>{{ $flag_type->created_at ?? '-' }}</td>
                                    <td>{{ $flag_type->updated_at ?? '-' }}</td>
                                    <td>
                                        <div class="dropdown">
                                            <a id="ActionNav" data-boundary="window" data-toggle="dropdown"
                                                aria-haspopup="true" aria-expanded="true">
                                                <i class="la la-ellipsis-v la-2x align-middle"></i></a>
                                            </a>
                                            <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                <a class="dropdown-item" href="{{ route('flag-types.show', $flag_type->id) }}">
                                                    {{ __('content.show') }}
                                                </a>
                                                @can('delete-flag_type')
                                                    <a class="confirmation_dialog dropdown-item"
                                                        data-url="{{ route('flag-types.destroy', $flag_type->id) }}"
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
                                    <td colspan="8">{{ __('content.no_data_available') }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    @include('templates.pub.paginator', ['model' => $flag_types])
                </div>
            </div>
        </div>
    </div>

@endsection
