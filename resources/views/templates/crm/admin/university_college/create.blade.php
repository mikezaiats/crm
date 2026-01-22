@extends('templates.crm.layout')
@section('content')

<div class="card">
	<div class="card-header">
		<h4 class="card-title">{{__('content.create') }} {{__('content.university_college')}}</h4>
	</div>
	<div class="card-content">
		<div class="card-body">
			<form id="create-university-college" class="form-horizontal" action="{{ route('university-colleges.store') }}" method="POST">
				{{ csrf_field() }}

				<div class="form-body">
					<div class="form-group row {{ $errors->has('name') ? ' has-error' : '' }}">
						<label class="col-md-3 label-control" for="name">{{__('content.name')}}</label>
						<div class="col-md-9">
							<input type="text" id="name" name="name" value="{{ old('name')}}" class="form-control" placeholder="{{ __('content.name') }}">
							@if ($errors->has('name'))
							<span class="help-block">
								<strong>{{ $errors->first('name') }}</strong>
							</span>
							@endif
						</div>
					</div>

					<div class="form-group row {{ $errors->has('university_id') ? ' has-error' : '' }}">
						<label class="col-md-3 label-control" for="university_id">{{__('content.universities')}}</label>
						<div class="col-md-9">
							<select name="university_id" id="university_id" class="form-control selectpicker" data-live-search="true">
								<option value="">{{__('content.universities')}}</option>
								@foreach($universities as $universityId => $universityName)
								<option @if (old('university_id')==$universityId) selected @endif value="{{  $universityId }}">{{ $universityName }}</option>
								@endforeach
							</select>
							@if ($errors->has('university_id'))
							<span class="help-block">
								<strong>{{ $errors->first('university_id') }}</strong>
							</span>
							@endif
						</div>
					</div>
				</div>

				<div class="form-actions">
					<div class="row">
						<div class="offset-md-3 col-md-9">
							<button type="submit" class="btn btn-md btn-outline-dark btn-loading">{{ __('content.create') }}</button>
						</div>
					</div>
				</div>
			</form>
		</div>
	</div>
</div>

@endsection
