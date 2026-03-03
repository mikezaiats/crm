@extends('templates.crm.client-layout')
@section('content')

    <x-page-card title="{{ __('content.verification') }}">
        <div class="max-section-width">
            @include('templates.crm.forms.profile-information-form')
        </div>
    </x-page-card>

@endsection
