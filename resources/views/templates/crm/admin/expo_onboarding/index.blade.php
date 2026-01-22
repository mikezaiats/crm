@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{ __('content.expo_onboarding') }}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <ul class="nav nav-tabs nav-underline scrollable mb-1" id="pills-tab" role="tablist">
                    @foreach (['new','existing'] as $item)
                        <li class="nav-item flex-grow-0">
                            <a class="nav-link text-center @if ($item == $request->type) active @endif" 
                                href="{{ route('expo-onboarding.index', ['type' => $item]) }}" role="tab" aria-controls="{{ $item }}_tab" aria-selected="true">
                                <h6 class="text-uppercase">
                                    {{ __('content.' . $item . '_client') }}
                                </h6>
                            </a>
                        </li>
                    @endforeach
                </ul>

                @if ($request->type == 'new')
                    @include('templates.crm.admin.expo_onboarding.new_client')
                @else
                    @include('templates.crm.admin.expo_onboarding.existing_client')
                @endif
            </div>
        </div>
    </div>

@endsection
