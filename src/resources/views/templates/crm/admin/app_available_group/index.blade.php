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
                <form class="form-horizontal" action="{{ route('app-available-groups.index') }}" method="GET"
                    class="form-horizontal">
                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('name') ?? '' }}" name="name"
                                placeholder="{{ __('content.username') }}" class="form-control" />
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('group_id') ?? '' }}" name="group_id"
                                placeholder="{{ __('content.group_id') }}" class="form-control" />
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('group') ?? '' }}" name="group"
                                placeholder="{{ __('content.group_name') }}" class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('referral') ?? '' }}" name="referral"
                                placeholder="{{ __('content.referral_name') }}" class="form-control" />
                        </div>
                    </div>
                    <div class="form-group row mb-0">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                <i class="la la-search"></i> {{ __('content.search') }}
                            </button>
                            <a class="btn btn-outline-danger btn-loading"
                                href="{{ route('app-available-groups.index', ['list_name' => request()->input('list_name')]) }}">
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
            <h4 class="card-title">{{ __('content.app_available_groups') }} </h4>
            <div class="heading-elements">
                @can('export-app_available_group')
                    <a class="btn btn-warning text-white @if (count($groups) == '0') disabled @endif"
                        data-title="tooltip" data-original-title="{{ __('content.export_limit_note') }}"
                        href="{{ route('app-available-groups.export') }}{{ $request ? '?' . http_build_query($request->query()) : '' }}">
                        <i class="la la-download"></i>
                        <span class="d-lg-inline-block d-none">{{ __('content.export') }}</span>
                    </a>
                @endcan

                @can('create-app_available_group')
                    <a class="btn btn-success" href="{{ route('app-available-groups.create') }}"><i
                            class="la la-plus"></i> {{ __('content.create') }}</a>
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
                                <th>{{ __('content.referral_name') }}</th>
                                <th>{{ __('content.username') }}</th>
                                <th>{{ __('content.group_id') }}</th>
                                <th>{{ __('content.group') }}</th>
                                <th>{{ __('content.created_at') }}</th>
                                <th>{{ __('content.updated_at') }}</th>
                                <th>{{ __('content.action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (count($groups) > 0)
                                @php $counter = ($groups->currentpage()-1) * $groups->perpage() + 1; @endphp
                                @foreach ($groups as $group)
                                    <tr>
                                        <td>{{ $counter++ }}</td>
                                        <td>{{ $group->application->appIdentifierId() ?? '-' }}</td>
                                        <td>{{ $group->application->appRelation?->parentApplication?->mainUser?->full_name ?? '-' }}</td>
                                        <td>{{ $group->application->mainUser->full_name ?? '-' }}</td>
                                        <td>{{ $group->mt_group_id ?? '-' }}</td>
                                        <td>{{ $group->mtGroup->name ?? '-' }}</td>
                                        <td>{{ $group->created_at ?? '-' }}</td>
                                        <td>{{ $group->updated_at ?? '-' }}</td>
                                        <td>
                                            <div class="dropdown">
                                                <a id="ActionNav" data-boundary="window" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                    <i class="la la-ellipsis-v la-2x align-middle"></i></a>
                                                </a>
                                                <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                    <a class="dropdown-item"
                                                        href="{{ route('app-available-groups.show', $group->id) }}">
                                                        {{ __('content.show') }}
                                                    </a>

                                                    @can('delete-app_available_group')
                                                        <a class="confirmation_dialog dropdown-item"
                                                            data-url="{{ route('app-available-groups.destroy', $group->id) }}"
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
                                    <td colspan="9">{{ __('content.no_data_available') }}</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                    @include('templates.pub.paginator', ['model' => $groups])
                </div>
            </div>
        </div>
    </div>

@endsection
