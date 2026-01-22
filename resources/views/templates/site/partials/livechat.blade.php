@hideOnMobileMode
    @php
        $license = site_config('livechat_license');
        $appLocale = app()->getLocale(); 
    @endphp

    @if ($license)
        <script>
            window.zESettings = {
                webWidget: {
                    locale: @json($appLocale)
                }
            };
        </script>

        <script
            id="ze-snippet"
            defer
            src="https://static.zdassets.com/ekr/snippet.js?key={{ $license }}">
        </script>
    @endif
@endhideOnMobileMode
