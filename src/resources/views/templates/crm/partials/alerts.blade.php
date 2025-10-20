<div class="mx-auto">
    @hideOnMobileMode
        @if (auth()->check() && session()->has('original_user_id'))
            <div class="alert alert-secondary alert-icon-left alert-arrow-left alert-dismissible mb-0 top-alert"
                role="alert">
                <span class="alert-icon"><i class="las  la-user-lock"></i></span>
                <p class="mb-0">{{ __('content.logged_in_as_user_disclaimer') }}</p>
            </div>
        @endif

        @if (auth()?->user()?->can('access-security-preferences') && auth()->user()?->twoFactorDevices?->count() == 0)
            <div class="alert alert-secondary alert-icon-left alert-arrow-left alert-dismissible mb-0 py-1 top-alert"
                role="alert">
                <span class="alert-icon"><b class="las la-shield-alt"></b></span>
                <p class="font-weight-bold">{{ __('content.enable_2fa_title') }}</p>
                <p class="small">
                    {!! __('content.enable_2fa_message_1') !!}
                    {!! __('content.enable_2fa_message_2', ['URL' => route('security-preferences')]) !!}
                </p>
            </div>
        @endif

        @if (isset($internal_notifications) && !blank($internal_notifications))
            @foreach ($internal_notifications as $notification)
                <div class="alert alert-secondary alert-icon-left alert-arrow-left alert-dismissible mb-0 top-alert small" role="alert">
                    <span class="alert-icon"><i class="las la-bullhorn"></i></span>
                    <button type="button" class="close" data-dismiss="alert" title="{{ __('content.close') }}">&times;</button>
                    <div>{!! $notification !!}</div>
                </div>
            @endforeach
        @endif
    @endhideOnMobileMode

    @if (isset($active_vacation) && $active_vacation && $active_vacation_id && $delegated_app_name)
        <div class="alert alert-warning alert-icon-left alert-arrow-left alert-dismissible mb-0 top-alert" role="alert">
            <span class="alert-icon"><i class="las la-calendar-check text-warning"></i></span>
            <p class="mb-0">
                {!! __('content.in_vacation_mood', ['delegated_name' => $delegated_app_name]) !!}
                <a class="ml-1 btn btn-sm text-white btn-warning confirmation_dialog"
                    data-url="{{ route('cancel-requests', [$active_vacation_id, 'order']) }}" data-method="POST">
                    {{ __('content.end_vacation') }}
                </a>
            </p>
        </div>
    @endif

    @if (Session::has('success'))
        <div class="alert alert-secondary alert-icon-left alert-arrow-left alert-dismissible mb-0 py-1 top-alert"
            role="alert">
            <span class="alert-icon"><i class="las la-check text-white"></i></span>
            <button type="button" class="close" data-dismiss="alert" title="{{ __('content.close') }}">&times;</button>
            <p class="mb-0">{!! Session::get('success') !!}</p>
        </div>
    @endif

    @if (Session::has('info'))
        <div class="alert alert-secondary alert-icon-left alert-arrow-left alert-dismissible mb-0 py-1 top-alert"
            role="alert">
            <span class="alert-icon"><i class="las la-exclamation text-white"></i></span>
            <button type="button" class="close" data-dismiss="alert"
                title="{{ __('content.close') }}">&times;</button>
            <p class="mb-0">{!! Session::get('info') !!}</p>
        </div>
    @endif

    @if (Session::has('status'))
        <div class="alert alert-secondary alert-icon-left alert-arrow-left alert-dismissible mb-0 py-1 top-alert"
            role="alert">
            <span class="alert-icon"><i class="las la-exclamation text-white"></i></span>
            <button type="button" class="close" data-dismiss="alert"
                title="{{ __('content.close') }}">&times;</button>
            <p class="mb-0">{!! session('status') !!}</p>
        </div>
    @endif

    @if (Session::has('fail'))
        <div class="alert alert-secondary alert-icon-left alert-arrow-left alert-dismissible mb-0 top-alert"
            role="alert">
            <button type="button" class="close" data-dismiss="alert"
                title="{{ __('content.close') }}">&times;</button>
            <span class="alert-icon"><i class="las la-times"></i></span>
            <p class="mb-0">{!! Session::get('fail') !!}</p>

            @if (Session::has('debug'))
                @php $debug = Session::get('debug'); @endphp
                @if (!empty($debug))
                    @if (is_array($debug))
                        <ul class="mb-0 list-inline-block">
                            @foreach ($debug as $value)
                                <li>- {{ $value }}</li>
                            @endforeach
                        </ul>
                    @else
                        <p class="mb-0 mt-05">{{ $debug }}</p>
                    @endif
                @endif
            @endif
        </div>
    @endif
</div>
