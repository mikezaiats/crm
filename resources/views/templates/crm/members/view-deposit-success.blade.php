@extends('templates.crm.client-layout')
@section('content')
    @php
        $slug = null;
        if(request()->has('slug')){
            $slug = request()->get('slug');
        }
    @endphp
    <div class="row">
        <div class="col-12">
            <div class="alert alert-secondary alert-icon-left alert-arrow-left mb-0" role="alert">
                <span class="alert-icon"><i class="las la-hourglass-start"></i></span>
                <p class="font-weight-bold">{{ __('content.in_progress_transaction') }}</p>
                @if(request()->get('verification'))
                    <h6 class="font-weight-bold">
                        {!! __('content.financial_information_verification', ['url' => route('financial-information')]) !!}
                    </h6>
                @endif
                <p>{{ __('content.in_progress_transaction_contact', [
                    'SUPPORT_EMAIL' => site_config('site_support_email')
                ]) }}</p>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function(){
            const eventPayload = {
                event: 'deposit-success',
                succeeded: true,
                errors: [],
                data: null,
            };

            window.flutter_inappwebview.callHandler('onMessageReceived', eventPayload);
        });
    </script>

@endsection