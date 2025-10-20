@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{ __('content.app_relation_history') }}: {{ $user_app->mainuser->full_name }}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <div class="form-body">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>{{ __('content.referral') }}</th>
                                    <th>{{ __('content.acquisition_manager') }}</th>
                                    <th>{{ __('content.retention_manager') }}</th>
                                    <th>{{ __('content.executed_by') }}</th>
                                    <th>{{ __('content.ip_address') }}</td>
                                    <th>{{ __('content.comment') }}</td>
                                    <th>{{ __('content.created_at') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $counter = ($app_relation_logs->currentpage()-1) * $app_relation_logs->perpage() + 1; @endphp
                                @forelse ($app_relation_logs as $log)
                                    <tr>
                                        <td>{{ $counter++ }}</td>
                                        <td>{{ $log->parentApplication->mainUser->full_name ?? '-'  }}</td>
                                        <td>{{ $log->closerApplication->mainUser->full_name ?? '-'  }}</td>
                                        <td>{{ $log->followerApplication->mainUser->full_name ?? '-' }}</td>
                                        <td>{{ $log->executedBy?->full_name ?? 'System' }}</td>
                                        <td>{{ $log->ip_address ?? '-' }}</td>
                                        <td>{{ $log->comment ?? '-' }}</td>
                                        <td>{{ $log->created_at ?? '-' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center">{{ __('content.no_data_available') }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                        @include('templates.pub.paginator', ['model' => $app_relation_logs])
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
