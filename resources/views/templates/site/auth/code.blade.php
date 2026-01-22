@extends('templates.site.layout')
@section('content')

    <div class="card">
        <div class="card-body p-2 p-md-3 mt-md-0">
            <h2 class="font-weight-bold mb-3">
                @if ($current_device == 'app')
                    {{ __('content.app_verification') }}
                @else
                    {{ __('content.verification') }}
                @endif
            </h2>

            <div class='form-transparent'>
                <div>
                    <form class="form-horizontal" autocomplete="off" autocomplete="chrome-off" action="{{ route('submit.verify-otp') }}" method="POST">
                        {{ csrf_field() }}

                        <input type="hidden" name="is_sms_failed" value="{{ $is_sms_failed }}">
                        <input type="hidden" name="method" value="{{ $current_device }}">

                        <div class="alert alert-secondary" role="alert">
                            <span class="mb-0">
                                <i class="la la-info-circle"></i>

                                @if($is_sms_failed)
                                    {{ __('auth.otp_via_sms_failed') }}
                                @else
                                    {{ __('auth.enter_code_note', ['method' => $current_device_content]) }}
                                @endif
                            </span>
                        </div>

                        @if (session()->has('status'))
                            <div class="mb-2">
                                <div class="alert alert-secondary" role="alert">
                                    <p class="mb-0 lh-1-6">
                                        <span>{!! session('status') !!}</span>
                                    </p>
                                </div>
                            </div>
                        @endif

                        <div class="mb-2">
                            <div class="form-floating">
                                <input type="text" class="form-control @error('otp') is-invalid @enderror" id="code" placeholder="{{ __('content.code') }}" name="otp" autofocus />
                                <label class="text-igray-500 text-base" for="code">{{ __('content.code') }}</label>
                                @error('otp')
                                    <div class="has-error">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div>
                            <button id="login-btn" type="submit" class="btn btn-dark btn-block btn-lg">
                                <span id="login-lable">{{ __('content.verify') }}</span>
                                <span id="my-button-loader" class="spinner-border spinner-border-sm mx-2 d-none" role="status"></span>
                            </button>
                        </div>

                        @if ('app' !== $current_device)
                            <div class="mt-2 text-center">
                                <a class="btn p-0"
                                href="{{ route('resend-otp', [
                                    'method' => $current_device,
                                ]) }}">{{ __('content.resend_otp_info') }}</a>
                            </div>
                        @endif

                        @if (count($devices) > 1)
                            <p class="font-weight-bold mb-2 d-flex align-items-center justify-content-center divider mt-2 h5">
                                {{ __('content.auth_vis') }}
                            </p>

                            <div class="d-flex justify-content-center">
                                @foreach ($devices as $device)
                                    @if ($device != $current_device)
                                        <a class="btn btn-dark btn-sm mx-05" href="{{ route('switch-verify-method', ['method' => $device]) }}">
                                            <div class="text-center">
                                                @if ($device == 'app')
                                                    <i class="las la-qrcode "></i>
                                                    <span class="uppercase">{{ __('content.' . $device) }}</span>
                                                @elseif($device == 'sms')
                                                    <i class="las la-comments "></i>
                                                    <span class="uppercase">{{ __('content.' . $device) }}</span>
                                                @elseif($device == 'email')
                                                    <i class="las la-envelope"></i>
                                                    <span class="uppercase">{{ __('content.' . $device) }}</span>
                                                @endif
                                            </div>
                                        </a>
                                    @endif
                                @endforeach
                            </div>
                        @endif
                    </form>
                </div>
            </div>

            <script>
                $('#login-btn').on('click', function() {
                    $('#my-button-loader').toggleClass('d-none');
                    $('#login-lable').toggleClass('hidden');
                });
            </script>
        </div>
    </div>

@endsection
