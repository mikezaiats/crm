<div class="row" id="referral">
	<div class="col-12">
		<div class="card">
			<div class="card-header">
				<h4 class="card-title">{{ __('content.security_preferences') }}</h4>
			</div>
			<div class="card-content">
				<div class="card-body">
					<div class="table-responsive">
						<table class="table table-hover mb-0">
							<thead>
								<tr>
									<th>#</th>
									<th>{{ __('content.type') }}</th>
									<th>{{ __('content.is_primary') }}</th>
									<th>{{ __('content.confirmed') }}</th>
									<th>{{ __('content.created_at') }}</th>
									<th>{{ __('content.action')}}</th>
								</tr>
							</thead>
							<tbody>
								@if (count($security_preferences) > 0)
								@php $counter=1; @endphp
								@foreach ($security_preferences as $row)
								<tr>
									<td>{{ $counter++ }}</td>
									<td>{{$row->type}}</td>
									<td>
										@if($row->is_primary == 0)
											<span class="badge badge-danger">{{ __('content.no') }}</span>
										@else
											<span class="badge badge-success">{{ __('content.yes') }}</span>
										@endif
									</td>

                                    <td>
										@if($row->confirmed == 0)
											<span class="badge badge-danger">{{ __('content.no') }}</span>
										@else
											<span class="badge badge-success">{{ __('content.yes') }}</span>
										@endif
									</td>

									<td>{{$row->created_at}}</td>
									<td>
										<div class="dropdown">
											<a id="ActionNav" data-boundary="window"
												 data-toggle="dropdown" aria-haspopup="true"
												 aria-expanded="true">
												 <i class="la la-ellipsis-v la-2x align-middle"></i></a>
											</a>
											<span aria-labelledby="ActionNav" class="dropdown-menu">
												<a class="dropdown-item confirmation_dialog"
													data-url="{{ route('manage-applications.security-preferences-app', ['user_id'=> $application->mainUser->id ,'device_id' => $row->id ]) }}"
													data-method="post">
													{{ __('content.delete') }}
												</a>
											</span>
										</div>
									</td>
								</tr>
								@endforeach
								@else
									<tr>
										<td colspan="6">{{ __('content.no_data_available') }}</td>
									</tr>
								@endif
							</tbody>
						</table>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
