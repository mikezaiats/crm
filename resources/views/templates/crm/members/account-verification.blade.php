@extends('templates.crm.client-layout')
@section('content')

    <x-page-card title="{{ __('content.verification') }}">
        @include('templates.crm.forms.profile-information-form')
    </x-page-card>

@endsection
