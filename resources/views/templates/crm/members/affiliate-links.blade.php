@extends('templates.crm.client-layout')
@section('content')

    @include('templates.crm.partials.referral-links')

    @if ($referral_links)
        @include('templates.crm.partials.referral-links-chart')
    @endif

@endsection
