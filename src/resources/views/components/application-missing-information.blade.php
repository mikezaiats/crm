@if ($profile_strength_percentage == '100')
    {{ __('content.application_is_completed') }}
@else
    @if(array_key_exists('strength_data',$application_strength))
        @foreach ($application_strength['strength_data'] as $strength_key => $profile_form)
            @if (is_array($profile_form))
                @foreach ($profile_form as $user_id => $user_value)
                    @if ($user_value < 1)
                        <li>{{ ucwords(__('content.is_missing', ['key' => str_replace('_', ' ', $strength_key)])) }}</li>
                    @endif
                @endforeach
            @elseif ($profile_form < 1)
                <li>{{ ucwords( __('content.is_missing', ['key' => str_replace('_', ' ', $strength_key)])) }}</li>
            @endif
        @endforeach
    @endif
@endif

