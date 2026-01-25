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
                <form class="form-horizontal" action="{{ route('jobs.index') }}" method="GET">
                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('queue') ?? '' }}" name="queue"
                                placeholder="{{ __('content.queue') }}" class="form-control" />
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('name') ?? '' }}" name="name"
                                placeholder="{{ __('content.name') }}" class="form-control" />
                        </div>
                    </div>
                    <div class="form-group row mb-0">
                        <div class="col-xl-2 col-lg-3 col-md-12 mb-1">
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" value="1" id="reserved" name="reserved" 
                                    class="custom-control-input" @if($request->has('reserved')) checked @endif> 
                                <label for="reserved" class="custom-control-label text-capitalize">{{ __('content.reserved') }}</label>
                            </div>
                        </div>
                    </div>
                    <div class="form-group row mb-0">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                <i class="la la-search"></i> {{ __('content.search') }}
                            </button>
                            <a class="btn btn-outline-danger btn-loading" href="{{ route('jobs.index') }}">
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
            <h4 class="card-title">{{ __('content.queue_logs') }}</h4>
            <div class="heading-elements">
                @can('delete-job')
                    <a class="btn btn-danger text-white confirmation_dialog"
                        data-url="{{ route('jobs.delete-all') }}{{ $request ? '?' . http_build_query($request->query()) : '' }}"
                        data-method="get">
                        <i class="las la-times"></i>
                        <span class="d-lg-inline-block d-none">{{ __('content.delete_all') }}</span>
                    </a>
                @endcan

               <a class="btn btn-dark" href="{{ route('jobs.failed-jobs') }}"><i class="las la-bomb"></i>
                    <span class="d-lg-inline-block d-none">{{ __('content.failed_jobs') }}</span>
                </a>
            </div>
        </div>
        <div class="card-content">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>{{ __('content.queue') }}</th>
                                <th>{{ __('content.name') }}</th>
                                <th>{{ __('content.attempts') }}</th>
                                <th>{{ __('content.reserved_at') }}</th>
                                <th>{{ __('content.available_at') }}</th>
                                <th>{{ __('content.created_date') }}</th>
                                @can('delete-job')
                                    <th>{{ __('content.action') }}</th>
                                @endcan
                            </tr>
                        </thead>
                        <tbody>
                            @if (count($jobs) > 0)
                                @php $counter = ($jobs->currentpage()-1) * $jobs->perpage() + 1; @endphp
                                @foreach ($jobs as $job)
                                    <tr>
                                        <td>{{ $counter++ }}</td>
                                        <td>{{ $job->queue }}</td>
                                        <td>{{ $job->getPayloadDisplayName() ?? '-' }}</td>
                                        <td>{{ trans_choice('content.attempts_number', $job->attempts) }}</td>
                                        <td>{{ $job->reserved_at ? date('Y-m-d H:i:s', $job->reserved_at) : '-' }}</td>
                                        <td>{{ $job->available_at ? date('Y-m-d H:i:s', $job->available_at) : '-' }}</td>
                                        <td>{{ $job->created_at ?? '-' }}</td>
                                        @can('delete-job')
                                            <td>
                                                <div class="dropdown">
                                                    <a id="ActionNav" data-boundary="window" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                        <i class="la la-ellipsis-v la-2x align-middle"></i>
                                                    </a>

                                                    <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                        <a class="dropdown-item" href="{{ route('jobs.show', $job->id) }}">
                                                            {{ __('content.show') }}
                                                        </a>

                                                        @can('force-run-job')
                                                            <a class="dropdown-item confirmation_dialog"
                                                                data-url="{{ route('jobs.force-run', $job->id) }}"
                                                                data-method="POST">
                                                                {{ __('content.force_run') }}
                                                            </a>
                                                        @endcan
                                                        
                                                        @can('delete-job')
                                                            <a class="dropdown-item confirmation_dialog"
                                                                data-url="{{ route('jobs.destroy', $job->id) }}"
                                                                data-method="DELETE">
                                                                {{ __('content.delete') }}
                                                            </a>
                                                        @endcan
                                                    </span>
                                                </div>
                                            </td>
                                        @endcan
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="@can('delete-job') 8 @else 7 @endcan">
                                        {{ __('content.no_data_available') }}
									</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                    @include('templates.pub.paginator', ['model' => $jobs])
                </div>
            </div>
        </div>
    </div>

@endsection
