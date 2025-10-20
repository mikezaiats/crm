@extends('templates.crm.client-layout')
@section('content')

    <div class="row">
        <div class="col-12">
            <div class="alert alert-secondary alert-icon-left alert-arrow-left mb-0" role="alert">
                <span class="alert-icon"><i class="las la-hourglass-start"></i></span>
                <p class="font-weight-bold">{{ __('content.in_progress_transaction') }}</p>
                <p class="mb-0">
                    {{ __('content.create_withdraw_request') }}
                    <a href="{{ route('withdraw-fund') }}">{{ __('content.yes') }}</a>,
                    <a href="{{ route('dashboard') }}">{{ __('content.no') }} </a>
                </p>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function(){
            const eventPayload = {
                event: 'withdraw-success',
                succeeded: true,
                errors: [],
                data: null,
            };

            window.flutter_inappwebview.callHandler('onMessageReceived', eventPayload);
        });
    </script>
@endsection
