@extends('templates.crm.client-layout')
@section('content')

    @php
        $copy_trading_url = array_key_exists('copy_trading_url', $configs) ? $configs['copy_trading_url'] : '';
        $copy_trading_rating = array_key_exists('copy_trading_rating', $configs) ? $configs['copy_trading_rating'] : '';
    @endphp

    <x-page-card title="{{ __('content.copy_trading') }}">
        @slot('actions')
            @if ($hasRealMtAccount)
                <x-button outlined target="_blank" color="primary" class="mr-1" href="{{ $copy_trading_url }}/portal/registration/subscription" size="sm">
                    {{ __('content.become_a_follower') }}
                </x-button>

                <x-button outlined target="_blank" color="primary" class="mr-1" href="{{ $copy_trading_url }}/portal/registration/provider" size="sm">
                    {{ __('content.become_a_provider') }}
                </x-button>

                <x-button class="px-2" target="_blank" href="{{ $copy_trading_url }}/portal/login" size="sm">
                    {{ __('content.login') }}
                </x-button>
            @endif
        @endslot

        @if (!$verified)
            <div class="row mb-2 h5 justify-content-center">
                <x-no-data img="templates/crm/client/imgs/copy-trading.svg">
                    @slot('title')
                        <div style="max-width: 600px"> {{ __('content.copy_trading_verified_restriction') }}</div>
                    @endslot
                    @slot('button')
                        <x-button href="{{ route('verification') }}">
                            {{ __('content.complete_verification') }}
                        </x-button>
                    @endslot
                </x-no-data>
            </div>
        @elseif (!$hasRealMtAccount)
            <div class="row mb-2 h5 justify-content-center">
                <x-no-data img="templates/crm/client/imgs/copy-trading.svg">
                    @slot('title')
                        <div style="max-width: 600px"> {{ __('content.copy_trading_real_mt_account_restriction') }}</div>
                    @endslot
                    @slot('button')
                        <x-button href="{{ route('real-account') }}">
                            {{ __('content.open_a_real_account') }}
                        </x-button>
                    @endslot
                </x-no-data>
            </div>
        @else
            <iframe id="widgetFrame" style="min-width: 100%;"
                src="{{ $copy_trading_rating }}/widgets/ratings?widgetKey=social_platform_ratings&theme=light&lang={{ locale() }}"
                scrolling="no" frameborder="0"
                onload="iFrameResize({ heightCalculationMethod: 'max', checkOrigin: false }, '#widgetFrame')"></iframe>
            <script src="{{ $copy_trading_rating }}/widgets/assets/js/iframeResizer.js"></script>
        @endif

    </x-page-card>

    <style>
        .mat-app-background {
            background-color: transparent !important;
        }

        brs-mustache-link a {
            background-color: #34373a !important;
        }

        apx-chart svg {
            background-color: transparent !important;
        }

        .ta-card__indicator {
            background-color: transparent !important;
        }
    </style>

@endsection
