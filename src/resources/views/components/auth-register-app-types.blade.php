<div>
    @if (isset($app_types) && count($app_types))
        <div class="text-center text-white">
            <p>
                {{ __('content.register_as') }}
                
                @foreach($app_types as $name => $display_name)
                    <a class="text-white font-weight-bold" href="{{ IngotHelper::generateRegistrationUrl($name) }}">
                        {{ $display_name }}
                    </a>
                    @if(!$loop->last)
                        {{ __('content.or') }}
                    @endif
                @endforeach
            </p>
        </div>
    @endif
</div>