@extends('templates.crm.client-layout')
@section('content')

    <x-page-card title="{{ __('content.requests') }}">
        @slot('prepend')
            @include('templates.crm.partials.view-user-request-tabs')
        @endslot

       @livewire('user-requests.register-new-account-form')
    </x-page-card>

@endsection