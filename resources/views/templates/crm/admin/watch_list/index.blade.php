@extends('templates.crm.layout')
@section('content')

    <section>
        <div class="row">
            <div class="col-12">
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
                            <form class="form-horizontal" action="{{ route('watch-lists.index') }}" method="GET"
                                class="form-horizontal">
                                <div class="form-group row mb-0">
                                    <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                                        <input type="text" value="{{ $request->name ?? '' }}" name="name"
                                            placeholder="{{ __('content.name') }}" class="form-control" />
                                    </div>
                                </div>
                                <div class="form-group row mb-0">
                                    <div class="col-xl-12 col-lg-12 col-md-12">
                                        <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                            <i class="la la-search"></i> {{ __('content.search') }}
                                        </button>
                                        <a class="btn btn-outline-danger btn-loading"
                                            href="{{ route('watch-lists.index') }}">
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
                        <h4 class="card-title">{{ __('content.watch_lists') }} </h4>
                        <div class="heading-elements">
                            @can('create-watch_list')
                                <a class="btn btn-success" href="{{ route('watch-lists.create') }}"> <i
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
                                            <th>{{ __('content.owner') }}</th>
                                            <th>{{ __('content.name') }}</th>
                                            <th>{{ __('content.applications') }}</th>
                                            <th>{{ __('content.mt_accounts') }}</th>
                                            <th>{{ __('content.created_at') }}</th>
                                            <th>{{ __('content.action') }}</th>
                                        </tr>
                                    </thead>
                                    @if (count($watchLists) > 0)
                                        <tbody>
                                            @php $counter = ($watchLists->currentpage()-1) * $watchLists->perpage() + 1; @endphp
                                            @foreach ($watchLists as $list)
                                                <tr>
                                                    <td>{{ $counter++ }}</td>
                                                    <td>{{ $list->user->first_name }}
                                                        {{ $list->user->last_name ?? '' }}</td>
                                                    <td>{{ ucfirst($list->name) }}</td>
                                                    <td>{{ $list->WatchListApplications->count() }}</td>
                                                    <td>{{ $list->WatchListMtAccounts->count() }}</td>
                                                    <td>{{ $list->created_at ?? '-' }}</td>
                                                    <td>
                                                        <div class="dropdown">
                                                            <a id="ActionNav" data-boundary="window" data-toggle="dropdown"
                                                                aria-haspopup="true" aria-expanded="true">
                                                                <i class="la la-ellipsis-v la-2x align-middle"></i></a>
                                                            </a>
                                                            <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                                <a class="dropdown-item"
                                                                    href="{{ route('watch-lists.show', $list->id) }}">
                                                                    {{ __('content.show') }}
                                                                </a>

                                                                @can('delete-watch_list')
                                                                    <a class="confirmation_dialog dropdown-item"
                                                                        data-url="{{ route('watch-lists.destroy', $list->id) }}"
                                                                        data-method="DELETE">
                                                                        {{ __('content.delete') }}
                                                                    </a>
                                                                @endcan

                                                                @can('view-manage_application')
                                                                    <a class="dropdown-item" data-placement="top"
                                                                        data-title="tooltip"
                                                                        title="{{ __('content.applications') }}"
                                                                        href="{{ route('manage-applications.index', ['watch_list_id' => $list->id]) }}">
                                                                        {{ __('content.applications') }}
                                                                    </a>
                                                                @endcan

                                                                @can('view-manage_mt_account')
                                                                    <a class="dropdown-item" data-placement="top"
                                                                        data-title="tooltip"
                                                                        title="{{ __('content.mt_accounts') }}"
                                                                        href="{{ route('manage-mt-accounts.index', ['watch_list_id' => $list->id]) }}">
                                                                        {{ __('content.mt_accounts') }}
                                                                    </a>
                                                                @endcan
                                                            </span>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    @else
                                        <tr>
                                            <td colspan="6">{{ __('content.no_data_available') }}</td>
                                        </tr>
                                    @endif
                                </table>
                                @include('templates.pub.paginator', ['model' => $watchLists])
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
