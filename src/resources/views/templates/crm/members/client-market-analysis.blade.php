@extends('templates.crm.' . (auth()->user()?->isClient() ? 'client-' : '') . 'layout')
@section('content')
    <x-page-card title="{{ __('content.resources') }}">
        @if (auth()->user()?->isClient())
            @slot('prepend')
                @include('templates.crm.partials.view-resources-tabs')
            @endslot
        @endif

        <market-analysis summary='{{ __('content.summery') }}' technical-indicators='{{ __('content.technical_indicators') }}'
            indicators-name='{{ __('content.name') }}' indicators-action='{{ __('content.action') }}'
            page-title='{{ __('content.market_analysis') }}' min='{{ __('content.min') }}' mins='{{ __('content.mins') }}'
            hour='{{ __('content.hour') }}' hours='{{ __('content.hours') }}' min='{{ __('content.day') }}'
            market-day='{{ __('content.market_day') }}' market-week='{{ __('content.market_week') }}'
            market-month='{{ __('content.market_month') }}' calculator="{{ __('content.calculator') }}"
            technical-views-title="{{ __('content.technical_views_title') }}"
            economic-calendar-title="{{ __('content.economic_calendar_title') }}"
            dynamic-calculator-title="{{ __('content.dynamic_leverage_calculator') }}"
            :locale="'{{ app()->getLocale() }}'" :is-dark="{{ (int) $is_dark }}"
            :is-j-s-c="{{ (int) auth()->user()?->canAny(['access-jsc-regulation', 'access-employee-account']) }}"
            :is-global="{{ (int) auth()->user()?->canAny(['access-global-regulation', 'access-employee-account']) }}"
            :economic-calendar-url-param="{{ json_encode($economic_calendar) }}"
            :technical-views-url-param="{{ json_encode($technical_views) }}"
            alpha-img="{{ asset_local('templates/crm/client/imgs/mt-mockup.png') }}"
            :has-deposited="{{ $has_deposited ? 'true' : 'false' }}"
            :alpha-generation-manual="'{{ $alpha_generation_manual }}'"
            :translations="{
                'dynamicLeverageTitle': '{{ __('content.dynamic_leverage_calculator') }}',
                'marginLiquidationCalculator': '{{ __('content.margin_liquidation_calculator') }}',
                'direction': '{{ __('content.direction') }}',
                'sell': '{{ __('content.sell') }}',
                'buy': '{{ __('content.buy') }}',
                'instrument': '{{ __('content.instrument') }}',
                'equity': '{{ __('content.equity') }}',
                'openPositionSize': '{{ __('content.open_position_size') }}',
                'openPositionPrice': '{{ __('content.open_position_price') }}',
                'leverageUsed': '{{ __('content.leverage_used') }}',
                'calculate': '{{ __('content.calculate') }}',
                'result': '{{ __('content.result') }}',
                'liquidationLevel': '{{ __('content.liquidation_level') }}',
                'contractSize': '{{ __('content.contract_size') }}',
                'marginCurrency': '{{ __('content.margin_currency') }}',
                'profitCurrency': '{{ __('content.profit_currency') }}',
                'insufficientEquityToOpenRequested': '{{ __('content.insufficient_equity_to_open_requested') }}',
                'margin': '{{ __('content.Margin') }}',
                'liquidationPoint': '{{ __('content.liquidation_point') }}',
                'liquidationPrice': '{{ __('content.liquidation_price') }}',
                'newSymbol': '{{ __('content.new_symbol') }}',
                'symbols': '{{ __('content.symbols') }}',
                'volume': '{{ __('content.volume') }}',
                'price': '{{ __('content.price') }}',
                'total': '{{ __('content.total') }}',
                'usd': '{{ __('content.USD') }}',
                'alphaTitle': '{{ __('content.alpha_title') }}',
                'alphaTitleFull': '{{ __('content.alpha_title_full') }}',
                'alphaDescription': '{{ __('content.alpha_description') }}',
                'alphaDisclaimer': '{{ __('content.alpha_disclaimer') }}',
                'download': '{{ __('content.download') }}',
                'downloadNoteLink': '{{ __('content.alpha_download_note') }}',
                'clickingHereLink': '{{ __('content.alpha_clicking_here') }}',
                'alphaNotDepositMessage': '{{ __('content.alpha_not_deposit_message') }}',
            }">
        </market-analysis>
    </x-page-card>
@endsection
