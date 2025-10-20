@if (site_config('google_tag_manager_code'))
    <noscript>
        <iframe class="hidden d-none" src="https://www.googletagmanager.com/ns.html?id={{site_config('google_tag_manager_code')}}"></iframe>
    </noscript>
@endif
