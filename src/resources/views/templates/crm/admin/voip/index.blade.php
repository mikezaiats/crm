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

        <div class="card-content card-filters collapse {{ collapsed_filter() }} ">
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('voip.index') }}" method="GET" class="form-horizontal">
                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="agent[]" class="form-control text-capitalize selectpicker" multiple
                                data-live-search="true" data-live-search-placeholder="{{ __('content.agent') }}"
                                title="{{ __('content.agent') }}">
                                <option value="">{{ __('content.agent') }}</option>
                                @if ($agentsList)
                                    @foreach ($agentsList as $id => $name)
                                        <option @if ($request->get('agent') && in_array($id, $request->get('agent'))) selected @endif
                                            value="{{ $id }}">
                                            {{ $name }}
                                        </option>
                                    @endforeach
                                @endif
                            </select>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" class="form-control" name="caller_number"
                                value="{{ $request->caller_number ?? '' }}"
                                placeholder="{{ __('content.caller_number') }}" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" class="form-control" name="caller_destination"
                                value="{{ $request->caller_destination ?? '' }}"
                                placeholder="{{ __('content.caller_destination') }}" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="direction[]" class="form-control text-capitalize selectpicker" multiple
                                data-live-search="true" data-live-search-placeholder="{{ __('content.direction') }}"
                                title="{{ __('content.direction') }}">
                                <option value="">{{ __('content.direction') }}</option>
                                @foreach ($directionList as $direction)
                                    <option @if ($request->get('direction') && in_array($direction, $request->get('direction'))) selected @endif value="{{ $direction }}">
                                        {{ $direction }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" class="form-control" name="client_name"
                                value="{{ $request->client_name ?? '' }}"
                                placeholder="{{ __('content.client_name') }}" />
                        </div>


                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="status[]" class="form-control text-capitalize selectpicker" multiple
                                data-live-search="true" data-live-search-placeholder="{{ __('content.status') }}"
                                title="{{ __('content.status') }}">
                                <option value="">{{ __('content.status') }}</option>
                                @foreach ($statusesList as $status)
                                    <option @if ($request->get('status') && in_array($status, $request->get('status'))) selected @endif value="{{ $status }}">
                                        {{ $status }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <div class="input-daterange input-group">
                                <input type="text" class="form-control datetimepicker" name="start_stamp_begin"
                                    value="{{ $request->get('start_stamp_begin') ?? '' }}"
                                    placeholder="{{ __('content.from') }}">
                                <div class="input-group-append">
                                    <span class="input-group-text"><i class="la la-ellipsis-h"></i></span>
                                </div>
                                <input type="text" class="form-control datetimepicker" name="start_stamp_end"
                                    value="{{ $request->get('start_stamp_end') ?? '' }}"
                                    placeholder="{{ __('content.to') }}">
                            </div>
                        </div>
                    </div>

                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-3 col-md-12 mb-1">
                            <div class="custom-control custom-checkbox custom-control">
                                <input type="checkbox" value="1" id="show_summery" name="show_summery" class="custom-control-input"
                                    @if ($request->show_summery) checked @endif>
                                <label for="show_summery" class="custom-control-label text-capitalize">{{ __('content.show_summery') }}</label>
                            </div>

                            <div class="custom-control custom-checkbox custom-control">
                                <input type="checkbox" value="1" id="has_recording" name="has_recording" class="custom-control-input"
                                    @if ($request->has_recording) checked @endif>
                                <label for="has_recording" class="custom-control-label text-capitalize">{{ __('content.has_recording') }}</label>
                            </div>
                        </div>
                    </div>
                    <div class="form-group row mb-0">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                <i class="la la-search"></i> {{ __('content.search') }}
                            </button>
                            <a class="btn btn-outline-danger btn-loading" href="{{ route('voip.index') }}">
                                <i class="la la-reply"></i> {{ __('content.reset') }}
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @if ($summery)
        <div class="card">
            <a data-action="collapse">
                <div class="card-header">
                    <h4 class="card-title">{{ __('content.summery') }}</h4>
                    <div class="heading-elements">
                        <ul class="list-inline mb-0">
                            <li><i class="la la-plus"></i></li>
                        </ul>
                    </div>
                </div>
            </a>
            <div class="card-content collapse">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered mb-0 text-center">
                            <thead class="bg-danger text-white">
                                <tr>
                                    <th class="text-white">{{ __('content.agent') }}</th>
                                    <th class="text-white">{{ __('content.role') }}</th>
                                    <th class="text-white">{{ __('content.total_calls_by_agent') }}</th>
                                    <th class="text-white">{{ __('content.current_month_calls') }}</th>
                                    <th class="text-white">{{ __('content.current_month_successful_calls') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($summery as $agent)
                                    <tr class="bg-light text-gray-600">
                                        <th>{{ $agent->full_name ?? '-' }}</span></th>
                                        <th>{{ $agent->role_display_name ?? '-' }}</span></th>
                                        <th>{{ $agent->agent_calls_count ?? '-' }}</th>
                                        <th>{{ $agent->agent_calls_current_month_count ?? '-' }}</th>
                                        <th>{{ $agent->agent_successful_calls_current_month_count ?? '-' }}</th>
                                    </tr>
                                @empty
                                    <tr>
                                        <th colspan="5">{{ __('content.no_data_available') }}</th>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{ __('content.calls_history') }}</h4>
            <div class="heading-elements">
            </div>
        </div>
        <div class="card-content">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>{{ __('content.status') }}</th>
                                <th>{{ __('content.caller_number') }}</th>
                                <th>{{ __('content.caller_name') }}</th>
                                <th>{{ __('content.destination_number') }}</th>
                                <th>{{ __('content.destination_name') }}</th>
                                <th>{{ __('content.duration') }}</th>
                                <th>{{ __('content.created_at') }}</th>
                                <th>{{ __('content.action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (count($callHistory) > 0)
                                @php $counter = ($callHistory->currentpage()-1) * $callHistory->perpage() + 1; @endphp
                                @foreach ($callHistory as $call)
                                    <tr>
                                        <td>{{ $counter++ }}</td>
                                        <td>
                                            <img class="width-20 mr-1 white-filter"
                                                title="{{ $call->direction . ': ' . $call->status }}"
                                                src="{{ asset_local('templates/crm/partials/imgs/ziwo_voip/' . $call->direction . '.svg') }}" />
                                                {{ $call->direction . ': ' . $call->status }}
                                        </td>
                                        <td>
                                            @if ($call->direction == 'inbound')
                                                {{ $call->client_number }}
                                            @else
                                                {{ $call->agent_number }}
                                            @endif
                                        </td>
                                        <td>
                                            @if ($call->direction == 'inbound')
                                                {{ $call->client?->full_name ?? '-' }}
                                            @else
                                                {{ $call->agent?->full_name ?? '-' }}
                                            @endif
                                        </td>
                                        <td>
                                            @if ($call->direction == 'inbound')
                                                {{ $call->agent_number }}
                                            @else
                                                {{ $call->client_number }}
                                            @endif
                                        </td>
                                        <td>
                                            @if ($call->direction == 'inbound')
                                                {{ $call->agent?->full_name ?? '-' }}
                                            @else
                                                {{ $call->client?->full_name ?? '-' }}
                                            @endif
                                        </td>
                                        <td>{{ gmdate('H:i:s', $call->duration) }}</td>
                                        <td>{{ date('Y-m-d H:i:s', strtotime($call->start_at)) }}</td>
                                        <td>
                                            @if ($call->record_file)
                                                <audio class="d-none reset_recording" preload="none" type="audio/wav"
                                                    data-uuid="{{ asset('/storage/calls-records/' . $call->record_file) }}"
                                                    src="{{ asset('/storage/calls-records/' . $call->record_file) }}">
                                                </audio>

                                                <a class="btn btn-sm btn-info play_recording"
                                                    title="{{ __('content.play_pause') }}" data-placement="top"
                                                    data-title="tooltip"
                                                    data-uuid="{{ asset('/storage/calls-records/' . $call->record_file) }}">
                                                    <i class="la la-play text-white"></i>
                                                </a>

                                                <a class="btn btn-sm btn-warning recording-download ml-05"
                                                    href="{{ asset('/storage/calls-records/' . $call->record_file) }}"
                                                    data-placement="top" data-title="tooltip" download
                                                    data-uuid="{{ asset('/storage/calls-records/' . $call->record_file) }}"
                                                    title="{{ __('content.download') }}">
                                                    <i class="la la-download text-white"></i>
                                                </a>
                                            @else
                                                -
                                            @endif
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
                    @include('templates.pub.paginator', ['model' => $callHistory])
                </div>
            </div>
        </div>
    </div>

@endsection
