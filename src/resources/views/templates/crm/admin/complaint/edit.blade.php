@extends('templates.crm.layout')
@section('content')

<div class="card">
	<div class="card-header">
		<h4 class="card-title">@isset($readonly) {{ __('content.complaint_details') }} @else {{ __('content.edit_complaint') }}@endif</h4>
	</div>
	<div class="card-content">
		<div class="card-body">
			<div class="row">
				<div class="col-md-3">
					<p><span class="font-weight-bold">{{ __('content.category') }}:</span> {{ $complaint->subject->subject }}</p>
				</div>
				<div class="col-md-3">
					<p><span class="font-weight-bold">{{ __('content.complaint_number') }}:</span> {{ $complaint->number }}</p>
				</div>
				<div class="col-md-3">
					<p><span class="font-weight-bold">{{ __('content.department') }}:</span> {{ $complaint->role->display_name }}</p>
				</div>
				<div class="col-md-3">
					<p><span class="font-weight-bold">{{ __('content.status') }}:</span> {{ __('content.'.$statuses[$complaint->status]) }}</p>
				</div>
			</div>
			<div class="row">
				<div class="col-md-3">
					<p><span class="font-weight-bold">{{ __('content.complaint_rate') }}:</span>
						{{ $complaint->complaintRate ? $complaint->complaintRate::$rates[$complaint->complaintRate->rate] : __('content.not_rated') }}
					</p>
				</div>
				<div class="col-md-3">
					<p><span class="font-weight-bold">{{ __('content.created_at') }}:</span> {{ $complaint->created_at }}</p>
				</div>
				<div class="col-md-3">
					<p><span class="font-weight-bold">{{ __('content.incident_date') }}:</span> {{ $complaint->date_issue ?? '-' }}</p>
				</div>
				@if($complaint->complaintRate->notes ?? '')
					<div class="col-md-3">
                	    <p><span class="font-weight-bold">{{ __('content.show_feedback') }}</span>
                	    <i class="la la-question-circle text-info" data-title="tooltip"
                	        data-placement="top"
                	        title="{{ strip_tags($complaint->complaintRate->notes ?? '') }}"></i>
                	</div>
				@endif
			</div>
		</div>
	</div>
</div>

