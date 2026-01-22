@extends('templates.crm.client-layout')
@section('content')
    <x-page-card>
        <div class="container py-4">
            <div class="row justify-content-center">
                <div class="col-12">
                    <div class="text-center mt-1 mb-3">
                        <h2 class="font-weight-bold">{{ __('content.stay_connected') }}</h2>
                        <p class="h6 text-secondary">{{ __('content.follow_us_message') }}</p>
                    </div>
                </div>
            </div>

            <div class="row justify-content-center">
                <div class="col-12">
                    <div class="d-flex flex-wrap sm-flex justify-content-center align-items-center">
                        @if (trans_config('sm_linkedin_link'))
                            <div class="social-media-item">
                                <a href="{{ trans_config('sm_linkedin_link') }}" target="_blank"
                                    class="text-decoration-none">
                                    <div class="social-card">
                                        <img src="/templates/crm/client/imgs/sm/in.svg" width="54" height="54"
                                            alt="{{ __('content.linkedin') }}" class="social-icon">
                                    </div>
                                </a>
                            </div>
                        @endif

                        @if (trans_config('sm_instagram_link'))
                            <div class="social-media-item">
                                <a href="{{ trans_config('sm_instagram_link') }}" target="_blank"
                                    class="text-decoration-none">
                                    <div class="social-card">
                                        <img src="/templates/crm/client/imgs/sm/instagram.svg" width="54" height="54"
                                            alt="{{ __('content.instagram') }}" class="social-icon">
                                    </div>
                                </a>
                            </div>
                        @endif

                        @if (trans_config('sm_facebook_link'))
                            <div class="social-media-item">
                                <a href="{{ trans_config('sm_facebook_link') }}" target="_blank"
                                    class="text-decoration-none">
                                    <div class="social-card">
                                        <img src="/templates/crm/client/imgs/sm/facebook.svg" width="54" height="54"
                                            alt="{{ __('content.facebook') }}" class="social-icon">
                                    </div>
                                </a>
                            </div>
                        @endif

                        @if (trans_config('sm_whatsapp_link'))
                            <div class="social-media-item">
                                <a href="{{ trans_config('sm_whatsapp_link') }}" target="_blank"
                                    class="text-decoration-none">
                                    <div class="social-card">
                                        <img src="/templates/crm/client/imgs/sm/whatsapp.svg" width="54" height="54"
                                            alt="{{ __('content.whatsapp') }}" class="social-icon">
                                    </div>
                                </a>
                            </div>
                        @endif

                        @if (trans_config('sm_twitter_link'))
                            <div class="social-media-item">
                                <a href="{{ trans_config('sm_twitter_link') }}" target="_blank"
                                    class="text-decoration-none">
                                    <div class="social-card">
                                        <img src="/templates/crm/client/imgs/sm/x.svg" width="54" height="54"
                                            alt="{{ __('content.x_twitter') }}" class="social-icon">
                                    </div>
                                </a>
                            </div>
                        @endif

                        @if (trans_config('sm_telegram_link'))
                            <div class="social-media-item">
                                <a href="{{ trans_config('sm_telegram_link') }}" target="_blank"
                                    class="text-decoration-none">
                                    <div class="social-card">
                                        <img src="/templates/crm/client/imgs/sm/telegram.svg" width="54" height="54"
                                            alt="{{ __('content.telegram') }}" class="social-icon">
                                    </div>
                                </a>
                            </div>
                        @endif

                        @if (trans_config('sm_youtube_link'))
                            <div class="social-media-item">
                                <a href="{{ trans_config('sm_youtube_link') }}" target="_blank"
                                    class="text-decoration-none">
                                    <div class="social-card">
                                        <img src="/templates/crm/client/imgs/sm/youtube.svg" width="54" height="54"
                                            alt="{{ __('content.youtube') }}" class="social-icon">
                                    </div>
                                </a>
                            </div>
                        @endif
                        @if (trans_config('sm_tiktok_link'))
                            <div class="social-media-item">
                                <a href="{{ trans_config('sm_tiktok_link') }}" target="_blank" class="text-decoration-none">
                                    <div class="social-card">
                                        <img src="/templates/crm/client/imgs/sm/tiktok.svg" width="54" height="54"
                                            alt="{{ __('content.tiktok') }}" class="social-icon">
                                    </div>
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </x-page-card>
@endsection
