@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-content">
            <div class="card-body">
                <h1 class="h3 font-weight-bold text-uppercase">{{ $app_name ?? 'INGOT Brokers' }}</h1>
                <p>{{ __('content.app_version_description') }}</p>

                <p class="mt-1 font-weight-bold text-uppercase">{{ __('content.app_info') }}</p>
                <ul>
                    <li class="text-uppercase">
                        <b>{{ __('content.branch') }}:</b> {{ $git['branch'] ?? 'N/A' }}
                    </li>
                    <li class="text-uppercase">
                        <b>{{ __('content.tag') }}:</b> {{ $git['tag'] ?? 'N/A' }}
                    </li>
                </ul>

                <p class="mt-2 font-weight-bold text-uppercase">{{ __('content.quick_actions') }}</p>
                <a href="{{ route('clear-cache') }}" class="btn btn-sm btn-dark">
                    {{ __('content.clear_cache') }}
                </a>
            </div>
        </div>
    </div>

@endsection