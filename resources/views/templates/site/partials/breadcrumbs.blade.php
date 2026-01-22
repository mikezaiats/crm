@php $breadcrumbs = Request::segments(); @endphp
<nav aria-label="breadcrumb" class="d-none d-md-block">
    <ol class="breadcrumb mb-0 pb-0 px-0 bg-transparent text-white">
        <li class="breadcrumb-item x-small" aria-current="page">
            <a class="text-white" href="{{ route('home') }}">{{ __('content.home')}}</a>
        </li>
        @for ($i=1; $i < count($breadcrumbs); $i++)
            @if (!is_numeric($breadcrumbs[$i]))
                <li class="breadcrumb-item x-small text-capitalize" aria-current="page">
                    @php $c_route = strtolower($breadcrumbs[$i]); @endphp
                    {{ __('content.'.str_replace('-', '_', $breadcrumbs[$i])) }}
                </li>
            @endif
        @endfor
    </ol>
</nav>
