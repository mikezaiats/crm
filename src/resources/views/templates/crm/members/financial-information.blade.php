@extends('templates.crm.client-layout')
@section('content')

    <x-page-card title="{{ __('content.my_account') }}">

        @slot('prepend')
            @include('templates.crm.partials.view-funds-management-tabs')
        @endslot

        @include('templates.crm.partials.members-financial-form')
    </x-page-card>

    @include('templates.crm.partials.financial-list')

    @session('fail')
        <script>
            $(document).ready(function(){
                const eventPayload = {
                    event: 'financial-information-fail',
                    succeeded: false,
                    errors: [],
                    data: null,
                };

                window.flutter_inappwebview.callHandler('onMessageReceived', eventPayload);
            });
        </script>
    @endsession

    @session('success')
        <script>
            $(document).ready(function(){
                const eventPayload = {
                    event: 'financial-information-success',
                    succeeded: true,
                    errors: [],
                    data: null,
                };

                window.flutter_inappwebview.callHandler('onMessageReceived', eventPayload);
            });
        </script>
    @endsession
@endsection
