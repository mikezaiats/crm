@extends('templates.crm.client-layout')
@section('content')

    <div class="row">
        <div class="col-12">
            <div class="alert alert-danger alert-icon-left alert-arrow-left mb-0" role="alert">
                <span class="alert-icon"><i class="las la-times text-danger"></i></span>
                <h3 class="font-weight-bold text-danger">{{ __('content.failed') }}</h3>
                <p>{{ __('content.failed_deposit_1') }}</p>
                <p class="mb-0">{{ __('content.failed_deposit_2') }}</p>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function(){
            const eventPayload = {
                event: 'deposit-failed',
                succeeded: false,
                errors: [],
                data: null,
            };

            window.flutter_inappwebview.callHandler('onMessageReceived', eventPayload);
        });
    </script>
@endsection