<div class="row">
	<div class="col-xl-9 col-lg-8 col-md-12">
		<div class="card">
			<div class="card-header">
				<h4 class="card-title">{{ __('content.communication_history') }}</h4>
			</div>
			<div class="card-content">
				<div class="card-body">
					<div class="timeline-card border-grey border-lighten-2 mb-0">
						<div class="media">
							<div class="media-left pr-1">
								<span class="avatar border rounded width-50 height-50">
									@php $profileLink = in_array($complaint->user->role->name, $client_roles) && auth()->user()?->can('view-manage_application'); @endphp
									@if ($profileLink)
									<a target="_blank" href="{{ route('manage-applications.show',  $complaint->user->application_id) }}">
										@endif

										@isset($complaint->user->profile_pic)
										<img class="rounded" src="{{ asset('storage/users/'.$complaint->user->profile_pic) }}" alt="{{ ($complaint->user->first_name ?? 'User') }}">
										@else
										<img class="rounded" src="{{ asset_local('templates/pub/imgs/mini-dark-logo.png') }}" alt="{{ ($complaint->user->first_name ?? 'User') }}">
										@endisset

										@if ($profileLink)
									</a>
									@endif
								</span>
							</div>
							<div class="media-body">
								<p class="text-dark text-bold-600">
									@if ($profileLink)
									<a target="_blank" href="{{ route('manage-applications.show',  $complaint->user->application_id) }}">
										@endif

										{{ ($complaint->user->first_name ?? '') }} {{ ($complaint->user->last_name ?? '') }}

										@if ($profileLink)
									</a>
									@endif
								</p>

                                <ul class="list-inline mb-1">
									<li class="text-muted small"><i class="la la-clock-o"></i> {{ $complaint->created_at }}</li>
								</ul>

								<p class="text-secondary m-0">{!! $complaint->description !!}</p>
								@if ($complaint->attachment)
								@if ($complaint->attachment)
								@if(pathinfo($complaint->attachment, PATHINFO_EXTENSION) == "pdf")
								<a class='pdf-viewer-modal' href='#pdf-viewer-modal' data-toggle='modal' data-asset-url="{{ asset('storage/complaints/'.$complaint->attachment) }}">
									<span class="bg-image-icn" style="background-image:url({{ asset_local('templates/crm/default/imgs/pdf-icon.png') }})"></span>
								</a>
								@else
								<a class="img-viewer-modal" href='#img-viewer-modal' data-toggle='modal' data-asset-url="{{ asset('storage/complaints/'.$complaint->attachment) }}">
									<span class="bg-image-icn" style="background-image:url({{ asset('storage/complaints/'.$complaint->attachment) }})"></span>
								</a>
								@endif
								@endif
								@endif

							</div>
						</div>

						@if (count($complaint->complaintConversations) > 0)
						@foreach ($complaint->complaintConversations as $conv)
                            @php $profileLink = in_array($conv->user->role->name, $client_roles) && auth()->user()?->can('view-manage_application'); @endphp
                            <div class="media">
                                <div class="media-left pr-1">
                                    <span class="avatar border rounded width-50 height-50">
                                        @php $profileLink = in_array($conv->user->role->name, $client_roles) && auth()->user()?->can('view-manage_application'); @endphp
                                        @if ($profileLink)
                                        <a target="_blank" href="{{ route('manage-applications.show',  $complaint->user->application_id) }}">
                                            @endif

                                            @isset($conv->user->profile_pic)
                                            <img class="rounded" src="{{ asset('storage/users/'.$conv->user->profile_pic) }}" alt="{{ ($conv->user->first_name ?? 'User') }}">
                                            @else
                                            <img class="rounded" src="{{ asset_local('templates/pub/imgs/mini-dark-logo.png') }}" alt="{{ ($conv->user->first_name ?? 'User') }}">
                                            @endisset
                                            @if ($profileLink)
                                        </a>
                                        @endif
                                    </span>
                                </div>
                                <div class="media-body">
                                    <p class="text-dark text-bold-600">
                                        @if ($profileLink)
                                        <a target="_blank" href="{{ route('manage-applications.show',  $complaint->user->application_id) }}">
                                            @endif

                                            {{ $conv->user->first_name ?? '' }} {{ $conv->user->last_name ?? '' }}
                                            @if ($profileLink)
                                        </a>
                                        @endif
                                    </p>

                                    <ul class="list-inline mb-1">
                                        <li class="text-muted small"><i class="la la-clock-o"></i> {{ $conv->created_at }}</li>
                                    </ul>

                                    <p class="text-secondary m-0">{!! $conv->description !!}</p>

                                    @if ($conv->complaintConversationAttachments)
                                        <div class="row">
                                            <div class="col-12">
                                                @foreach($conv->complaintConversationAttachments as $attachment)
                                                @if(pathinfo($attachment->path, PATHINFO_EXTENSION) == "pdf")
                                                <a class='pdf-viewer-modal' href='#pdf-viewer-modal' data-toggle='modal' data-asset-url="{{ asset('storage/complaints/'.$attachment->path) }}">
                                                    <span class="bg-image-icn" style="background-image:url({{ asset_local('templates/crm/default/imgs/pdf-icon.png') }})"></span>
                                                </a>
                                                @else
                                                <a class="img-viewer-modal" href='#img-viewer-modal' data-toggle='modal' data-asset-url="{{ asset('storage/complaints/'.$attachment->path) }}">
                                                    <span class="bg-image-icn" style="background-image:url({{ asset('storage/complaints/'.$attachment->path) }})"></span>
                                                </a>
                                                @endif
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
						@endforeach
						@endif

						@can('edit-complaint')
						<hr />
						<fieldset class="mb-0">
							<form class="form-horizontal" action="{{ route('complaints.update', $complaint->id) }}" method="POST" enctype="multipart/form-data">
								{{ csrf_field() }}
								{{ method_field('PUT') }}
								<div class="form-body">
									<div class="form-group row {{ $errors->has('description') ? ' has-error' : '' }}">
										<label class="label-control col-md-2"> {{ __('content.comment') }} </label>
										<div class="col-md-10 has-icon-left">
											<textarea {{ $readonly ?? '' }} rows="5" type="text" name="description" class="form-control wysiwyg" placeholder="{{ __('content.write_comment') }}">{{old('description')}}</textarea>
											@if ($errors->has('description'))
											<span class="help-block">
												{{ $errors->first('description') }}
											</span>
											@endif
										</div>
									</div>

									<div class="form-group row {{ $errors->has('attachment') ? ' has-error' : '' }}">
										<label class="label-control col-md-2"> {{ __('content.attachment') }} </label>
										<div class="col-md-10">
											<div class="custom-file">
												<input {{ $readonly ?? '' }} type="file" id="attachment" name="attachment[]" value="{{ old('attachment')}}" class="custom-file-input" multiple>
												<label class="custom-file-label" for="attachment">{{ __('content.choose_file') }}</label>
											</div>
											@if ($errors->has('attachment.0'))
											<span class="help-block">
												<strong>{{ $errors->first('attachment.0') }}</strong>
											</span>
											@endif
										</div>
									</div>

									<div class="form-group row {{ $errors->has('role_id') ? ' has-error' : '' }}">
										<label class="label-control col-md-2">{{ __('content.transfer_to') }}</label>
										<div class="col-md-10">
											<select {{ $readonly ?? '' }} name="role_id" id="role_id" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{ __('content.transfer_to') }}" title="{{ __('content.transfer_to') }}">
												<option value="">{{ __('content.transfer_to') }}</option>
                                                @foreach ($departments as $department)
                                                    <option value="{{ $department->id }}"
                                                        @if (old('role_id') == $department->id || (empty(old('role_id')) && $complaint->role_id == $department->id)) selected @endif>
                                                        {{ $department->display_name }}</option>
                                                    </option>
                                                @endforeach
											</select>
											@if ($errors->has('role_id'))
											<span class="help-block">
												<strong>{{ $errors->first('role_id') }}</strong>
											</span>
											@endif
										</div>
									</div>

									<div class="form-group row {{ $errors->has('status') ? ' has-error' : '' }}">
										<label class="label-control col-md-2"> {{ __('content.is_the_complaint_resolved') }} </label>
										<div class="col-md-10">
											@foreach ($statuses as $key => $value)
											<div class="custom-control custom-radio custom-control-inline">
												<input {{ $readonly ?? '' }} @if (old('status') && old('status')==$key) checked @elseif ($statuses[$complaint->status] == $value) checked @endif value="{{$key}}" type="radio" class="custom-control-input" id="status_{{$key}}" name="status">
												<label class="custom-control-label" for="status_{{$key}}">{{ __('content.'.$value) }}</label>
											</div>
											@endforeach

											@if ($errors->has('status'))
											<span class="help-block">
												<strong>{{ $errors->first('status') }}</strong>
											</span>
											@endif
										</div>
									</div>

									@if(!$readonly)
									<div class="form-actions">
										<div class="form-group row">
											<div class="offset-md-2 col-md-4">
												<button type="submit" class="btn btn-md btn-outline-dark btn-loading">{{ __('content.update') }}</button>
											</div>
										</div>
									</div>
									@endif
								</div>
							</form>
						</fieldset>
						@endcan
					</div>
				</div>
			</div>
		</div>

	</div>

	<div class="col-xl-3 col-lg-4 col-12">
		@include('templates.crm.partials.comments')
	</div>
</div>

@endsection
