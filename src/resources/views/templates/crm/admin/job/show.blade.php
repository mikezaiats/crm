@extends('templates.crm.layout')
@section('content')

	<div class="card">
		<div class="card-header">
			<h4 class="card-title">{{ __('content.job_details') }}</h4>
		</div>
		<div class="card-content">
			<div class="card-body">
				<div class="table-responsive">
					<table class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <td>{{ __('content.key') }}</td>
                                <td>{{ __('content.value') }}</td>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>{{ __('content.queue') }}</td>
                                <td>{{ $job->queue ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td>{{ __('content.attempts') }}</td>
                                <td>{{ $job->attempts ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td>{{ __('content.reserved_at ') }}</td>
                                <td>{{ $job->reserved_at  ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td>{{ __('content.available_at  ') }}</td>
                                <td>{{ $job->available_at   ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td>{{ __('content.created_at  ') }}</td>
                                <td>{{ $job->created_at   ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td>{{ __('content.payload') }}</td>
                                <td class="wrap-spaces">
                                    @php
                                        $errorRequest = $job->payload;
                                        $decodedRequest = json_decode($errorRequest, true);
                                        if (json_last_error() !== JSON_ERROR_NONE) {
                                            $decodedRequest = $errorRequest;
                                        }
                                    @endphp

                                    @if (is_array($decodedRequest))
                                        <div class="table-bordered">
                                            {!! recursive_array_list_print($decodedRequest) !!}
                                        </div>
                                    @else
                                        <textarea readonly id="request" name="request" class="form-control" rows="5">{{ $decodedRequest }}</textarea>
                                    @endif
                                </td>
                            </tr>
                        </tbody>
					</table>
				</div>
			</div>
		</div>
	</div>

@endsection
