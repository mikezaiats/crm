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
				<form class="form-horizontal" action="{{ route('emails-history.show', $applicationId) }}" method="GET">
					<div class="form-group row mb-0">
						<div class="col-xl-3 col-lg-4 col-md-4 mb-1">
							<input type="text" value="{{ $request->get('subject') ?? '' }}" name="subject"
								   placeholder="{{ __('content.subject') }}" class="form-control"/>
						</div>

						<div class="col-xl-3 col-lg-4 col-md-4 mb-1">
							<input type="text" value="{{ $request->get('from') ?? '' }}" name="from"
								   placeholder="{{ __('content.from') }}" class="form-control"/>
						</div>

						<div class="col-xl-3 col-lg-4 col-md-4 mb-1">
							<div class="input-group">
								<div class="input-group-prepend">
                                        <span class="input-group-text" id="from_date">
											{{ __('content.from_date') }}
										</span>
								</div>
								<input type="date" class="form-control"
									   name="from_date"
									   aria-describedby="from_date" max="{{ today()->format('Y-m-d') }}"
									   value="{{ $fromDate }}">
							</div>
						</div>

						<div class="col-xl-3 col-lg-4 col-md-4 mb-1">
							<div class="input-group">
								<div class="input-group-prepend">
                                        <span class="input-group-text" id="to_date">
											{{ __('content.to_date') }}
										</span>
								</div>
								<input type="date" class="form-control"
									   name="to_date"
									   aria-describedby="to_date" max="{{ today()->addDay()->format('Y-m-d') }}"
									   value="{{ $toDate }}">
							</div>
						</div>
					</div>

					<div class="form-group row mb-1">
						<div class="col-xl-3 col-lg-4 col-md-4 mb-1">
							<div class="custom-control custom-checkbox">
								<input type="checkbox"
									   value="1"
									   @checked($request->get('has_attachments'))
									   class="custom-control-input font-weight-bold"
									   name="has_attachments" id="has_attachments">
								<label class="custom-control-label" for="has_attachments">
									{{ __('content.has_attachments') }}
								</label>
							</div>
						</div>
					</div>
					<div class="form-group row mb-0">
						<div class="col-xl-12 col-lg-12 col-md-12">
							<button type="submit" class="btn btn-md btn-outline-dark btn-loading">
								<i class="la la-search"></i>
								{{ __('content.search') }}
							</button>
							<a class="btn btn-outline-danger btn-loading"
							   href="{{ route('emails-history.show', $applicationId) }}">
								<i class="la la-reply"></i>
								{{ __('content.reset') }}
							</a>
						</div>
					</div>
				</form>
			</div>
		</div>
	</div>

	<div class="card">
		<div class="card-header">
			<h4 class="card-title">{{ __('content.email_history') }}</h4>
			<div class="heading-elements">
				<ul class="list-inline mb-0">
					<li>
						<a class="active" href="{{ route('emails-history.clear-cache', $applicationId) }}">
							<i data-placement="top" data-title="tooltip" title="{{ __('content.refetch_data_from_service') }}" class="la la-redo-alt"></i>
						</a>
					</li>
				</ul>
			</div>
		</div>
		<div class="card-content">
			<div class="card-body">
				<div class="table-responsive">
					<table class="table table-hover">
						<thead>
						<tr>
							<th>#</th>
							<th>{{ __('content.subject') }}</th>
							<th>{{ __('content.from') }}</th>
							<th>{{ __('content.to') }}</th>
							<th>{{ __('content.sent_at') }}</th>
							<th>{{ __('content.view_content') }}</th>
						</tr>
						</thead>
						<tbody>
						@forelse ($emails as $email)
							<tr>
								<td>{{ $loop->iteration }}</td>
								<td style=" word-wrap: break-word; white-space: normal;">{{ $email['subject'] ?? '-' }}</td>
								<td>{{ $email['sender'] ?? '-' }}</td>
								<td>{!! str($email['recipient'])->replace(',' , '<br>')->toString() !!}
								@if(array_key_exists('sent' , $email))
									<td>{{ Carbon\Carbon::parse($email['sent'])->format('Y-m-d H:i:s') }}</td>
								@else
									<td>-</td>
								@endif
								<td>
									<a class="btn bg-dark btn-sm text-white"
									   href="{{ route('emails-history.show-content' , $email['email_id']) }}"
									   target="_blank">
										<i class="la la-eye"></i>
									</a>
								</td>
							</tr>
						@empty
							<tr>
								<td colspan="6">{{ __('content.no_data_available') }}</td>
							</tr>
						@endforelse
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>
@endsection
