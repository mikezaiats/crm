@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{__('content.show_error_log')}}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover table-bordered">
                        <thead>
                            <tr>
                                <th class="w-20">{{ __('content.key') }}</th>
                                <th>{{ __('content.value') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if ($log->id)
                                <tr>
                                    <th>{{ __('content.id') }}</th>
                                    <td>{{ $log->id ?? '-' }}</td>
                                </tr>
                            @endif

                            @if ($log->description)
                                <tr>
                                    <th>{{ __('content.action') }}</th>
                                    <td>{{ $log->description ?? '-' }}</td>
                                </tr>
                            @endif

                            <tr>
                                <th>{{ __('content.user') }}</th>
                                <td>
                                    @if(isset($log->causer?->application->id))
                                        @foreach ($log->causer?->application->user as $user_name)
                                            {!! $loop->first ? '' : ',<br/>' !!}
                                            <a class="border-dashed" target="_blank"
                                            href="{{ route('manage-applications.show', $user_name->application_id) }}">{{ $user_name->getUserHolderName() }}</a>
                                        @endforeach
                                    @else
                                        @if(isset($log->causer?->id))
                                            <a class="border-dashed" target="_blank"
                                            href="{{ route('manage-users.show', $log->causer->id) }}">{{ $log->causer->getUserHolderName() }}</a>
                                        @else
                                            <span class="text-gray-500">-</span>
                                        @endif
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th>{{ __('content.created_at') }}</th>
                                <td>{{ $log->created_at ?? '-' }}</td>
                            </tr>

                            @if ($log->subject_type)
                                <tr>
                                    <th>{{ __('content.subject') }}</th>
                                    <td>{{ $log->subject_type ?? '-' }}</td>
                                </tr>
                            @endif

                            @if ($log->subject_id)
                                <tr>
                                    <th>{{ __('content.subject_id') }}</th>
                                    <td>{{ $log->subject_id ?? '-' }}</td>
                                </tr>
                            @endif

                            <tr>
                                <th>{{ __('content.properties') }}</th>
                                <td>{!! recursive_array_list_print($log->properties) !!}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

@endsection
