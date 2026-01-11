<table cellspacing='0' cellpadding='0' style='padding:2%; border: 1px solid #eef0ef; background: #eef0ef; border-spacing: 0;' width='100%'>
    @if (isset($source) && $source)
        <tr>
            <td>
                <table cellspacing='0' cellpadding='0' bgcolor='#ffffff' width='100%' style='max-width: 900px; margin: 0 auto; border-spacing: 0;' width='100%'>
                    <tr>
                        <td width='100%' style="text-align: {{ text_align($lang ?? 'en') }}; direction: {{ direction($lang ?? 'en') }}; padding: 2.5%;">
                            <img style='max-width: 110px;' src='{{ asset('storage/uploads/' . trans_config('site_dark_logo', $source ?? '', $lang ?? 'en')) }}' />
                        </td>
                    </tr>
                    @if($withEmailBanner ?? true)
                        <tr>
                            <td width='100%' style='width:100%'>
                                @if (isset($email_banner) && $email_banner)
                                    <img width='100%' src="{{ $email_banner }}" />
                                @else
                                    <img width='100%' src="{{ $source }}/templates/pub/imgs/{{ $lang ?? 'en' }}/email-banner.png" />
                                @endif
                            </td>
                        </tr>
                    @endif
                </table>
            </td>
        </tr>
    @endif

    <tr>
        <td>
            <table cellspacing='0' cellpadding='0' bgcolor='#ffffff' width='100%' style='max-width: 900px; margin: 0 auto; border-spacing: 0;' width='100%'>
                <tr>
                    <td width='100%' style="text-align: {{ text_align($lang ?? 'en') }}; direction: {{ direction($lang ?? 'en') }}; padding: 2.5% 2.5% 1.25% 2.5%">
                        @yield('content')
                    </td>
                </tr>

                @if($withSalutation ?? true)
                    <tr>
                        <td width='100%' style="text-align: {{ text_align($lang ?? 'en') }}; direction: {{ direction($lang ?? 'en') }};  padding: 1.25% 2.5% 2.5% 2.5%">
                            <p style='font-size: 14px; font-family: calibri; line-height: 1.8em;'>
                                {{ __('emails.kind_regards') }}
                            </p>
                            <p style='font-size: 14px; font-family: calibri; line-height: 1.8em; margin-bottom: 0;'>
                                {{ __('emails.ingot_brokers_team') }}
                            </p>
                        </td>
                    </tr>
                @endif

            </table>
        </td>
    </tr>

    @if (isset($source) && $source)
        <tr>
            <td>
                <table cellspacing='0' cellpadding='0' width='100%' style='max-width: 900px; margin: 0 auto; border-spacing: 0; text-align: justify; color: #7a7a7a;'>
                    <tr>
                        <td width='100%' style="text-align: {{ text_align($lang ?? 'en') }}; direction: {{ direction($lang ?? 'en') }};">
                            <p style='font-size: 10px; font-family: calibri; line-height: 1.8em; margin-bottom: 0;'>
                                {!! trans_config('email_disclosure', $source ?? '', $lang ?? 'en') !!}
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    @endif
</table>
