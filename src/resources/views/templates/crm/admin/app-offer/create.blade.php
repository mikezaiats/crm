@extends('templates.crm.layout')
@section('content')
    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{ __('content.create') }} {{ __('content.ib_offer') }}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                @livewire('create-ib-offer')
            </div>
        </div>
    </div>
@endsection
