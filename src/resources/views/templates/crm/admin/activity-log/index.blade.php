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
                <form class="form-horizontal" action="{{ route('activity-log.index') }}" method="GET">
                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('log_name') ?? '' }}" name="log_name"
                                placeholder="{{ __('content.log_name') }}" class="form-control" />
                        </div>






                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('description') ?? '' }}"
                                name="description" placeholder="{{ __('content.action') }}"
                                class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('causer_id') ?? '' }}"
                                    name="causer_id" placeholder="{{ __('content.causer_id') }}"
                                    class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('properties') ?? '' }}"
                                    name="properties" placeholder="{{ __('content.properties') }}"
                                    class="form-control" />
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('subject_type') ?? '' }}"
                                    name="subject_type" placeholder="{{ __('content.subject_type') }}"
                                    class="form-control" />
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('subject_id') ?? '' }}"
                                    name="subject_id" placeholder="{{ __('content.subject_id') }}"
                                    class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="date" value="{{ $request->get('from_date') ?? '' }}"
                                    name="from_date" placeholder="{{ __('content.from_date') }}"
                                    class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="date" value="{{ $request->get('to_date') ?? '' }}"
                                    name="to_date" placeholder="{{ __('content.to_date') }}"
                                    class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('ip_address') ?? '' }}"
                                    name="ip_address" placeholder="{{ __('content.ip_address') }}"
                                    class="form-control" />
                        </div>

                    </div>
                    <div class="form-group row mb-0">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                <i class="la la-search"></i> {{ __('content.search') }}
                            </button>
                            <a class="btn btn-outline-danger btn-loading"
                                href="{{ route('activity-log.index') }}">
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
            <h4 class="card-title">{{ __('content.activity_log') }}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>{{__('content.log_name')}}</th>
                                <th>{{__('content.causer_type')}}</th>
                                <th>{{__('content.causer_id')}}</th>
                                <th>{{__('content.application_id')}}</th>
                                <th>{{__('content.causer_name')}}</th>
                                <th>{{__('content.role')}}</th>
                                <th>{{__('content.action')}}</th>
                                <th>{{__('content.subject_type')}}</th>
                                <th>{{__('content.subject_id')}}</th>
                                <th>{{__('content.ip_address')}}</th>
                                <th>{{__('content.created_at')}}</th>
                                <th>{{__('content.actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (count($logs) > 0)
                                @php $counter = ($logs->currentpage()-1) * $logs->perpage() + 1; @endphp
                                @foreach ($logs as $log)
                                    <tr>
                                        <td>{{ $counter++ }}</td>
                                        <td>{{ $log->log_name ?? '-' }}</td>
                                        <td>{{ $log->causer_type ?? '-'  }}</td>
                                        <td>{{ $log->causer->id ?? '-'  }}</td>
                                        <td>{{ $log->causer?->application?->appIdentifierId() ?? '-'  }}</td>
                                        <td>
                                            @if(isset($log->causer?->application->id))
                                                <a class="border-dashed" target="_blank" href="{{ route('manage-applications.show', $log->causer->application_id) }}">
                                                    {{ $log->causer->getUserHolderName() }}
                                                </a>
                                            @else
                                                @if(isset($log->causer?->id))
                                                    {{  $log->causer->getUserHolderName()  }}
                                                @else
                                                    <span class="text-gray-500">-</span>
                                                @endif
                                            @endif
                                        </td>
                                        <td class="text-uppercase">{{ $log->causer->role->name ?? '-' }}</td>
                                        <td>{{ $log->description ?? '-'  }}</td>
                                        <td>{{ $log->subject_type ?? '-'  }}</td>
                                        <td>{{ $log->subject_id ?? '-'  }}</td>
                                        <td>{{ $log->ip_address ?? '-' }}</td>
                                        <td>{{ $log->created_at ?? '-' }}</td>
                                        <td>
                                            <div class="dropdown">
                                                <a id="ActionNav_{{ $counter }}" data-boundary="window" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                    <i class="la la-ellipsis-v la-2x align-middle"></i></a>
                                                </a>
                                                <span aria-labelledby="ActionNav_{{ $counter }}" class="dropdown-menu">
                                                    <a class="dropdown-item" href="{{ route('activity-log.show', $log->id) }}">
                                                        {{ __('content.show') }}
                                                    </a>
                                                </span>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="13">{{ __('content.no_data_available') }}</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                    @include('templates.pub.paginator', ['model' => $logs])
                </div>
            </div>
        </div>
    </div>

@endsection
