<div {{ $attributes->merge(['class' => 'no-data']) }}>
    <div class="no-data-content-wrapper text-center">
        @isset($img)
            @if (str_ends_with($img, '.svg'))
                <div class="text-secondary mx-auto max-w-60">
                    {!! Storage::disk('local')->get($img) !!}
                </div>
            @else
                <img src="{{ $img }}" alt="No data" class="img-fluid">
            @endif
        @endisset

        @isset($title)
            <h4 class="mt-2">{!! $title !!}</h4>
        @endisset

        @isset($subtitle)
            <h6 class="text-secondary">
                {{ $subtitle }}
            </h6>
        @endisset

        @isset($button)
            <div class="mt-2"> {{ $button }}</div>
        @endisset
    </div>
</div>
