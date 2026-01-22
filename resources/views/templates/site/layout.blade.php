@extends('templates.site.base')
@section('body')

    <section class="bg-aurora animate py-md-5 py-3">
        @php
            $site_langs = site_langs();
            $current_locale = Lang::locale();
        @endphp

        <div class="container full-screen d-flex flex-column justify-content-center">
            <div class="row justify-content-center">
                <div class="col-lg-6 col-md-8 col-sm-10 col-12">
                    <div>
                        <div class="text-center mb-3">
                            <a class="site-logo" target="_blank" href="{{ route('login') }}">
                                <img class="img-fluid" src="{{ asset('storage/uploads/' . trans_config('site_light_logo')) }}" alt="{{ __('content.ingot_brokers') }}">
                            </a>
                        </div>

                        <div class="d-flex justify-content-between mb-1">
                            @if ($entitiesList && count($entitiesList) > 1)
                                <div class="dropdown entity-nav">
                                    <a class="dropdown-toggle text-white" type="button" id="dropdownMenu2"
                                        data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        {{ $siteCurrent ?? __('content.entity') }}
                                    </a>
                                    <div class="dropdown-menu" aria-labelledby="dropdownMenu2">
                                        @foreach ($entitiesList as $e_name => $e_host)
                                            <a class="dropdown-item" href="{{ $e_host ?? '#' }}" rel="alternate"
                                                type="button">{{ $e_name }}</a>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            @if ($site_langs && count($site_langs) > 1)
                                <div class="dropdown lang-nav ml-auto">
                                    <a class="dropdown-toggle text-white" type="button" id="dropdownMenuLang"
                                        data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        {{ __('content.language') }}
                                    </a>
                                    <div class="dropdown-menu" aria-labelledby="dropdownMenuLang">
                                        @foreach ($site_langs as $localeCode => $localeName)
                                            @php $url = LaravelLocalization::getLocalizedURL($localeCode) @endphp
                                            <a class="dropdown-item {{ $current_locale == $localeCode ? 'active' : '' }}" href="{{ $url }}" type="button">
                                                {{ $localeName }}
                                            </a>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>

                        @yield('content')
                    </div>
                </div>
            </div>

            <div class="row mt-5">
                <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                    <div class="text-white footer-disclosure">
                        @if (trans_config('site_disclosure'))
                            {!! trans_config('site_disclosure') !!}
                        @endif
                    </div>

                    <div class="mt-2 text-center text-white copy-right">
                        &copy; {{ __('content.copy_right_signature', ['date' => date('Y'), 'COMPANY_NAME' => trans_config('company_name')]) }}
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
