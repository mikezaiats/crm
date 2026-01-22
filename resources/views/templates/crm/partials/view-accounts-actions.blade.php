@php
    $can_open_real_account = auth()->user()?->can('auth-open-trading-account');
    $can_open_demo_account = auth()->user()?->can('auth-open-demo-account');
@endphp

@if ($can_open_real_account || $can_open_demo_account)
    <div class="dropdown">
        <x-button type="button" class="btn btn-dark dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" size="sm">
            {{ __('content.create-account') }}
        </x-button>
        <div class="dropdown-menu dropdown-menu-right">
            @if ($can_open_demo_account)
                <a href="{{ route('demo-account') }}" class="dropdown-item">
                    {{ __('content.open_a_demo_account') }}
                </a>
            @endif
            @if ($can_open_real_account)
                <a href="{{ route('real-account') }}" class="dropdown-item">
                    {{ __('content.open_a_real_account') }}
                </a>
            @endif
        </div>
    </div>
@endif

