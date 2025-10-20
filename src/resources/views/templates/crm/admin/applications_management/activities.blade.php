@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <a data-action="collapse">
            <div class="card-header">
                <h4 class="card-title mb-0 d-flex align-items-center">
                    {{ __('content.search_filter') }}
                </h4>
                <div class="heading-elements">
                    <ul class="list-inline mb-0">
                        <li><i class="la la-plus"></i></li>
                    </ul>
                </div>
            </div>
        </a>
        <div class="card-content card-filters collapse {{ collapsed_filter() }}">
            <div class="card-body">
                <form class="form-horizontal" action="{{ url()->current() }}" method="GET">
                    <div class="row">
                        <div class="col-xl-3 col-lg-4 col-md-6 mb-2">
                            <label class="small font-weight-bold text-muted mb-1">{{ __('content.from_date') }}</label>
                            <input type="date" value="{{ $request->from_date ?? '' }}" name="from_date" placeholder="{{ __('content.from_date') }}" class="form-control" />
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-6 mb-2">
                            <label class="small font-weight-bold text-muted mb-1">{{ __('content.to_date') }}</label>
                            <input type="date" value="{{ $request->to_date ?? '' }}" name="to_date" placeholder="{{ __('content.to_date') }}" class="form-control" />
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-6 mb-2">
                            <label class="small font-weight-bold text-muted mb-1">{{ __('content.subject') }} {{ __('content.type') }}</label>
                            <select name="subject_type" class="form-control selectpicker" data-live-search="true" title="{{ __('content.select') }} {{ __('content.subject') }} {{ __('content.type') }}">
                                <option value="">{{ __('content.all') }}</option>
                                @foreach($subject_types ?? [] as $subject_type)
                                    <option value="{{ $subject_type }}" {{ ($request->subject_type ?? '') == $subject_type ? 'selected' : '' }}>
                                        {{ Str::headline(str_replace('App\\Models\\', '', $subject_type)) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-6 mb-2">
                            <label class="small font-weight-bold text-muted mb-1">{{ __('content.ip_address') }}</label>
                            <input type="text" value="{{ $request->ip_address ?? '' }}" name="ip_address" placeholder="{{ __('content.ip_address') }}" class="form-control" />
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                <i class="la la-search"></i> {{ __('content.search') }}
                            </button>

                            <a class="btn btn-outline-danger btn-loading" href="{{ url()->current() }}">
                                <i class="la la-redo"></i> {{ __('content.reset') }}
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <section id="timeline" class="timeline-left timeline-wrapper">
        @if (count($application_logs) > 0)
            <ul class="timeline">
                <li class="timeline-line"></li>
            </ul>

            @foreach ($application_logs as $log)
                @php
                    $index = $loop->index;
                    $action = $log->description;

                    // Enhanced action styling
                    $actionConfig = [
                        'created' => [
                            'class' => 'bg-success',
                            'badge' => 'badge-success',
                            'text' => 'Created'
                        ],
                        'updated' => [
                            'class' => 'bg-warning',
                            'badge' => 'badge-warning',
                            'text' => 'Updated'
                        ],
                        'deleted' => [
                            'class' => 'bg-danger',
                            'badge' => 'badge-danger',
                            'text' => 'Deleted'
                        ],
                        'default' => [
                            'class' => 'bg-primary',
                            'badge' => 'badge-primary',
                            'text' => ucfirst($action)
                        ]
                    ];

                    $config = $actionConfig[$action] ?? $actionConfig['default'];
                    $subjectName = Str::headline(str_replace('App\\Models\\', '', $log->subject_type));
                @endphp
                <ul class="timeline">
                    <li class="timeline-line"></li>
                    <li class="timeline-item">
                        <div class="timeline-card card shadow-sm border-0 mb-0">
                            <div class="card-header bg-white border-bottom">
                                <a class="collapsed d-block"
                                    data-toggle="collapse"
                                    href="#collapse-{{ $index }}"
                                    role="button"
                                    aria-expanded="false"
                                    aria-controls="collapse-{{ $index }}">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div class="flex-grow-1">
                                            <div class="d-flex align-items-center mb-1">
                                                <span class="badge {{ $config['badge'] }} mr-1">
                                                    {{ $config['text'] }}
                                                </span>
                                                <h6 class="mb-0 font-weight-bold text-dark">
                                                    {{ $subjectName }}
                                                </h6>
                                            </div>
                                            <div class="text-muted font-weight-medium small">
                                                <span class="mr-2">
                                                    <i class="la la-user"></i>
                                                    {{ $log->causer?->full_name ?? 'System' }}
                                                </span>

                                                <span class="text-muted">
                                                    <i class="la la-clock"></i>
                                                    {{ $log->created_at->diffForHumans() }}
                                                    ({{ $log->created_at->format('M d, Y h:i A') }})
                                                </span>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center">
                                            @if ($log->ip_address)
                                                <span class="badge badge-light mr-1">
                                                    <i class="la la-map-marker"></i> {{ $log->ip_address }}
                                                </span>
                                            @endif
                                            <i class="la la-angle-down font-medium-2 text-muted"></i>
                                        </div>
                                    </div>
                                </a>

                                @include('templates.crm.admin.applications_management.active-logs', [
                                    'logs' => $log->properties->toArray(),
                                    'id' => $index
                                ])
                            </div>
                        </div>
                    </li>
                </ul>
            @endforeach

            @include('templates.pub.paginator', ['model' => $application_logs])
        @else
            <div class="card">
                <div class="card-body text-center py-5">
                    <div class="empty-state">
                        <div class="mb-1">
                            <i class="la la-history la-5x text-secondary"></i>
                        </div>
                        <h4 class="text-dark font-weight-bold mb-2">{{ __('content.there_are_no_activities') }}</h4>
                        <p class="text-secondary mb-4">
                            {{ __('content.user_activity_history_not_found') }}
                        </p>
                    </div>
                </div>
            </div>
        @endif
    </section>

@endsection
