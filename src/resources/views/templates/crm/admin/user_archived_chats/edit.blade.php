@extends('templates.crm.layout') @section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{ __('content.archived_chat') }} #{{$archivedChat->id}}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <span class="font-weight-bold">{{ __('content.chat_id') }}:</span>
                        {{ $archivedChat->chat_id ?? '-' }}
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <span class="font-weight-bold">{{ __('content.thread_id') }}:</span>
                        {{ $threadId ?? '-' }}
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <span class="font-weight-bold">{{ __('content.submission_date') }}:</span>
                        {{ $archivedChat->created_at ?? '-' }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-12 col-lg-11 col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">{{ __('content.communication_history') }}</h4>
                </div>
                <div class="card-content">
                    <div class="card-body">
                        <div class="timeline-card border-grey border-lighten-2 mb-0">
                            @forelse ($threadMessages as $conv)
                                @php
                                    $application_id = $conv->user?->application_id ?? null;
                                    $is_client = blank($conv->user) || in_array($conv->user?->role?->name, $client_roles);
                                @endphp
                                <div class="media @if ($is_client) flex-row-reverse text-right @endif">
                                    <div class="@if ($is_client) pl-1 @else pr-1 @endif">
                                        <span class="avatar border rounded width-50 height-50">
                                            @if ($application_id)
                                                <a target="_blank" href="{{ route('manage-applications.show', $conv->user->application_id) }}">
                                            @endif

                                            @isset($conv->user?->profile_pic)
                                                <img class="rounded align-self-start" src="{{ asset('storage/users/' . $conv->user?->profile_pic) }}" alt="{{ $conv->user?->first_name ?? 'User' }}">
                                            @else
                                                <img class="rounded align-self-start" src="{{ asset_local('templates/pub/imgs/mini-dark-logo.png') }}" alt="User">
                                            @endisset

                                            @if ($application_id)
                                                </a>
                                            @endif
                                        </span>
                                    </div>

                                    <div class="media-body">
                                        <p class="text-dark text-bold-600">
                                            @if ($application_id)
                                                <a target="_blank" href="{{ route('manage-applications.show', $conv->user->application_id) }}">
                                            @endif

                                            {{ $conv->user?->getUserHolderName() ?? ($archivedChat?->name ?? __('content.anonymous')) }}

                                            @if ($application_id)
                                                </a>
                                            @endif
                                        </p>

                                        <ul class="list-inline mb-05">
                                            <li class="text-muted x-small"><i class="la la-clock-o"></i>
                                                {{ $conv->created_at ?? '-' }}
                                            </li>
                                        </ul>

                                        <p class="text-secondary m-0">{!! $conv->description !!}</p>
                                    </div>
                                </div>
                            @empty
                                <p>{{ __('content.no_data_available') }}</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
