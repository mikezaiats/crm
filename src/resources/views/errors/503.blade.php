@extends('templates.site.base')
@section('body')
    <section class="h-screen bg-fixed bg-cover bg-center">
        <div class="h-screen d-flex d-flex-col d-flex-row justify-content-center">
            <div class=" align-items-center justify-content-center align-self-center">
                <div class="d-md-flex ">
                    <div
                        class="mx-md-4 mb-2 mb-md-0 d-flex align-items-center justify-content-md-start justify-content-center">
                        <a target="_blank" href="{{ route('dashboard') }}">
                            <img class="max-w-200" src="{{ logo_theme() }}" alt="{{ __('content.ingot_brokers') }}" />
                        </a>
                    </div>
                    <div class="text-center text-md-left mx-600">
                        <p class="h2 mb-1 font-weight-bold text-uppercase"> {{ __('content.503_unauthorized') }} </p>
                        <p class="h5 lh-1-6">{{ __('content.error_503_description_1') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
        $(document).ready(function(){
            const eventPayload = {
                event: 'error-503',
                succeeded: false,
                errors: [],
                data: null,
            };

            window.flutter_inappwebview.callHandler('onMessageReceived', eventPayload);
        });
    </script>
@endsection
