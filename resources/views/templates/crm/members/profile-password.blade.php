@extends('templates.crm.'. (auth()->user()?->isClient() ? 'client-' : '').'layout')
@section('content')

    <x-page-card title="{{ __('content.my_account') }}">
        @slot('prepend')
            @include('templates.crm.partials.view-profile-tabs')
        @endslot

        <livewire:change-password-with-otp />
    </x-page-card>

@endsection
