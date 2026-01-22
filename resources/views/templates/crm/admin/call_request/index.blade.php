@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{ __('content.call_requests') }}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>{{ __('content.app_id') }}</th>
                                <th>{{ __('content.name') }}</th>
                                <th>{{ __('content.desired_date') }}</th>
                                <th>{{ __('content.country') }}</th>
                                <th>{{ __('content.email') }}</th>
                                <th>{{ __('content.phone_number') }}</th>
                                <th>{{ __('content.status') }}</th>
                                <th>{{ __('content.action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (count($scheduled_calls) > 0)
                                @php $counter = ($scheduled_calls->currentpage()-1) * $scheduled_calls->perpage() + 1; @endphp
                                @foreach ($scheduled_calls as $scheduled_call)
                                    <tr>
                                        <td>{{ $counter++ }}</td>
                                        <td>{{ $scheduled_call->scheduledApplicationsCallRequest->appIdentifierId() }}</td>
                                        <td>
                                            @foreach ($scheduled_call->scheduledApplicationsCallRequest->user as $user_name)
                                                {!! $loop->first ? '' : ',<br/>' !!}
                                                <a class="border-dashed" target="_blank"
                                                    href="{{ route('manage-applications.show', $scheduled_call->model_id) }}">{{ $user_name->getUserHolderName() }}</a>
                                            @endforeach
                                        </td>
                                        <td>
                                            {{ $scheduled_call->contact_time }}
                                        </td>
                                        <td>
                                            @foreach ($scheduled_call->scheduledApplicationsCallRequest->user as $user_country)
                                                {!! $loop->first ? '' : ',<br/>' !!}
                                                {{ $user_country->getUserCountry() }}
                                            @endforeach
                                        </td>
                                        <td>
                                            @foreach ($scheduled_call->scheduledApplicationsCallRequest->user as $user_email)
                                                {!! $loop->first ? '' : ',<br/>' !!}
                                                {{ $user_email->email }}
                                            @endforeach
                                        </td>
                                        <td>
                                            @foreach ($scheduled_call->scheduledApplicationsCallRequest->user as $user_phone)
                                                {!! $loop->first ? '' : ',<br/>' !!}
                                                {{ $user_phone->getUserPhone() }}
                                            @endforeach
                                        </td>
                                        <td>
                                            @if ($scheduled_call->status == '0')
                                                <span class="badge badge-outline-warning">{{ __('content.pending') }}</span>
                                            @elseif($scheduled_call->status == '1')
                                                <span
                                                    class="badge badge-outline-success">{{ __('content.approved') }}</span>
                                            @elseif($scheduled_call->status == '-1')
                                                <span
                                                    class="badge badge-outline-danger">{{ __('content.rejected') }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if ($scheduled_call->status == '0')
                                                <button class="btn btn-outline-success btn-sm confirmation_dialog"
                                                    data-url="{{ route('call-requests.storeCallRequest', [$scheduled_call->id, '1']) }}"
                                                    data-method="POST">
                                                    {{ __('content.accept') }}
                                                </button>
                                                <button class="btn btn-outline-danger btn-sm confirmation_dialog"
                                                    data-url="{{ route('call-requests.storeCallRequest', [$scheduled_call->id, '-1']) }}"
                                                    data-method="POST">
                                                    {{ __('content.reject') }}
                                                </button>
                                            @else
                                                {{ __('content.not_available') }}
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
                    @include('templates.pub.paginator', ['model' => $scheduled_calls])
                </div>
            </div>
        </div>
    </div>

@endsection
