@if (isset($app_strength) && isset($account_forms))
    @if (in_array($user->role->name, $user->role::$agent_roles) || $user->application->appType->name == $user->application->appType::AGENT_CORPORATE)
        @if ($user->application->approved == '0' && $user->application->completed == '0')
                <p class="mb-0">{!! __('content.complete_account_details_message_1', [
                    'LINK' => route('verification')
                ]) !!}</p>
        @elseif ($user->application->approved == '0' && $user->application->completed == '1')
            <ul class="no-list mb-0">
                <li>{{ __('content.complete_ib_account_message_2') }}</li>
            </ul>
        @elseif ($user->application->approved == '1' && $user->application->completed == '1')
            <p>{{ __('content.complete_ib_account_message_3') }}</p>
            <ul class="no-list mb-0">
                <li>{{ __('content.uplaod_the') }} <a class='dashed-border' href="{{ route('ib-offer') }}">{{ __('content.ib_offer') }}</a></li>
            </ul>
        @elseif ($user->application->approved == '1' && $user->application->completed == '2')
            @if ($user->application->pendingOffers->count())
                <p class="mb-0">
                    {!! __('content.pending_offers_warning', ['LINK' => route('offers') ]) !!}
                </p>
            @else
                <p class="mb-0">
                    {{ __('content.offer_under_review_message') }}
                </p>
            @endif

        @elseif ($user->application->approved == '2' && $user->application->completed == '2')
            @if ($app_strength && $app_strength['strength_value'] < 100)
                <p>
                    {{ __('content.complete_account_details_message_1') }}
                </p>
                <ul class="no-list mb-0">
                    @foreach ($app_strength['strength_data'] as $strength_key => $profile_form)
                        @php $key = str_replace('_', '-', $strength_key); @endphp
                        @if (is_array($profile_form))
                            @foreach ($profile_form as $user_id => $user_value)
                                @if ($user_value < 1)
                                    @if ($user->id == $user_id)
                                        <li>
                                            {{ __('content.complete_your') }}  <a class='dashed-border' href="{{ route('verification', $key)  }}">{{ __('content.'.$strength_key) }}</a>
                                        </li>
                                    @else
                                        <li>
                                            {{ __('content.ask') }} {{ $list_users[$user_id]  }} {{ __('content.to_complete_their') }} {{ __('content.'.$strength_key) }}
                                        </li>
                                    @endif
                                @endif
                            @endforeach
                        @elseif ($profile_form < 1)
                            <li>{{ __('content.complete_the') }} <a class='dashed-border' href="{{ route('verification', $key) }}">{{ __('content.'.$strength_key) }}</a></li>
                        @endif
                    @endforeach
                </ul>
            @endif
        @else
            <ul class="no-list mb-0">
                <li>{{ __('content.complete_ib_account_message_2') }}</li>
            </ul>
        @endif
    @endif
@endif
