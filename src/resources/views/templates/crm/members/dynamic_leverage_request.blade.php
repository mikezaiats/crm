@extends('templates.crm.client-layout')
@section('content')
	<x-page-card title="{{ __('content.requests') }}">

		@slot('prepend')
			@include('templates.crm.partials.view-user-request-tabs')
		@endslot

		<form id="dynamic-leverage-request" class="form-horizontal" action="{{ route('user-requests.save-dynamic-leverage') }}" method="POST">
			<div class="form-body">
				@csrf

				<div class="form-group row @error('login_number') has-error @enderror">
					<label for="" class="col-md-3 label-control">{{ __('content.mt_login_number') }}</label>
					<div class="col-lg-5 col-md-4 col-9">
						<input type="text"
							   name="login_number"
							   class="form-control"
							   placeholder="{{ __('content.mt_login_number') }}"
							   value="{{ old('login_number') }}"/>
						@error('login_number')
						<span class="help-block">
                                <strong>{{ $message }}</strong>
                            </span>
						@enderror
					</div>
				</div>

                <div class="form-group row @error('agent_number') has-error @enderror">
					<label for="transfer_from" class="col-md-3 label-control">{{ __('content.agent_number') }}</label>
					<div class="col-lg-5 col-md-4 col-9">
						<input type="text"
							   name="agent_number"
							   class="form-control"
							   placeholder="{{ __('content.agent_number') }}"
							   value="{{ old('agent_number') }}"/>
						@error('agent_number')
						<span class="help-block">
                                <strong>{{ $message }}</strong>
                            </span>
						@enderror
					</div>

				</div>

                <div class="form-group row @error('leverage') has-error @enderror">
                    <label for="leverage" class="col-md-3 label-control">{{ __('content.leverage') }}</label>
                    <div class="col-lg-5 col-md-4 col-9">
                        <select name="leverage" class="form-control selectpicker" data-live-search="true">
                            <option value="">{{ __('content.leverage') }}</option>
                            @foreach($leverage as $value)
                                <option value="{{ $value }}" {{ old('leverage') == $value ? 'selected' : '' }}>
                                    1:{{ $value }}
                                </option>
                            @endforeach
                        </select>
                        @error('leverage')
                        <span class="help-block">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                </div>
			</div>
			<div class="form-actions">
				<div class="row">
					<div class="offset-md-3 col-md-6">
						<x-button type="submit">{{ __('content.request') }}</x-button>
					</div>
				</div>
			</div>
		</form>
	</x-page-card>
@endsection
