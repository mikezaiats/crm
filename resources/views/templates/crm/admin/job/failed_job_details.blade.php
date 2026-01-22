@extends('templates.crm.layout')
@section('content')

	<div class="card">
		<div class="card-header">
			<h4 class="card-title">{{ __('content.failed_job_details') }}</h4>
		</div>
		<div class="card-content">
			<div class="card-body">
				<div class="table-responsive">
					<table class="table table-bordered table-hover">
						<tr>
							<td>{{ __('content.key') }}</td>
							<td>{{ __('content.value') }}</td>
						</tr>
						<tr>
							<td>{{ __('content.uuid') }}</td>
							<td>{{ $job->uuid ?? '-' }}</td>
						</tr>
						<tr>
							<td>{{ __('content.connection') }}</td>
							<td>{{ $job->connection ?? '-' }}</td>
						</tr>
						<tr>
							<td>{{ __('content.exception') }}</td>
							<td class="wrap-spaces">
								@php  $exception = explode("#", $job->exception); @endphp
								<ul class="no-list">
									@foreach ($exception as $e)
										@php $e = trim($e); @endphp
										@if($e)
											<li>{{ $e }}</li>
										@endif
									@endforeach
								</ul>
							</td>
						</tr>
						<tr>
							<td>{{ __('content.failed_at') }}</td>
							<td>{{ $job->failed_at  ?? '-' }}</td>
						</tr>
					</table>
				</div>
			</div>
		</div>
	</div>

@endsection
