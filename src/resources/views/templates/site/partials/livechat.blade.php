@hideOnMobileMode
    @if (site_config('livechat_license'))
        <script defer>
            window.__lc = window.__lc || {};
            window.__lc.license = "{{site_config('livechat_license')}}";
            window.__lc.chat_between_groups = false;
            (function () {
                var lc = document.createElement('script');
                lc.type = 'text/javascript';
                lc.async = true;
                lc.src = ('https:' == document.location.protocol ? 'https://' : 'http://') + 'cdn.livechatinc.com/tracking.js';
                var s = document.getElementsByTagName('script')[0];
                s.parentNode.insertBefore(lc, s);
            })();
        </script>
    @endif
@endhideOnMobileMode
