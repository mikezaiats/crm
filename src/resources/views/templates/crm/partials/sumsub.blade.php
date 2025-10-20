<div id="sumsub-websdk-container"></div>

<script>
    $(function () {
        function launchWebSdk(accessToken, applicantEmail, applicantPhone, applicantCountry) {
            let snsWebSdkInstance = snsWebSdk
                .init(accessToken, () => this.getNewAccessToken())
                .withConf({
                    lang: "{{app()->getLocale()}}",
                    email: applicantEmail,
                    phone: applicantPhone,
                    country: applicantCountry,
                    theme: "{{$user->getUserThemeMode()}}",
                })
                .withOptions({ addViewportTag: false, adaptIframeHeight: true })
                .on("idCheck.onStepCompleted", (payload) => {
                    console.log("onStepCompleted", payload);
                })
                .on("idCheck.onError", (error) => {
                    console.log("onError", error);
                })
                .onMessage((type, payload) => {
                    console.log("onMessage", type, payload);
                })
                .build();
            snsWebSdkInstance.launch("#sumsub-websdk-container");
        }

        // Requests a new access token from the backend side.
        function getNewAccessToken() {
            console.log('generate a new access token');
            return 'generate a new key';
        }

        launchWebSdk("{{$accessToken}}", "{{ $email }}", "{{ $phone_number }}", "{{ $user->country?->iso_country_code }}");
    });
</script>