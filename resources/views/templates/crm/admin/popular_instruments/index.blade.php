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
                <form class="form-horizontal" action="{{ route('popular-instruments.index') }}" method="GET"
                    class="form-horizontal">
                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="instrument_id" id="instrument_id" class="form-control selectpicker"
                                data-live-search="true" data-live-search-placeholder="{{ __('content.instrument') }}"
                                title="{{ __('content.instrument') }}">
                                <option value="">{{ __('content.instrument') }}</option>
                                @foreach ($all_instruments as $id => $name)
                                    <option value="{{ $id }}"
                                        @if ($request->instrument_id == $id) selected @endif>{{ $name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input class="form-control" type="text" name="name"
                                value="{{ $request->name ?? '' }}"
                                placeholder="{{ __('content.name') }}">
                        </div>
                    </div>
                    <div class="form-group row mb-0">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                <i class="la la-search"></i> {{ __('content.search') }}
                            </button>
                            <a class="btn btn-outline-danger btn-loading" href="{{ route('popular-instruments.index') }}">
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
            <h4 class="card-title">{{ __('content.instruments') }}</h4>
            <div class="heading-elements">
                @can('create-popular_instruments')
                    <a class="btn btn-success"
                        href="{{ route('popular-instruments.create') }}{{ $request ? '?' . http_build_query($request->query()) : '' }}"><i
                            class="la la-plus"></i> <span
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
                                <th>{{ __('content.instrument') }}</th>
                                <th>{{ __('content.status') }}</th>
                                <th>{{__('content.created_at')}}</th>
                                <th>{{__('content.updated_at')}}</th>
                                <th>{{ __('content.action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($instruments as $instrument)
                                <tr>
                                    <td>{{ $loop->index + 1 }}</td>
                                    <td>{{ $instrument->instrument->symbol }}</td>
                                    <td>
                                        @if ($instrument->active == 1)
                                            <span class="badge badge-success">{{ __('content.status_active') }}</span>
                                        @else
                                            <span class="badge badge-danger">{{ __('content.status_inactive') }}</span>
                                        @endif
                                    </td>
                                    <td>{{ $instrument->created_at ?? '-' }}</td>
                                    <td>{{ $instrument->updated_at ?? '-' }}</td>
                                    <td>
                                        <div class="dropdown">
                                            <a id="ActionNav" data-boundary="window" data-toggle="dropdown"
                                                aria-haspopup="true" aria-expanded="true">
                                                <i class="la la-ellipsis-v la-2x align-middle"></i></a>
                                            </a>
                                            <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                <a class="dropdown-item"
                                                    href="{{ route('popular-instruments.show', $instrument->id) }}">
                                                    {{ __('content.show') }}
                                                </a>

                                                <a class="dropdown-item"
                                                    href="{{ route('popular-instruments.edit', $instrument->id) }}">
                                                    <i class="la la-edit"></i> {{ __('content.edit') }}
                                                </a>

                                                @can('delete-popular_instruments')
                                                    <a class="confirmation_dialog dropdown-item"
                                                        data-url="{{ route('popular-instruments.destroy', $instrument->id) }}"
                                                        data-method="DELETE">
                                                        {{ __('content.delete') }}
                                                        ` </a>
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
                    @include('templates.pub.paginator', ['model' => $instruments])
                </div>
            </div>
        </div>
    </div>

@endsection
