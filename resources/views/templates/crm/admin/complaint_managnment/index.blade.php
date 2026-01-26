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
			<form class="form-horizontal" action="{{ route('manage-complaints.index') }}" method="GET">

				<div class="form-group row mb-0">
					<div class="col-xl-3 col-lg-4 col-md-4 mb-1">
						<input type="text" value="{{ $request->get('application_id') ?? '' }}" name="application_id" placeholder="{{ __('content.app_id') }}" class="form-control" />
					</div>

					<div class="col-xl-3 col-lg-4 col-md-4 mb-1">
						<input type="text" value="{{ $request->get('number') ?? '' }}" name="number" placeholder="{{ __('content.complaint_number') }}" class="form-control" />
					</div>
					<div class="col-xl-3 col-lg-4 col-md-4 mb-1">
						<input type="text" value="{{ $request->get('user_name') ?? '' }}" name="user_name" placeholder="{{ __('content.user_name') }}" class="form-control" />
					</div>
					<div class="col-xl-3 col-lg-4 col-md-4 mb-1">
						<select name="category" class="form-control text-capitalize selectpicker" data-live-search="true" data-live-search-placeholder="{{ __('content.category') }}" title="{{ __('content.category') }}">
							<option value="">{{ __('content.category') }}</option>
							@foreach ($categories as $id => $value)
							<option @if ($request->get('category') != '' && $request->get('category') == $id) selected @endif value="{{ $id }}">
								{{ $value }}
							</option>
							@endforeach
						</select>
					</div>
					@if (count($regulation_entities) > 0)
					<div class="col-xl-3 col-lg-4 col-md-4 mb-1">
						<select name="regulation_entity" id="regulation_entity" class="form-control selectpicker" title="{{ __('content.regulation_entity') }}" data-live-search="true" data-live-search-placeholder="{{ __('content.regulation_entity') }}">
							<option value="">{{ __('content.regulation_entity') }}</option>
							@foreach ($regulation_entities as $e_key => $e_name)
							<option value="{{ $e_key }}" @if ($request->get('regulation_entity') == $e_key) selected @endif>{{ $e_name }}</option>
							@endforeach
						</select>
					</div>
					@endif
					<div class="col-xl-3 col-lg-4 col-md-4 mb-1">
						<select name="sort_by" class="form-control text-capitalize selectpicker" data-live-search="true" data-live-search-placeholder="{{ __('content.sort_by') }}" title="{{ __('content.sort_by') }}">
							<option value="">{{ __('content.sort_by') }}</option>
							<option @if ($request->get('sort_by') == 'created_at') selected @endif value="created_at">
								{{ __('content.created_at') }}
							</option>
							<option @if ($request->get('sort_by') == 'updated_at') selected @endif value="updated_at">
								{{ __('content.updated_at') }}
							</option>
						</select>
					</div>
					<div class="col-xl-3 col-lg-4 col-md-4 mb-1">
						<select name="direction" class="form-control text-capitalize selectpicker" data-live-search="true" data-live-search-placeholder="{{ __('content.sort_direction') }}" title="{{ __('content.sort_direction') }}">
							<option value="">{{ __('content.sort_direction') }}</option>
							<option @if ($request->get('direction') == 'asc') selected @endif value="asc">
								{{ __('content.ascending') }}
							</option>
							<option @if ($request->get('direction') == 'desc') selected @endif value="desc">
								{{ __('content.descending') }}
							</option>
						</select>
					</div>
					<div class="col-xl-3 col-lg-4 col-md-4 mb-1">
						<select name="status" class="form-control selectpicker text-capitalize" data-live-search="true" data-live-search-placeholder="{{ __('content.status') }}" title="{{ __('content.status') }}">
							<option selected value="">{{ __('content.status') }}</option>
							@foreach ($statuses as $sKey => $sData)
							@if (!in_array($sData, ['closed', 'in_active']))
							<option value="{{ $sKey }}" @if ($request->get('status') != '' && $request->get('status') == $sKey) selected @endif>
								{{ __('content.' . $sData) }}
							</option>
							@endif
							@endforeach
						</select>
					</div>
					<div class="col-xl-3 col-lg-4 col-md-4 mb-1">
						<input type="text" value="{{ $request->get('first_reply_by') ?? '' }}" name="first_reply_by" placeholder="{{ __('content.first_reply_by') }}" class="form-control" />
					</div>
					<div class="col-xl-3 col-lg-4 col-md-4 mb-1">
						<select name="last_reply" class="form-control text-capitalize selectpicker" data-live-search="true" data-live-search-placeholder="{{ __('content.last_reply_by') }}" title="{{ __('content.last_reply_by') }}">
							<option value="">{{ __('content.last_reply_by') }}</option>
							<option value="client" @if ($request->get('last_reply') != null && $request->get('last_reply') == 'client') selected @endif>
								{{ __('content.client') }}
							</option>
							<option value="agent" @if ($request->get('last_reply') != null && $request->get('last_reply') == 'agent') selected @endif>
								{{ __('content.support_agent') }}
							</option>
						</select>
					</div>


				</div>
				<div class="form-group row mb-0">
					<div class="col-xl-12 col-lg-12 col-md-12">
						<button type="submit" class="btn btn-md btn-outline-dark btn-loading">
							<i class="la la-search"></i> {{ __('content.search') }}
						</button>
						<a class="btn btn-outline-danger btn-loading" href="{{ route('manage-complaints.index') }}">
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
		<h4 class="card-title">{{ __('content.complaints') }}</h4>
		<div class="heading-elements">
			@can('view-complaint')
			<a class="btn btn-dark" href="{{ route('complaints.index') }}">
				<i class="la la-history"></i> <span class="d-lg-inline-block d-none">{{ __('content.complaint_history') }}</span>
			</a>
			@endcan
			@can('create-manage_complaint')
			<a class="btn btn-success" href="{{ route('manage-complaints.create') }}"> <i class="la la-plus"></i>
				<span class="d-lg-inline-block d-none">{{ __('content.create_complaint') }}</span></a>
			@endcan
		</div>
	</div>
	<div class="card-content">
		<div class="card-body">
			<div class="table-responsive">
				<table class="table table-hover">
					<thead>
						<tr>
							<th>#</th>
							<th>{{ __('content.app_id') }}</th>
							<th>{{ __('content.complaint_number') }}</th>
							<th>{{ __('content.user_name') }}</th>
							<th>{{ __('content.entity') }}</th>
							<th>{{ __('content.risk_level') }}</th>
							<th>{{ __('content.category') }}</th>
							<th>{{ __('content.complaint_description') }}</th>
							<th>{{ __('content.first_reply_by') }}</th>
							<th>{{ __('content.last_reply_by') }}</th>
							<th>{{ __('content.replies_number') }}</th>
							<th>{{ __('content.transfer_to') }}</th>
							<th>{{ __('content.last_view') }}</th>
							<th>{{ __('content.status') }}</th>
							<th>{{ __('content.timeframe') }}</th>
							<th>{{ __('content.incident_date') }}</th>
							<th>{{ __('content.created_at') }}</th>
							<th>{{ __('content.updated_at') }}</th>
							<th>{{ __('content.action') }}</th>
						</tr>
					</thead>
					<tbody>
						@if (count($complaints) > 0)
						@php $counter = ($complaints->currentpage()-1) * $complaints->perpage() + 1; @endphp
						@foreach ($complaints as $c)
						<tr id="{{$c->id}}">
							<td>{{ $counter++ }}</td>
							<td>{{ $c->user->application->appIdentifierId() }}</td>
							<td>{{ $c->number }}</td>
							<td>
								@can('view-manage_application')
								<a target="_blank" class="border-dashed" href="{{ route('manage-applications.show', $c->user->application_id) }}">
									@endcan
									{{ $c->user->getUserHolderName() }}
									@can('view-manage_application')
								</a>
								@endcan
							</td>
							<td>
								<div class="status badge badge-light-{{ $c->user->application->affiliateWebsite?->getBadgeClass() ?? 'primary' }}">{{ $c->user->application->getRegulatedEntity() ?? '-' }}</div>
							</td>
							<td>
								@php $risk_level = $c->user?->country?->getRiskStatus($c->user->application->affiliate_website_id); @endphp
								@if ($risk_level)
								<div class="status badge {{ $c->user?->country?->getRiskStatusBadge($c->user->application->affiliate_website_id)}}">
									{{ $risk_level }}
								</div>
								@else
								<div class="status badge badge-outline-secondary">
									{{ __('content.not_set') }}
								</div>
								@endif
							</td>
							<td>{{ $c->subject_subject ?? $c->subject_id }}</td>
							<td>
								<a class="border-dashed" href="{{ route('manage-complaints.show', $c->id) }}">
									{{ Str::limit(strip_tags($c->description), 40) ?? '-' }}
								</a>
							</td>
							<td>{{ $c->firstAgentComplaintConversation ? $c->firstAgentComplaintConversation->user->getUserHolderName() : '-' }}</td>
							<td>{{ $c->latestComplaintConversation ? $c->latestComplaintConversation->user->getUserHolderName() : '-' }}</td>
							<td>{{ trans_choice('content.replies_count', $c->complaint_conversations_count) }}</td>
							<td>{{ $c->role_display_name ?? '-' }}</td>
							<td>
								{{ $c->lastViewer ? $c->lastViewer->user->getUserHolderName() . ' (' . $c->lastViewer->created_at->diffForHumans() . ')' : __('content.not_viewed_yet') }}
							</td>
							<td>
								<div class="status badge @if (isset($statuses[$c->status]) && ($statuses[$c->status] == 'waiting_client_feedback' || $statuses[$c->status] == 'pending')) badge-outline-warning
                                                @elseif(isset($statuses[$c->status]) && $statuses[$c->status] == 'under_review')
                                                    badge-outline-secondary
                                                @elseif(isset($statuses[$c->status]) && $statuses[$c->status] == 'on_hold')
                                                    badge-outline-danger
                                                    @elseif(isset($statuses[$c->status]) && in_array($statuses[$c->status], ['closed', 'in_active']))
                                                badge-outline-success
                                                    @elseif(isset($statuses[$c->status]) && $statuses[$c->status] == 're_opended')
                                                badge-outline-secondary @endif">
									{{ $statuses[$c->status] ? __('content.' . $statuses[$c->status]) : $c->status }}
								</div>
							</td>
							<td>
								<div class="status badge badge-outline-secondary">
									{{ $c->created_at->diffForHumans() }}
								</div>
							</td>
							<td>{{ $c->date_issue ?? '-'}}</td>
							<td>{{ $c->created_at ?? '-' }}</td>
							<td>{{ $c->updated_at ?? '-' }}</td>
							<td>
								<div class="dropdown">
									<a id="ActionNav" data-boundary="window" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
										<i class="la la-ellipsis-v la-2x align-middle"></i></a>
									<span aria-labelledby="ActionNav" class="dropdown-menu">
										<a class="dropdown-item" href="{{ route('manage-complaints.show', $c->id) }}">{{ __('content.show') }}</a>
										@can('delete-manage_complaint')
										<a class="confirmation_dialog dropdown-item" data-url="{{ route('manage-complaints.destroy', $c->id) }}" data-method="DELETE">
											{{ __('content.delete') }}
										</a>
										@endcan
									</span>
								</div>
							</td>
						</tr>
						@endforeach
						@else
						<tr>
							<td colspan="19">{{ __('content.no_data_available') }}</td>
						</tr>
						@endif
					</tbody>
				</table>
				@include('templates.pub.paginator', ['model' => $complaints])
			</div>
		</div>
	</div>
</div>

@endsection
