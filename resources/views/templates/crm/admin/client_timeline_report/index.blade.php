@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <a data-action="collapse">
            <div class="card-header">
                <h4 class="card-title">{{ __('content.search_filter') }}</h4>
                <div class="heading-elements">
                    <a class="btn btn-warning text-white @if (count($employees) == '0') disabled @endif"
                        data-title="tooltip" data-original-title="{{ __('content.export_limit_note') }}"
                        href="{{ route('client-timeline-reports.export') }}{{ $request ? '?' . http_build_query($request->query()) : '' }}">
                        <i class="la la-download"></i> <span class="d-lg-inline-block d-none">{{ __('content.export') }}</span>
                    </a>
                </div>

            </div>
        </a>
        <div class="card-content card-filters collapse {{ collapsed_filter() }}">
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('client-timeline-reports.index') }}" method="GET">
                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="employees[]" class="form-control text-capitalize selectpicker" multiple
                                data-live-search="true" data-live-search-placeholder="{{ __('content.employee_name') }}"
                                title="{{ __('content.employee_name') }}">
                                @if ($employees)
                                    @foreach ($employees as $id => $name)
                                        <option @if ($request->get('employees') && in_array($id, $request->get('employees'))) selected @endif
                                            value="{{ $id }}">
                                            {{ $name }}
                                        </option>
                                    @endforeach
                                @endif
                            </select>
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="actions[]" class="form-control text-capitalize selectpicker" multiple
                                data-live-search="true" data-live-search-placeholder="{{ __('content.actions') }}"
                                title="{{ __('content.actions') }}">
                                @if ($actions)
                                    @foreach ($actions as $id => $name)
                                        <option @if ($request->get('actions') && in_array($id, $request->get('actions'))) selected @endif
                                            value="{{ $id }}">
                                            {{ $name }}
                                        </option>
                                    @endforeach
                                @endif
                            </select>
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="date" value="{{ $request->get('from_date') ?? '' }}" name="from_date"
                                class="form-control" />
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="date" value="{{ $request->get('to_date') ?? '' }}" name="to_date"
                                class="form-control" />
                        </div>
                    </div>

                    <div class="form-group row mb-0">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                <i class="la la-search"></i> {{ __('content.search') }}
                            </button>
                            <a class="btn btn-outline-danger btn-loading"
                                href="{{ route('client-timeline-reports.index') }}">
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
            <h4 class="card-title">{{ __('content.client_timeline') }}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>{{ __('content.employee_name') }}</th>
                                <th>{{ __('content.client_name') }}</th>
                                <th>{{ __('content.action') }}</th>
                                <th></th>
                                <th>{{ __('content.created_at') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($result as $item)
                                <tr>
                                    <td>{{ $loop->index + 1 }}</td>
                                    <td>{{ $item->employee ?? '-' }}</td>
                                    <td>{{ $item->client ?? '-' }}</td>
                                    <td>{{ $item->action_type ?? 'Call' }}</td>
                                    <td>{{ $item->comment ?? '-' }}</td>
                                    <td>{{ $item->created_at ?? '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="12">{{ __('content.no_data_available') }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    @include('templates.pub.paginator', ['model' => $result])
                </div>
            </div>
        </div>
    </div>

@endsection
