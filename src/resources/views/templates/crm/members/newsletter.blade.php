@extends('templates.crm.client-layout')
@section('content')
    <x-page-card title="{{ __('content.newsletter') }}">

        @slot('prepend')
            @include('templates.crm.partials.view-resources-tabs')
        @endslot

        @php
            $locale = app()->getLocale();
            $lang = in_array($locale, ['ar', 'es']) ? $locale : 'en';
            $link = "https://newsletters.tradingcentral.com/ingot/index_{$lang}_news.html";
        @endphp

        <div>
            <iframe src="{{ $link }}" width="100%" height="1000" frameborder="0"></iframe>
        </div>

    </x-page-card>
@endsection
