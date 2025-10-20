<div class="card border border-dark shadow-none">
    @if (isset($titleSlot) || isset($title) || isset($actions))
        <div class="card-header d-flex align-items-center">
            @isset($titleSlot)
                {{ $titleSlot }}
            @elseif (isset($title))
                <h4 class="card-title">{{ $title }}</h4>
            @endisset

            <div class="flex-grow-1"></div>

            @isset($actions)
                <div class="d-flex flex-wrap">
                    {{ $actions }}
                </div>
            @endisset
        </div>
    @endif

    @isset($prepend)
        {{ $prepend }}
    @endisset

    <div class="card-content">
        <div class="card-body @if(auth()?->user()?->isClient()) py-2 @endif">
            {{ $slot }}
        </div>
    </div>
</div>
