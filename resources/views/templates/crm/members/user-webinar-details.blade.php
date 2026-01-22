@extends('templates.crm.client-layout')
@section('content')

    <x-page-card>
        @if ($webinar->avatar)
            <div class="w-100 bg-image rounded-top h-300"
                style="background-image:url({{ asset('storage/webinars/' . $webinar->avatar) }})"></div>
        @endif

        <div class="title mb-1">
            <h1 class="d-xl-inline d-block font-weight-bold">{{ $webinar->title }}</h1>
            @if ($webinar->start_time < now())
                <span class="badge badge-outline-danger float-xl-right">{{ __('content.webinar_is_end') }}</span>
            @elseif ($webinar->limit && $webinar->webinar_users_count == $webinar->limit)
                <span
                    class="badge badge-outline-danger float-xl-right">{{ __('content.webinar_registered_failed') }}</span>
            @endif
        </div>

        <div class="mb-2">
            <p>
                <span class="font-weight-bold text-uppercase"><i class="las la-clock la-2x"></i>
                    {{ __('content.start_time') }}:</span>
                {{ date('d/m/Y', strtotime($webinar->start_time)) }},
                {{ date('H:i A', strtotime($webinar->start_time)) }}
            </p>
        </div>

        <div class="mb-3">
            {!! $webinar->description !!}
        </div>

        <div class="mb-3">
            <p>
                <span class="font-weight-bold text-uppercase"><i
                        class="las la-microphone la-2x"></i>{{ __('content.influencer') }}:</span>
                {{ $webinar->influencer_name }}
            </p>
            {!! $webinar->speaker_brief !!}
        </div>

        @if ($webinar->agenda)
            <div class="mb-3">
                <p> <span class="font-weight-bold text-uppercase"><i
                            class="las la-calendar-alt la-2x"></i>{{ __('content.agenda') }}:</span></p>
                {!! $webinar->agenda !!}
            </div>
        @endif

        @if ($webinar->limit)
            @if ($webinar->webinar_users_count >= $webinar->limit * 0.5)
                <div class="registered_users mt-2">
                    <span class="font-weight-bold text-uppercase"> <i
                            class="las la-clipboard-list la-2x"></i>{{ __('content.booked_spots') }}: </span>
                    {{ $webinar->webinar_users_count }} {{ __('content.of') }} {{ $webinar->limit }}
                </div>
            @endif
        @endif

        @if ($webinar->start_time > now())
            <form method="POST"
                action="@if ($registered_user) {{ route('cancel-join') }}@else{{ route('webinar-register') }} @endif"
                class="mt-2">
                @csrf
                <input type="hidden" value="{{ auth()->user() }}" name="user_data">
                <input type="hidden" value="{{ $webinar->id }}" name="webinar_id">
                @if ($registered_user)
                    <x-button type="submit" class="btn-outline-danger btn mt-2">
                        {{ __('content.cancel') }} {{ __('content.join') }}
                    </x-button>
                @elseif (!isset($webinar->limit) || $webinar->webinar_users_count < $webinar->limit)
                    <x-button type="submit" class="btn-outline-dark btn mt-2">
                        {{ __('content.join') }}
                    </x-button>
                @endif
            </form>
        @elseif ($registered_user && $webinar->end_time <= now())
            <hr class="mt-2">
            <div class="webinar-feedback">
                <h3 class="text-center mb-2">{{ __('content.ask_for_webinar_feedback') }}</h3>
                <form method="POST"
                    @if (!$registered_user->rate) action="{{ route('webinar-feedback', $webinar->id) }}" @endif
                    enctype="multipart/form-data" id="webinar-feedback" class="text-center">
                    @csrf
                    <label>
                        <input {{ $disabled }} data-active="text-danger disabled"
                            @if ($rate == '0') checked @endif type="radio" name="rate"
                            value="0" class="invisible">
                        <i class="@if ($rate == '0') text-danger @else text-secondary @endif @if (!$disabled) cursor-pointer @endif las la-4x la-frown"
                            data-title="tooltip" data-placement="top" title="{{ __('content.poor') }}"></i>
                    </label>
                    <label>
                        <input {{ $disabled }} data-active="text-warning"
                            @if ($rate == 1) checked @endif type="radio" name="rate"
                            value="1" class="invisible">
                        <i class="@if ($rate == 1) text-warning @else text-secondary @endif las la-4x la-meh @if (!$disabled) cursor-pointer @endif"
                            data-title="tooltip" data-placement="top" title="{{ __('content.neutral') }}"></i>
                    </label>
                    <label>
                        <input {{ $disabled }} data-active="text-info"
                            @if ($rate == 2) checked @endif type="radio" name="rate"
                            value="2" class="invisible">
                        <i class="@if ($rate == 2) text-info  @else text-secondary @endif las la-4x la-smile @if (!$disabled) cursor-pointer @endif"
                            data-title="tooltip" data-placement="top" title="{{ __('content.good') }}"></i>
                    </label>
                    <label>
                        <input {{ $disabled }} data-active="text-success"
                            @if ($rate == '3') checked @endif type="radio" name="rate"
                            value="3" class="invisible">
                        <i class="@if ($rate == '3') text-success  @else text-secondary @endif las la-4x la-grin-beam @if (!$disabled) cursor-pointer @endif"
                            data-title="tooltip" data-placement="top" title="{{ __('content.excellent') }}"></i>
                    </label>

                    @error('rate')
                        <span class="help-block">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror

                    @if (!$registered_user->rate || ($registered_user->rate && $registered_user->feedback_text))
                        <div class="feedback-text">
                            <label>{{ __('content.webinar_feedback') }}</label>
                            <textarea {{ $disabled }} rows="5" name="feedback_text" class="form-control w-50 w-lg-100 mx-auto"
                                placeholder="{{ __('content.webinar_feedback') }}">{{ old('feedback_text') ?? $registered_user->feedback_text }}</textarea>
                        </div>
                    @endif
                    @if (!$disabled)
                        <x-button type="submit" class=" mt-1">{{ __('content.save') }}</x-button>
                    @endif
                </form>
            </div>
        @endif

    </x-page-card>

@endsection
