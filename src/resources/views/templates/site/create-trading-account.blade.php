@extends('templates.site.layout')
@section('content')

    <div class="card-body lg:px-10 px-5">
        <div class="d-flex items-center text-iblack my-8">
            <hr class="flex-grow border-iblack">
            <h2 class="font-weight-bold"> {{ __('content.open_a_real_account') }}</h2>
            <hr class="flex-grow border-iblack">
        </div>

        <div class='form-transparent igray-300'>
            @livewire('trading-account')
        </div>
    </div>

@endsection
