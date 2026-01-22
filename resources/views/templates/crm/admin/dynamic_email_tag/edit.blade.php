@extends('templates.crm.layout')
@section('content')

	<div class="card">
		<div class="card-header">
			<h4 class="card-title"> {{__('content.edit') }} {{__('content.email') }} {{__('content.tag')}}</h4>
		</div>
		<div class="card-content">
			<div class="card-body">
					<form class="form-horizontal" action="{{ route('dynamic-email-tags.update' ,$tag->id) }}" method="POST" enctype="multipart/form-data">
						<div class="form-body">
							{{ csrf_field() }}
							{{ method_field('PUT') }}
							<div class="form-group row {{ $errors->has('title') ? ' has-error' : '' }}">
									<label class="col-md-3 label-control" for="title">{{ __('content.title') }}</label>
									<div class="col-md-9">
										<input checked id="title" class="form-control" type="text" name="title" value="{{ old('title') ?? ($tag->title) }}" />
										@if ($errors->has('title'))
										<span class="help-block">
											<strong>{{ $errors->first('title') }}</strong>
										</span>
										@endif
									</div>
							</div>

							<div class="form-group row {{ $errors->has('tag') ? ' has-error' : '' }}">
									<label class="col-md-3 label-control" for="accounts_limit">{{ __('content.tag') }}</label>
									<div class="col-md-9">
										<div class="input-group">
											<input type="text" id="tag" name="tag" class="form-control" value="{{ old('tag') ?? $tag->tag  }}"/>
										</div>
										@if ($errors->has('tag'))
										<span class="help-block">
											<strong>{{ $errors->first('tag') }}</strong>
										</span>
										@endif
									</div>
							</div>


							<div class="form-group row {{ $errors->has('description') ? ' has-error' : '' }}">
									<label class="col-md-3 label-control" for="accounts_limit">{{ __('content.description') }}</label>
									<div class="col-md-9">
										<div class="input-group">
											<textarea type="text" id="description" name="description" class="form-control" rows="4" >{{ old('description') ?? $tag->description }}</textarea>
										</div>
										@if ($errors->has('description'))
										<span class="help-block">
											<strong>{{ $errors->first('description') }}</strong>
										</span>
										@endif
									</div>
							</div>

							<div class="form-group row {{ $errors->has('mail_key_ids') ? ' has-error' : '' }}">
									<label class="col-md-3 label-control" for="accounts_limit">{{ __('content.mail_key') }}</label>
									<div class="@error('mail_key_ids') is-invalid @enderror col-md-9">
										<div class="form-floating">
											<select class="form-control text-capitalize selectpicker" multiple id="mail_key_ids" name="mail_key_ids[]" data-live-search="true" data-live-search-placeholder="{{ __('content.mail_key') }}">
													@foreach ($mailKeys as $mail_key)

													<option value="{{ $mail_key->id }}" {{ in_array($mail_key->id, old('mail_key_ids', $tag->mailKey->pluck('id')->toArray())) ? 'selected' : '' }}>{{ $mail_key->title }}</option>
													@endforeach
											</select>
										</div>
										@error('mail_key_ids')
										<div class="has-error">{{ $message }}</div>
										@enderror
									</div>
							</div>

							@if (!$readonly)
							<div class="form-actions">
									<div class="row">
										<div class="offset-md-3 col-md-9">
											<button type="submit" class="btn btn-md btn-outline-dark btn-loading">{{ __('content.update') }}</button>
										</div>
									</div>
							</div>
							@endif

						</div>
					</form>
			</div>
		</div>
	</div>

@endsection
