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
                <form class="form-horizontal" action="{{ route('cronjob-configurations.index') }}" method="GET"
                    class="form-horizontal">
                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" name="name" class="form-control" placeholder="{{ __('content.name') }}"
                                value="{{ $request->get('name') }}" />
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" name="command" class="form-control" placeholder="{{ __('content.cron_signature') }}"
                                value="{{ $request->get('command') }}" />
                        </div>
                    </div>

                    <div class="form-group row mb-0">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                <i class="la la-search"></i> {{ __('content.search') }}
                            </button>
                            <a class="btn btn-outline-danger btn-loading" href="{{ route('cronjob-configurations.index') }}">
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
            <h4 class="card-title">{{ __('content.commands') }}</h4>
            <div class="heading-elements">
                @can('export-cronjob_configuration')
                    <a class="btn btn-warning text-white @if (count($cronjobs) == '0') disabled @endif"
                        data-title="tooltip" data-original-title="{{ __('content.export_limit_note') }}"
                        href="{{ route('cronjob-configurations.export') }}{{ $request ? '?' . http_build_query($request->query()) : '' }}">
                        <i class="la la-download"></i>
                        <span class="d-lg-inline-block d-none">{{ __('content.export') }}</span>
                    </a>
                @endcan
                @can('create-cronjob_configuration')
                    <a class="btn btn-success" href="{{ route('cronjob-configurations.create') }}"><i class="la la-plus"></i> <span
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
                                <th>{{ __('content.cron_signature') }}</th>
                                <th>{{ __('content.schedule') }}</th>
                                <th>{{ __('content.description') }}</th>
                                <th>{{ __('content.is_active') }}</th>
                                <th>{{ __('content.created_at') }}</th>
                                <th>{{ __('content.updated_at') }}</th>
                                <th>{{ __('content.action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $counter = ($cronjobs->currentpage()-1) * $cronjobs->perpage() + 1; @endphp
                            @forelse ($cronjobs as $cronjob)
                                <tr>
                                    <td>{{ $counter++ }}</td>
                                    <td>{{ $cronjob->name ?? '-' }}</td>
                                    <td>{{ $cronjob->command ?? '-' }}</td>
                                    <td>{{ $cronjob->schedule ?? '-' }}</td>
                                    <td>{{ $cronjob->description ?? '-' }}</td>
                                    <td>
                                        @if($cronjob->is_active == 1)
                                            <span class="badge badge-outline-success">{{ __('content.yes') }}</span>
                                        @else
                                            <span class="badge badge-outline-danger">{{ __('content.no') }}</span>
                                        @endif
                                    </td>
                                    <td>{{ $cronjob->created_at ?? '-' }}</td>
                                    <td>{{ $cronjob->updated_at ?? '-' }}</td>
                                    <td>
                                        <div class="dropdown">
                                            <a id="ActionNav" data-boundary="window" data-toggle="dropdown"
                                                aria-haspopup="true" aria-expanded="true">
                                                <i class="la la-ellipsis-v la-2x align-middle"></i></a>
                                            </a>
                                            <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                <a class="dropdown-item" href="{{ route('cronjob-configurations.show', $cronjob->id) }}">
                                                    {{ __('content.show') }}
                                                </a>
                                                @can('delete-cronjob_configuration')
                                                    <a class="confirmation_dialog dropdown-item"
                                                        data-url="{{ route('cronjob-configurations.destroy', $cronjob->id) }}"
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
                                    <td colspan="9">{{ __('content.no_data_available') }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    @include('templates.pub.paginator', ['model' => $cronjobs])
                </div>
            </div>
        </div>
    </div>

    @endsection
