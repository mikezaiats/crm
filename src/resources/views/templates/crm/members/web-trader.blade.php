<!DOCTYPE html>
<html lang="en">
    @php
        $direction = direction();
        $locale = locale();
        $company_name = trans_config('company_name');
    @endphp

    <head>
        @include('templates.pub.meta')
        <style>
            body {
                font-family: 'Roboto', sans-serif;
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }

            .btn {
                border: 1px solid;
                border-radius: 4px;
                padding: 13px 26px;
                text-decoration: none;
                text-transform: uppercase;
                color: #fff;
                background: #34373a;
            }

            .text-center {
                text-align: center;
            }

            h2 {
                font-weight: 400;
                margin-top: 4px;
                margin-bottom: 2rem;
            }

            .card {
                border: 1px solid #dbd8d8;
                border-radius: 6px;
                padding: 3rem 4rem;
                background: #f3f3f3;
                margin: 15px;
            }

            .full-height {
                height: 100vh;
            }

            @media (min-width: 768px) {
                .mt-bg {
                    background: url(../../templates/crm/default/imgs/mt.png) no-repeat;

                    background-size: 500px;
                }

                .ltr.mt-bg {
                    background-position: bottom right;
                }

                .rtl.mt-bg {
                    background-position: bottom left;
                }
            }
        </style>
    </head>

    <body class="mt-bg {{ $direction }}">
        @if (blank($version) && blank($server) && blank($login) && blank($web_trading_url))
            <div class="full-height" style="display: flex; justify-content: center; align-items: center;">
                <div class="text-center card">
                    <h2>{{ __('content.choose_the_platform') }}</h2>
                    <div style="display: flex; gap: 15px; justify-content: center;">
                        @foreach ($trading_platforms as $platform)
                            <a href="{{ route('site-web-trader', ['platform' => $platform]) }}" class="btn">
                                {{ $platform }}
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        @else
            @if ($version == '5' && !blank($web_trading_url))
                <iframe src="{{ $web_trading_url }}" width="100%" height="100%" class="full-height" frameborder="0"></iframe>
            @else
                <script type="text/javascript" src="https://metatraderweb.app/trade/widget.js"></script>
                <div id="webterminal" width="100%" height="100%" class="full-height"></div>
                <script type="application/javascript">
                    new MetaTraderWebTerminal("webterminal", {
                        version: "{{ $version }}",
                        servers: ["{{ $server }}"],
                        server: "{{ $server }}",
                        startMode: "login",
                        login: "{{ $login }}",
                        language: "{{ locale() }}",
                        utmSource: "{{ host_name() }}",
                        colorScheme: "black_on_white"
                    });
                </script>
            @endif
        @endif
    </body>
</html>
