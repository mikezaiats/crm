@php
    $classes = 'btn';
    if (isset($href) && $href) {
        $tag = 'a';
    } else {
        $tag = 'button';
    }

    if (!isset($color)) {
        $color = 'dark';
    }

    if (isset($text)) {
        $classes .= ' text-' . $color;
    }

    if (isset($outlined)) {
        $classes .= ' btn-outline-' . $color;
    } elseif (!isset($text)) {
        $classes .= ' btn-' . $color . ' text-white';
    }

    if (isset($block)) {
        $classes .= ' btn-block';
    }

    if (!isset($size)) {
        $size = 'md';
    }

    if (isset($disabled) && $disabled === '1') {
        if ($tag == 'button') {
            $classes .= ' disabled';
            $attributes->merge(['disabled' => 'disabled']);
        } else {
            $classes .= ' disabled';
        }
    } else {
        //remove disabled attribute
        $attributes = $attributes->except(['disabled']);
    }

    if (!isset($rounded)) {
        $rounded = 'xl';
    }

    if (isset($class)) {
        $classes .= " " . $class;
    }

    $classes .= ' c-btn-rounded-' . $rounded;

    $classes .= ' c-btn-' . $size;

    if ($tag == 'button' && $attributes->has('wire:click') && !$attributes->has('type')) {
        $attributes = $attributes->merge(['type' => 'button']);
    }
    
@endphp

<{{ $tag }} {{ $attributes->merge(['class' => $classes]) }}>

    @isset($prependIcon)
        <span class="c-btn-prepended-icon"><i class="{{ $prependIcon }}"></i></span>
    @endisset

    {{ $slot }}

    @isset($appendIcon)
        <span class="c-btn-append-icon"><i class="{{ $appendIcon }}"></i></span>
    @endisset

</{{ $tag }}>
