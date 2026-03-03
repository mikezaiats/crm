@extends('templates.site.layout')
@section('content')

	<div class="card">
		<div class="card-body p-2 p-md-3 mt-md-0">
			<h3 class="font-weight-bold mb-2">{{ __('content.change_password') }}</h3>
			@livewire('auth-change-password')
		</div>
	</div>

@endsection
