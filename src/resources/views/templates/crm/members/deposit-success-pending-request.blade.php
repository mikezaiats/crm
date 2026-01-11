@extends('templates.crm.client-layout')
@section('content')

    <div class="row">
        <div class="col-12">
            @if ($deposit_type)
                <div class="alert alert-success alert-icon-left alert-arrow-left mb-0" role="alert">
                    <span class="alert-icon"><i class="las la-check text-success"></i></span>
                    <h3 class="font-weight-bold text-success">{{ __('content.successfully') }}</h3>
                    <p>{{ __('content.you_have_successfully_made_a_deposit_an_amount') }}</p>
                    <p class="mb-0">
                        {{ __('content.will_be_added_to_your_wallet') }}
                    </p>
                </div>
            @else
                <div class="alert alert-secondary alert-icon-left alert-arrow-left mb-0" role="alert">
                    <span class="alert-icon"><i class="las la-hourglass-start"></i></span>
                    <p class="font-weight-bold">{{ __('content.in_progress_transaction') }}</p>
                    <p>
                        {{ __('content.captured_deposit_another') }}
                        <a href="{{ route('deposit-fund') }}">{{ __('content.yes') }}</a>,
                        <a href="{{ route('dashboard') }}">{{ __('content.no') }} </a>
                    </p>
                </div>
            @endif
        </div>
    </div>

    @if($url)
        <script>window.open('{{$url}}', '_blank')</script>
    @endif

    <script>
        $(document).ready(function(){
            const eventPayload = {
                event: 'deposit-success-pending',
                succeeded: true,
                errors: [],
                data: null,
            };

            window.flutter_inappwebview.callHandler('onMessageReceived', eventPayload);
        });
    </script>
@endsection
