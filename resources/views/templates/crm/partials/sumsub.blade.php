<div id="sumsub-websdk-container"
    x-data="{
        initialized: false,
        accessToken: '{{ $accessToken }}',
        email: '{{ $email }}',
        phone: '{{ $phone_number }}',
        country: '{{ $user->country?->iso_country_code }}',
        lang: '{{ app()->getLocale() }}',
        theme: '{{ $user->getUserThemeMode() }}'
    }"
    x-init="
        if (!initialized) {
            initialized = true;
            console.log('Sumsub Alpine init, accessToken:', accessToken ? 'SET' : 'EMPTY');

            function launchSdk() {
                if (typeof snsWebSdk === 'undefined') {
                    console.log('Sumsub SDK not loaded, retrying...');
                    setTimeout(launchSdk, 500);
                    return;
                }

                if (!accessToken) {
                    console.error('Access token is empty');
                    return;
                }

                console.log('Launching Sumsub SDK...');

                let instance = snsWebSdk
                    .init(accessToken, () => Promise.resolve(accessToken))
                    .withConf({
                        lang: lang,
                        email: email,
                        phone: phone,
                        country: country,
                        theme: theme,
                    })
                    .withOptions({ addViewportTag: false, adaptIframeHeight: true })
                    .on('idCheck.onStepCompleted', (payload) => console.log('onStepCompleted', payload))
                    .on('idCheck.onError', (error) => console.log('onError', error))
                    .onMessage((type, payload) => console.log('onMessage', type, payload))
                    .build();

                instance.launch('#sumsub-websdk-container');
            }

            launchSdk();
        }
    ">
    @if(empty($accessToken))
        <div class="alert alert-warning">Sumsub access token not available. Please try again.</div>
    @endif
</div>
