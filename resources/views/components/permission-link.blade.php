@props(['permission', 'href'])

@can($permission)
    <a href="{{ $href }}" class="dashed-border" target="_blank">
@endcan

{{ $slot }}

@can($permission)
    </a>
@endcan